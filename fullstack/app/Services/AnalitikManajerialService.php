<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPipelineItem;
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

    /** Menghitung ringkasan indikator eksekutif bisnis dengan pemisahan estimasi vs riil (DB-01, C12). */
    public function getRingkasanEksekutif(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        // Abaikan prospek yang telah digabung agar metrik tidak ganda (C12)
        $query = Lead::whereIn('merek_id', $accessibleBrandIds)
            ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
            ->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
        $this->terapkanFilterProspek($query, $filters);

        $totalProspek = (clone $query)->count();
        $prospekBaru = (clone $query)->where('status', 'new')->count();
        $prospekTerkualifikasi = (clone $query)->where('status', 'qualified')->count();
        $prospekMenang = (clone $query)->where('status', 'won')->count();

        // 1. Estimasi nilai dari proposal yang disetujui / dimenangkan
        $propQuery = SolutionProposal::whereIn('merek_id', $accessibleBrandIds)
            ->whereBetween('tanggal_proposal', [$rentang['mulai']->toDateString(), $rentang['selesai']->toDateString()]);
        if (!empty($filters['merek_id'])) { $propQuery->where('merek_id', $filters['merek_id']); }
        $proposalDiterbitkan = (clone $propQuery)->count();
        $nilaiEstimasiPenjualan = (clone $propQuery)->whereIn('status', ['accepted', 'approved'])->sum('total_harga');

        // 2. Nilai estimasi pipeline aktif berjalan (tidak termasuk menang/kalah)
        $pipelineQuery = ProductPipelineItem::whereHas('product', function ($pq) use ($accessibleBrandIds, $filters) {
            $pq->whereIn('merek_id', $accessibleBrandIds);
            if (!empty($filters['merek_id'])) { $pq->where('merek_id', $filters['merek_id']); }
            if (!empty($filters['produk_id'])) { $pq->where('id', $filters['produk_id']); }
        })->whereHas('stage', fn ($sq) => $sq->whereNotIn('jenis_tahap', ['menang', 'kalah']));
        $nilaiPipeline = (float) $pipelineQuery->sum('nilai_estimasi');

        // 3. Pendapatan riil dari pesanan terverifikasi sah lunas (C12)
        $orderQuery = Order::whereIn('merek_id', $accessibleBrandIds)
            ->whereNotIn('status', ['dibatalkan', 'menunggu_pembayaran'])
            ->where(function ($q) {
                $q->whereHas('payments', fn ($pq) => $pq->where('status', 'sukses'))
                  ->orWhereNotNull('dibayar_pada')
                  ->orWhere('status', 'dibayar');
            })
            ->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
        if (!empty($filters['merek_id'])) { $orderQuery->where('merek_id', $filters['merek_id']); }
        if (!empty($filters['produk_id'])) { $orderQuery->where('produk_id', $filters['produk_id']); }
        $pendapatanRiil = (float) $orderQuery->sum('total_harga');

        // 4. Biaya iklan aktual yang benar-benar keluar dari tabel biaya_iklan (DB-01, AD-05)
        // Tidak menghitung anggaran kampanye yang masih berstatus draf sebagai biaya keluar
        $adCostQuery = \App\Models\AdCost::whereIn('merek_id', $accessibleBrandIds)
            ->whereBetween('tanggal', [$rentang['mulai']->toDateString(), $rentang['selesai']->toDateString()]);
        if (!empty($filters['merek_id'])) { $adCostQuery->where('merek_id', $filters['merek_id']); }
        if (!empty($filters['produk_id'])) {
            $adCostQuery->whereHas('campaign', fn ($cq) => $cq->where('produk_id', $filters['produk_id']));
        }
        if (!empty($filters['kampanye_id'])) { $adCostQuery->where('kampanye_id', $filters['kampanye_id']); }
        $biayaKampanye = (float) $adCostQuery->sum('biaya');

        $tingkatKonversi = $totalProspek > 0 ? round(($prospekMenang / $totalProspek) * 100, 1) : 0;
        $cpl = ($totalProspek > 0 && $biayaKampanye > 0) ? round($biayaKampanye / $totalProspek, 0) : null;
        $cac = ($prospekMenang > 0 && $biayaKampanye > 0) ? round($biayaKampanye / $prospekMenang, 0) : null;
        $roas = ($biayaKampanye > 0 && $pendapatanRiil > 0) ? round($pendapatanRiil / $biayaKampanye, 2) : null;
        $durasiHari = $rentang['mulai']->diffInDays($rentang['selesai']) + 1;
        $laluQuery = Lead::whereIn('merek_id', $accessibleBrandIds)
            ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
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
            'nilai_pipeline' => $nilaiPipeline,
            'pendapatan_riil' => $pendapatanRiil,
            'biaya_kampanye' => $biayaKampanye,
            'cpl' => $cpl,
            'cac' => $cac,
            'roas' => $roas,
            'cac_status' => $cac !== null ? "Rp " . number_format($cac, 0, ',', '.') : 'Data belum mencukupi',
            'roas_status' => $roas ? "{$roas}x realisasi omzet pesanan" : 'Belum ada realisasi omzet pesanan',
            'tren_prospek_persen' => $trenProspekPersen,
            'rentang' => $rentang,
        ];
    }

    /** Menghitung data corong konversi penjualan per tahapan (DB-02). */
    public function getCorongPenjualan(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $base = Lead::whereIn('merek_id', $accessibleBrandIds)
            ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
            ->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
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
            $konversiTahap = $sebelumnya > 0 ? round(($jml / $sebelumnya) * 100, 1) : null;
            $penurunan = ($sebelumnya > 0 && $sebelumnya >= $jml) ? round((($sebelumnya - $jml) / $sebelumnya) * 100, 1) : null;
            $params = array_filter(['brand_id' => $filters['merek_id'] ?? null, 'product_id' => $filters['produk_id'] ?? null, 'stage' => $tahap['kunci']]);
            $corong[] = [
                'kunci' => $tahap['kunci'],
                'nama' => $tahap['nama'],
                'jumlah' => $jml,
                'persentase_konversi' => $konversi,
                'konversi_tahap' => $konversiTahap,
                'penurunan_persen' => $penurunan,
                'url_tautan' => route('manajer_pemasaran.tahapan_penjualan.index', $params),
            ];
            $sebelumnya = $jml;
        }

        return $corong;
    }

    /** Menghasilkan laporan kinerja staf operasional CS/Sales dan SLA respons pertama (DB-04, C11). */
    public function getLaporanKinerjaCS(User $user, array $filters = []): Collection
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $stafUsers = User::whereHas('brands', fn ($b) => $b->whereIn('merek.id', $accessibleBrandIds))
            ->where('role', 'staf_cs_sales')
            ->where('is_active', true);

        if (!empty($filters['user_id'])) { $stafUsers->where('id', $filters['user_id']); }

        return $stafUsers->get()->map(function (User $staf) use ($rentang, $filters, $accessibleBrandIds) {
            $leadQuery = Lead::where('ditugaskan_ke_id', $staf->id)
                ->whereIn('merek_id', $accessibleBrandIds)
                ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
                ->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
            $this->terapkanFilterProspek($leadQuery, $filters);

            $leadsHandled = (clone $leadQuery)->get();
            $totalDitangani = $leadsHandled->count();

            // Fallback perhitungan waktu respons dari interaksi CS pertama jika kolom waktu_respons_pertama belum terisi (DB-04)
            $leadIds = $leadsHandled->pluck('id')->all();
            $firstCsReplies = !empty($leadIds)
                ? \App\Models\ProspectInteraction::whereIn('prospek_id', $leadIds)
                    ->where(function ($iq) use ($staf) {
                        $iq->where('user_id', $staf->id)
                            ->orWhere(function ($sub) {
                                $sub->whereNotNull('user_id')
                                    ->whereRaw("LOWER(COALESCE(nama_kontak, '')) NOT LIKE '%bot%'");
                            });
                    })
                    ->orderBy('waktu_interaksi')
                    ->get()
                    ->groupBy('prospek_id')
                    ->map(fn ($grp) => $grp->first())
                : collect();

            $firstIncomingMsgs = !empty($leadIds)
                ? \App\Models\ProspectInteraction::whereIn('prospek_id', $leadIds)
                    ->whereRaw("LOWER(COALESCE(ringkasan, '')) LIKE 'pesan masuk%'")
                    ->orderBy('waktu_interaksi')
                    ->get()
                    ->groupBy('prospek_id')
                    ->map(fn ($grp) => $grp->first())
                : collect();

            $respondedCount = 0;
            $belumRespons = 0;
            $tepatSla = 0;
            $totalMenit = 0.0;

            foreach ($leadsHandled as $l) {
                $responseAt = $l->waktu_respons_pertama;
                if (!$responseAt && isset($firstCsReplies[$l->id])) {
                    $responseAt = $firstCsReplies[$l->id]->waktu_interaksi;
                }

                if (!$responseAt) {
                    $belumRespons++;
                    continue;
                }

                $respondedCount++;
                $waktuMulai = $l->waktu_ditugaskan
                    ?? (isset($firstIncomingMsgs[$l->id]) ? $firstIncomingMsgs[$l->id]->waktu_interaksi : null)
                    ?? $l->created_at;

                $diffMin = ($waktuMulai && $responseAt)
                    ? max(0.0, round($waktuMulai->diffInSeconds($responseAt, false) / 60, 1))
                    : 0.0;
                $totalMenit += $diffMin;

                if (in_array($l->status_sla, ['selesai', 'tercapai'], true) || ($l->status_sla !== 'terlambat' && $diffMin <= 30.0)) {
                    $tepatSla++;
                }
            }

            $rataRespons = $respondedCount > 0 ? round($totalMenit / $respondedCount, 1) : null;
            $kepatuhanSla = $respondedCount > 0 ? round(($tepatSla / $respondedCount) * 100, 1) : null;
            $menang = $leadsHandled->where('status', 'won')->count();
            $rasioKonversi = $totalDitangani > 0 ? round(($menang / $totalDitangani) * 100, 1) : null;

            return [
                'staf_id' => $staf->id,
                'nama' => $staf->name,
                'email' => $staf->email,
                'total_ditangani' => $totalDitangani,
                'belum_respons' => $belumRespons,
                'rata_respons_menit' => $rataRespons,
                'kepatuhan_sla_persen' => $kepatuhanSla,
                'prospek_menang' => $menang,
                'rasio_konversi_persen' => $rasioKonversi,
                'beban_kerja' => $leadsHandled->whereNotIn('status', ['won', 'lost'])->count(),
            ];
        });
    }

    /** Ekspor berkas CSV dengan sanitasi formula injection dan audit log. */
    public function eksporCsvLaporan(string $namaBerkas, array $kolomHeader, array $barisData, string $aktivitas): StreamedResponse
    {
        return \App\Support\CsvReportExporter::export($namaBerkas, $kolomHeader, $barisData, $aktivitas);
    }

    /** Menghitung rincian biaya penggunaan AI dan WhatsApp per produk & merek (DB-06). */
    public function getBiayaPenggunaanLayanan(User $user, array $filters = []): array
    {
        $rentang = $this->resolveRentangTanggal($filters);
        return app(AnalitikBiayaDanAtribusiService::class)->getBiayaPenggunaanLayanan($user, $filters, $this->getAccessibleBrandIds($user), $rentang);
    }

    /** Menghasilkan analisis model atribusi lanjutan: first-touch, last-touch, dan linear multi-touch (DB-08). */
    public function getLaporanAtribusiMultiTouch(User $user, array $filters = []): array
    {
        $rentang = $this->resolveRentangTanggal($filters);
        return app(AnalitikBiayaDanAtribusiService::class)->getLaporanAtribusiMultiTouch($user, $filters, $this->getAccessibleBrandIds($user), $rentang, fn ($q, $f) => $this->terapkanFilterProspek($q, $f));
    }

    /** Menyaring query prospek berdasarkan filter input. */
    protected function terapkanFilterProspek(Builder $query, array $filters): void
    {
        if (!empty($filters['merek_id'])) { $query->where('merek_id', $filters['merek_id']); }
        if (!empty($filters['produk_id'])) { $query->where('produk_id', $filters['produk_id']); }
        if (!empty($filters['kampanye_id'])) { $query->where('kampanye_id', $filters['kampanye_id']); }
        if (!empty($filters['sumber_prospek_id'])) { $query->where('sumber_prospek_id', $filters['sumber_prospek_id']); }
    }

    /** Menentukan rentang tanggal mulai dan akhir yang valid dengan konversi timezone WIB ke UTC (R12). */
    protected function resolveRentangTanggal(array $filters): array
    {
        $tz = \App\Support\TimezoneHelper::class;
        $mulai = !empty($filters['tanggal_mulai']) ? $tz::localDayRangeToUtc((string) $filters['tanggal_mulai'])[0] : now()->subDays(30)->setTimezone('UTC');
        $selesai = !empty($filters['tanggal_akhir']) ? $tz::localDayRangeToUtc((string) $filters['tanggal_akhir'])[1] : now()->setTimezone('UTC');
        return ['mulai' => $mulai, 'selesai' => $selesai];
    }

    /** Menghasilkan analisis laporan performa dan tingkat serah-terima chatbot AI (DB-03). */
    public function getLaporanKinerjaChatbot(User $user, array $filters = []): array
    {
        $rentang = $this->resolveRentangTanggal($filters);
        return app(AnalitikBiayaDanAtribusiService::class)->getLaporanKinerjaChatbot($user, $filters, $this->getAccessibleBrandIds($user), $rentang);
    }
}
