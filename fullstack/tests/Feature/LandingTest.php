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
        $response->assertSee('Pemasaran Lebih Mudah,');
        $response->assertDontSee('Razen Ecosystem');
        $response->assertDontSee('Razen Ekosistem');
        $response->assertSee('logo-marquee');
        $response->assertSee('Operasional Bisnis Lebih Terarah');
        $response->assertSee('Produk & Layanan', false);
        $response->assertSee('Layanan Umroh & Haji');
        $response->assertSee('Sewa & Rental Alat Berat');
        $response->assertSee('Rental & Transportasi Kendaraan');
        $response->assertSee('Manajemen Fasilitas & Gedung');
        $response->assertSee('Layanan Kebersihan Komersial');
        $response->assertSee('Pengadaan & Dukungan Perangkat IT');
        $response->assertSee('Kolaborasi terpercaya bersama institusi pemerintah');
        $response->assertSee('Komitmen Mutu Layanan dan Perlindungan Aset Informasi');
        $response->assertSee(route('landing.produk.show', $product->slug));

        // Pastikan FAQ dan Kontak tidak lagi tampil di Beranda
        $response->assertDontSee('Pertanyaan yang Sering Diajukan');
        $response->assertDontSee('Apa itu Smart Service dan bagaimana cara kerjanya?');
        $response->assertDontSee('Komunikasi Lancar, Solusi Terintegrasi.');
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

    /** Navbar menampilkan 'Masuk' saat pengunjung adalah guest. */
    public function test_navbar_shows_masuk_for_guest(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('Masuk');
        $response->assertSee(route('login'));
    }

    /** Navbar tetap menampilkan 'Masuk' dan membuka /login untuk pengguna. */
    public function test_navbar_keeps_masuk_button_text(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('Masuk');
        $response->assertSee(route('login'));
    }

    /** Footer menampilkan logo RazenFlow, 4 tautan media sosial/email, dan copyright bersih. */
    public function test_footer_displays_razenflow_logo_and_social_links(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('images/branding/RazenFlow_logo_background_removed.png');
        $response->assertDontSee('PT. RAZEN SMART SERVICE');
        $response->assertDontSee('Platform Terpadu Pengelolaan Layanan & Operasional Bisnis');
        $response->assertSee('mailto:official@razen.co.id');
        $response->assertSee('https://tiktok.com/@razenflow');
        $response->assertSee('https://linkedin.com');
        $response->assertSee('https://instagram.com');
        $response->assertSee('PT. Razen Smart Service. Seluruh hak cipta dilindungi.');
    }
}
