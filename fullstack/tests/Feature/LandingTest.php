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
        $response->assertSee('Temukan Solusi Tepat');
        $response->assertSee('untuk Kebutuhan');
        $response->assertSee('Bisnis Anda.');
        $response->assertDontSee('Razen Ecosystem');
        $response->assertDontSee('Razen Ekosistem');
        $response->assertSee('skyshi-marquee-track');
        $response->assertSee('Operasional Bisnis');
        $response->assertSee('Produk &amp; Layanan', false);
        $response->assertSee('Layanan Umroh &amp; Haji', false);
        $response->assertSee('Kepercayaan Mitra');
        $response->assertSee(route('landing.produk.show', $product->slug));
    }

    /** Pengunjung yang mengakses route kontak lama dialihkan 301 ke section Hubungi Kami di Landing Page. */
    public function test_guest_can_visit_contact_page(): void
    {
        $response = $this->get(route('landing.kontak'));

        $response->assertStatus(301);
        $response->assertRedirect(route('landing') . '#hubungi-kami');

        $follow = $this->followRedirects($response);
        $follow->assertStatus(200);
        $follow->assertSee('hubungi-kami');
        $follow->assertSee(route('landing.kontak.store'));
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

    /** Language switcher dapat beralih ke Bahasa Inggris dan menampilkan konten EN. */
    public function test_language_switcher_toggles_to_english(): void
    {
        $response = $this->get('/lang/en');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('locale', 'en');

        $follow = $this->withSession(['locale' => 'en'])->get(route('landing'));
        $follow->assertStatus(200);
        $follow->assertSee('Sign In');
        $follow->assertSee('Explore Solutions');
        $follow->assertSee('images/flags/en.svg');
        $follow->assertSee('EN');
    }

    /** Language switcher dapat beralih kembali ke Bahasa Indonesia dan menampilkan konten ID. */
    public function test_language_switcher_toggles_to_indonesian(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/lang/id');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'id');
        $response->assertCookie('locale', 'id');

        $follow = $this->withSession(['locale' => 'id'])->get(route('landing'));
        $follow->assertStatus(200);
        $follow->assertSee('Masuk');
        $follow->assertSee('Jelajahi Solusi');
        $follow->assertSee('images/flags/id.svg');
        $follow->assertSee('ID');
    }
}
