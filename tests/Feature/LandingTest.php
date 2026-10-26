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

    /** Pengunjung dapat mengakses landing page dengan konten hero dan produk. */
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
        $response->assertSee('Razen Ecosystem');
        $response->assertSee('Produk & Layanan yang Dipasarkan', false);
        $response->assertSee('Layanan Umroh & Haji');
        $response->assertSee('Sewa & Rental Alat Berat');
        $response->assertSee('Rental & Transportasi Kendaraan');
        $response->assertSee('Manajemen Fasilitas & Gedung');
        $response->assertSee('Layanan Kebersihan Komersial');
        $response->assertSee('Pengadaan & Dukungan Perangkat IT');
        $response->assertSee('Pertanyaan yang Sering Diajukan');
        $response->assertSee('Apa itu Smart Service dan bagaimana cara kerjanya?');
        $response->assertSee('Punya pertanyaan lain?');
        $response->assertSee('Informasi Umum');
        $response->assertSee('Komunikasi Lancar, Solusi Terintegrasi.');
        $response->assertSee('Layanan Dukungan & Kemitraan', false);
        $response->assertSee('Kantor Operasional');
        $response->assertSee(route('landing.produk.show', $product->slug));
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
}
