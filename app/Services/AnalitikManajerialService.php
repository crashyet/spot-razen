<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Product;
use App\Models\SolutionProposal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalitikManajerialService
{
    /** Mendapatkan daftar ID merek yang diizinkan untuk pengguna. */
    public function getAccessibleBrandIds(User $user): Collection
    {
        return $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');
    }

    /** Menghitung ringkasan indikator eksekutif bisnis (DB-01). */
    public function getRingkasanEksekutif(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $query = Lead::whereIn('merek_id', $accessibleBrandIds)->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
        $this->terapkanFilterProspek($query, $filters);

        $totalProspek = (clone $query)->count();
        $prospekBaru = (clone $query)->where('status', 'new')->count();
        $prospekTerkualifikasi = (clone $query)->where('status', 'qualified')->count();
        $prospekMenang = (clone $query)->where('status', 'won')->count();

        $propQuery = SolutionProposal::whereIn('merek_id', $accessibleBrandIds)
            ->whereBetween('tanggal_proposal', [$rentang['mulai']->toDateString(), $rentang['selesai']->toDateString()]);
        if (!empty($filters['merek_id'])) {
            $propQuery->where('merek_id', $filters['merek_id']);
        }
        $proposalDiterbitkan = (clone $propQuery)->count();
        $nilaiEstimasiPenjualan = (clone $propQuery)->whereIn('status', ['accepted', 'approved'])->sum('total_harga');

        $campQuery = Campaign::whereIn('merek_id', $accessibleBrandIds);
        if (!empty($filters['merek_id'])) {
            $campQuery->where('merek_id', $filters['merek_id']);
        }
        if (!empty($filters['produk_id'])) {
            $campQuery->where('produk_id', $filters['produk_id']);
        }
        $biayaKampanye = (float) (clone $campQuery)->sum('anggaran');
        $tingkatKonversi = $totalProspek > 0 ? round(($prospekMenang / $totalProspek) * 100, 1) : 0;
        $cpl = ($totalProspek > 0 && $biayaKampanye > 0) ? round($biayaKampanye / $totalProspek, 0) : null;

        $durasiHari = $rentang['mulai']->diffInDays($rentang['selesai']) + 1;
        $laluQuery = Lead::whereIn('merek_id', $accessibleBrandIds)
            ->whereBetween('created_at', [(clone $rentang['mulai'])->subDays($durasiHari), (clone $rentang['selesai'])->subDays($durasiHari)]);
        $this->terapkanFilterProspek($laluQuery, $filters);
        $totalLalu = (clone $laluQuery)->count();
        $trenProspekPersen = $totalLalu > 0 ? round((($totalProspek - $totalLalu) / $totalLalu) * 100, 1) : 0;

        return [
            'total_prospek' => $totalProspek,
            'prospek_baru' => $prospekBaru,
            'prospek_terkualifikasi' => $prospekTerkualifikasi,
            'proposal_diterbitkan' => $proposalDiterbitkan,
            'prospek_menang' => $prospekMenang,
            'tingkat_konversi' => $tingkatKonversi,
            'nilai_estimasi_penjualan' => $nilaiEstimasiPenjualan,
            'biaya_kampanye' => $biayaKampanye,
            'cpl' => $cpl,
            'cac_status' => 'Data pembayaran riil belum tersedia',
            'roas_status' => 'Data omzet riil belum tersedia (hanya nilai estimasi proposal)',
            'tren_prospek_persen' => $trenProspekPersen,
            'rentang' => $rentang,
        ];
    }

    /** Menghitung data corong konversi penjualan per tahapan (DB-02). */
    public function getCorongPenjualan(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $base = Lead::whereIn('merek_id', $accessibleBrandIds)->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
        $this->terapkanFilterProspek($base, $filters);

        $totalProspek = (clone $base)->count();
        $tahapanRaw = [
            ['kunci' => 'new', 'nama' => 'Prospek Masuk', 'jumlah' => $totalProspek],
            ['kunci' => 'qualified', 'nama' => 'Terkualifikasi', 'jumlah' => (clone $base)->whereIn('status', ['qualified', 'proposal', 'negotiation', 'won'])->count()],
            ['kunci' => 'proposal', 'nama' => 'Pengajuan Proposal', 'jumlah' => (clone $base)->whereIn('status', ['proposal', 'negotiation', 'won'])->count()],
            ['kunci' => 'negotiation', 'nama' => 'Negosiasi Solusi', 'jumlah' => (clone $base)->whereIn('status', ['negotiation', 'won'])->count()],
            ['kunci' => 'won', 'nama' => 'Prospek Menang', 'jumlah' => (clone $base)->where('status', 'won')->count()],
        ];

        $corong = [];
        $sebelumnya = $totalProspek;

        foreach ($tahapanRaw as $tahap) {
            $jml = $tahap['jumlah'];
            $konversi = $totalProspek > 0 ? round(($jml / $totalProspek) * 100, 1) : 0;
            $penurunan = $sebelumnya > 0 ? round((($sebelumnya - $jml) / $sebelumnya) * 100, 1) : 0;
            $params = array_filter(['brand_id' => $filters['merek_id'] ?? null, 'product_id' => $filters['produk_id'] ?? null, 'stage' => $tahap['kunci']]);

            $corong[] = [
                'kunci' => $tahap['kunci'],
                'nama' => $tahap['nama'],
                'jumlah' => $jml,
                'persentase_konversi' => $konversi,
                'penurunan_persen' => max(0, $penurunan),
                'url_tautan' => route('manajer_pemasaran.tahapan_penjualan.index', $params),
            ];
            $sebelumnya = $jml;
        }

        return $corong;
    }

    /** Menghasilkan laporan kinerja staf operasional CS/Sales (DB-04). */
    public function getLaporanKinerjaCS(User $user, array $filters = []): Collection
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $stafUsers = User::whereHas('brands', function ($b) use ($accessibleBrandIds) {
            $b->whereIn('merek.id', $accessibleBrandIds);
        })->where('role', 'staf_cs_sales');

        if (!empty($filters['user_id'])) {
            $stafUsers->where('id', $filters['user_id']);
        }

        return $stafUsers->get()->map(function (User $staf) use ($rentang, $filters, $accessibleBrandIds) {
            $leadQuery = Lead::where('ditugaskan_ke_id', $staf->id)->whereIn('merek_id', $accessibleBrandIds)->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
            $this->terapkanFilterProspek($leadQuery, $filters);

            $totalDitangani = (clone $leadQuery)->count();
            $belumRespons = (clone $leadQuery)->whereNull('waktu_respons_pertama')->count();
            $sudahRespons = (clone $leadQuery)->whereNotNull('waktu_respons_pertama')->get();

            $totalMenit = 0;
            foreach ($sudahRespons as $l) {
                if ($l->waktu_ditugaskan && $l->waktu_respons_pertama) {
                    $totalMenit += max(0, $l->waktu_ditugaskan->diffInMinutes($l->waktu_respons_pertama));
                }
            }
            $rataRespons = $sudahRespons->count() > 0 ? round($totalMenit / $sudahRespons->count(), 1) : 0;
            $tepatSla = (clone $leadQuery)->where('status_sla', 'tercapai')->count();
            $kepatuhanSla = $sudahRespons->count() > 0 ? round(($tepatSla / $sudahRespons->count()) * 100, 1) : 0;
            $menang = (clone $leadQuery)->where('status', 'won')->count();

            return [
                'staf_id' => $staf->id,
                'nama' => $staf->name,
                'email' => $staf->email,
                'total_ditangani' => $totalDitangani,
                'belum_respons' => $belumRespons,
                'rata_respons_menit' => $rataRespons,
                'kepatuhan_sla_persen' => $kepatuhanSla,
                'prospek_menang' => $menang,
                'rasio_konversi_persen' => $totalDitangani > 0 ? round(($menang / $totalDitangani) * 100, 1) : 0,
                'beban_kerja' => (clone $leadQuery)->whereNotIn('status', ['won', 'lost'])->count(),
            ];
        });
    }

    /** Ekspor berkas CSV dengan sanitasi formula injection dan audit log. */
    public function eksporCsvLaporan(string $namaBerkas, array $kolomHeader, array $barisData, string $aktivitas): StreamedResponse
    {
        AuditLog::record('ekspor_laporan', null, "Melakukan ekspor {$aktivitas} format CSV");

        $callback = function () use ($kolomHeader, $barisData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $kolomHeader);

            foreach ($barisData as $baris) {
                $sanitized = array_map(function ($val) {
                    $str = (string) $val;
                    return ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) ? "'" . $str : $str;
                }, $baris);
                fputcsv($handle, $sanitized);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $namaBerkas, ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store, no-cache']);
    }

    /** Menyaring query prospek berdasarkan filter input. */
    protected function terapkanFilterProspek(Builder $query, array $filters): void
    {
        if (!empty($filters['merek_id'])) {
            $query->where('merek_id', $filters['merek_id']);
        }
        if (!empty($filters['produk_id'])) {
            $query->where('produk_id', $filters['produk_id']);
        }
        if (!empty($filters['kampanye_id'])) {
            $query->where('kampanye_id', $filters['kampanye_id']);
        }
        if (!empty($filters['sumber_prospek_id'])) {
            $query->where('sumber_prospek_id', $filters['sumber_prospek_id']);
        }
    }

    /** Menentukan rentang tanggal mulai dan akhir yang valid. */
    protected function resolveRentangTanggal(array $filters): array
    {
        $selesai = !empty($filters['tanggal_akhir']) ? Carbon::parse($filters['tanggal_akhir'])->endOfDay() : now()->endOfDay();
        $mulai = !empty($filters['tanggal_mulai']) ? Carbon::parse($filters['tanggal_mulai'])->startOfDay() : (clone $selesai)->subDays(30)->startOfDay();

        return ['mulai' => $mulai, 'selesai' => $selesai];
    }
}
