<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\KebijakanRetensi;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RetensiDataService
{
    /** Menghasilkan query dasar kandidat retensi untuk kebijakan tertentu. */
    public function getQueryKandidat(KebijakanRetensi $kebijakan): Builder
    {
        $batasWaktu = Carbon::now()->subDays($kebijakan->periode_hari);

        $query = Lead::query()
            ->where('created_at', '<', $batasWaktu)
            ->where(function ($q) use ($batasWaktu) {
                $q->whereNull('updated_at')->orWhere('updated_at', '<', $batasWaktu);
            });

        if ($kebijakan->merek_id) {
            $query->where('merek_id', $kebijakan->merek_id);
        }

        // Jangan proses prospek yang sudah teranonymisasi
        $query->where('nama', 'not like', 'Prospek Teranonymisasi%');

        // Pengecualian proteksi bisnis: abaikan prospek yang memiliki proposal aktif
        $query->whereDoesntHave('solutionProposals', function ($q) {
            $q->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'won', 'revised']);
        });

        // Abaikan prospek yang masih memiliki interaksi dalam periode retensi
        $query->whereDoesntHave('interactions', function ($q) use ($batasWaktu) {
            $q->where('waktu_interaksi', '>=', $batasWaktu);
        });

        return $query;
    }

    /** Menghasilkan pratinjau ringkasan kandidat retensi data. */
    public function pratinjauRetensi(KebijakanRetensi $kebijakan): array
    {
        $totalKandidat = $this->getQueryKandidat($kebijakan)->count();
        $contohKandidat = $this->getQueryKandidat($kebijakan)
            ->with(['brand', 'business'])
            ->limit(10)
            ->get();

        // Hitung data yang dikecualikan karena memiliki proposal aktif
        $batasWaktu = Carbon::now()->subDays($kebijakan->periode_hari);
        $dikecualikan = Lead::where('created_at', '<', $batasWaktu)
            ->whereHas('solutionProposals', function ($q) {
                $q->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'won', 'revised']);
            })->count();

        return [
            'total_kandidat' => $totalKandidat,
            'total_dikecualikan' => $dikecualikan,
            'kriteria' => "Tidak aktif > {$kebijakan->periode_hari} hari tanpa proposal aktif",
            'contoh_kandidat' => $contohKandidat,
        ];
    }

    /** Menjalankan eksekusi kebijakan retensi data secara aman dan bertahap. */
    public function eksekusiKebijakan(KebijakanRetensi $kebijakan, ?User $actor = null): array
    {
        if (!$kebijakan->apakah_aktif) {
            return ['status' => 'error', 'pesan' => 'Kebijakan retensi tidak aktif.'];
        }

        $kandidatIds = $this->getQueryKandidat($kebijakan)->pluck('id')->all();
        $diproses = 0;

        foreach (array_chunk($kandidatIds, 100) as $chunkIds) {
            DB::transaction(function () use ($chunkIds, $kebijakan, &$diproses) {
                if ($kebijakan->tindakan === 'anonimkan') {
                    foreach ($chunkIds as $id) {
                        Lead::where('id', $id)->update([
                            'nama' => "Prospek Teranonymisasi #{$id}",
                            'telepon' => null,
                            'telepon_ternormalisasi' => null,
                            'email' => "anonymized_{$id}@smart.service",
                            'alamat' => null,
                            'catatan' => 'Data disamarkan sesuai kebijakan retensi data.',
                        ]);
                        $diproses++;
                    }
                } else {
                    $deleted = Lead::whereIn('id', $chunkIds)->delete();
                    $diproses += $deleted;
                }
            });
        }

        $kebijakan->update(['dieksekusi_terakhir_pada' => now()]);

        AuditLog::record(
            action: 'retention_execution',
            auditable: $kebijakan,
            description: "Eksekusi kebijakan retensi '{$kebijakan->nama}': {$diproses} data prospek {$kebijakan->tindakan}.",
            newValues: [
                'kebijakan_id' => $kebijakan->id,
                'tindakan' => $kebijakan->tindakan,
                'total_diproses' => $diproses,
                'eksekutor_id' => $actor?->id,
            ]
        );

        return [
            'status' => 'success',
            'total_diproses' => $diproses,
            'tindakan' => $kebijakan->tindakan,
        ];
    }
}
