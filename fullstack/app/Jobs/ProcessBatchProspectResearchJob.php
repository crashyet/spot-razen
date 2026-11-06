<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectResearch;
use App\Models\ResearchNeed;
use App\Models\ResearchProductRecommendation;
use App\Models\ResearchSource;
use App\Models\ResearchTemplate;
use App\Services\AIService;
use App\Services\ResearchScoringService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Job Pemrosesan Riset Massal Prospek via Antrean dengan Kontrol Batas Biaya LLM Harian (RS-07).
 */
class ProcessBatchProspectResearchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 2;

    public function __construct(
        public array $leadIds,
        public ?int $templateId = null,
        public ?int $userId = null
    ) {}

    public function handle(AIService $aiService, ResearchScoringService $scoringService): void
    {
        Log::info("Memulai pemrosesan riset massal untuk " . count($this->leadIds) . " prospek...");

        // 1. Periksa batas biaya LLM harian ke microservice (RS-07, DB-06)
        $budgetStatus = $aiService->getBudgetStatus();
        if (!empty($budgetStatus['data']['is_budget_exceeded'])) {
            Log::warning("⚠️ Riset massal dibatalkan sementara: Batas anggaran LLM hari ini telah tercapai ($" . ($budgetStatus['data']['daily_budget_usd'] ?? 0) . " USD).");
            return;
        }

        $leads = Lead::whereIn('id', $this->leadIds)
            ->with(['brand', 'business'])
            ->get();

        $processedCount = 0;

        foreach ($leads as $lead) {
            // Periksa kembali status budget sebelum setiap panggilan LLM
            $budget = $aiService->getBudgetStatus();
            if (!empty($budget['data']['is_budget_exceeded'])) {
                Log::warning("⚠️ Menghentikan antrean riset massal pada lead ID {$lead->id}: Kuota biaya harian tercapai.");
                break;
            }

            // Hindari riset duplikat jika lead sudah memiliki riset aktif
            $existing = ProspectResearch::where('prospek_id', $lead->id)
                ->whereIn('status', ['draft', 'submitted', 'approved'])
                ->first();
            if ($existing) {
                continue;
            }

            $template = null;
            if ($this->templateId) {
                $template = ResearchTemplate::find($this->templateId);
            }
            if (!$template) {
                $template = ResearchTemplate::where('brand_id', $lead->merek_id)
                    ->orWhere('scope_type', 'global')
                    ->first();
            }

            // Ambil katalog produk aktif brand
            $activeProducts = Product::where('merek_id', $lead->merek_id)
                ->where('status', 'active')
                ->get();

            $catalogSummary = $activeProducts->map(function ($p) {
                return "- {$p->nama} (SKU: {$p->slug}): {$p->deskripsi}";
            })->implode("\n");

            // Siapkan payload riset AI
            $aiPayload = [
                'lead_id' => (string) $lead->id,
                'business_name' => $lead->business?->nama ?: $lead->nama,
                'industry' => $lead->business?->kategori_industri ?: 'Bisnis / Perorangan',
                'location' => $lead->kota ?: ($lead->business?->kota ?: 'Indonesia'),
                'website_url' => $lead->business?->situs_web ?: '',
                'active_products_catalog' => $catalogSummary,
                'brand_id' => (string) $lead->merek_id,
            ];

            try {
                $aiResult = $aiService->analyzeLeadResearch($aiPayload);
                $aiData = $aiResult['data'] ?? [];

                DB::transaction(function () use ($lead, $template, $aiData, $activeProducts, $scoringService) {
                    $docNumber = 'RES-' . date('Ym') . '-' . strtoupper(Str::random(6));

                    $research = ProspectResearch::create([
                        'nomor_riset' => $docNumber,
                        'merek_id' => $lead->merek_id,
                        'prospek_id' => $lead->id,
                        'templat_riset_id' => $template?->id,
                        'analis_id' => $this->userId ?: $lead->dibuat_oleh_id,
                        'judul' => 'Riset Kebutuhan AI: ' . ($lead->business?->nama ?: $lead->nama),
                        'status' => 'draft',
                        'tanggal_riset' => now()->toDateString(),
                        'ringkasan_eksekutif' => $aiData['executive_summary'] ?? 'Analisis kebutuhan prospek berbasis riset AI.',
                        'latar_belakang_bisnis' => $aiData['company_profile'] ?? '',
                        'skor_kecocokan' => $aiData['icp_score'] ?? 75,
                    ]);

                    // Simpan Fakta Terverifikasi (RS-08)
                    foreach ($aiData['verified_facts'] ?? [] as $fact) {
                        $need = ResearchNeed::create([
                            'dokumen_riset_id' => $research->id,
                            'tipe_pernyataan' => 'fact',
                            'pernyataan' => $fact['statement'] ?? '',
                            'kategori_kebutuhan' => $fact['category'] ?? 'operasional',
                            'tingkat_urgensi' => 'medium',
                            'tingkat_keyakinan' => 'high',
                        ]);

                        if (!empty($fact['source_url'])) {
                            ResearchSource::create([
                                'kebutuhan_riset_id' => $need->id,
                                'dokumen_riset_id' => $research->id,
                                'judul_sumber' => $fact['source_name'] ?? 'Sumber Publik Terverifikasi',
                                'url_sumber' => $fact['source_url'],
                                'kutipan_bukti' => $fact['evidence_quote'] ?? $fact['statement'],
                                'terverifikasi_pada' => now(),
                            ]);
                        }
                    }

                    // Simpan Asumsi Kebutuhan (RS-03)
                    foreach ($aiData['assumptions'] ?? [] as $assumption) {
                        ResearchNeed::create([
                            'dokumen_riset_id' => $research->id,
                            'tipe_pernyataan' => 'assumption',
                            'pernyataan' => $assumption['statement'] ?? '',
                            'kategori_kebutuhan' => $assumption['category'] ?? 'strategis',
                            'tingkat_urgensi' => $assumption['urgency'] ?? 'medium',
                            'tingkat_keyakinan' => $assumption['confidence'] ?? 'medium',
                        ]);
                    }

                    // Simpan Rekomendasi Produk (RS-04)
                    foreach ($aiData['product_recommendations'] ?? [] as $rec) {
                        $matchedProduct = $activeProducts->firstWhere('slug', $rec['variant_sku'] ?? '');
                        if ($matchedProduct) {
                            ResearchProductRecommendation::create([
                                'dokumen_riset_id' => $research->id,
                                'produk_id' => $matchedProduct->id,
                                'alasan_rekomendasi' => $rec['reason'] ?? 'Kecocokan profil bisnis dari analisis AI.',
                                'prioritas' => $rec['priority'] ?? 1,
                            ]);
                        }
                    }

                    // Hitung skor kecocokan ICP resmi
                    $scoringService->hitungDanPerbaruiSkor($research);

                    AuditLog::record(
                        action: 'ai_batch_research_created',
                        auditable: $research,
                        description: "Dokumen riset {$research->nomor_riset} otomatis dibuat via Antrean Riset Massal AI."
                    );
                });

                $processedCount++;
            } catch (\Throwable $e) {
                Log::error("Gagal memproses riset lead #{$lead->id}: " . $e->getMessage());
            }
        }

        Log::info("Selesai memproses {$processedCount} dokumen riset massal.");
    }
}

