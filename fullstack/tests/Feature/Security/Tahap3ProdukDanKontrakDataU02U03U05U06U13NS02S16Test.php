<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap3ProdukDanKontrakDataU02U03U05U06U13NS02S16Test extends TestCase
{
    use RefreshDatabase;

    /** Uji U02 & C01: Tipe produk search dan filter status menggunakan kolom nama, deskripsi, apakah_aktif. */
    public function test_u02_c01_tipe_produk_search_dan_filter_status(): void
    {
        $superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);

        ProductType::create([
            'nama' => 'Jasa Konsultasi Pajak',
            'slug' => 'jasa-konsultasi-pajak',
            'deskripsi' => 'Layanan bantuan administrasi perpajakan',
            'apakah_aktif' => true,
        ]);

        $responseSearch = $this->actingAs($superAdmin)->get(route('super_admin.tipe_produk.index', ['search' => 'Konsultasi']));
        $responseSearch->assertOk();
        $responseSearch->assertSee('Jasa Konsultasi Pajak');

        $responseStatus = $this->actingAs($superAdmin)->get(route('super_admin.tipe_produk.index', ['status' => 'active']));
        $responseStatus->assertOk();
    }

    /** Uji U03: Anggaran (budget) kampanye tersimpan pada store & update, filter kanal berhasil. */
    public function test_u03_kampanye_budget_tersimpan_dan_filter_kanal(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $manajer->brands()->attach($brand->id);

        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk A',
            'slug' => 'produk-a',
            'status' => 'active',
        ]);

        $payload = [
            'brand_id' => $brand->id,
            'product_id' => $product->id,
            'name' => 'Kampanye Akhir Tahun',
            'channel' => 'outbound',
            'target_metric' => 100,
            'budget' => 25000000,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'status' => 'draft',
        ];

        $responseStore = $this->actingAs($manajer)->post(route('manajer_pemasaran.kampanye.store'), $payload);
        $responseStore->assertRedirect();

        $campaign = Campaign::where('nama', 'Kampanye Akhir Tahun')->first();
        $this->assertNotNull($campaign);
        $this->assertEquals(25000000, (float) $campaign->budget);
        $this->assertEquals(25000000, (float) $campaign->anggaran);

        // Filter kanal pada index
        $responseIndex = $this->actingAs($manajer)->get(route('manajer_pemasaran.kampanye.index', ['channel' => 'outbound']));
        $responseIndex->assertOk();
    }

    /** Uji U05 & C01: Syarat & ketentuan produk tersimpan dan search produk menggunakan kolom fisik. */
    public function test_u05_c01_produk_terms_conditions_tersimpan_dan_search_produk(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $manajer->brands()->attach($brand->id);

        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);

        $payload = [
            'brand_id' => $brand->id,
            'product_type_id' => $productType->id,
            'name' => 'Produk Solusi Bisnis',
            'description' => 'Deskripsi solusi bisnis terpadu',
            'target_market' => 'Perusahaan B2B',
            'service_area' => 'Indonesia',
            'terms_conditions' => 'Klausul pembatalan berlaku 14 hari',
            'status' => 'draft',
        ];

        $response = $this->actingAs($manajer)->post(route('manajer_pemasaran.produk.store'), $payload);
        $response->assertRedirect();

        $product = Product::where('nama', 'Produk Solusi Bisnis')->first();
        $this->assertNotNull($product);
        $this->assertEquals('Klausul pembatalan berlaku 14 hari', $product->terms_conditions);
        $this->assertEquals('Klausul pembatalan berlaku 14 hari', $product->syarat_ketentuan);

        // Search pada index produk
        $responseSearch = $this->actingAs($manajer)->get(route('manajer_pemasaran.produk.index', [
            'search' => 'Solusi',
            'product_type_id' => $productType->id,
        ]));
        $responseSearch->assertOk();
    }

    /** Uji U06: Update produk tanpa payload FAQ tidak menghapus FAQ yang telah tersimpan. */
    public function test_u06_update_produk_tanpa_faq_tidak_menghapus_faq_existing(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $manajer->brands()->attach($brand->id);

        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk A',
            'slug' => 'produk-a',
            'status' => 'draft',
            'faq' => [
                ['question' => 'Berapa lama instalasi?', 'answer' => 'Kurang dari 24 jam.'],
            ],
        ]);

        $updatePayload = [
            'brand_id' => $brand->id,
            'product_type_id' => $productType->id,
            'name' => 'Produk A Revisi',
            'description' => 'Pembaruan deskripsi',
            'status' => 'draft',
            // Omit FAQ entirely
        ];

        $response = $this->actingAs($manajer)->put(route('manajer_pemasaran.produk.update', $product), $updatePayload);
        $response->assertRedirect();

        $freshProduct = $product->fresh();
        $this->assertEquals('Produk A Revisi', $freshProduct->nama);
        $this->assertNotNull($freshProduct->faq);
        $this->assertCount(1, $freshProduct->faq);
        $this->assertEquals('Berapa lama instalasi?', $freshProduct->faq[0]['question']);
    }

    /** Uji U13: Update aset merek tidak menghasilkan 403 Forbidden untuk desainer terotorisasi. */
    public function test_u13_update_aset_merek_tidak_403_untuk_desainer_sah(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);
        $desainer->brands()->attach($brand->id);

        $asset = BrandAsset::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $desainer->id,
            'tipe_aset' => 'logo',
            'nama_aset' => 'Logo Utama Lama',
            'jalur_berkas' => 'brand-assets/logo-lama.png',
            'nama_asli_berkas' => 'logo-lama.png',
            'mime_type' => 'image/png',
            'ukuran_berkas' => 50000,
            'apakah_aktif' => true,
        ]);

        $updatePayload = [
            'nama_aset' => 'Logo Utama Baru',
            'apakah_aktif' => 1,
        ];

        $response = $this->actingAs($desainer)->put(route('desainer_konten.aset_merek.update', ['asset' => $asset->id]), $updatePayload);
        $response->assertRedirect();

        $this->assertEquals('Logo Utama Baru', $asset->fresh()->nama_aset);
    }

    /** Uji NS02: Varian valid_until menghasilkan Carbon yang aman diformat tanpa error 500. */
    public function test_ns02_varian_valid_until_format_tanpa_error_500(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk A',
            'slug' => 'produk-a',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Promo',
            'kode' => 'PROMO-2026',
            'harga' => 100000,
            'berlaku_hingga' => '2026-12-31',
            'status' => 'available',
        ]);

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $variant->valid_until);
        $this->assertEquals('31/12/2026', $variant->valid_until->format('d/m/Y'));
    }

    /** Uji S16: Validasi SKU varian produk membatasi max 50 karakter mencegah database overflow. */
    public function test_s16_sku_varian_melebihi_50_karakter_ditolak_validasi(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $manajer->brands()->attach($brand->id);

        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk A',
            'slug' => 'produk-a',
            'status' => 'active',
        ]);

        $payload = [
            'name' => 'Varian Panjang',
            'sku' => str_repeat('A', 51), // 51 chars > max 50
            'price' => 100000,
        ];

        $response = $this->actingAs($manajer)->post(route('manajer_pemasaran.produk.varian.store', $product), $payload);
        $response->assertSessionHasErrors('sku');
    }

    /** Uji C03: Status produk isActive(), is_active, dan apakah_aktif konsisten. */
    public function test_c03_product_is_active_dan_apakah_aktif_konsisten(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $productType = ProductType::create(['nama' => 'Layanan', 'slug' => 'layanan', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk Aktif',
            'slug' => 'produk-aktif',
            'status' => 'active',
        ]);

        $this->assertTrue($product->isActive());
        $this->assertTrue($product->is_active);
        $this->assertTrue($product->apakah_aktif);

        $product->is_active = false;
        $this->assertEquals('draft', $product->status);
        $this->assertFalse($product->isActive());
    }
}
