<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $manajerPemasaran;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $this->brandA = Brand::create([
            'nama' => 'Brand Alpha',
            'slug' => 'brand-alpha',
            'is_active' => true,
        ]);

        $this->brandB = Brand::create([
            'nama' => 'Brand Beta',
            'slug' => 'brand-beta',
            'is_active' => true,
        ]);

        $this->manajerPemasaran = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);

        $this->manajerPemasaran->brands()->attach($this->brandA->id);
    }

    /** Pengelolaan skema tipe produk dinamis oleh Super Admin. */
    public function test_super_admin_can_create_and_manage_product_types(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('super_admin.tipe_produk.store'), [
            'name' => 'Jasa Konsultasi Bisnis',
            'description' => 'Layanan konsultasi tatap muka dan daring',
            'is_active' => '1',
            'fields' => [
                [
                    'name' => 'Jumlah Sesi',
                    'field_key' => 'jumlah_sesi',
                    'input_type' => 'number',
                    'is_required' => '1',
                    'sort_order' => 1,
                    'usage_purposes' => ['profil_produk', 'proposal'],
                ],
                [
                    'name' => 'Tingkat Konsultan',
                    'field_key' => 'tingkat_konsultan',
                    'input_type' => 'select',
                    'is_required' => '0',
                    'options' => 'Junior, Senior, Partner',
                    'sort_order' => 2,
                    'usage_purposes' => ['profil_produk'],
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tipe_produk', ['nama' => 'Jasa Konsultasi Bisnis']);
        $this->assertDatabaseHas('bidang_tipe_produk', ['kunci_bidang' => 'jumlah_sesi', 'apakah_wajib' => true]);
        $this->assertDatabaseHas('bidang_tipe_produk', ['kunci_bidang' => 'tingkat_konsultan', 'tipe_input' => 'select']);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'create_product_type',
            'user_id' => $this->superAdmin->id,
        ]);
    }

    /** Role non-super admin dilarang mengelola skema tipe produk. */
    public function test_non_super_admin_cannot_manage_product_types(): void
    {
        $response = $this->actingAs($this->manajerPemasaran)->get(route('super_admin.tipe_produk.create'));
        $response->assertForbidden();

        $responsePost = $this->actingAs($this->manajerPemasaran)->post(route('super_admin.tipe_produk.store'), [
            'name' => 'Tipe Ilegal',
        ]);
        $responsePost->assertForbidden();
    }

    /** Isolasi multi-brand pada pembuatan dan pengelolaan produk. */
    public function test_product_management_is_isolated_per_brand(): void
    {
        $type = ProductType::create(['name' => 'SaaS Subscription', 'slug' => 'saas-sub', 'is_active' => true]);

        // Manajer Pemasaran berhasil membuat produk untuk Brand miliknya (Brand Alpha)
        $responseA = $this->actingAs($this->manajerPemasaran)->post(route('manajer_pemasaran.produk.store'), [
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'name' => 'Software Akuntansi Pro',
            'description' => 'Aplikasi pencatatan keuangan',
            'status' => 'draft',
        ]);

        $responseA->assertRedirect();
        $this->assertDatabaseHas('produk', [
            'nama' => 'Software Akuntansi Pro',
            'merek_id' => $this->brandA->id,
        ]);

        // Manajer Pemasaran ditolak saat mencoba membuat produk untuk brand lain (Brand Beta)
        $responseB = $this->actingAs($this->manajerPemasaran)->post(route('manajer_pemasaran.produk.store'), [
            'merek_id' => $this->brandB->id,
            'product_type_id' => $type->id,
            'name' => 'Software Ilegal Beta',
            'status' => 'draft',
        ]);

        $responseB->assertSessionHasErrors(['merek_id']);

        // Produk milik Brand Beta tidak dapat diakses oleh Manajer Pemasaran Brand Alpha
        $productBeta = Product::create([
            'merek_id' => $this->brandB->id,
            'product_type_id' => $type->id,
            'name' => 'Produk Khusus Beta',
            'slug' => 'produk-khusus-beta',
            'status' => 'draft',
        ]);

        $this->actingAs($this->manajerPemasaran)
            ->get(route('manajer_pemasaran.produk.show', $productBeta))
            ->assertForbidden();
    }

    /** Produk berstatus draf yang belum lengkap tidak dapat diaktifkan. */
    public function test_incomplete_draft_product_cannot_be_activated(): void
    {
        $type = ProductType::create(['name' => 'Pelatihan', 'slug' => 'pelatihan', 'is_active' => true]);
        $type->fields()->create([
            'name' => 'Sertifikat Kelulusan',
            'field_key' => 'sertifikat',
            'input_type' => 'text',
            'is_required' => true,
        ]);

        $product = Product::create([
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'name' => 'Bootcamp Coding',
            'slug' => 'bootcamp-coding',
            'description' => '',
            'custom_field_values' => [],
            'status' => 'draft',
        ]);

        // Percobaan aktivasi harus gagal
        $response = $this->actingAs($this->manajerPemasaran)
            ->patch(route('manajer_pemasaran.produk.toggle-status', $product), [
                'target_status' => 'active',
            ]);

        $response->assertSessionHasErrors(['status']);
        $this->assertEquals('draft', $product->fresh()->status);

        // Setelah data dilengkapi, aktivasi berhasil
        $product->update([
            'description' => 'Pelatihan intensif 12 minggu',
            'custom_field_values' => ['sertifikat' => 'BNSP Level 4'],
        ]);

        $responseSuccess = $this->actingAs($this->manajerPemasaran)
            ->patch(route('manajer_pemasaran.produk.toggle-status', $product), [
                'target_status' => 'active',
            ]);

        $responseSuccess->assertRedirect();
        $this->assertEquals('active', $product->fresh()->status);
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'transition_product_status',
            'id_entitas' => $product->id,
        ]);
    }

    /** Pengelolaan varian, validasi SKU unik, dan aturan kuota ketersediaan. */
    public function test_product_variants_validation_and_quota_availability(): void
    {
        $type = ProductType::create(['name' => 'Workshop', 'slug' => 'workshop', 'is_active' => true]);
        $product = Product::create([
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'name' => 'Workshop SEO',
            'slug' => 'workshop-seo',
            'status' => 'active',
        ]);

        // Buat varian dengan kuota 0 (habis)
        $response = $this->actingAs($this->manajerPemasaran)
            ->post(route('manajer_pemasaran.produk.varian.store', $product), [
                'name' => 'Tiket Early Bird',
                'sku' => 'SEO-EB-01',
                'price' => 250000,
                'quota' => 0,
                'is_active' => '1',
            ]);

        $response->assertRedirect();
        $variant = ProductVariant::where('kode', 'SEO-EB-01')->firstOrFail();
        $this->assertFalse($variant->isAvailable(), 'Varian dengan kuota 0 tidak boleh dianggap tersedia');

        // Duplikasi SKU pada produk yang sama harus ditolak
        $duplicateResponse = $this->actingAs($this->manajerPemasaran)
            ->post(route('manajer_pemasaran.produk.varian.store', $product), [
                'name' => 'Tiket Duplikat',
                'sku' => 'SEO-EB-01',
                'price' => 300000,
            ]);

        $duplicateResponse->assertSessionHasErrors(['sku']);

        // Harga negatif harus ditolak
        $negativePriceResponse = $this->actingAs($this->manajerPemasaran)
            ->post(route('manajer_pemasaran.produk.varian.store', $product), [
                'name' => 'Tiket Negatif',
                'sku' => 'SEO-NEG-01',
                'price' => -5000,
            ]);

        $negativePriceResponse->assertSessionHasErrors(['price']);
    }

    /** Menguji penyimpanan dan pembaruan konfigurasi bahasa aktif bot AI per produk (CB-09). */
    public function test_product_stores_and_updates_active_languages_configuration(): void
    {
        $productType = ProductType::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Jasa Ekspor',
            'slug' => 'jasa-ekspor',
            'status' => 'active',
        ]);

        $payload = [
            'brand_id' => $this->brandA->id,
            'product_type_id' => $productType->id,
            'owner_id' => $this->manajerPemasaran->id,
            'name' => 'Konsultasi Ekspor Mancanegara',
            'description' => 'Layanan pendampingan ekspor legal dan logistik internasional.',
            'target_market' => 'Eksportir & Produsen Lokal',
            'status' => 'draft',
            'bahasa_aktif' => ['id', 'en', 'ar'],
        ];

        $createResponse = $this->actingAs($this->manajerPemasaran)
            ->post(route('manajer_pemasaran.produk.store'), $payload);

        $createResponse->assertRedirect();
        $product = Product::where('slug', 'konsultasi-ekspor-mancanegara')->firstOrFail();
        $this->assertEquals(['id', 'en', 'ar'], $product->bahasa_aktif);

        // Update bahasa aktif
        $updateResponse = $this->actingAs($this->manajerPemasaran)
            ->put(route('manajer_pemasaran.produk.update', $product), array_merge($payload, [
                'name' => 'Konsultasi Ekspor Mancanegara Updated',
                'bahasa_aktif' => ['id', 'en'],
            ]));

        $updateResponse->assertRedirect();
        $product->refresh();
        $this->assertEquals(['id', 'en'], $product->bahasa_aktif);
    }
}
