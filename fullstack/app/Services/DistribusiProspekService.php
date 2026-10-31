<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DistribusiProspekService
{
    /** Mendapatkan batas waktu SLA respons pertama dalam menit dari konfigurasi yang berlaku. */
    public function getBatasWaktuSlaMenit(?Lead $lead = null): int
    {
        return (int) config('smartservice.sla_respons_pertama_menit', 120);
    }

    /** Mendistribusikan prospek secara adil (round-robin) ke staf CS/Sales yang memenuhi syarat (S01). */
    public function distribusikanOtomatis(Lead $lead, ?User $actor = null): ?User
    {
        if ($actor && ! $actor->isSuperAdmin() && ! $actor->canAccessBrand($lead->merek_id)) {
            throw new \DomainException("Pengguna tidak memiliki wewenang penugasan pada merek prospek ini.");
        }

        // Jangan timpa jika prospek sudah ditugaskan secara sah
        if ($lead->ditugaskan_ke_id) {
            return $lead->assignedTo;
        }

        return DB::transaction(function () use ($lead, $actor) {
            // Kunci baris prospek untuk mencegah penugasan ganda simultan
            $lockedLead = Lead::where('id', $lead->id)->lockForUpdate()->first();
            if (!$lockedLead || $lockedLead->ditugaskan_ke_id) {
                return $lockedLead?->assignedTo;
            }

            // Cari staf CS/Sales yang aktif dan ditugaskan ke merek prospek ini
            $eligibleStaff = User::where('role', 'staf_cs_sales')
                ->where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->where('merek.id', $lockedLead->merek_id))
                ->withCount(['assignedLeads as prospek_aktif_count' => function ($q) {
                    $q->whereNotIn('status', ['won', 'lost', 'archived']);
                }])
                ->get();

            if ($eligibleStaff->isEmpty()) {
                $lockedLead->update([
                    'status_sla' => 'belum_ditugaskan',
                ]);
                return null;
            }

            // Urutkan staf berdasarkan rotasi: beban prospek paling sedikit lalu waktu penugasan paling lampau
            $selectedStaff = $eligibleStaff->sortBy(function ($staff) use ($lockedLead) {
                $lastAssignedAt = Lead::where('merek_id', $lockedLead->merek_id)
                    ->where('ditugaskan_ke_id', $staff->id)
                    ->max('waktu_ditugaskan');

                return [
                    $staff->prospek_aktif_count,
                    $lastAssignedAt ? Carbon::parse($lastAssignedAt)->timestamp : 0,
                ];
            })->first();

            $now = now();
            $lockedLead->update([
                'ditugaskan_ke_id' => $selectedStaff->id,
                'waktu_ditugaskan' => $now,
                'status_sla' => 'tepat_waktu',
            ]);

            AuditLog::record(
                action: 'auto_assign_lead',
                auditable: $lockedLead,
                description: "Prospek {$lockedLead->nama} berhasil ditugaskan otomatis ke staf {$selectedStaff->name} via round-robin.",
                newValues: [
                    'ditugaskan_ke_id' => $selectedStaff->id,
                    'staf_nama' => $selectedStaff->name,
                    'waktu_ditugaskan' => $now->toDateTimeString(),
                ]
            );

            return $selectedStaff;
        });
    }

    /** Menghitung status SLA respons pertama prospek berdasarkan konfigurasi yang berlaku. */
    public function hitungStatusSla(Lead $lead, ?int $slaMinutes = null): string
    {
        $slaMinutes = $slaMinutes ?? $this->getBatasWaktuSlaMenit($lead);

        if ($lead->waktu_respons_pertama) {
            $diff = $lead->waktu_ditugaskan
                ? $lead->waktu_ditugaskan->diffInMinutes($lead->waktu_respons_pertama, false)
                : 0;

            return $diff <= $slaMinutes ? 'selesai' : 'selesai_terlambat';
        }

        if (!$lead->waktu_ditugaskan) {
            return 'belum_ditugaskan';
        }

        $elapsed = $lead->waktu_ditugaskan->diffInMinutes(now(), false);
        $warningThreshold = (int) ($slaMinutes * 0.75);

        if ($elapsed > $slaMinutes) {
            return 'terlambat';
        }

        if ($elapsed >= $warningThreshold) {
            return 'mendekati_batas';
        }

        return 'tepat_waktu';
    }

    /** Mencatat waktu respons pertama saat staf berinteraksi dengan prospek (CS-05). */
    public function catatResponsPertama(Lead $lead, User $staff): void
    {
        if ($lead->waktu_respons_pertama) {
            return;
        }

        $now = now();
        $statusSla = $this->hitungStatusSla($lead);

        $lead->update([
            'waktu_respons_pertama' => $now,
            'status_sla' => $statusSla === 'terlambat' ? 'selesai_terlambat' : 'selesai',
        ]);
    }
}
