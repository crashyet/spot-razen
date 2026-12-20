<?php

namespace App\Services;

use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Services\Compliance\AdPolicyScanner;
use Illuminate\Support\Facades\Cache;

class KepatuhanKontenService
{
    public function __construct(
        protected ?AIService $aiService = null,
        protected ?AdPolicyScanner $scanner = null
    ) {
        $this->aiService = $aiService ?: app(AIService::class);
        $this->scanner = $scanner ?: app(AdPolicyScanner::class);
    }

    /** Mendapatkan kunci cache unik untuk laporan audit kepatuhan template. */
    public function getCacheKey(MarketingTemplate $template): string
    {
        return "kepatuhan_audit_{$template->id}_v{$template->versi}_" . $template->hitungHashKonten();
    }

    /** Memeriksa apakah template telah memiliki hasil audit kepatuhan yang tersimpan dan valid. */
    public function apakahAuditValid(MarketingTemplate $template): bool
    {
        return Cache::has($this->getCacheKey($template));
    }

    /** Menjalankan pemeriksaan kepatuhan konten pemasaran berdasarkan aturan MP-08, LP-08 & U09. */
    public function periksa(MarketingTemplate $template, bool $paksaUlang = false): array
    {
        $cacheKey = $this->getCacheKey($template);

        if (! $paksaUlang && Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                $cached['tervalidasi_dari_cache'] = true;
                return $cached;
            }
        }

        $product = $template->product ?? ($template->produk_id ? Product::find($template->produk_id) : null);
        $tipeProdukId = $product?->tipe_produk_id;

        $aturanAset = BrandAsset::where('merek_id', $template->merek_id)
            ->where('tipe_aset', 'aturan_klaim')
            ->where('apakah_aktif', true)
            ->where(function ($query) use ($template, $tipeProdukId) {
                $query->where(function ($q) {
                    $q->whereNull('produk_id')->whereNull('tipe_produk_id');
                });
                if ($template->produk_id) {
                    $query->orWhere('produk_id', $template->produk_id);
                }
                if ($tipeProdukId) {
                    $query->orWhere(function ($q) use ($tipeProdukId) {
                        $q->whereNull('produk_id')->where('tipe_produk_id', $tipeProdukId);
                    });
                }
            })
            ->get();

        // Pemindaian bagian konten dan aturan kebijakan iklan (LP-08)
        $scanResult = $this->scanner->pindai($template, $aturanAset, $product);
        $frasaTerlarangDitemukan = $scanResult['frasa_terlarang'];
        $penafianHilang = $scanResult['penafian_hilang'];
        $izinValid = $scanResult['izin_valid'];
        $seluruhTeks = $scanResult['seluruh_teks'];
        $bagianKonten = $scanResult['bagian_konten'];

        // Pengecekan AI Compliance Engine (FastAPI)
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
        $channel = $channelMap[$template->kategori] ?? 'LANDING_PAGE';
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

                foreach ($aiIssues as $issue) {
                    if (in_array($issue['severity'] ?? '', ['HIGH', 'MEDIUM'])) {
                        $vPhrase = $issue['violating_phrase'] ?? 'Klaim berisiko';
                        $targetBagian = 'Konten Landing Page';
                        $targetBlokId = null;

                        foreach ($bagianKonten as $b) {
                            if (str_contains(mb_strtolower($b['teks'], 'UTF-8'), mb_strtolower($vPhrase, 'UTF-8'))) {
                                $targetBagian = $b['bagian'];
                                $targetBlokId = $b['blok_id'];
                                break;
                            }
                        }

                        $frasaTerlarangDitemukan[] = [
                            'bagian' => $targetBagian,
                            'blok_id' => $targetBlokId,
                            'frasa' => $vPhrase,
                            'kategori' => $issue['rule_category'] ?? 'Kebijakan Iklan AI',
                            'sumber_aturan' => "AI Compliance: {$issue['rule_category']} ({$issue['severity']}) - {$issue['reason']}",
                            'suggested_fix' => $issue['suggested_fix'] ?? null,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback graceful ke pemindaian lokal AdPolicyScanner
        }

        $apakahLolos = empty($frasaTerlarangDitemukan) && empty($penafianHilang) && $izinValid && $amanAi;

        // Pastikan skor risiko mencerminkan temuan lokal walaupun layanan AI tidak mengembalikan skor > 0 (LP-08)
        $skorRisikoLokal = min(100, (count($frasaTerlarangDitemukan) * 45) + (count($penafianHilang) * 20));
        $skorRisikoAkhir = max($skorRisikoAi, $skorRisikoLokal);

        // Validasi dispensasi (U07): wajib terikat versi aktif dan hash konten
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
                ? 'Lolos pemeriksaan kepatuhan kebijakan periklanan.'
                : 'Ditemukan ' . count($frasaTerlarangDitemukan) . ' klaim terlarang dan ' . count($penafianHilang) . ' penafian wajib.';

            $updateData = [
                'status_kepatuhan' => $statusKepatuhan,
                'catatan_kepatuhan' => $catatanRingkas,
            ];

            // LP-08: Halaman yang gagal kepatuhan tidak boleh tetap berstatus Dipublikasikan
            if (! $apakahLolos && $template->status === 'published') {
                $updateData['status'] = 'draft';
            }

            $template->update($updateData);
        }

        $hasil = [
            'apakah_lolos' => $apakahLolos,
            'status' => $apakahLolos ? 'PASSED' : 'FLAGGED',
            'frasa_terlarang_ditemukan' => $frasaTerlarangDitemukan,
            'penafian_hilang' => $penafianHilang,
            'nomor_izin_tercantum' => $izinValid,
            'total_aturan_diperiksa' => $aturanAset->count() + 6,
            'waktu_pemeriksaan' => now()->toIso8601String(),
            'skor_risiko_ai' => $skorRisikoAkhir,
            'aman_diterbitkan_ai' => $apakahLolos,
            'isu_ai' => $aiIssues,
            'saran_revisi_ai' => $saranRevisiAi,
            'bagian_konten' => $bagianKonten,
            'tervalidasi_dari_cache' => false,
        ];

        Cache::put($cacheKey, $hasil, now()->addDays(7));

        return $hasil;
    }

    /** Menjalankan audit kepatuhan teks secara instan (digunakan oleh form AJAX / editor draf) (MP-08, LP-08). */
    public function auditText(string $text, string $channel = 'WHATSAPP_BROADCAST', ?string $productCategory = null, ?int $brandId = null): array
    {
        $frasaTerlarang = [];
        $teksLower = mb_strtolower($text, 'UTF-8');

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
                            'suggested_fix' => 'Hindari frasa yang bertentangan dengan aset merek.',
                        ];
                    }
                }
            }
        }

        // Jalankan pemindai kebijakan iklan lokal (AdPolicyScanner) agar pelanggaran selalu terdeteksi walau AI offline
        $temuanKebijakan = $this->scanner->pindaiTeksMentah($text, $productCategory);
        foreach ($temuanKebijakan as $temuan) {
            $frasaTerlarang[] = $temuan;
        }

        $aiData = [];
        try {
            $aiResult = $this->aiService->auditCompliance([
                'channel' => $channel,
                'content_text' => $text,
                'product_category' => $productCategory,
            ]);
            if ($aiResult['success'] ?? false) {
                $aiData = $aiResult['data'] ?? [];
            }
        } catch (\Throwable $e) {
            // Fallback ke hasil pemindaian lokal
        }

        $aiIssues = $aiData['issues_found'] ?? [];
        $localRiskScore = min(100, count($frasaTerlarang) * 45);
        $riskScore = max((int) ($aiData['risk_score'] ?? 0), $localRiskScore);
        $isSafe = ($aiData['is_safe_to_publish'] ?? true) && empty($frasaTerlarang) && $riskScore < 40;

        return [
            'is_safe' => $isSafe,
            'risk_score' => $riskScore,
            'local_violations' => $frasaTerlarang,
            'ai_issues' => $aiIssues,
            'suggested_revised_text' => $aiData['suggested_revised_text'] ?? null,
        ];
    }
}
