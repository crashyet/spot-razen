<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisualBlockEditorLP02Test extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private Brand $brand;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::factory()->create(['nama' => 'Razen Brand', 'is_active' => true]);
        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $this->desainer->brands()->attach($this->brand->id);

        $type = ProductType::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Layanan Bisnis',
            'slug' => 'layanan-bisnis',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'RazenFlow ERP',
            'slug' => 'razenflow-erp',
            'status' => 'active',
            'harga' => 5000000,
        ]);

        ProductVariant::create([
            'produk_id' => $this->product->id,
            'nama' => 'Paket Starter Cloud',
            'sku' => 'SKU-STARTER',
            'harga' => 1500000,
            'status' => 'available',
            'syarat_khusus' => "Akses 5 Pengguna\nDukungan Jam Kerja",
        ]);
    }

    /** Desainer dapat membuat template dengan 8 tipe blok lengkap beserta konfigurasi khusus. */
    public function test_designer_can_create_template_with_all_eight_blocks(): void
    {
        $payload = [
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'kategori' => 'landing_page',
            'judul' => 'Landing Page Lengkap 8 Blok',
            'tajuk_utama' => 'Solusi Bisnis All-in-One Terbaik',
            'isi_konten' => 'Penawaran solusi digital terintegrasi.',
            'ajakan_bertindak' => 'Coba Sekarang',
            'susunan_blok' => [
                [
                    'tipe' => 'hero',
                    'judul' => 'Hero Banner Eksklusif',
                    'konten' => 'Deskripsi nilai pembeda layanan.',
                    'badge_teks' => 'Promo Terbatas',
                    'media_url' => 'https://example.com/hero.jpg',
                    'teks_tombol' => 'Konsultasi Sekarang',
                    'tautan_tombol' => '#pesan',
                    'gaya' => ['warna_latar' => 'navy', 'perataan' => 'tengah', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'manfaat',
                    'judul' => 'Manfaat Terbukti',
                    'konten' => 'Keunggulan utama yang dirasakan mitra.',
                    'item_data' => "Efisien | Menghemat biaya operasional 40%\nCepat | Implementasi dalam 3 hari kerja",
                    'gaya' => ['warna_latar' => 'putih', 'perataan' => 'kiri', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'galeri',
                    'judul' => 'Dokumentasi Portofolio',
                    'konten' => 'Potret implementasi di lapangan.',
                    'item_data' => "https://example.com/img1.jpg | Fasilitas Utama\nhttps://example.com/img2.jpg | Tim Lapangan",
                    'gaya' => ['warna_latar' => 'abu', 'perataan' => 'tengah', 'spasi' => 'longgar'],
                ],
                [
                    'tipe' => 'testimoni',
                    'judul' => 'Apa Kata Klien Kami',
                    'konten' => 'Ulasan nyata dari pengguna aktif.',
                    'item_data' => "Ahmad Fauzi | CEO Tech | Sangat handal dan responsif | 5\nDewi Lestari | Pimpinan Proyek | Sistem sangat stabil | 5",
                    'gaya' => ['warna_latar' => 'biru_muda', 'perataan' => 'tengah', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'harga',
                    'judul' => 'Pilihan Investasi',
                    'konten' => 'Paket fleksibel sesuai skala bisnis.',
                    'mode_harga' => 'otomatis',
                    'gaya' => ['warna_latar' => 'putih', 'perataan' => 'tengah', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'faq',
                    'judul' => 'Pertanyaan Umum',
                    'konten' => 'Segala hal yang sering ditanyakan calon pelanggan.',
                    'item_data' => "Apakah ada garansi? | Ya, garansi kepuasan 30 hari penuh.\nBagaimana pembayaran? | Tersedia transfer bank dan QRIS.",
                    'gaya' => ['warna_latar' => 'abu', 'perataan' => 'tengah', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'hitung_mundur',
                    'judul' => 'Penawaran Spesial Berakhir',
                    'konten' => 'Jangan lewatkan diskon kuota terbatas.',
                    'waktu_target' => now()->addDays(5)->format('Y-m-d H:i'),
                    'pesan_selesai' => 'Promo penawaran khusus telah ditutup.',
                    'teks_tombol' => 'Ambil Kuota Diskon',
                    'tautan_tombol' => '#pesan',
                    'gaya' => ['warna_latar' => 'navy', 'perataan' => 'tengah', 'spasi' => 'normal'],
                ],
                [
                    'tipe' => 'cta',
                    'judul' => 'Siap Mengembangkan Usaha Anda?',
                    'konten' => 'Daftar sekarang dan nikmati kemudahan operasional.',
                    'teks_tombol' => 'Hubungi Tim Penjualan',
                    'tautan_tombol' => 'https://wa.me/62812345678',
                    'teks_sekunder' => 'Tanpa biaya tersembunyi • Layanan 24/7',
                    'gaya' => ['warna_latar' => 'gelap', 'perataan' => 'tengah', 'spasi' => 'longgar'],
                ],
            ],
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.template_pemasaran.store'), $payload);

        $template = MarketingTemplate::where('judul', 'Landing Page Lengkap 8 Blok')->first();
        $this->assertNotNull($template);
        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));

        $this->assertCount(8, $template->susunan_blok);
        $this->assertEquals('hero', $template->susunan_blok[0]['tipe']);
        $this->assertEquals('cta', $template->susunan_blok[7]['tipe']);
        $this->assertEquals('navy', $template->susunan_blok[0]['gaya']['warna_latar']);

        // Pastikan snapshot Versi 1 merekam seluruh struktur blok
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Landing Page Lengkap 8 Blok',
        ]);
    }

    /** Memperbarui susunan dan urutan blok menaikkan versi baru dan memelihara histori. */
    public function test_updating_block_order_and_styles_creates_new_version(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'judul' => 'Template Urutan Awal',
            'versi' => 1,
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul' => 'Hero Awal'],
                ['tipe' => 'cta', 'judul' => 'CTA Awal'],
            ],
        ]);

        MarketingTemplateVersion::create([
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 1,
            'judul' => 'Template Urutan Awal',
            'isi_konten' => 'Isi',
            'susunan_blok' => $template->susunan_blok,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        // Simulasikan hasil drag-and-drop: CTA dipindah ke atas Hero, dan gaya diubah
        $updatePayload = [
            'judul' => 'Template Urutan Ditukar',
            'isi_konten' => 'Isi Revisi',
            'catatan_perubahan' => 'Menukar urutan blok CTA ke atas Hero dan mengubah warna latar.',
            'susunan_blok' => [
                ['tipe' => 'cta', 'judul' => 'CTA Sekarang di Posisi 1', 'gaya' => ['warna_latar' => 'navy']],
                ['tipe' => 'hero', 'judul' => 'Hero Sekarang di Posisi 2', 'gaya' => ['warna_latar' => 'abu']],
            ],
        ];

        $response = $this->actingAs($this->desainer)
            ->put(route('desainer_konten.template_pemasaran.update', $template), $updatePayload);

        $response->assertRedirect(route('desainer_konten.template_pemasaran.show', $template));

        $template->refresh();
        $this->assertEquals(2, $template->versi);
        $this->assertEquals('cta', $template->susunan_blok[0]['tipe']);
        $this->assertEquals('CTA Sekarang di Posisi 1', $template->susunan_blok[0]['judul']);
        $this->assertEquals('hero', $template->susunan_blok[1]['tipe']);

        // Pastikan snapshot Versi 2 tersimpan di basis data
        $this->assertDatabaseHas('versi_template_pemasaran', [
            'template_pemasaran_id' => $template->id,
            'nomor_versi' => 2,
            'judul' => 'Template Urutan Ditukar',
        ]);
    }
}

