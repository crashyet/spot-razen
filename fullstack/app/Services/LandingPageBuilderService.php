<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Models\Product;
use App\Models\User;
use App\Support\ProductTypePresetRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LandingPageBuilderService
{
    public function __construct(
        protected AIService $aiService,
        protected KepatuhanKontenService $kepatuhanService
    ) {}

    /**
     * Membangun draf landing page otomatis berbasis profil produk resmi (LP-01).
     *
     * @param Product $product
     * @param string $presetId
     * @param User $creator
     * @param Campaign|null $campaign
     * @return array<string, mixed>
     */
    public function generate(Product $product, string $presetId, User $creator, ?Campaign $campaign = null): array
    {
        $startTime = microtime(true);
        $product->loadMissing(['brand', 'productType', 'variants', 'knowledgeDocuments']);

        $preset = ProductTypePresetRegistry::findById($presetId);
        $payload = $this->buildContextPayload($product, $preset);

        $source = 'ai';
        $aiResult = null;

        try {
            $response = $this->aiService->generateLandingPageDraft($payload);
            if (!empty($response['success']) && !empty($response['data']) && is_array($response['data'])) {
                $candidate = $response['data'];
                if ($this->validateDraftStructure($candidate)) {
                    $aiResult = $candidate;
                    $source = $candidate['source'] ?? 'ai';
                }
            }
        } catch (\Throwable $e) {
            Log::warning("AI Landing Page generation failed, reverting to deterministic fallback: " . $e->getMessage());
        }

        // Jika AI tidak berhasil atau respons tidak valid, beralih ke Fallback Deterministik
        if (!$aiResult) {
            $source = 'fallback';
            $aiResult = $this->buildDeterministicDraft($product, $preset);
        }

        // Terapkan perlindungan anti-halusinasi pada susunan blok
        $blocks = $this->enforceDataGrounding($aiResult['susunan_blok'] ?? [], $product, $preset);

        $slug = Str::slug($aiResult['judul'] ?? $product->nama) . '-' . Str::random(6);

        /** @var MarketingTemplate $template */
        $template = DB::transaction(function () use ($product, $campaign, $aiResult, $blocks, $creator, $slug, $source) {
            $t = MarketingTemplate::create([
                'merek_id' => $product->merek_id,
                'produk_id' => $product->id,
                'kampanye_id' => $campaign?->id,
                'kategori' => 'landing_page',
                'judul' => $aiResult['judul'] ?? "Landing Page {$product->nama}",
                'slug' => $slug,
                'tajuk_utama' => $aiResult['tajuk_utama'] ?? "Solusi {$product->nama}",
                'isi_konten' => is_array($aiResult['manfaat'])
                    ? implode("\n", array_map(fn($m) => "- {$m}", $aiResult['manfaat']))
                    : (string) ($aiResult['manfaat'] ?? $product->deskripsi),
                'ajakan_bertindak' => $aiResult['ajakan_bertindak'] ?? 'Hubungi Kami',
                'susunan_blok' => $blocks,
                'item_faq' => $aiResult['item_faq'] ?? $product->faq,
                'versi' => 1,
                'status' => 'draft',
                'status_kepatuhan' => 'pending',
                'dibuat_oleh_id' => $creator->id,
            ]);

            MarketingTemplateVersion::create([
                'template_pemasaran_id' => $t->id,
                'nomor_versi' => 1,
                'judul' => $t->judul,
                'tajuk_utama' => $t->tajuk_utama,
                'ajakan_bertindak' => $t->ajakan_bertindak,
                'isi_konten' => $t->isi_konten,
                'susunan_blok' => $t->susunan_blok,
                'item_faq' => $t->item_faq,
                'catatan_perubahan' => "Pembuatan draf otomatis LP-01 (Sumber Generator: " . strtoupper($source) . ").",
                'dibuat_oleh_id' => $creator->id,
            ]);

            return $t;
        });

        // Audit kepatuhan konten otomatis (MP-08, LP-08)
        $this->kepatuhanService->periksa($template);

        $durationSeconds = (float) number_format(max(0.01, microtime(true) - $startTime), 2, '.', '');

        return [
            'template' => $template,
            'source' => $source,
            'duration_seconds' => $durationSeconds,
            'is_within_sla' => $durationSeconds < 120.0, // Target SRS: < 2 menit
            'notes' => $aiResult['compliance_notes'] ?? [
                'Harga terikat otomatis pada data master varian produk resmi.',
                'Draf siap diedit melalui Visual Block Editor LP-02.',
            ],
        ];
    }

    /** Membangun konteks data produk resmi untuk grounding generator. */
    public function buildContextPayload(Product $product, array $preset): array
    {
        $brand = $product->brand;
        $variants = [];
        foreach ($product->variants as $v) {
            $variants[] = [
                'name' => $v->nama,
                'price' => (float) $v->harga,
                'formatted_price' => 'Rp ' . number_format((float) $v->harga, 0, ',', '.'),
                'terms' => $v->syarat_khusus,
            ];
        }

        $knowledgeSnippets = [];
        foreach ($product->knowledgeDocuments as $doc) {
            if (!empty($doc->teks_konten)) {
                $knowledgeSnippets[] = Str::limit($doc->teks_konten, 400);
            }
        }

        return [
            'brand_name' => $brand?->nama ?? 'Razen Smart Service',
            'brand_id' => $brand?->id,
            'product_name' => $product->nama,
            'product_category' => $product->productType?->nama ?? 'Layanan Unggulan',
            'product_type_slug' => $product->productType?->slug,
            'preset_id' => $preset['id'],
            'description' => $product->deskripsi,
            'target_market' => $product->target_pasar,
            'service_area' => $product->wilayah_layanan,
            'terms_conditions' => $product->syarat_ketentuan,
            'existing_faqs' => is_array($product->faq) ? $product->faq : [],
            'official_variants' => $variants,
            'knowledge_snippets' => $knowledgeSnippets,
            'media_urls' => is_array($product->jalur_media) ? $product->jalur_media : [],
        ];
    }

    /** Validasi struktur payload draf AI. */
    public function validateDraftStructure(array $data): bool
    {
        return !empty($data['judul'])
            && !empty($data['tajuk_utama'])
            && isset($data['susunan_blok'])
            && is_array($data['susunan_blok']);
    }

    /** Membangun draf deterministik jika AI offline atau gagal (Fallback Cerdas). */
    public function buildDeterministicDraft(Product $product, array $preset): array
    {
        $brandName = $product->brand?->nama ?? 'Razen';
        $manfaat = [
            "Kualitas terjamin dengan standar profesional resmi {$brandName}.",
            "Didukung oleh tenaga ahli berdedikasi melayani area {$product->wilayah_layanan}.",
            "Transparansi spesifikasi dan biaya sesuai ketentuan resmi tanpa biaya tersembunyi.",
            "Solusi tepat guna yang disesuaikan untuk {$product->target_pasar}.",
        ];

        $faqs = is_array($product->faq) && !empty($product->faq) ? $product->faq : [
            ['pertanyaan' => "Bagaimana cara melakukan pemesanan {$product->nama}?", 'jawaban' => "Pilih varian yang sesuai pada halaman ini dan kirimkan konfirmasi kepada tim resmi kami."],
            ['pertanyaan' => "Apakah layanan ini memiliki jaminan resmi?", 'jawaban' => "Seluruh layanan diberikan sesuai perjanjian kerja dan syarat ketentuan resmi yang disepakati."],
        ];

        $blocks = [
            [
                'tipe' => 'hero',
                'judul' => "Solusi Andal {$product->nama}",
                'konten' => $product->deskripsi ?? "Layanan profesional dari {$brandName}.",
                'konfigurasi' => [
                    'badge_teks' => $preset['badge_default'] ?? 'Layanan Terverifikasi',
                    'tombol_teks' => 'Pesan Sekarang',
                    'tombol_url' => '#checkout',
                    'tombol_sekunder_teks' => 'Pelajari Detail',
                    'tombol_sekunder_url' => '#manfaat',
                    'gambar_url' => is_array($product->jalur_media) ? ($product->jalur_media[0] ?? '') : '',
                ],
                'gaya' => ['tema_warna' => $preset['tema_utama'] ?? 'brand', 'perataan_teks' => 'center', 'jarak_vertikal' => 'normal'],
            ],
            [
                'tipe' => 'manfaat',
                'judul' => 'Keunggulan & Manfaat Utama',
                'konten' => implode("\n", array_map(fn($m) => "- {$m}", $manfaat)),
                'konfigurasi' => [],
                'gaya' => ['tema_warna' => 'light', 'perataan_teks' => 'left', 'jarak_vertikal' => 'normal'],
            ],
            [
                'tipe' => 'harga',
                'judul' => 'Pilihan Paket & Investasi Resmi',
                'konten' => 'Harga resmi mengikat sesuai katalog varian produk aktif.',
                'konfigurasi' => ['mode_harga' => 'otomatis', 'tombol_checkout_teks' => 'Pilih Varian Ini'],
                'gaya' => ['tema_warna' => 'white', 'perataan_teks' => 'center', 'jarak_vertikal' => 'normal'],
            ],
            [
                'tipe' => 'faq',
                'judul' => 'Pertanyaan yang Sering Diajukan',
                'konten' => implode("\n", array_map(fn($f) => "T: " . ($f['pertanyaan'] ?? '') . " | J: " . ($f['jawaban'] ?? ''), $faqs)),
                'konfigurasi' => [],
                'gaya' => ['tema_warna' => 'light', 'perataan_teks' => 'left', 'jarak_vertikal' => 'normal'],
            ],
            [
                'tipe' => 'cta',
                'judul' => "Mulai Bekerja Sama Bersama {$brandName}",
                'konten' => 'Dapatkan solusi dan pendampingan terbaik untuk kebutuhan operasional Anda.',
                'konfigurasi' => ['tombol_teks' => 'Konsultasikan Sekarang', 'tombol_url' => '#checkout', 'subteks' => "Layanan Resmi Terpercaya {$brandName}"],
                'gaya' => ['tema_warna' => 'dark', 'perataan_teks' => 'center', 'jarak_vertikal' => 'spacious'],
            ],
        ];

        return [
            'judul' => "Landing Page Resmi {$product->nama}",
            'tajuk_utama' => "Solusi Andal {$product->nama} untuk Hasil Optimal",
            'manfaat' => $manfaat,
            'item_faq' => $faqs,
            'ajakan_bertindak' => 'Konsultasikan Kebutuhan Anda',
            'susunan_blok' => $blocks,
            'compliance_notes' => ['Draf disusun menggunakan mesin deterministik berbasis master data produk.'],
        ];
    }

    /** Menegakkan aturan anti-halusinasi data pada susunan blok. */
    public function enforceDataGrounding(array $blocks, Product $product, array $preset): array
    {
        $hasHarga = false;

        foreach ($blocks as &$block) {
            if (($block['tipe'] ?? '') === 'harga') {
                $hasHarga = true;
                // KUNCI: Mode harga WAJIB otomatis untuk mengikat langsung ke ProductVariant resmi
                $block['konfigurasi'] = array_merge($block['konfigurasi'] ?? [], [
                    'mode_harga' => 'otomatis',
                ]);
            }
        }
        unset($block);

        // Jika blok harga belum ada dan produk memiliki varian, tambahkan blok harga resmi
        if (!$hasHarga && $product->variants()->count() > 0) {
            $blocks[] = [
                'tipe' => 'harga',
                'judul' => 'Pilihan Paket & Investasi Resmi',
                'konten' => 'Harga resmi mengikat sesuai katalog varian produk aktif.',
                'konfigurasi' => ['mode_harga' => 'otomatis', 'tombol_checkout_teks' => 'Pilih Paket Ini'],
                'gaya' => ['tema_warna' => 'white', 'perataan_teks' => 'center', 'jarak_vertikal' => 'normal'],
            ];
        }

        return $blocks;
    }
}
