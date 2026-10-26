<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\LeadDuplicate;
use App\Models\LeadSource;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DuplicateDetector
{
    /** Mendeteksi dan mencatat kandidat duplikat untuk suatu prospek baru/diperbarui (LD-08). */
    public static function detectForLead(Lead $lead): void
    {
        if ($lead->apakah_digabung || $lead->is_merged) {
            return;
        }

        $merekId = $lead->merek_id ?? $lead->brand_id;
        $phone = $lead->telepon_ternormalisasi ?? $lead->normalized_phone;
        $email = $lead->email;
        $businessId = $lead->perusahaan_prospek_id ?? $lead->business_id;
        $name = $lead->nama ?? $lead->name;

        $query = Lead::where('merek_id', $merekId)
            ->where('id', '!=', $lead->id)
            ->where(function ($q) {
                $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
            });

        $candidates = $query->where(function ($q) use ($phone, $email, $businessId, $name) {
            if (! empty($phone)) {
                $q->orWhere('telepon_ternormalisasi', $phone);
            }
            if (! empty($email)) {
                $q->orWhere('email', $email);
            }
            if (! empty($businessId) && ! empty($name)) {
                $q->orWhere(function ($sub) use ($businessId, $name) {
                    $sub->where('perusahaan_prospek_id', $businessId)->where('nama', $name);
                });
            }
        })->get();

        foreach ($candidates as $cand) {
            $firstId = min($lead->id, $cand->id);
            $secondId = max($lead->id, $cand->id);

            $reason = 'data_similar';
            $candPhone = $cand->telepon_ternormalisasi ?? $cand->normalized_phone;
            $candEmail = $cand->email;
            $candBusiness = $cand->perusahaan_prospek_id ?? $cand->business_id;
            $candName = $cand->nama ?? $cand->name;

            if (! empty($phone) && $phone === $candPhone) {
                $reason = 'same_whatsapp';
            } elseif (! empty($email) && $email === $candEmail) {
                $reason = 'same_email';
            } elseif ($businessId && $businessId === $candBusiness && $name === $candName) {
                $reason = 'same_name_company';
            }

            LeadDuplicate::firstOrCreate([
                'merek_id' => $merekId,
                'prospek_utama_id' => $firstId,
                'prospek_duplikat_id' => $secondId,
            ], [
                'alasan_kecocokan' => $reason,
                'status' => 'pending',
            ]);
        }
    }

    /** Menggabungkan dua prospek duplikat dengan snapshot pemulihan unmerge (LD-08). */
    public static function merge(LeadDuplicate $duplicate, int $primaryLeadId, User $reviewer): void
    {
        DB::transaction(function () use ($duplicate, $primaryLeadId, $reviewer) {
            $firstId = $duplicate->prospek_utama_id ?? $duplicate->lead_id;
            $secondId = $duplicate->prospek_duplikat_id ?? $duplicate->duplicate_lead_id;

            $leadA = Lead::findOrFail($firstId);
            $leadB = Lead::findOrFail($secondId);

            $primary = ($primaryLeadId === $leadA->id) ? $leadA : $leadB;
            $secondary = ($primaryLeadId === $leadA->id) ? $leadB : $leadA;

            // Ambil ID sumber dan persetujuan spesifik milik prospek sekunder sebelum dipindahkan
            $movedSourceIds = $secondary->sources()->pluck('id')->toArray();
            $movedConsentIds = $secondary->consents()->pluck('id')->toArray();

            // Simpan snapshot keadaan sebelum penggabungan untuk pemulihan akurat (unmerge)
            $snapshot = [
                'primary_lead_id' => $primary->id,
                'secondary_lead_id' => $secondary->id,
                'moved_source_ids' => $movedSourceIds,
                'moved_consent_ids' => $movedConsentIds,
                'secondary_data' => $secondary->toArray(),
            ];

            // Pindahkan sumber dan izin dari prospek sekunder ke prospek utama tanpa menghapus data
            if (! empty($movedSourceIds)) {
                LeadSource::whereIn('id', $movedSourceIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedConsentIds)) {
                LeadConsent::whereIn('id', $movedConsentIds)->update(['prospek_id' => $primary->id]);
            }

            // Tandai prospek sekunder sebagai merged
            $secondary->apakah_digabung = true;
            $secondary->digabung_ke_prospek_id = $primary->id;
            $secondary->save();

            // Perbarui catatan duplikat
            $duplicate->status = 'merged';
            $duplicate->cuplikan_data_penggabungan = $snapshot;
            $duplicate->digabung_pada = now();
            $duplicate->ditinjau_oleh_id = $reviewer->id;
            $duplicate->save();

            AuditLog::record(
                action: 'merge_lead',
                auditable: $primary,
                description: 'Penggabungan prospek duplikat (LD-08)',
                newValues: ['merged_with_lead_id' => $secondary->id]
            );
        });
    }

    /** Membatalkan penggabungan prospek (unmerge) dalam batas waktu retensi 30 hari (LD-08). */
    public static function unmerge(LeadDuplicate $duplicate, User $reviewer): void
    {
        DB::transaction(function () use ($duplicate, $reviewer) {
            $snapshot = $duplicate->cuplikan_data_penggabungan ?? $duplicate->merged_data_snapshot;
            if ($duplicate->status !== 'merged' || empty($snapshot)) {
                return;
            }

            // Validasi batas retensi pembatalan penggabungan 30 hari (LD-08)
            $mergedAt = $duplicate->digabung_pada ?? $duplicate->merged_at;
            $isOver30Days = $mergedAt ? (abs(now()->diffInDays($mergedAt)) > 30) : false;
            if ($isOver30Days) {
                throw new \DomainException('Batas waktu pembatalan penggabungan 30 hari telah berakhir.');
            }

            $secondaryId = $snapshot['secondary_lead_id'];

            // Kembalikan sumber dan bukti izin ke prospek sekunder
            if (! empty($snapshot['moved_source_ids'])) {
                LeadSource::whereIn('id', $snapshot['moved_source_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_consent_ids'])) {
                LeadConsent::whereIn('id', $snapshot['moved_consent_ids'])->update(['prospek_id' => $secondaryId]);
            }

            $secondary = Lead::find($secondaryId);
            if ($secondary) {
                $secondary->apakah_digabung = false;
                $secondary->digabung_ke_prospek_id = null;
                $secondary->save();
            }

            $duplicate->status = 'pending';
            $duplicate->cuplikan_data_penggabungan = null;
            $duplicate->digabung_pada = null;
            $duplicate->ditinjau_oleh_id = $reviewer->id;
            $duplicate->save();

            if ($secondary) {
                AuditLog::record(
                    action: 'unmerge_lead',
                    auditable: $secondary,
                    description: 'Pembatalan penggabungan prospek duplikat (LD-08)',
                    newValues: ['status' => 'restored']
                );
            }
        });
    }
}
