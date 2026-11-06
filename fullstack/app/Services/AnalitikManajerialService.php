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

        // 4. Biaya anggaran kampanye
        $campQuery = Campaign::whereIn('merek_id', $accessibleBrandIds);
        if (!empty($filters['merek_id'])) { $campQuery->where('merek_id', $filters['merek_id']); }
        if (!empty($filters['produk_id'])) { $campQuery->where('produk_id', $filters['produk_id']); }
        $biayaKampanye = (float) (clone $campQuery)->sum('anggaran');

        $tingkatKonversi = $totalProspek > 0 ? round(($prospekMenang / $totalProspek) * 100, 1) : 0;
        $cpl = ($totalProspek > 0 && $biayaKampanye > 0) ? round($biayaKampanye / $totalProspek, 0) : null;
        $cac = ($prospekMenang > 0 && $biayaKampanye > 0) ? round($biayaKampanye / $prospekMenang, 0) : null;
        $roas = ($biayaKampanye > 0) ? round($pendapatanRiil / $biayaKampanye, 2) : ($pendapatanRiil > 0 ? null : 0);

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

    /** Menghasilkan laporan kinerja staf operasional CS/Sales dan SLA respons pertama (DB-04, C11). */
    public function getLaporanKinerjaCS(User $user, array $filters = []): Collection
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        $stafUsers = User::whereHas('brands', fn ($b) => $b->whereIn('merek.id', $accessibleBrandIds))
            ->where('role', 'staf_cs_sales');

        if (!empty($filters['user_id'])) {
            $stafUsers->where('id', $filters['user_id']);
        }

        return $stafUsers->get()->map(function (User $staf) use ($rentang, $filters, $accessibleBrandIds) {
            $leadQuery = Lead::where('ditugaskan_ke_id', $staf->id)
                ->whereIn('merek_id', $accessibleBrandIds)
                ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
                ->whereBetween('created_at', [$rentang['mulai'], $rentang['selesai']]);
            $this->terapkanFilterProspek($leadQuery, $filters);

            $totalDitangani = (clone $leadQuery)->count();
            $belumRespons = (clone $leadQuery)->whereNull('waktu_respons_pertama')->count();
            $sudahRespons = (clone $leadQuery)->whereNotNull('waktu_respons_pertama')->get();

            $totalMenit = 0;
            foreach ($sudahRespons as $l) {
                $waktuMulai = $l->waktu_ditugaskan ?? $l->dibuat_pada ?? $l->created_at;
                if ($waktuMulai && $l->waktu_respons_pertama) {
                    $totalMenit += max(0, $waktuMulai->diffInMinutes($l->waktu_respons_pertama));
                }
            }
            $rataRespons = $sudahRespons->count() > 0 ? round($totalMenit / $sudahRespons->count(), 1) : 0;
            $tepatSla = (clone $leadQuery)->whereIn('status_sla', ['selesai', 'tercapai'])->count();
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

    /**
     * Menghitung rincian biaya penggunaan AI (LLM tokens) dan WhatsApp per produk & merek (DB-06).
     */
    public function getBiayaPenggunaanLayanan(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        // 1. Hitung total pesan WhatsApp outbound terkirim
        $waMessagesQuery = \App\Models\ProspectInteraction::whereIn('merek_id', $accessibleBrandIds)
            ->where('tipe_interaksi', 'whatsapp')
            ->whereBetween('waktu_interaksi', [$rentang['mulai'], $rentang['selesai']]);
        if (!empty($filters['merek_id'])) {
            $waMessagesQuery->where('merek_id', $filters['merek_id']);
        }
        $totalWaMessages = $waMessagesQuery->count();

        // Broadcast recipients terkirim
        $broadcastQuery = \App\Models\BroadcastRecipient::whereHas('campaign', function ($cq) use ($accessibleBrandIds, $filters) {
            $cq->whereIn('merek_id', $accessibleBrandIds);
            if (!empty($filters['merek_id'])) {
                $cq->where('merek_id', $filters['merek_id']);
            }
        })->where('status', 'sent');
        $totalBroadcastSent = $broadcastQuery->count();

        $totalWaOutbound = $totalWaMessages + $totalBroadcastSent;
        $tarifWaPerPesan = 450; // Estimasi tarif percakapan pemasaran Meta Cloud API dalam IDR
        $totalBiayaWaIdr = $totalWaOutbound * $tarifWaPerPesan;

        // 2. Ambil data penggunaan AI dari microservice
        $aiService = app(\App\Services\AIService::class);
        $aiBudget = $aiService->getBudgetStatus();
        $aiData = $aiBudget['data'] ?? [];

        $totalAiSpentUsd = (float) ($aiData['total_spent_usd'] ?? 0.0);
        $totalAiSpentIdr = (float) ($aiData['total_spent_idr'] ?? ($totalAiSpentUsd * 16000));
        $totalAiTokens = (int) ($aiData['total_tokens'] ?? 0);
        $totalAiRequests = (int) ($aiData['total_requests'] ?? 0);

        return [
            'whatsapp' => [
                'total_pesan_terkirim' => $totalWaOutbound,
                'pesan_interaksi_cs_bot' => $totalWaMessages,
                'pesan_broadcast' => $totalBroadcastSent,
                'estimasi_biaya_idr' => $totalBiayaWaIdr,
                'estimasi_biaya_format' => 'Rp ' . number_format($totalBiayaWaIdr, 0, ',', '.'),
            ],
            'ai' => [
                'total_permintaan' => $totalAiRequests,
                'total_token' => $totalAiTokens,
                'total_biaya_usd' => $totalAiSpentUsd,
                'total_biaya_idr' => $totalAiSpentIdr,
                'biaya_idr_format' => 'Rp ' . number_format($totalAiSpentIdr, 0, ',', '.'),
                'rincian_per_layanan' => $aiData['by_service'] ?? [],
                'rincian_per_brand' => $aiData['by_brand'] ?? [],
            ],
            'total_biaya_operasional_idr' => $totalBiayaWaIdr + $totalAiSpentIdr,
            'total_biaya_operasional_format' => 'Rp ' . number_format($totalBiayaWaIdr + $totalAiSpentIdr, 0, ',', '.'),
        ];
    }

    /**
     * Menghasilkan analisis model atribusi lanjutan: first-touch, last-touch, dan linear multi-touch (DB-08).
     */
    public function getLaporanAtribusiMultiTouch(User $user, array $filters = []): array
    {
        $accessibleBrandIds = $this->getAccessibleBrandIds($user);
        $rentang = $this->resolveRentangTanggal($filters);

        // Ambil prospek yang berhasil konversi (status won atau memiliki transaksi)
        $wonLeadsQuery = Lead::whereIn('merek_id', $accessibleBrandIds)
            ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
            ->where('status', 'won')
            ->whereBetween('updated_at', [$rentang['mulai'], $rentang['selesai']])
            ->with(['interactions' => fn ($iq) => $iq->orderBy('created_at'), 'orders' => fn ($oq) => $oq->whereNotIn('status', ['dibatalkan'])]);
        $this->terapkanFilterProspek($wonLeadsQuery, $filters);
        $wonLeads = $wonLeadsQuery->get();

        // Jika data prospek won masih sedikit pada rentang waktu, sertakan juga prospek terkualifikasi aktif untuk analisis atribusi
        if ($wonLeads->count() === 0) {
            $fallbackQuery = Lead::whereIn('merek_id', $accessibleBrandIds)
                ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
                ->whereIn('status', ['won', 'proposal', 'negotiation', 'qualified'])
                ->with(['interactions' => fn ($iq) => $iq->orderBy('created_at'), 'orders']);
            $this->terapkanFilterProspek($fallbackQuery, $filters);
            $wonLeads = $fallbackQuery->latest('updated_at')->limit(50)->get();
        }

        $normalisasiKanal = function (?string $rawKanal, ?Lead $lead = null): string {
            $raw = strtolower(trim((string) $rawKanal));
            if (empty($raw) && $lead) {
                $raw = strtolower(trim(($lead->utm_source ?? '') . ' ' . ($lead->sumber_prospek_id ?? '')));
            }
            if (str_contains($raw, 'google') || str_contains($raw, 'gclid')) return 'Google Ads';
            if (str_contains($raw, 'facebook') || str_contains($raw, 'fb') || str_contains($raw, 'instagram') || str_contains($raw, 'meta')) return 'Meta Ads (FB/IG)';
            if (str_contains($raw, 'tiktok') || str_contains($raw, 'ttclid')) return 'TikTok Ads';
            if (str_contains($raw, 'wa') || str_contains($raw, 'whatsapp')) return 'WhatsApp Chat/Bot';
            if (str_contains($raw, 'email') || str_contains($raw, 'mail')) return 'Email Marketing';
            if (str_contains($raw, 'landing') || str_contains($raw, 'web') || str_contains($raw, 'organik')) return 'Website Organik';
            if (str_contains($raw, 'telepon') || str_contains($raw, 'call')) return 'Outbound Telepon CS';
            if (str_contains($raw, 'proposal')) return 'Proposal Penjualan';
            if (str_contains($raw, 'referral') || str_contains($raw, 'rekomendasi')) return 'Referral Mitra';
            return 'Pemasaran Langsung (Direct)';
        };

        $firstTouchStats = [];
        $lastTouchStats = [];
        $linearStats = [];
        $totalKonversi = $wonLeads->count();
        $totalNilaiOmzet = 0;

        foreach ($wonLeads as $lead) {
            $nilaiOmzet = (float) $lead->orders->sum('total_harga');
            if ($nilaiOmzet <= 0) {
                // Estimasi nilai dari proposal solusi jika pesanan belum terbentuk
                $nilaiOmzet = (float) \App\Models\SolutionProposal::where('prospek_id', $lead->id)->whereIn('status', ['accepted', 'approved', 'sent'])->value('total_harga') ?: 500000;
            }
            $totalNilaiOmzet += $nilaiOmzet;

            // 1. First Touch: Kanal masuk pertama
            $firstTouchRaw = $lead->utm_source ?: ($lead->first_touch_atribusi['utm_source'] ?? ($lead->halaman_mendarat ? 'Website Organik' : null));
            if (!$firstTouchRaw && $lead->interactions->isNotEmpty()) {
                $firstTouchRaw = $lead->interactions->first()->kanal ?: $lead->interactions->first()->tipe_interaksi;
            }
            $firstTouchKanal = $normalisasiKanal($firstTouchRaw, $lead);

            if (!isset($firstTouchStats[$firstTouchKanal])) {
                $firstTouchStats[$firstTouchKanal] = ['konversi' => 0, 'nilai' => 0];
            }
            $firstTouchStats[$firstTouchKanal]['konversi'] += 1;
            $firstTouchStats[$firstTouchKanal]['nilai'] += $nilaiOmzet;

            // 2. Last Touch: Titik sentuh interaksi/transaksi penutup
            $lastTouchRaw = null;
            if ($lead->orders->isNotEmpty()) {
                $lastTouchRaw = $lead->orders->last()->sumber;
            }
            if (!$lastTouchRaw && $lead->interactions->isNotEmpty()) {
                $lastTouchRaw = $lead->interactions->last()->kanal ?: $lead->interactions->last()->tipe_interaksi;
            }
            $lastTouchKanal = $normalisasiKanal($lastTouchRaw ?: $firstTouchRaw, $lead);

            if (!isset($lastTouchStats[$lastTouchKanal])) {
                $lastTouchStats[$lastTouchKanal] = ['konversi' => 0, 'nilai' => 0];
            }
            $lastTouchStats[$lastTouchKanal]['konversi'] += 1;
            $lastTouchStats[$lastTouchKanal]['nilai'] += $nilaiOmzet;

            // 3. Linear Multi-Touch: Rangkaian semua titik sentuh (first touch + semua interaksi + order)
            $journeyKanals = [];
            $journeyKanals[] = $firstTouchKanal;

            foreach ($lead->interactions as $interaksi) {
                $journeyKanals[] = $normalisasiKanal($interaksi->kanal ?: $interaksi->tipe_interaksi);
            }
            if ($lead->orders->isNotEmpty()) {
                $journeyKanals[] = $normalisasiKanal($lead->orders->last()->sumber);
            }

            $uniqueKanals = array_values(array_unique(array_filter($journeyKanals)));
            $touchCount = count($uniqueKanals) ?: 1;
            $bobotPerKanal = 1 / $touchCount;
            $nilaiPerKanal = $nilaiOmzet / $touchCount;

            foreach ($uniqueKanals as $kanal) {
                if (!isset($linearStats[$kanal])) {
                    $linearStats[$kanal] = ['konversi' => 0.0, 'nilai' => 0.0];
                }
                $linearStats[$kanal]['konversi'] += $bobotPerKanal;
                $linearStats[$kanal]['nilai'] += $nilaiPerKanal;
            }
        }

        // Kumpulkan daftar semua kanal unik
        $semuaKanal = array_unique(array_merge(
            array_keys($firstTouchStats),
            array_keys($lastTouchStats),
            array_keys($linearStats)
        ));
        sort($semuaKanal);

        $komparasi = [];
        foreach ($semuaKanal as $kanal) {
            $ftKonv = $firstTouchStats[$kanal]['konversi'] ?? 0;
            $ftNilai = $firstTouchStats[$kanal]['nilai'] ?? 0;
            $ltKonv = $lastTouchStats[$kanal]['konversi'] ?? 0;
            $ltNilai = $lastTouchStats[$kanal]['nilai'] ?? 0;
            $linKonv = round($linearStats[$kanal]['konversi'] ?? 0, 2);
            $linNilai = round($linearStats[$kanal]['nilai'] ?? 0, 0);

            $komparasi[] = [
                'kanal' => $kanal,
                'first_touch' => [
                    'konversi' => $ftKonv,
                    'persen_konversi' => $totalKonversi > 0 ? round(($ftKonv / $totalKonversi) * 100, 1) : 0,
                    'nilai' => $ftNilai,
                    'nilai_format' => 'Rp ' . number_format($ftNilai, 0, ',', '.'),
                ],
                'last_touch' => [
                    'konversi' => $ltKonv,
                    'persen_konversi' => $totalKonversi > 0 ? round(($ltKonv / $totalKonversi) * 100, 1) : 0,
                    'nilai' => $ltNilai,
                    'nilai_format' => 'Rp ' . number_format($ltNilai, 0, ',', '.'),
                ],
                'linear' => [
                    'konversi' => $linKonv,
                    'persen_konversi' => $totalKonversi > 0 ? round(($linKonv / $totalKonversi) * 100, 1) : 0,
                    'nilai' => $linNilai,
                    'nilai_format' => 'Rp ' . number_format($linNilai, 0, ',', '.'),
                ],
            ];
        }

        return [
            'total_konversi' => $totalKonversi,
            'total_omzet' => $totalNilaiOmzet,
            'total_omzet_format' => 'Rp ' . number_format($totalNilaiOmzet, 0, ',', '.'),
            'komparasi' => $komparasi,
            'semua_kanal' => $semuaKanal,
            'rentang' => $rentang,
        ];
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
}
