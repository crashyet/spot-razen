<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectResearch;
use App\Models\ResearchAnswer;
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
 * Job Pemrosesan Riset Massal & Interaktif Prospek Berbantuan AI (RS-01, RS-07).
 */
class ProcessBatchProspectResearchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 2;

    public function __construct(
        public array $leadIds,
        public ?int $templateId = null,
        public ?int $userId = null,
        public ?string $additionalContext = null
    ) {}

    public function handle(AIService $aiService, ResearchScoringService $scoringService): void
    {
        Log::info('Memulai pemrosesan riset AI untuk ' . count($this->leadIds) . ' prospek...');

        $leads = Lead::whereIn('id', $this->leadIds)
            ->with(['brand', 'business', 'product', 'interactions'])
            ->get();

        $processedCount = 0;

        foreach ($leads as $lead) {
            $existing = ProspectResearch::where('prospek_id', $lead->id)
                ->whereIn('status', ['draft', 'submitted', 'approved'])
                ->first();
            if ($existing) {
                continue;
            }

            try {
                self::generateForLead(
                    lead: $lead,
                    templateId: $this->templateId,
                    userId: $this->userId ?: $lead->dibuat_oleh_id,
                    aiService: $aiService,
                    scoringService: $scoringService,
                    additionalContext: $this->additionalContext
                );
                $processedCount++;
            } catch (\Throwable $e) {
                Log::error("Gagal memproses riset AI lead #{$lead->id}: " . $e->getMessage());
            }
        }

        Log::info("Selesai memproses {$processedCount} dokumen riset berbantuan AI.");
    }

    /** Menghasilkan satu dokumen draf riset berbantuan AI (FastAPI + fallback analitis lokal) untuk satu prospek (RS-01). */
    public static function generateForLead(
        Lead $lead,
        ?int $templateId,
        ?int $userId,
        AIService $aiService,
        ResearchScoringService $scoringService,
        ?string $additionalContext = null
    ): ProspectResearch {
        $lead->loadMissing(['brand', 'business', 'product', 'interactions']);

        $template = $templateId ? ResearchTemplate::with('questions')->find($templateId) : null;
        if (! $template) {
            $template = ResearchTemplate::active()
                ->with('questions')
                ->where(function ($q) use ($lead) {
                    $q->where('merek_id', $lead->merek_id)
                        ->orWhere('tipe_cakupan', 'global');
                })
                ->first();
        }

        $activeProducts = Product::where('merek_id', $lead->merek_id)
            ->where('status', 'active')
            ->with('variants')
            ->get();

        $primaryProduct = $lead->product ?: $activeProducts->first();
        $businessName = $lead->business?->nama ?: $lead->nama;
        $industry = $lead->business?->kategori_industri ?: 'Umum / Bisnis';
        $city = $lead->kota ?: ($lead->business?->kota ?: 'Indonesia');
        $website = $lead->business?->situs_web ?: null;

        $interactionSummary = $lead->interactions()
            ->latest('waktu_interaksi')
            ->limit(5)
            ->pluck('ringkasan')
            ->filter()
            ->implode("\n- ");

        $scrapedParts = array_filter([
            "Nama Kontak: {$lead->nama}" . ($lead->jabatan ? " ({$lead->jabatan})" : ''),
            "Perusahaan/Entitas: {$businessName}",
            "Kategori Industri: {$industry}",
            "Lokasi / Kota: {$city}",
            $lead->business?->catatan ? "Catatan Perusahaan: {$lead->business->catatan}" : null,
            $lead->catatan ? "Catatan Prospek: {$lead->catatan}" : null,
            $interactionSummary ? "Ringkasan Interaksi Sebelumnya:\n- {$interactionSummary}" : null,
            $additionalContext ? "Konteks Tambahan Analis: {$additionalContext}" : null,
        ]);
        $scrapedText = implode("\n", $scrapedParts);

        // Panggil FastAPI Research Engine sesuai kontrak LeadResearchRequest (api/app/schemas/research.py)
        $aiData = [];
        $usedAiEngine = false;
        try {
            $budget = $aiService->getBudgetStatus();
            if (empty($budget['data']['is_budget_exceeded'])) {
                $aiData = $aiService->analyzeLeadResearch([
                    'lead_name' => $businessName,
                    'website_url' => $website,
                    'industry_category' => $industry,
                    'scraped_text' => $scrapedText,
                    'target_product' => [
                        'product_name' => $primaryProduct?->nama ?? 'Solusi Layanan Razen',
                        'icp_criteria' => $primaryProduct?->target_pasar ?: ($primaryProduct?->deskripsi ?: 'Perusahaan atau pelanggan yang membutuhkan layanan terpadu'),
                    ],
                ]);
                $usedAiEngine = ! empty($aiData['business_summary']);
            }
        } catch (\Throwable $e) {
            Log::warning("AI Research microservice tidak tersedia, beralih ke analisis berbantuan lokal: {$e->getMessage()}");
        }

        // Fallback analitis terstruktur berbasis profil nyata jika microservice AI sedang offline / API key belum aktif
        if (! $usedAiEngine) {
            $aiData = self::buildStructuredFallbackAnalysis($lead, $primaryProduct, $businessName, $industry, $city, $additionalContext);
        }

        return DB::transaction(function () use ($lead, $template, $userId, $aiData, $activeProducts, $primaryProduct, $scoringService, $usedAiEngine, $website) {
            $docNumber = 'RES-' . date('Ym') . '-' . strtoupper(Str::random(6));
            $businessName = $lead->business?->nama ?: $lead->nama;

            $research = ProspectResearch::create([
                'nomor_riset' => $docNumber,
                'merek_id' => $lead->merek_id,
                'prospek_id' => $lead->id,
                'template_riset_id' => $template?->id,
                'analis_user_id' => $userId,
                'judul' => 'Riset Kebutuhan AI: ' . $businessName,
                'status' => 'draft',
                'tanggal_riset' => now()->toDateString(),
                'versi' => 1,
                'apakah_dikunci' => false,
                'ringkasan_eksekutif' => $aiData['business_summary'] ?? "Ringkasan kebutuhan bisnis untuk {$businessName}.",
                'catatan' => $usedAiEngine
                    ? 'Draf dihasilkan otomatis oleh Razen AI Research Engine — silakan tinjau dan verifikasi sebelum pengajuan.'
                    : 'Draf awal dihasilkan oleh Asisten Riset Terstruktur dari data profil CRM — silakan lengkapi dan verifikasi sebelum pengajuan.',
            ]);

            // Isi jawaban kuesioner template dan skor per faktor berdasarkan ICP factors
            $icpFactors = $aiData['icp_factors'] ?? [];
            $factorScoreMap = self::mapIcpFactorsToPercent($icpFactors);
            $painPointsText = ! empty($aiData['visible_pain_points']) && is_array($aiData['visible_pain_points'])
                ? implode('; ', $aiData['visible_pain_points'])
                : 'Optimalisasi layanan dan efisiensi operasional';

            if ($template) {
                foreach ($template->questions()->active()->get() as $q) {
                    $factorKey = $q->scoring_factor_key;
                    $score = $factorScoreMap[$factorKey] ?? 75.0;
                    $answerText = match ($factorKey) {
                        'industry_fit', 'kesesuaian_industri', 'need_alignment' => "Entitas beroperasi di sektor " . ($lead->business?->kategori_industri ?: 'Umum') . " yang relevan dengan solusi {$primaryProduct?->nama}.",
                        'budget_capacity', 'kapasitas_anggaran', 'budget_fit' => "Profil {$businessName} menunjukkan potensi anggaran untuk paket standar hingga korporat.",
                        'urgency', 'urgensi_kebutuhan' => "Tantangan utama teridentifikasi: {$painPointsText}.",
                        'geographic_fit', 'kesesuaian_wilayah', 'business_scale' => "Berlokasi di wilayah " . ($lead->kota ?: ($lead->business?->kota ?: 'Indonesia')) . ", masuk cakupan layanan aktif.",
                        'decision_authority', 'decision_readiness', 'kesiapan_keputusan' => "Kontak utama {$lead->nama} memiliki relevansi untuk koordinasi evaluasi solusi dan persetujuan.",
                        default => "Analisis awal AI: {$painPointsText} (berdasarkan profil CRM {$businessName}).",
                    };

                    ResearchAnswer::create([
                        'riset_prospek_id' => $research->id,
                        'pertanyaan_template_riset_id' => $q->id,
                        'template_riset_id' => $template->id,
                        'teks_jawaban' => $answerText,
                        'nilai_skor' => $score,
                    ]);
                }
            }

            // Simpan Fakta Terverifikasi (RS-08)
            foreach ($aiData['verified_facts'] ?? [] as $fact) {
                $stmt = trim((string) ($fact['statement'] ?? ''));
                if ($stmt === '') {
                    continue;
                }

                $need = ResearchNeed::create([
                    'riset_prospek_id' => $research->id,
                    'tipe_pernyataan' => 'fact',
                    'pernyataan_kebutuhan' => $stmt,
                    'kategori' => 'operasional',
                    'tingkat_prioritas' => 'high',
                    'tingkat_keyakinan' => 'high',
                    'status_validasi' => 'verified',
                    'ringkasan_bukti' => $fact['evidence_quote'] ?? $stmt,
                    'diverifikasi_oleh_id' => $userId,
                    'diverifikasi_pada' => now(),
                ]);

                ResearchSource::create([
                    'riset_prospek_id' => $research->id,
                    'kebutuhan_riset_id' => $need->id,
                    'tipe_sumber' => ! empty($fact['source_url']) ? 'official_website' : 'other',
                    'judul' => $fact['source_name'] ?? 'Profil Bisnis & Sumber Riset',
                    'url_atau_referensi' => $fact['source_url'] ?: ($website ?: 'Data CRM Internal RazenFlow'),
                    'tanggal_diambil' => now()->toDateString(),
                    'skor_kredibilitas' => 'high',
                    'cuplikan_data_ekstraksi' => $fact['evidence_quote'] ?? $stmt,
                ]);
            }

            // Simpan Asumsi Kebutuhan (RS-03)
            foreach ($aiData['assumptions'] ?? [] as $assumption) {
                $stmt = trim((string) ($assumption['statement'] ?? ''));
                if ($stmt === '') {
                    continue;
                }
                $conf = strtolower((string) ($assumption['confidence_level'] ?? 'medium'));
                if (! in_array($conf, ['high', 'medium', 'low'], true)) {
                    $conf = 'medium';
                }

                ResearchNeed::create([
                    'riset_prospek_id' => $research->id,
                    'tipe_pernyataan' => 'assumption',
                    'pernyataan_kebutuhan' => $stmt,
                    'kategori' => 'strategis',
                    'tingkat_prioritas' => 'medium',
                    'tingkat_keyakinan' => $conf,
                    'status_validasi' => 'unverified',
                ]);
            }

            // Simpan Rekomendasi Produk (RS-04) — Zero-Price Hallucination: ambil harga langsung dari DB master produk
            $recommendedSku = $aiData['recommended_variant_sku'] ?? null;
            $matchedProduct = $recommendedSku
                ? ($activeProducts->firstWhere('slug', $recommendedSku) ?: $primaryProduct)
                : $primaryProduct;

            if ($matchedProduct) {
                ResearchProductRecommendation::create([
                    'riset_prospek_id' => $research->id,
                    'merek_id' => $lead->merek_id,
                    'produk_id' => $matchedProduct->id,
                    'alasan_kecocokan' => "Direkomendasikan oleh analisis AI berdasarkan kesesuaian profil {$businessName} dan tantangan: {$painPointsText}.",
                    'estimasi_nilai' => (float) ($matchedProduct->base_price ?? 0),
                    'skor_prioritas' => 1,
                    'apakah_aktif' => true,
                ]);
            }

            // Hitung & perbarui skor kecocokan resmi dari ResearchScoringService
            $scoringService->hitungDanPerbaruiSkor($research);

            AuditLog::record(
                action: 'ai_research_created',
                auditable: $research,
                description: "Dokumen riset {$research->nomor_riset} dibuat otomatis berbantuan AI untuk prospek {$lead->nama}.",
                newValues: ['used_ai_engine' => $usedAiEngine, 'fit_score' => $research->fresh()->fit_score]
            );

            return $research->fresh();
        });
    }

    /** Memetakan 4 faktor ICP FastAPI ke skala 0-100 untuk faktor scoring template. */
    private static function mapIcpFactorsToPercent(array $factors): array
    {
        $ind = isset($factors['industry_fit']) ? round(min(100, ($factors['industry_fit'] / 30) * 100), 1) : 78.0;
        $fin = isset($factors['financial_capacity']) ? round(min(100, ($factors['financial_capacity'] / 25) * 100), 1) : 74.0;
        $geo = isset($factors['geographic_match']) ? round(min(100, ($factors['geographic_match'] / 20) * 100), 1) : 80.0;
        $urg = isset($factors['urgency_signal']) ? round(min(100, ($factors['urgency_signal'] / 25) * 100), 1) : 72.0;

        return [
            'industry_fit' => $ind,
            'kesesuaian_industri' => $ind,
            'need_alignment' => $ind,
            'budget_capacity' => $fin,
            'kapasitas_anggaran' => $fin,
            'budget_fit' => $fin,
            'geographic_fit' => $geo,
            'kesesuaian_wilayah' => $geo,
            'business_scale' => $geo,
            'urgency' => $urg,
            'urgensi_kebutuhan' => $urg,
            'decision_readiness' => round(($fin + $urg) / 2, 1),
            'kesiapan_keputusan' => round(($fin + $urg) / 2, 1),
            'decision_authority' => round(($fin + $urg) / 2, 1),
        ];
    }

    /** Fallback analitis terstruktur bila microservice LLM sedang offline. */
    private static function buildStructuredFallbackAnalysis(
        Lead $lead,
        ?Product $product,
        string $businessName,
        string $industry,
        string $city,
        ?string $additionalContext
    ): array {
        $prodName = $product?->nama ?? 'layanan utama Razen';
        $facts = [
            [
                'statement' => "{$businessName} berdomisili di {$city} dan bergerak di sektor {$industry}.",
                'source_name' => 'Profil Prospek & Perusahaan CRM',
                'source_url' => $lead->business?->situs_web ?: null,
                'evidence_quote' => "Data CRM: Nama={$businessName}, Industri={$industry}, Kota={$city}.",
            ],
        ];
        if (! empty($lead->catatan)) {
            $facts[] = [
                'statement' => 'Kebutuhan awal tercatat pada profil prospek: ' . Str::limit($lead->catatan, 160),
                'source_name' => 'Catatan Prospek CRM',
                'source_url' => null,
                'evidence_quote' => Str::limit($lead->catatan, 200),
            ];
        }

        $assumptions = [
            [
                'statement' => "{$businessName} berpotensi membutuhkan paket {$prodName} untuk meningkatkan efektivitas operasional dan konversi.",
                'confidence_level' => 'MEDIUM',
            ],
            [
                'statement' => 'Diperlukan sesi presentasi singkat untuk memvalidasi ruang lingkup, lini masa, dan anggaran keputusan.',
                'confidence_level' => 'HIGH',
            ],
        ];

        $summary = "{$businessName} merupakan prospek pada sektor {$industry} di wilayah {$city} dengan potensi kecocokan kuat terhadap solusi {$prodName}."
            . ($additionalContext ? " Catatan konteks tambahan: {$additionalContext}." : '');

        return [
            'business_summary' => $summary,
            'visible_pain_points' => [
                "Kebutuhan solusi terstruktur untuk sektor {$industry}",
                'Optimalisasi waktu respons dan proses akuisisi/operasional',
            ],
            'verified_facts' => $facts,
            'assumptions' => $assumptions,
            'icp_factors' => [
                'industry_fit' => 24,
                'financial_capacity' => 19,
                'geographic_match' => 16,
                'urgency_signal' => 18,
            ],
            'recommended_variant_sku' => $product?->slug,
        ];
    }
}
