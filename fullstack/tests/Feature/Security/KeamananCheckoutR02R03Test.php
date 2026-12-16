<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananCheckoutR02R03Test extends TestCase
{
    use RefreshDatabase;

    /** Setup dua brand independen dan produk untuk pengujian isolasi. */
    protected function setUpTestEnvironment(): array
    {
        $brandA = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $brandB = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'apakah_aktif' => true]);

        $typeA = ProductType::create(['merek_id' => $brandA->id, 'nama' => 'Tipe Alfa', 'slug' => 'tipe-alfa']);
        $typeB = ProductType::create(['merek_id' => $brandB->id, 'nama' => 'Tipe Beta', 'slug' => 'tipe-beta']);

        $productA = Product::create([
            'merek_id' => $brandA->id,
            'tipe_produk_id' => $typeA->id,
            'nama' => 'Layanan Alfa Utama',
            'slug' => 'layanan-alfa-utama',
            'status' => 'active',
        ]);

        $productB = Product::create([
            'merek_id' => $brandB->id,
            'tipe_produk_id' => $typeB->id,
            'nama' => 'Layanan Beta Utama',
            'slug' => 'layanan-beta-utama',
            'status' => 'active',
        ]);

        $variantA1 = ProductVariant::create([
            'produk_id' => $productA->id,
            'nama' => 'Paket Alfa Standar',
            'harga' => 2500000,
            'kuota' => 10,
            'status' => 'available',
        ]);

        $variantA2 = ProductVariant::create([
            'produk_id' => $productA->id,
            'nama' => 'Paket Alfa Terbatas',
            'harga' => 3500000,
            'kuota' => 1,
            'status' => 'available',
        ]);

        $variantB1 = ProductVariant::create([
            'produk_id' => $productB->id,
            'nama' => 'Paket Beta Khusus',
            'harga' => 4500000,
            'kuota' => 5,
            'status' => 'available',
        ]);

        return compact('brandA', 'brandB', 'productA', 'productB', 'variantA1', 'variantA2', 'variantB1');
    }

    /** 1. Varian sah dari produk yang sama diterima (R02). */
    public function test_1_varian_sah_dari_produk_yang_sama_diterima(): void
    {
        $env = $this->setUpTestEnvironment();
        $res = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Pelanggan Sah',
            'telepon' => '081211112222',
            'email' => 'sah@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
        ]);

        $res->assertRedirect();
        $this->assertDatabaseHas('pesanan', [
            'produk_id' => $env['productA']->id,
            'varian_produk_id' => $env['variantA1']->id,
            'total_harga' => 2500000,
        ]);
    }

    /** 2. Varian produk lain ditolak meskipun dalam brand yang sama (R02). */
    public function test_2_varian_produk_lain_ditolak(): void
    {
        $env = $this->setUpTestEnvironment();
        $productA2 = Product::create([
            'merek_id' => $env['brandA']->id,
            'tipe_produk_id' => $env['productA']->tipe_produk_id,
            'nama' => 'Layanan Alfa Kedua',
            'slug' => 'layanan-alfa-kedua',
            'status' => 'active',
        ]);

        $res = $this->post(route('landing.produk.checkout', $productA2->slug), [
            'nama' => 'Pelanggan Cross',
            'telepon' => '081299998888',
            'email' => 'cross@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
        ]);

        $res->assertSessionHasErrors('varian_produk_id');
        $this->assertDatabaseMissing('pesanan', ['produk_id' => $productA2->id]);
    }

    /** 3. Varian brand lain ditolak secara mutlak (R02). */
    public function test_3_varian_brand_lain_ditolak(): void
    {
        $env = $this->setUpTestEnvironment();
        $res = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Penyerang Brand',
            'telepon' => '081200001111',
            'email' => 'attacker@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantB1']->id,
        ]);

        $res->assertSessionHasErrors('varian_produk_id');
        $this->assertDatabaseMissing('pesanan', ['varian_produk_id' => $env['variantB1']->id]);
    }

    /** 4. Produk tidak aktif (paused/archived) ditolak (R02). */
    public function test_4_produk_tidak_aktif_ditolak(): void
    {
        $env = $this->setUpTestEnvironment();
        $env['productA']->update(['status' => 'paused']);

        $res = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Coba Pesan Nonaktif',
            'telepon' => '081277778888',
            'email' => 'paused@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
        ]);

        $res->assertSessionHasErrors('produk');
        $this->assertDatabaseMissing('pesanan', ['produk_id' => $env['productA']->id]);
    }

    /** 5. Produk tanpa kuota atau kuota habis ditolak (R02). */
    public function test_5_produk_tanpa_kuota_ditolak(): void
    {
        $env = $this->setUpTestEnvironment();
        $env['variantA1']->update(['kuota' => 0]);

        $res = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Coba Kuota Nol',
            'telepon' => '081255556666',
            'email' => 'habis@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
        ]);

        $res->assertSessionHasErrors('varian_produk_id');
    }

    /** 6. Harga hasil manipulasi request tidak digunakan; harga diambil dari master data (R02). */
    public function test_6_harga_manipulasi_request_diabaikan(): void
    {
        $env = $this->setUpTestEnvironment();
        $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Manipulator Harga',
            'telepon' => '081244443333',
            'email' => 'harga@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
            'total_harga' => 1000,
            'harga' => 0,
        ]);

        $this->assertDatabaseHas('pesanan', [
            'varian_produk_id' => $env['variantA1']->id,
            'total_harga' => 2500000,
        ]);
    }

    /** 7. Pemrosesan kuota atomik dengan row locking saat kuota habis (R02). */
    public function test_7_pemrosesan_kuota_atomik_dan_habis(): void
    {
        $env = $this->setUpTestEnvironment();
        $var = $env['variantA2']; // kuota = 1

        $res1 = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Pembeli Pertama',
            'telepon' => '081211110001',
            'email' => 'p1@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $var->id,
        ]);
        $res1->assertRedirect();
        $this->assertEquals(0, $var->fresh()->kuota);

        $res2 = $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Pembeli Kedua',
            'telepon' => '081211110002',
            'email' => 'p2@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $var->id,
        ]);
        $res2->assertSessionHasErrors('varian_produk_id');
    }

    /** 8. Input nomor telepon sama tidak menimpa identitas lead yang ada (R03). */
    public function test_8_input_nomor_sama_tidak_menimpa_lead_lama(): void
    {
        $env = $this->setUpTestEnvironment();
        $leadLama = Lead::create([
            'merek_id' => $env['brandA']->id,
            'nama' => 'Nama Asli Pemilik',
            'telepon' => '081299990000',
            'telepon_ternormalisasi' => '6281299990000',
            'email' => 'asli@example.com',
            'status' => 'new',
        ]);

        $this->post(route('landing.produk.checkout', $env['productA']->slug), [
            'nama' => 'Hacker Coba Ubah',
            'telepon' => '081299990000',
            'email' => 'palsu@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantA1']->id,
        ]);

        $leadLama->refresh();
        $this->assertEquals('Nama Asli Pemilik', $leadLama->nama);
        $this->assertEquals('asli@example.com', $leadLama->email);

        $order = Order::latest('id')->first();
        $this->assertEquals('Hacker Coba Ubah', $order->metadata['pemesan_snapshot']['nama']);
    }

    /** 9. Lead Brand A tidak berubah akibat checkout pada Brand B (R03). */
    public function test_9_lead_brand_a_terisolasi_dari_checkout_brand_b(): void
    {
        $env = $this->setUpTestEnvironment();
        $leadA = Lead::create([
            'merek_id' => $env['brandA']->id,
            'nama' => 'Nasabah Alfa',
            'telepon' => '081233334444',
            'telepon_ternormalisasi' => '6281233334444',
            'email' => 'alfa@example.com',
            'status' => 'new',
        ]);

        $this->post(route('landing.produk.checkout', $env['productB']->slug), [
            'nama' => 'Pelanggan Beta',
            'telepon' => '081233334444',
            'email' => 'beta@example.com',
            'persetujuan_pdp' => '1',
            'varian_produk_id' => $env['variantB1']->id,
        ]);

        $leadA->refresh();
        $this->assertEquals($env['brandA']->id, $leadA->merek_id);
        $this->assertEquals('Nasabah Alfa', $leadA->nama);

        $this->assertDatabaseHas('prospek', [
            'merek_id' => $env['brandB']->id,
            'telepon_ternormalisasi' => '6281233334444',
            'nama' => 'Pelanggan Beta',
        ]);
    }
}

