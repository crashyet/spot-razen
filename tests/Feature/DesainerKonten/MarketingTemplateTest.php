<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketingTemplateTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::factory()->create(['nama' => 'Merek Alpha', 'is_active' => true]);
        $this->brandB = Brand::factory()->create(['nama' => 'Merek Beta', 'is_active' => true]);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);

        $this->desainer->brands()->attach($this->brandA->id);
    }

    /** Desainer dapat melihat daftar template milik merek yang dialokasikan. */
    public function test_designer_can_view_templates_for_assigned_brand(): void
    {
        MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'judul' => 'Landing Page Promo Alpha',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.index'));

        $response->assertOk();
        $response->assertSee('Landing Page Promo Alpha');
    }

    /** Desainer ditolak saat mengakses template merek lain (MP-07). */
    public function test_designer_cannot_access_unassigned_brand_template(): void
    {
        $templateBeta = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandB->id,
            'judul' => 'Rahasia Brand Beta',
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.show', $templateBeta));

        $response->assertForbidden();
    }

    /** Desainer dapat membuat template landing page dengan struktur blok (LP-01, LP-02). */
    public function test_designer_can_create_landing_page_template(): void
    {
        $payload = [
            'merek_id' => $this->brandA->id,
            'kategori' => 'landing_page',
            'judul' => 'Landing Page Solusi Bisnis',
            'tajuk_utama' => 'Tingkatkan Penjualan Anda Hingga 200%',
            'isi_konten' => 'Penjelasan lengkap layanan bisnis yang terpercaya.',
            'ajakan_bertindak' => 'Mulai Uji Coba Gratis',
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul' => 'Header Banner', 'deskripsi' => 'Pengenalan produk', 'tombol_teks' => 'Daftar'],
                ['tipe' => 'manfaat', 'judul' => 'Keunggulan Kami', 'deskripsi' => 'Cepat, aman, hemat'],
            ],
            'item_faq' => [
                ['pertanyaan' => 'Apakah ada garansi?', 'jawaban' => 'Ya, kami berikan garansi 30 hari.'],
            ],
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.store'), $payload);

        $template = MarketingTemplate::where('judul', 'Landing Page Solusi Bisnis')->first();
        $this->assertNotNull($template);

        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));
        $this->assertEquals(1, $template->versi);

        // Memastikan snapshot Versi 1 otomatis tersimpan (LP-02)
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Landing Page Solusi Bisnis',
        ]);
    }

    /** Memperbarui template menaikkan nomor versi dan mencatat riwayat snapshot (LP-02, Tahap C). */
    public function test_updating_template_increments_version_and_records_history(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'judul' => 'Landing Page v1',
            'versi' => 1,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        MarketingTemplateVersion::create([
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Landing Page v1',
            'isi_konten' => 'Isi awal',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $updatePayload = [
            'judul' => 'Landing Page Revisi Hebat',
            'tajuk_utama' => 'Tajuk Baru Diperbarui',
            'isi_konten' => 'Isi konten yang jauh lebih menarik.',
            'catatan_perubahan' => 'Mengubah tajuk dan salinan promosi.',
        ];

        $response = $this->actingAs($this->desainer)
            ->put(route('desainer_konten.template_pemasaran.update', $template), $updatePayload);

        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));

        $template->refresh();
        $this->assertEquals(2, $template->versi);
        $this->assertEquals('Landing Page Revisi Hebat', $template->judul);

        // Snapshot versi 2 harus tercatat tanpa menghapus versi 1
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 2,
            'judul' => 'Landing Page Revisi Hebat',
        ]);
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Landing Page v1',
        ]);
    }

    /** Memulihkan versi historis menghasilkan versi aktif baru tanpa menimpa histori (LP-02). */
    public function test_restoring_version_creates_new_active_version_preserving_history(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'judul' => 'Versi 2 Aktif',
            'versi' => 2,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $versi1 = MarketingTemplateVersion::create([
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Judul Versi 1 Asli',
            'tajuk_utama' => 'Tajuk Versi 1',
            'isi_konten' => 'Konten Versi 1',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        MarketingTemplateVersion::create([
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 2,
            'judul' => 'Judul Versi 2 Revisi',
            'tajuk_utama' => 'Tajuk Versi 2',
            'isi_konten' => 'Konten Versi 2',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.versi.restore', [$template, $versi1->id]));

        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));

        $template->refresh();
        // Versi aktif sekarang naik menjadi v3 dengan isi dari v1
        $this->assertEquals(3, $template->versi);
        $this->assertEquals('Judul Versi 1 Asli', $template->judul);

        // Seluruh 3 rekaman versi harus tetap utuh di basis data
        $this->assertDatabaseCount('versi_template_pemasaran', 3);
    }

    /** Desainer dapat membuka pratinjau interaktif template. */
    public function test_designer_can_preview_template(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.preview', $template));

        $response->assertOk();
        $response->assertSee('Desktop');
        $response->assertSee('Ponsel (Mobile)');
    }

    /** Desainer dapat mengajukan template untuk peninjauan (submitted). */
    public function test_designer_can_submit_template_for_review(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'status' => 'draft',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.submit', $template));

        $response->assertRedirect();
        $this->assertDatabaseHas('template_pemasaran', [
            'id' => $template->id,
            'status' => 'submitted',
        ]);
    }
}
