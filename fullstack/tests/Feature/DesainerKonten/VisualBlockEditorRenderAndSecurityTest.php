<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisualBlockEditorRenderAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private Brand $brandA;
    private Brand $brandB;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::factory()->create(['nama' => 'Merek Prima', 'is_active' => true]);
        $this->brandB = Brand::factory()->create(['nama' => 'Merek Asing', 'is_active' => true]);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $this->desainer->brands()->attach($this->brandA->id);

        $type = ProductType::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Software Solusi',
            'slug' => 'software-solusi',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'RazenFlow ERP',
            'slug' => 'razenflow-erp',
            'status' => 'active',
            'harga' => 2500000,
        ]);

        ProductVariant::create([
            'produk_id' => $this->product->id,
            'nama' => 'Paket Profesional Cloud',
            'sku' => 'SKU-PRO-CLOUD',
            'harga' => 2500000,
            'status' => 'available',
            'syarat_khusus' => "Akses Tanpa Batas\nDukungan 24 Jam",
        ]);
    }

    /** Pratinjau desktop dan mobile merender komponen visual asli secara identik. */
    public function test_preview_renders_real_visual_components(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->product->id,
            'judul' => 'Template Pratinjau Nyata',
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul' => 'Solusi Revolusioner Bisnis', 'badge_teks' => 'Unggulan 2026'],
                ['tipe' => 'manfaat', 'judul' => 'Manfaat Utama Kami', 'item_data' => "Hemat Biaya | Efisiensi 50%"],
                ['tipe' => 'faq', 'judul' => 'Pusat Tanya Jawab', 'item_data' => "Bagaimana cara pesan? | Hubungi kami segera."],
                ['tipe' => 'harga', 'judul' => 'Investasi Terbaik', 'mode_harga' => 'otomatis'],
            ],
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.preview', $template));

        $response->assertOk();
        $response->assertSee('Solusi Revolusioner Bisnis');
        $response->assertSee('Unggulan 2026');
        $response->assertSee('Manfaat Utama Kami');
        $response->assertSee('Hemat Biaya');
        $response->assertSee('Pusat Tanya Jawab');
        $response->assertSee('Bagaimana cara pesan?');
        // Pastikan harga mengambil dari varian produk aktif yang sah
        $response->assertSee('Paket Profesional Cloud');
        $response->assertSee('Rp 2.500.000');
    }

    /** Halaman publik kampanye merender seluruh blok yang dipublikasikan secara konsisten. */
    public function test_published_campaign_renders_blocks_consistently(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->product->id,
            'judul' => 'Kampanye Publik Terbit',
            'slug' => 'kampanye-publik-terbit',
            'status' => 'published',
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul' => 'Selamat Datang di RazenFlow', 'teks_tombol' => 'Daftar Sekarang'],
                ['tipe' => 'testimoni', 'judul' => 'Ulasan Klien Kami', 'item_data' => "Budi Santoso | Direktur | Sangat memuaskan | 5"],
                ['tipe' => 'cta', 'judul' => 'Tingkatkan Bisnis Anda Hari Ini', 'teks_tombol' => 'Mulai Sekarang'],
            ],
        ]);

        $response = $this->get(route('kampanye.publik', $template->slug));

        $response->assertOk();
        $response->assertSee('Selamat Datang di RazenFlow');
        $response->assertSee('Daftar Sekarang');
        $response->assertSee('Ulasan Klien Kami');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Tingkatkan Bisnis Anda Hari Ini');
    }

    /** Dukungan kompatibilitas mundur untuk format data blok lama (judul_blok dan isi_blok). */
    public function test_backwards_compatibility_with_legacy_block_keys(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'judul' => 'Template Data Warisan',
            'slug' => 'template-data-warisan',
            'status' => 'published',
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul_blok' => 'Judul Format Lama', 'isi_blok' => 'Deskripsi format lama.'],
            ],
        ]);

        $response = $this->get(route('kampanye.publik', $template->slug));
        $response->assertOk();
        $response->assertSee('Judul Format Lama');
        $response->assertSee('Deskripsi format lama.');
    }

    /** URL berbahaya disanitasi untuk mencegah injeksi XSS lewat tautan tombol. */
    public function test_xss_javascript_urls_are_sanitized(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'judul' => 'Uji Keamanan XSS',
            'slug' => 'uji-keamanan-xss',
            'status' => 'published',
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                [
                    'tipe' => 'hero',
                    'judul' => 'Hero Uji XSS',
                    'teks_tombol' => 'Klik Berbahaya',
                    'tautan_tombol' => 'javascript:alert("XSS")',
                ],
            ],
        ]);

        $response = $this->get(route('kampanye.publik', $template->slug));
        $response->assertOk();
        $response->assertDontSee('javascript:alert');
        $response->assertSee('href="#"', false);
    }
}

