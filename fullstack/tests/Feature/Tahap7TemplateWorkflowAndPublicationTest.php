<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap7TemplateWorkflowAndPublicationTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected User $designer;
    protected User $manager;
    protected Product $product;
    protected MarketingTemplate $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::factory()->create();
        $this->designer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value]);
        $this->designer->brands()->attach($this->brand->id);

        $this->manager = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value]);
        $this->manager->brands()->attach($this->brand->id);

        $type = ProductType::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Software Cloud',
            'slug' => 'software-cloud',
        ]);
        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Razen ERP',
            'slug' => 'razen-erp',
            'status' => 'active',
            'harga' => 10000000,
        ]);

        $this->template = MarketingTemplate::create([
            'id_publik' => 'TMPL-' . uniqid(),
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'judul' => 'Landing ERP V1',
            'slug' => 'landing-erp-v1',
            'isi_konten' => 'Sistem ERP cerdas untuk efisiensi bisnis',
            'status' => 'draft',
            'versi' => 1,
            'ajakan_bertindak' => 'Coba Gratis Sekarang',
            'dibuat_oleh_id' => $this->designer->id,
        ]);
    }

    /** Uji U08: Desainer tidak boleh meng-approve template buatannya sendiri (self-approval dilarang). */
    public function test_designer_cannot_self_approve_template(): void
    {
        $this->template->update(['status' => 'submitted']);

        $response = $this->actingAs($this->designer)->post(
            route('desainer_konten.template_pemasaran.approve', $this->template)
        );

        $response->assertStatus(403);
        $this->template->refresh();
        $this->assertEquals('submitted', $this->template->status);
    }

    /** Uji U08: Manajer Pemasaran berwenang menyetujui template yang menunggu review. */
    public function test_manager_can_approve_template(): void
    {
        $this->template->update(['status' => 'submitted']);

        $response = $this->actingAs($this->manager)->post(
            route('desainer_konten.template_pemasaran.approve', $this->template)
        );

        $response->assertRedirect();
        $this->template->refresh();
        $this->assertEquals('approved', $this->template->status);
        $this->assertNotNull($this->template->ditinjau_pada);
    }

    /** Uji U09: Aturan klaim produk spesifik tidak boleh bocor ke produk lain. */
    public function test_claim_rules_are_strictly_scoped_by_product(): void
    {
        $otherProduct = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->product->tipe_produk_id,
            'nama' => 'Paket Umroh Eksklusif',
            'slug' => 'paket-umroh-eksklusif',
            'status' => 'active',
            'harga' => 35000000,
        ]);

        // Aturan klaim khusus produk Umroh (dilarang kata 'garansi uang kembali')
        BrandAsset::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $otherProduct->id,
            'nama_aset' => 'Aturan Klaim Umroh',
            'tipe_aset' => 'aturan_klaim',
            'muatan_aturan' => [
                'klaim_terlarang' => ['garansi uang kembali 100%'],
            ],
            'apakah_aktif' => true,
            'dibuat_oleh_id' => $this->designer->id,
        ]);

        $service = app(KepatuhanKontenService::class);

        // Template untuk produk ERP yang memuat kata 'garansi uang kembali 100%' TIDAK boleh kena aturan produk Umroh
        $templateErp = MarketingTemplate::create([
            'id_publik' => 'TMPL-' . uniqid(),
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'judul' => 'Promo ERP',
            'slug' => 'promo-erp',
            'isi_konten' => 'Sistem ERP kami dengan garansi uang kembali 100%',
            'status' => 'draft',
            'versi' => 1,
            'dibuat_oleh_id' => $this->designer->id,
        ]);
        $resultErp = $service->periksa($templateErp);
        $this->assertTrue($resultErp['apakah_lolos']);

        // Tetapi template untuk produk Umroh yang memuat kata tersebut HARUS kena aturan
        $templateUmroh = MarketingTemplate::create([
            'id_publik' => 'TMPL-' . uniqid(),
            'merek_id' => $this->brand->id,
            'produk_id' => $otherProduct->id,
            'kategori' => 'landing_page',
            'judul' => 'Promo Umroh',
            'slug' => 'promo-umroh',
            'isi_konten' => 'Paket Umroh dengan garansi uang kembali 100%',
            'status' => 'draft',
            'versi' => 1,
            'dibuat_oleh_id' => $this->designer->id,
        ]);
        $resultUmroh = $service->periksa($templateUmroh);
        $this->assertFalse($resultUmroh['apakah_lolos']);
    }

    /** Uji U10: Restore versi template memulihkan seluruh snapshot dan mereset status ke draft tanpa mewarisi approval lama. */
    public function test_version_restore_recovers_full_snapshot_and_resets_to_draft(): void
    {
        // Buat versi snapshot 1
        $version1 = MarketingTemplateVersion::create([
            'template_pemasaran_id' => $this->template->id,
            'nomor_versi' => 1,
            'judul' => 'Versi Original',
            'isi_konten' => 'Konten Versi 1 Asli',
            'ajakan_bertindak' => 'Daftar Sekarang Segera',
            'catatan_perubahan' => 'Inisialisasi',
            'dibuat_oleh_id' => $this->designer->id,
        ]);

        // Template diubah ke konten baru dan disetujui
        $this->template->update([
            'isi_konten' => 'Konten Revisi V2',
            'ajakan_bertindak' => 'Hubungi Sales',
            'versi' => 2,
            'status' => 'approved',
            'ditinjau_pada' => now(),
        ]);

        // Lakukan restore ke versi 1 oleh desainer
        $response = $this->actingAs($this->designer)->post(
            route('desainer_konten.template_pemasaran.versi.restore', [$this->template, $version1])
        );

        $response->assertRedirect();
        $this->template->refresh();

        // Verifikasi snapshot lengkap pulih (konten & ajakan bertindak)
        $this->assertEquals('Konten Versi 1 Asli', $this->template->isi_konten);
        $this->assertEquals('Daftar Sekarang Segera', $this->template->ajakan_bertindak);
        $this->assertEquals(3, $this->template->versi);

        // Verifikasi status kembali ke draft dan approval lama TIDAK diwarisi
        $this->assertEquals('draft', $this->template->status);
        $this->assertNull($this->template->ditinjau_pada);
    }

    /** Uji R07: Template yang disetujui dapat dipublikasikan dan diakses pada halaman kampanye publik. */
    public function test_approved_template_publication_and_public_campaign_access(): void
    {
        $this->template->update([
            'status' => 'approved',
            'isi_konten' => 'Solusi Cloud ERP Terlengkap #1 di Indonesia',
            'ajakan_bertindak' => 'Mulai Uji Coba Gratis',
        ]);

        // Publikasikan oleh Manajer
        $pubResponse = $this->actingAs($this->manager)->post(
            route('desainer_konten.template_pemasaran.publish', $this->template)
        );
        $pubResponse->assertRedirect();
        $this->template->refresh();
        $this->assertEquals('published', $this->template->status);

        // Akses via route kampanye publik
        $campaignResponse = $this->get(route('kampanye.publik', $this->template->slug));
        $campaignResponse->assertStatus(200);
        $campaignResponse->assertSee('Solusi Cloud ERP Terlengkap #1 di Indonesia');
        $campaignResponse->assertSee('Mulai Uji Coba Gratis');

        // Unpublish menarik halaman kembali
        $unpubResponse = $this->actingAs($this->manager)->post(
            route('desainer_konten.template_pemasaran.unpublish', $this->template)
        );
        $unpubResponse->assertRedirect();
        $this->template->refresh();
        $this->assertEquals('archived', $this->template->status);

        // Halaman publik harus 404 sekarang
        $retryResponse = $this->get(route('kampanye.publik', $this->template->slug));
        $retryResponse->assertStatus(404);
    }

    /** Uji R07: Template draft DILARANG dipublikasikan langsung ke publik. */
    public function test_draft_template_cannot_be_published(): void
    {
        $this->template->update(['status' => 'draft']);

        $response = $this->actingAs($this->manager)->post(
            route('desainer_konten.template_pemasaran.publish', $this->template)
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors(['publikasi']);
        $this->template->refresh();
        $this->assertEquals('draft', $this->template->status);
    }
}
