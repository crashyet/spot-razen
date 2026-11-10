<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\PenilaianKualitasPercakapan;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EvaluasiKualitasPercakapanService
{
    /** Mengambil daftar sampel percakapan yang dapat dinilai untuk merek terkait. */
    public function getSampelPercakapan(User $manager, array $filters = []): LengthAwarePaginator
    {
        $brandIds = $manager->isSuperAdmin()
            ? \App\Models\Brand::pluck('id')
            : $manager->brands()->pluck('merek.id');

        $query = ProspectInteraction::whereIn('merek_id', $brandIds)
            ->with(['lead', 'user', 'brand'])
            ->latest('waktu_interaksi');

        if (!empty($filters['merek_id'])) {
            $query->where('merek_id', $filters['merek_id']);
        }

        if (!empty($filters['tipe_interaksi'])) {
            $query->where('tipe_interaksi', $filters['tipe_interaksi']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->paginate(15)->withQueryString();
    }

    /** Menyimpan penilaian kualitas percakapan baru. */
    public function simpanPenilaian(array $payload, User $reviewer): PenilaianKualitasPercakapan
    {
        $kecepatan = (int) ($payload['skor_kecepatan'] ?? 80);
        $ketepatan = (int) ($payload['skor_ketepatan'] ?? 80);
        $nada = (int) ($payload['skor_nada'] ?? 80);
        $kepatuhan = (int) ($payload['skor_kepatuhan_klaim'] ?? 80);

        $evaluasi = PenilaianKualitasPercakapan::hitungSkorAkhir($kecepatan, $ketepatan, $nada, $kepatuhan);

        $penilaian = PenilaianKualitasPercakapan::create([
            'merek_id' => $payload['merek_id'],
            'prospek_id' => $payload['prospek_id'],
            'interaksi_id' => $payload['interaksi_id'] ?? null,
            'staf_id' => $payload['staf_id'] ?? null,
            'penilai_id' => $reviewer->id,
            'tipe_subjek' => $payload['tipe_subjek'] ?? ($payload['staf_id'] ? 'cs' : 'bot'),
            'skor_kecepatan' => $kecepatan,
            'skor_ketepatan' => $ketepatan,
            'skor_nada' => $nada,
            'skor_kepatuhan_klaim' => $kepatuhan,
            'skor_akhir' => $evaluasi['skor_akhir'],
            'status_pembinaan' => $evaluasi['status_pembinaan'],
            'catatan_pembinaan' => $payload['catatan_pembinaan'] ?? null,
            'daftar_periksa' => $payload['daftar_periksa'] ?? [],
            'dibantu_ai' => (bool) ($payload['dibantu_ai'] ?? false),
        ]);

        AuditLog::record(
            action: 'evaluate_conversation_quality',
            auditable: $penilaian,
            description: "Penilaian kualitas percakapan #{$penilaian->id} untuk " . ($penilaian->staf_id ? "staf #{$penilaian->staf_id}" : 'bot') . " dengan skor {$penilaian->skor_akhir}."
        );

        return $penilaian;
    }

    /** Mengambil rekap performa kualitas percakapan per staf dan bot untuk pembinaan. */
    public function getRekapKualitas(User $manager, array $filters = []): array
    {
        $brandIds = $manager->isSuperAdmin()
            ? \App\Models\Brand::pluck('id')
            : $manager->brands()->pluck('merek.id');

        $query = PenilaianKualitasPercakapan::whereIn('merek_id', $brandIds);

        if (!empty($filters['merek_id'])) {
            $query->where('merek_id', $filters['merek_id']);
        }

        $allReviews = $query->with(['staff', 'reviewer'])->get();

        $rekapStaf = $allReviews->where('tipe_subjek', 'cs')
            ->groupBy('staf_id')
            ->map(function (Collection $items, $stafId) {
                $staff = $items->first()->staff;
                $rataSkor = round($items->avg('skor_akhir'), 1);
                return [
                    'staf_id' => $stafId,
                    'nama_staf' => $staff?->name ?? 'Staf Tidak Dikenal',
                    'email_staf' => $staff?->email ?? '-',
                    'total_dievaluasi' => $items->count(),
                    'rata_skor' => $rataSkor,
                    'rata_kecepatan' => round($items->avg('skor_kecepatan'), 1),
                    'rata_ketepatan' => round($items->avg('skor_ketepatan'), 1),
                    'rata_kepatuhan' => round($items->avg('skor_kepatuhan_klaim'), 1),
                    'perlu_pembinaan' => $items->where('status_pembinaan', 'perlu_pembinaan')->count(),
                ];
            })->values();

        $reviewsBot = $allReviews->where('tipe_subjek', 'bot');
        $rekapBot = [
            'total_dievaluasi' => $reviewsBot->count(),
            'rata_skor' => $reviewsBot->count() > 0 ? round($reviewsBot->avg('skor_akhir'), 1) : 0,
            'rata_ketepatan' => $reviewsBot->count() > 0 ? round($reviewsBot->avg('skor_ketepatan'), 1) : 0,
            'rata_kepatuhan' => $reviewsBot->count() > 0 ? round($reviewsBot->avg('skor_kepatuhan_klaim'), 1) : 0,
            'perlu_penyesuaian_kb' => $reviewsBot->where('status_pembinaan', 'perlu_pembinaan')->count(),
        ];

        return [
            'total_penilaian' => $allReviews->count(),
            'rata_skor_keseluruhan' => $allReviews->count() > 0 ? round($allReviews->avg('skor_akhir'), 1) : 0,
            'rekap_staf' => $rekapStaf,
            'rekap_bot' => $rekapBot,
        ];
    }
}
