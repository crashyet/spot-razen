<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    /** Pengunjung dapat mengakses landing page dengan konten hero dan produk (tanpa FAQ dan Kontak). */
    public function test_guest_can_visit_landing_page(): void
    {
        $user = User::factory()->create();
        $brand = Brand::create([
            'nama' => 'Brand Cerdas',
            'slug' => 'brand-cerdas',
            'apakah_aktif' => true,
        ]);
        $type = ProductType::create([
            'nama' => 'Layanan Digital',
            'slug' => 'layanan-digital',
            'apakah_aktif' => true,
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'pemilik_id' => $user->id,
            'nama' => 'Layanan Umroh & Haji',
            'slug' => 'layanan-umroh-haji',
            'deskripsi' => 'Penyelenggaraan ibadah terpadu.',
            'status' => 'active',
        ]);

        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('Temukan Solusi yang Tepat.');
        $response->assertSee('Untuk Setiap Kebutuhan Anda.');
        $response->assertSee('Temukan Produk &amp; Layanan', false);
        $response->assertSee('Jelajahi');
        $response->assertDontSee('Razen Ecosystem');
        $response->assertDontSee('logo-marquee');
        $response->assertSee('Produk &amp; Layanan', false);
        $response->assertSee('Layanan Umroh &amp; Haji', false);
        // Pastikan chip kategori dihapus dari seksi produk Homepage
        $response->assertDontSee('Sewa &amp; Rental Alat Berat', false);
        $response->assertDontSee('Rental &amp; Transportasi Kendaraan', false);
        $response->assertDontSee('Manajemen Fasilitas &amp; Gedung', false);
        $response->assertDontSee('Layanan Kebersihan Komersial', false);
        $response->assertDontSee('Pengadaan &amp; Dukungan Perangkat IT', false);
        $response->assertSee('Lihat Detail');
        $response->assertDontSee('Lihat Detail Solusi');
        $response->assertSee(route('landing.produk.show', $product->slug));

        // Pastikan Tentang Kami dan Klien-Mitra dipindahkan dari Homepage ke /tentang-kami
        $response->assertDontSee('Operasional Bisnis Lebih Terarah');
        $response->assertDontSee('Kolaborasi terpercaya bersama institusi pemerintah');
        $response->assertDontSee('Komitmen Mutu Layanan dan Perlindungan Aset Informasi');

        // Pastikan FAQ dan Kontak tidak lagi tampil di Beranda
        $response->assertDontSee('Pertanyaan yang Sering Diajukan');
        $response->assertDontSee('Apa itu Smart Service dan bagaimana cara kerjanya?');
        $response->assertDontSee('Komunikasi Lancar, Solusi Terintegrasi.');
    }

    /** Pengunjung dapat mengakses halaman khusus Tentang Kami. */
    public function test_guest_can_visit_about_page(): void
    {
        $response = $this->get(route('landing.tentang'));

        $response->assertStatus(200);
        $response->assertSee('Tentang RazenFlow');
        $response->assertSee('Operasional Bisnis Lebih Terarah');
        $response->assertSee('Klien &amp; Mitra', false);
        $response->assertSee('Kolaborasi terpercaya bersama institusi pemerintah');
        $response->assertSee('Komitmen Mutu Layanan dan Perlindungan Aset Informasi');
    }

    /** Pengunjung dapat mengakses halaman Hubungi Kami tersendiri dengan konten kontak lengkap. */
    public function test_guest_can_visit_contact_page(): void
    {
        $response = $this->get(route('landing.kontak'));

        $response->assertStatus(200);
        $response->assertSee('HUBUNGI KAMI');
        $response->assertSee('Komunikasi Lancar, Solusi Terintegrasi.');
        $response->assertSee('INFORMASI KONTAK');
        $response->assertSee('Layanan Dukungan & Kemitraan', false);
        $response->assertSee('Kantor Operasional');
        $response->assertSee('Surel Bantuan');
        $response->assertSee('Hubungi Kami');
        $response->assertSee(route('landing.kontak.store'));
    }

    /** Pengunjung dapat melihat halaman detail publik produk aktif. */
    public function test_guest_can_view_active_product_detail(): void
    {
        $user = User::factory()->create();
        $brand = Brand::create([
            'nama' => 'Brand Cerdas',
            'slug' => 'brand-cerdas',
            'apakah_aktif' => true,
        ]);
        $type = ProductType::create([
            'nama' => 'Layanan Digital',
            'slug' => 'layanan-digital',
            'apakah_aktif' => true,
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'pemilik_id' => $user->id,
            'nama' => 'Solusi Otomasi ERP',
            'slug' => 'solusi-otomasi-erp',
            'deskripsi' => 'Platform ERP terintegrasi.',
            'status' => 'active',
        ]);

        $response = $this->get(route('landing.produk.show', $product->slug));

        $response->assertStatus(200);
        $response->assertSee('Solusi Otomasi ERP');
        $response->assertSee('Platform ERP terintegrasi.');
        $response->assertSee('Kembali ke Katalog Layanan');
    }

    /** Produk berstatus selain active menghasilkan respon 404 pada rute detail. */
    public function test_draft_product_cannot_be_viewed_publicly(): void
    {
        $user = User::factory()->create();
        $brand = Brand::create([
            'nama' => 'Brand Cerdas',
            'slug' => 'brand-cerdas',
            'apakah_aktif' => true,
        ]);
        $type = ProductType::create([
            'nama' => 'Layanan Digital',
            'slug' => 'layanan-digital',
            'apakah_aktif' => true,
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'pemilik_id' => $user->id,
            'nama' => 'Produk Draf Rahasia',
            'slug' => 'produk-draf-rahasia',
            'deskripsi' => 'Belum siap tayang.',
            'status' => 'draft',
        ]);

        $response = $this->get(route('landing.produk.show', $product->slug));

        $response->assertStatus(404);
    }

    /** Navbar menampilkan 'Masuk' saat ID dan 'Login' saat EN. */
    public function test_navbar_shows_correct_auth_label_and_language_toggle(): void
    {
        // Default ID
        $responseId = $this->get(route('landing', ['lang' => 'id']));
        $responseId->assertStatus(200);
        $responseId->assertSee('Masuk');
        $responseId->assertSee(route('login'));
        $responseId->assertSee(route('locale.switch', 'en'));

        // English
        $responseEn = $this->get(route('landing', ['lang' => 'en']));
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Login');
        $responseEn->assertSee(route('login'));
        $responseEn->assertSee(route('locale.switch', 'id'));
    }

    /** Halaman landing mendukung bilingual ID dan EN serta kontrol tema. */
    public function test_landing_page_bilingual_and_theme_controls(): void
    {
        // 1. Tampilan Bahasa Indonesia default
        $responseId = $this->get(route('landing', ['lang' => 'id']));
        $responseId->assertStatus(200);
        $responseId->assertSee('Temukan Solusi yang Tepat.');
        $responseId->assertSee('Untuk Setiap Kebutuhan Anda.');
        $responseId->assertSee('Temukan Produk & Layanan');
        $responseId->assertSee('btn-theme-toggle');
        $responseId->assertSee('btn-chatbot-toggle');

        // 2. Tampilan Bahasa Inggris
        $responseEn = $this->get(route('landing', ['lang' => 'en']));
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Find the Right Solution.');
        $responseEn->assertSee('For Every Need.');
        $responseEn->assertSee('Explore Products & Services');
        $responseEn->assertSee('Explore a range of products and services');

        // 3. Endpoint penggantian bahasa menetapkan cookie
        $switchResponse = $this->get(route('locale.switch', 'en'));
        $switchResponse->assertRedirect();
        $switchResponse->assertCookie('locale', 'en');
    }
}
