<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class LandingPageBuilderLP01Test extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private User $manajer;
    private Brand $brandA;
    private Brand $brandB;
    private Product $productA;
    private ProductType $productType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::factory()->create(['nama' => 'Merek Prima', 'is_active' => true]);
        $this->brandB = Brand::factory()->create(['nama' => 'Merek Sekunder', 'is_active' => true]);

        $this->productType = ProductType::create([
            'nama' => 'Perjalanan & Ibadah',
            'slug' => 'perjalanan-ibadah',
            'apakah_aktif' => true,
        ]);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $this->desainer->brands()->attach($this->brandA->id);

        $this->manajer = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manajer->brands()->attach($this->brandA->id);

        $this->productA = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $this->productType->id,
            'nama' => 'Paket Umroh Barokah',
            'slug' => 'paket-umroh-barokah',
            'deskripsi' => 'Paket ibadah umroh 9 hari dengan fasilitas hotel bintang 5.',
            'target_pasar' => 'Keluarga muslim Indonesia',
            'wilayah_layanan' => 'Nasional',
            'syarat_ketentuan' => 'Paspor valid dan vaksinasi meningitis.',
            'faq' => [
                ['pertanyaan' => 'Kapan jadwal keberangkatan?', 'jawaban' => 'Setiap awal dan akhir bulan.'],
            ],
            'status' => 'active',
        ]);

        ProductVariant::create([
            'produk_id' => $this->productA->id,
            'nama' => 'Paket Reguler Quad',
            'harga' => 28500000,
            'status' => 'available',
            'syarat_khusus' => 'Sekamar berempat, makan 3 kali sehari.',
        ]);
    }

    /** Desainer dapat membuat draf landing page otomatis menggunakan AI / Fallback cerdas. */
    public function test_designer_can_generate_landing_draft(): void
    {
        $payload = [
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->productA->id,
            'preset_id' => 'perjalanan-ibadah',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.ai_draft'), $payload);

        $template = MarketingTemplate::where('produk_id', $this->productA->id)->latest()->first();
        $this->assertNotNull($template);

        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));
        $response->assertSessionHas('pesan_sukses');

        $this->assertEquals('draft', $template->status);
        $this->assertEquals(1, $template->versi);
        $this->assertEquals('landing_page', $template->kategori);
        $this->assertNotEmpty($template->susunan_blok);

        // Memastikan snapshot Versi 1 otomatis tersimpan
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
        ]);
    }

    /** Manajer Pemasaran juga berwenang membuat draf landing page otomatis (Aktor LP-01). */
    public function test_marketing_manager_can_generate_landing_draft(): void
    {
        $payload = [
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->productA->id,
            'preset_id' => 'layanan-umum',
        ];

        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.template_pemasaran.ai_draft'), $payload);

        $template = MarketingTemplate::where('dibuat_oleh_id', $this->manajer->id)->first();
        $this->assertNotNull($template);
        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));
    }

    /** Pengguna ditolak saat mencoba membuat draf untuk produk milik merek lain (Multi-Brand Isolation). */
    public function test_user_cannot_generate_draft_for_unassigned_brand_product(): void
    {
        $productB = Product::create([
            'merek_id' => $this->brandB->id,
            'tipe_produk_id' => $this->productType->id,
            'nama' => 'Produk Brand B Rahasia',
            'slug' => 'produk-brand-b-rahasia',
            'deskripsi' => 'Rahasia perusahaan.',
            'status' => 'active',
        ]);

        $payload = [
            'merek_id' => $this->brandB->id,
            'produk_id' => $productB->id,
            'preset_id' => 'layanan-umum',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.ai_draft'), $payload);

        $response->assertForbidden();
    }

    /** Saat layanan AI eksternal offline, sistem beralih otomatis ke fallback deterministik tanpa error. */
    public function test_deterministic_fallback_when_ai_offline(): void
    {
        $mockAi = Mockery::mock(AIService::class);
        $mockAi->shouldReceive('generateLandingPageDraft')
            ->once()
            ->andReturn(['success' => false, 'error' => 'Connection refused']);

        $this->app->instance(AIService::class, $mockAi);

        $payload = [
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->productA->id,
            'preset_id' => 'perjalanan-ibadah',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.ai_draft'), $payload);

        $template = MarketingTemplate::where('produk_id', $this->productA->id)->first();
        $this->assertNotNull($template);
        $this->assertStringContainsString('Paket Umroh Barokah', $template->judul);
        $this->assertNotEmpty($template->susunan_blok);

        // Memastikan blok harga mengikat otomatis ke ProductVariant
        $hargaBlock = collect($template->susunan_blok)->firstWhere('tipe', 'harga');
        $this->assertNotNull($hargaBlock);
        $this->assertEquals('otomatis', $hargaBlock['konfigurasi']['mode_harga']);
    }

    /** Memastikan durasi pembuatan draf tercatat dan berada di bawah SLA 2 menit (120 detik). */
    public function test_draft_generation_duration_is_within_sla(): void
    {
        $payload = [
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->productA->id,
            'preset_id' => 'perjalanan-ibadah',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.ai_draft'), $payload);

        $response->assertSessionHas('generator_duration');
        $duration = session('generator_duration');
        $this->assertIsNumeric($duration);
        $this->assertLessThan(120.0, (float) $duration, 'Waktu generasi draf wajib kurang dari 2 menit sesuai SRS LP-01.');
    }
}
