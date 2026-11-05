<?php

namespace App\Services;

use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\Product;

class KepatuhanKontenService
{
    public function __construct(
        protected ?AIService $aiService = null
    ) {
        $this->aiService = $aiService ?: app(AIService::class);
    }

    /** Menjalankan pemeriksaan kepatuhan konten pemasaran berdasarkan aturan MP-08, LP-08 & U09. */
    public function periksa(MarketingTemplate $template): array
    {
        // 1. U09: Filter cakupan aturan klaim (produk spesifik, tipe produk, atau aturan umum brand)
        $product = $template->product ?? ($template->produk_id ? Product::find($template->produk_id) : null);
        $tipeProdukId = $product?->tipe_produk_id;

        $aturanAset = BrandAsset::where('merek_id', $template->merek_id)
            ->where('tipe_aset', 'aturan_klaim')
            ->where('apakah_aktif', true)
            ->where(function ($query) use ($template, $tipeProdukId) {
                // Aturan umum brand (berlaku ke seluruh produk brand jika tidak dibatasi)
                $query->where(function ($q) {
                    $q->whereNull('produk_id')->whereNull('tipe_produk_id');
                });

                // Aturan spesifik produk yang sama persis
                if ($template->produk_id) {
                    $query->orWhere('produk_id', $template->produk_id);
                }

                // Aturan tipe produk yang sama
                if ($tipeProdukId) {
                    $query->orWhere(function ($q) use ($tipeProdukId) {
                        $q->whereNull('produk_id')->where('tipe_produk_id', $tipeProdukId);
                    });
                }
            })
            ->get();

        // 2. Gabungkan seluruh teks konten dari judul, tajuk, isi, dan susunan blok
        $seluruhTeks = $this->ekstraksiSeluruhTeksKonten($template);
        $teksLower = mb_strtolower($seluruhTeks, 'UTF-8');

        $frasaTerlarangDitemukan = [];
        $penafianHilang = [];
        $izinValid = true;

        foreach ($aturanAset as $aset) {
            $muatan = $aset->muatan_aturan ?? [];

            // Periksa frasa terlarang
            foreach ($muatan['klaim_terlarang'] ?? [] as $frasa) {
                if (trim($frasa) === '') continue;
                if (str_contains($teksLower, mb_strtolower(trim($frasa), 'UTF-8'))) {
                    $frasaTerlarangDitemukan[] = [
                        'frasa' => trim($frasa),
                        'sumber_aturan' => $aset->nama_aset,
                    ];
                }
            }

            // Periksa penafian wajib
            foreach ($muatan['teks_wajib'] ?? [] as $penafian) {
                if (trim($penafian) === '') continue;
                if (! str_contains($teksLower, mb_strtolower(trim($penafian), 'UTF-8'))) {
                    $penafianHilang[] = [
                        'penafian' => trim($penafian),
                        'sumber_aturan' => $aset->nama_aset,
                    ];
                }
            }

            // Periksa nomor izin resmi jika diwajibkan
            if (!empty($muatan['nomor_izin'])) {
                if (! str_contains($teksLower, mb_strtolower(trim($muatan['nomor_izin']), 'UTF-8'))) {
                    $izinValid = false;
                }
            }
        }

        // 3. Pengecekan Kepatuhan Kebijakan Iklan & Regulasi via FastAPI Compliance Engine (MP-08, LP-08)
        $aiIssues = [];
        $skorRisikoAi = 0;
        $amanAi = true;
        $saranRevisiAi = null;

        $channelMap = [
            'landing_page' => 'LANDING_PAGE',
            'pesan_siaran' => 'WHATSAPP_BROADCAST',
            'email_pemasaran' => 'WHATSAPP_BROADCAST',
            'proposal' => 'PROPOSAL',
        ];
        $channel = $channelMap[$template->kategori] ?? 'WHATSAPP_BROADCAST';
        $productCategory = $product?->productType?->name ?? $product?->nama ?? '';

        try {
            $aiResult = $this->aiService->auditCompliance([
                'channel' => $channel,
                'content_text' => $seluruhTeks,
                'product_category' => $productCategory,
            ]);

            if ($aiResult['success'] ?? false) {
                $aiData = $aiResult['data'] ?? [];
                $skorRisikoAi = (int) ($aiData['risk_score'] ?? 0);
                $amanAi = (bool) ($aiData['is_safe_to_publish'] ?? true);
                $aiIssues = $aiData['issues_found'] ?? [];
                $saranRevisiAi = $aiData['suggested_revised_text'] ?? null;

                // Masukkan isu AI berbobot tinggi/sedang ke dalam daftar frasa terlarang
                foreach ($aiIssues as $issue) {
                    if (in_array($issue['severity'] ?? '', ['HIGH', 'MEDIUM'])) {
                        $frasaTerlarangDitemukan[] = [
                            'frasa' => $issue['violating_phrase'] ?? 'Klaim berisiko',
                            'sumber_aturan' => "AI Compliance: {$issue['rule_category']} ({$issue['severity']}) - {$issue['reason']}",
                            'suggested_fix' => $issue['suggested_fix'] ?? null,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Graceful fallback jika FastAPI tidak merespons
        }

        $apakahLolos = empty($frasaTerlarangDitemukan) && empty($penafianHilang) && $izinValid && $amanAi;

        $hasil = [
            'apakah_lolos' => $apakahLolos,
            'frasa_terlarang_ditemukan' => $frasaTerlarangDitemukan,
            'penafian_hilang' => $penafianHilang,
            'nomor_izin_tercantum' => $izinValid,
            'total_aturan_diperiksa' => $aturanAset->count(),
            'waktu_pemeriksaan' => now()->toIso8601String(),
            'skor_risiko_ai' => $skorRisikoAi,
            'aman_diterbitkan_ai' => $amanAi,
            'isu_ai' => $aiIssues,
            'saran_revisi_ai' => $saranRevisiAi,
        ];

        // Periksa validitas dispensasi: wajib terikat nomor versi dan hash konten aktif (U07)
        $dispensasiMasihBerlaku = false;
        if ($template->status_kepatuhan === 'exception_granted') {
            $lastException = $template->complianceReviews()
                ->where('tindakan', 'grant_exception')
                ->latest('id')
                ->first();

            if ($lastException && is_array($lastException->hasil_checklist)) {
                $revVersi = $lastException->hasil_checklist['nomor_versi'] ?? null;
                $revHash = $lastException->hasil_checklist['hash_konten'] ?? null;
                $revProduk = $lastException->hasil_checklist['produk_id'] ?? null;

                if ($revVersi === $template->versi && $revHash === $template->hitungHashKonten() && $revProduk === $template->produk_id) {
                    $dispensasiMasihBerlaku = true;
                }
            }
        }

        if (! $dispensasiMasihBerlaku) {
            $statusKepatuhan = $apakahLolos ? 'passed' : 'flagged';
            $catatanRingkas = $apakahLolos
                ? 'Lolos pemeriksaan kepatuhan konten.'
                : 'Ditemukan ' . count($frasaTerlarangDitemukan) . ' klaim terlarang dan ' . count($penafianHilang) . ' penafian wajib yang belum tercantum.';

            $template->update([
                'status_kepatuhan' => $statusKepatuhan,
                'catatan_kepatuhan' => $catatanRingkas,
            ]);
        }

        return $hasil;
    }

    /** Menjalankan audit kepatuhan teks secara instan (digunakan oleh form AJAX / editor draf) (MP-08, LP-08). */
    public function auditText(string $text, string $channel = 'WHATSAPP_BROADCAST', ?string $productCategory = null, ?int $brandId = null): array
    {
        $frasaTerlarang = [];
        $teksLower = mb_strtolower($text, 'UTF-8');

        // 1. Cek aturan lokal brand jika brandId tersedia
        if ($brandId) {
            $aturanAset = BrandAsset::where('merek_id', $brandId)
                ->where('tipe_aset', 'aturan_klaim')
                ->where('apakah_aktif', true)
                ->get();

            foreach ($aturanAset as $aset) {
                $muatan = $aset->muatan_aturan ?? [];
                foreach ($muatan['klaim_terlarang'] ?? [] as $frasa) {
                    if (trim($frasa) === '') continue;
                    if (str_contains($teksLower, mb_strtolower(trim($frasa), 'UTF-8'))) {
                        $frasaTerlarang[] = [
                            'frasa' => trim($frasa),
                            'sumber_aturan' => $aset->nama_aset,
                        ];
                    }
                }
            }
        }

        // 2. Cek AI Compliance Engine
        $aiResult = $this->aiService->auditCompliance([
            'channel' => $channel,
            'content_text' => $text,
            'product_category' => $productCategory,
        ]);

        $aiData = $aiResult['data'] ?? [];
        $aiIssues = $aiData['issues_found'] ?? [];
        $isSafe = ($aiData['is_safe_to_publish'] ?? true) && empty($frasaTerlarang);

        return [
            'is_safe' => $isSafe,
            'risk_score' => $aiData['risk_score'] ?? 0,
            'local_violations' => $frasaTerlarang,
            'ai_issues' => $aiIssues,
            'suggested_revised_text' => $aiData['suggested_revised_text'] ?? null,
        ];
    }

    /** Mengekstraksi seluruh teks yang dapat dibaca manusia dari template. */
    private function ekstraksiSeluruhTeksKonten(MarketingTemplate $template): string
    {
        $koleksi = [
            $template->judul,
            $template->tajuk_utama,
            $template->isi_konten,
            $template->ajakan_bertindak,
        ];

        if (is_array($template->susunan_blok)) {
            foreach ($template->susunan_blok as $blok) {
                if (!empty($blok['judul'])) $koleksi[] = $blok['judul'];
                if (!empty($blok['konten'])) $koleksi[] = $blok['konten'];
            }
        }

        if (is_array($template->item_faq)) {
            foreach ($template->item_faq as $faq) {
                if (!empty($faq['pertanyaan'])) $koleksi[] = $faq['pertanyaan'];
                if (!empty($faq['jawaban'])) $koleksi[] = $faq['jawaban'];
            }
        }

        return implode(' ', array_filter($koleksi));
    }
}
