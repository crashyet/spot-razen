<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\LandingPageSpeedService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LP10MobileFirstAndSpeedReportTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private User $manajer;
    private Brand $brand;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::factory()->create(['nama' => 'Razen Herbal Solusi', 'is_active' => true]);
        $productType = ProductType::create(['name' => 'Kesehatan Herbal', 'slug' => 'kesehatan-herbal', 'is_active' => true]);

        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->manajer->brands()->attach($this->brand->id);

        $this->desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);
        $this->desainer->brands()->attach($this->brand->id);

        $this->product = Product::create([
            'nama' => 'Madu Imunitas Alami',
            'slug' => 'madu-imunitas-alami',
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $productType->id,
            'pemilik_id' => $this->manajer->id,
            'status' => 'active',
        ]);
    }

    /** LP-10 Kriteria 1: Halaman terbit menghasilkan laporan kecepatan otomatis. */
    public function test_page_publish_automatically_measures_speed_and_generates_report(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'status' => 'approved',
            'status_kepatuhan' => 'passed',
            'judul' => 'Promo Landing Page Alami',
            'susunan_blok' => [
                [
                    'id' => 'hero_01',
                    'tipe' => 'hero',
                    'data' => [
                        'judul' => 'Solusi Madu Imunitas',
                        'konten' => 'Menjaga stamina setiap hari secara alami.',
                        'media_url' => '/images/branding/razenflow_simbol_transparan.png',
                    ],
                ],
            ],
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.template_pemasaran.publish', $template));

        $response->assertSessionHas('pesan_sukses');
        $this->assertEquals('published', $template->fresh()->status);

        // Memastikan record laporan kecepatan otomatis tercatat di basis data
        $this->assertDatabaseHas('laporan_kecepatan_landing_page', [
            'template_pemasaran_id' => $template->id,
            'versi' => $template->versi,
        ]);

        $laporan = $template->fresh()->latestSpeedReport;
        $this->assertNotNull($laporan);
        $this->assertNotEmpty($laporan->url_diuji);
        $this->assertNotEmpty($laporan->audit_rincian);
    }

    /** LP-10 Kriteria 2: Largest Contentful Paint (LCP) di bawah 2,5 detik pada jaringan seluler uji. */
    public function test_lcp_under_threshold_passes_srs_acceptance_criteria(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(LandingPageSpeedService::class);
        $report = $service->ukurKecepatan($template, [
            'waktu_lcp' => 1.85,
            'waktu_fcp' => 0.75,
            'waktu_ttfb' => 120.0,
            'total_ukuran_kb' => 150.0,
        ]);

        $this->assertLessThan(2.50, $report->waktu_lcp);
        $this->assertTrue($report->apakahLolosLcp());
        $this->assertEquals('lolos', $report->status);
        $this->assertEmpty($report->peringatan);
    }

    /** LP-10 Kriteria 2: Halaman di atas ambang LCP (>= 2.5s) diberi peringatan sesuai batas SRS. */
    public function test_lcp_exceeding_threshold_generates_warnings(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(LandingPageSpeedService::class);
        $report = $service->ukurKecepatan($template, [
            'waktu_lcp' => 2.85,
            'waktu_fcp' => 1.45,
            'waktu_ttfb' => 250.0,
            'total_ukuran_kb' => 650.0,
        ]);

        $this->assertGreaterThan(2.50, $report->waktu_lcp);
        $this->assertFalse($report->apakahLolosLcp());
        $this->assertEquals('peringatan', $report->status);
        $this->assertNotEmpty($report->peringatan);
        $this->assertStringContainsString('2,5', implode(' ', $report->peringatan));
    }

    /** LP-10 Kriteria 3: Status belum_terukur jika browser/URL tidak aktif tanpa rekayasa angka. */
    public function test_speed_measurement_marks_unmeasured_when_target_unavailable(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(LandingPageSpeedService::class);
        $report = $service->ukurKecepatanNyata($template, 'http://127.0.0.1:59999/unreachable');

        $this->assertEquals('belum_terukur', $report->status);
        $this->assertNull($report->waktu_lcp);
        $this->assertNull($report->skor_kecepatan);
        $this->assertFalse($report->apakahLolosLcp());
        $this->assertNotEmpty($report->peringatan);

        // Memastikan peringatan secara transparan menjelaskan kendala akses URL
        $teksPeringatan = implode(' ', $report->peringatan);
        $this->assertStringContainsString('Pengukuran performa browser nyata belum dapat diselesaikan', $teksPeringatan);
    }

    /** LP-10: Pemuatan malas (lazy loading) dan skrip non-blocking pada halaman publik. */
    public function test_mobile_first_rendering_and_lazy_loading_attributes(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'status' => 'published',
            'slug' => 'landing-mobile-first-test',
            'susunan_blok' => [
                [
                    'id' => 'hero_01',
                    'tipe' => 'hero',
                    'data' => [
                        'judul' => 'Hero Banner Utama',
                        'media_url' => '/images/branding/razenflow_simbol_transparan.png',
                    ],
                ],
                [
                    'id' => 'galeri_02',
                    'tipe' => 'galeri',
                    'data' => [
                        'judul' => 'Galeri Foto Produk',
                        'items' => [
                            ['url' => '/images/landing/produk/layanan-umroh-haji.jpg', 'keterangan' => 'Foto 1'],
                            ['url' => '/images/landing/produk/rental-transportasi-kendaraan.jpg', 'keterangan' => 'Foto 2'],
                        ],
                    ],
                ],
            ],
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->get(route('kampanye.publik', $template->slug));
        $response->assertOk();

        $content = $response->getContent();
        // Gambar hero utama (LCP candidate) memuat prioritas tinggi
        $this->assertStringContainsString('fetchpriority="high"', $content);
        $this->assertStringContainsString('loading="eager"', $content);

        // Gambar galeri di bawah lipatan memuat secara malas (lazy loading)
        $this->assertStringContainsString('loading="lazy"', $content);
        $this->assertStringContainsString('decoding="async"', $content);

        // Skrip pelacakan memuat secara non-blocking dengan atribut defer
        $this->assertStringContainsString('spot-tracker.js" defer', $content);
    }

    /** LP-10: Pengguna berwenang dapat mengakses laporan audit kecepatan via web & JSON. */
    public function test_on_demand_speed_audit_endpoint(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        // Akses halaman tampilan laporan kecepatan
        $responseView = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.kecepatan.show', $template));
        $responseView->assertOk();
        $responseView->assertSee('Audit Kecepatan Mobile');

        // Akses via endpoint AJAX JSON
        $responseJson = $this->actingAs($this->desainer)
            ->getJson(route('desainer_konten.template_pemasaran.kecepatan.show', $template));
        $responseJson->assertOk();
        $responseJson->assertJsonStructure([
            'status',
            'data' => [
                'skor_kecepatan',
                'waktu_lcp',
                'waktu_fcp',
                'waktu_ttfb',
                'total_ukuran_kb',
                'status',
            ],
        ]);

        // Picu uji ulang kecepatan manual
        $responseMeasure = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.kecepatan.measure', $template));
        $responseMeasure->assertRedirect();
        $responseMeasure->assertSessionHas('pesan_sukses');
    }
}
