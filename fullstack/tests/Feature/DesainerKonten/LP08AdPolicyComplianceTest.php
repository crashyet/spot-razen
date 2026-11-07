<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LP08AdPolicyComplianceTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private User $manajer;
    private Brand $brand;
    private ProductType $productType;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->brand = Brand::factory()->create(['nama' => 'Razen Herbal Solusi', 'is_active' => true]);
        $this->productType = ProductType::create(['name' => 'Kesehatan Herbal', 'slug' => 'kesehatan-herbal', 'is_active' => true]);
        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->manajer->brands()->attach($this->brand->id);
        $this->desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);
        $this->desainer->brands()->attach($this->brand->id);

        $this->product = Product::create([
            'nama' => 'Madu Imunitas Alami',
            'slug' => 'madu-imunitas-alami',
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->productType->id,
            'pemilik_id' => $this->manajer->id,
            'status' => 'active',
        ]);
    }

    /** LP-08 Kriteria 1: Halaman draf menghasilkan laporan pemeriksaan kebijakan. */
    public function test_draft_page_generates_ad_policy_compliance_report(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'judul' => 'Draf Promo Landing Page',
            'tajuk_utama' => 'Solusi Sehat Bebas Risiko Total!',
            'susunan_blok' => [
                [
                    'id' => 'hero_1',
                    'tipe' => 'hero',
                    'data' => [
                        'judul' => 'Investasi Sehat Dijamin 100% Untung',
                        'deskripsi' => 'Ramuan terbukti tanpa risiko rugi.',
                    ],
                ],
            ],
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $laporan = $service->periksa($template);

        $this->assertIsArray($laporan);
        $this->assertArrayHasKey('apakah_lolos', $laporan);
        $this->assertArrayHasKey('frasa_terlarang_ditemukan', $laporan);
        $this->assertArrayHasKey('penafian_hilang', $laporan);
        $this->assertFalse($laporan['apakah_lolos']);

        // Memastikan temuan ditandai dengan bagian dan saran perbaikan (LP-08)
        $this->assertNotEmpty($laporan['frasa_terlarang_ditemukan']);
        $temuanPertama = $laporan['frasa_terlarang_ditemukan'][0];
        $this->assertArrayHasKey('bagian', $temuanPertama);
        $this->assertArrayHasKey('suggested_fix', $temuanPertama);
        $this->assertEquals('flagged', $template->fresh()->status_kepatuhan);
    }

    /** LP-08 Kriteria 2: Halaman dengan pelanggaran aturan klaim tidak dapat terbit tanpa pengecualian tercatat. */
    public function test_flagged_draft_page_cannot_be_published_without_recorded_exception(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'status' => 'approved',
            'status_kepatuhan' => 'flagged',
            'tajuk_utama' => 'Dijamin 100% Untung Pasti Kaya!',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        // Manajer mencoba menerbitkan landing page yang melanggar
        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.template_pemasaran.publish', $template));

        $response->assertSessionHasErrors('publikasi');
        $this->assertNotEquals('published', $template->fresh()->status);
    }

    /** LP-08: Halaman yang memiliki dispensasi resmi tercatat dapat dipublikasikan. */
    public function test_page_with_recorded_exception_can_be_published(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'status' => 'submitted',
            'status_kepatuhan' => 'flagged',
            'tajuk_utama' => 'Produk Khusus Berizin',
            'versi' => 1,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        // Pemilik produk mencatat pengecualian resmi
        $this->actingAs($this->manajer)->post(route('desainer_konten.kepatuhan_konten.review', $template), [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'dokumen_hukum_tervalidasi',
            'catatan_peninjauan' => 'Disetujui berdasarkan izin audit legal BPOM RI.',
        ]);

        $this->assertEquals('exception_granted', $template->fresh()->status_kepatuhan);
        $this->assertEquals('approved', $template->fresh()->status);

        // Terbitkan halaman dengan pengecualian sah
        $response = $this->actingAs($this->manajer)->post(route('desainer_konten.template_pemasaran.publish', $template));
        $response->assertSessionHas('pesan_sukses');
        $this->assertEquals('published', $template->fresh()->status);
    }

    /** LP-08: Perubahan konten membatalkan dispensasi historis dan memblokir publikasi. */
    public function test_modifying_draft_invalidates_exception_and_reblocks_publishing(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'status' => 'approved',
            'status_kepatuhan' => 'exception_granted',
            'tajuk_utama' => 'Konten Lama Berdispensasi',
            'versi' => 1,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $template->complianceReviews()->create([
            'peninjau_id' => $this->manajer->id,
            'tindakan' => 'grant_exception',
            'catatan_peninjauan' => 'Dispensasi awal',
            'apakah_pengecualian' => true,
            'kategori_alasan_pengecualian' => 'izin_khusus_direksi',
            'hasil_checklist' => [
                'nomor_versi' => 1,
                'hash_konten' => $template->hitungHashKonten(),
                'produk_id' => $this->product->id,
            ],
        ]);

        // Desainer mengubah isi konten menjadi klaim baru yang melanggar
        $template->update([
            'tajuk_utama' => 'Konten Baru Pasti Kaya Dijamin 100% Cuan!',
            'versi' => 2,
        ]);

        // Publikasi wajib terblokir kembali karena konten telah berubah
        $response = $this->actingAs($this->manajer)->post(route('desainer_konten.template_pemasaran.publish', $template));
        $response->assertSessionHasErrors('publikasi');
        $this->assertNotEquals('published', $template->fresh()->status);
        $this->assertEquals('flagged', $template->fresh()->status_kepatuhan);
    }

    /** LP-08: Pemeriksaan mendeteksi pelanggaran klaim di dalam visual blocks LP-02. */
    public function test_ad_policy_detects_prohibited_claims_across_visual_blocks(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'susunan_blok' => [
                [
                    'id' => 'hero_01',
                    'tipe' => 'hero',
                    'data' => ['judul' => 'Produk Paling Ampuh Sedunia', 'deskripsi' => 'Pengantar'],
                ],
                [
                    'id' => 'manfaat_02',
                    'tipe' => 'manfaat',
                    'data' => [
                        'judul' => 'Keunggulan',
                        'items' => [['judul' => 'Bebas Risiko Total', 'deskripsi' => 'Pasti kaya dalam 7 hari']],
                    ],
                ],
            ],
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $laporan = $service->periksa($template);

        $this->assertFalse($laporan['apakah_lolos']);
        $bagians = array_column($laporan['frasa_terlarang_ditemukan'], 'bagian');

        $this->assertTrue(collect($bagians)->contains(fn ($b) => str_contains($b, 'Blok Hero')));
        $this->assertTrue(collect($bagians)->contains(fn ($b) => str_contains($b, 'Blok Manfaat')));
    }

    /** LP-08: Layanan Umroh wajib menyertakan izin operasional PPIU Kemenag RI. */
    public function test_umroh_product_requires_ppiu_kemenag_permit_number(): void
    {
        $tipeUmroh = ProductType::create(['name' => 'Paket Umroh', 'slug' => 'paket-umroh', 'is_active' => true]);
        $produkUmroh = Product::create([
            'nama' => 'Paket Umroh Reguler 9 Hari',
            'slug' => 'paket-umroh-reguler-9-hari',
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $tipeUmroh->id,
            'pemilik_id' => $this->manajer->id,
            'status' => 'active',
        ]);

        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $produkUmroh->id,
            'kategori' => 'landing_page',
            'judul' => 'Promo Umroh Musim Liburan',
            'tajuk_utama' => 'Ibadah Nyaman dan Khusyuk ke Tanah Suci',
            'isi_konten' => 'Fasilitas hotel bintang 5 dan tiket pesawat pulang pergi.',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $laporan = $service->periksa($template);

        $this->assertFalse($laporan['apakah_lolos']);
        $this->assertNotEmpty($laporan['penafian_hilang']);

        $penafians = array_column($laporan['penafian_hilang'], 'penafian');
        $this->assertTrue(collect($penafians)->contains(fn ($p) => str_contains(strtolower($p), 'ppiu') || str_contains(strtolower($p), 'kemenag')));
    }
}
