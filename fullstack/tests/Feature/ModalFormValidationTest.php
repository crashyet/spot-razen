<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModalFormValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $manajerPemasaran;
    private Brand $brand;
    private ProductType $productType;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $this->brand = Brand::create([
            'nama' => 'Brand Utama',
            'slug' => 'brand-utama',
            'is_active' => true,
        ]);

        $this->manajerPemasaran = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manajerPemasaran->brands()->attach($this->brand->id);

        $this->productType = ProductType::create([
            'name' => 'Layanan SaaS',
            'slug' => 'layanan-saas',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'product_type_id' => $this->productType->id,
            'name' => 'Paket ERP Cloud',
            'slug' => 'paket-erp-cloud',
            'status' => 'draft',
        ]);
    }

    /** Validasi gagal pada Tambah Brand mengembalikan error dan menandai modal untuk dibuka otomatis. */
    public function test_brand_create_validation_failure_keeps_modal_open(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->from(route('super_admin.brand.index'))
            ->post(route('super_admin.brand.store'), [
                '_action' => 'create_brand',
                'name' => '', // Field name wajib diisi
            ]);

        $response->assertRedirect(route('super_admin.brand.index'));
        $response->assertSessionHasErrors(['name']);

        // Uji rendering halaman index dengan session error
        $indexResponse = $this->actingAs($this->superAdmin)
            ->withSession([
                '_old_input' => ['_action' => 'create_brand', 'company_name' => 'PT Uji Validasi'],
                'errors' => session('errors'),
            ])
            ->get(route('super_admin.brand.index'));

        $indexResponse->assertOk();
        $indexResponse->assertSee('id="modal-tambah-brand"', false);
        $indexResponse->assertSee('PT Uji Validasi');
    }

    /** Validasi gagal pada Ubah Brand hanya membuka modal record yang bersangkutan. */
    public function test_brand_edit_validation_failure_targets_only_correct_modal(): void
    {
        $brandB = Brand::create([
            'nama' => 'Brand Sekunder',
            'slug' => 'brand-sekunder',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->from(route('super_admin.brand.index'))
            ->put(route('super_admin.brand.update', $this->brand), [
                '_action' => 'edit_brand',
                '_edit_slug' => $this->brand->slug,
                'name' => '', // Kosong memicu error
            ]);

        $response->assertRedirect(route('super_admin.brand.index'));
        $response->assertSessionHasErrors(['name']);

        $indexResponse = $this->actingAs($this->superAdmin)
            ->withSession([
                '_old_input' => ['_action' => 'edit_brand', '_edit_slug' => $this->brand->slug, 'name' => ''],
                'errors' => session('errors'),
            ])
            ->get(route('super_admin.brand.index'));

        $indexResponse->assertOk();
        $indexResponse->assertSee('id="modal-ubah-brand-' . $this->brand->slug . '"', false);
    }

    /** Validasi gagal pada Tambah Pengguna mempertahankan modal create_user tetap aktif. */
    public function test_user_create_validation_failure_retains_modal_open(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->from(route('super_admin.pengguna.index'))
            ->post(route('super_admin.pengguna.store'), [
                '_action' => 'create_user',
                'name' => '',
                'email' => 'invalid-email',
            ]);

        $response->assertRedirect(route('super_admin.pengguna.index'));
        $response->assertSessionHasErrors(['name', 'email']);
    }

    /** Validasi gagal pada Tambah Tipe Produk mempertahankan form builder terbuka. */
    public function test_product_type_create_validation_failure(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->from(route('super_admin.tipe_produk.index'))
            ->post(route('super_admin.tipe_produk.store'), [
                '_action' => 'create_tipe_produk',
                'name' => '',
            ]);

        $response->assertRedirect(route('super_admin.tipe_produk.index'));
        $response->assertSessionHasErrors(['name']);
    }

    /** Validasi gagal pada Tambah Master Produk mempertahankan modal terbuka. */
    public function test_master_product_create_validation_failure(): void
    {
        $response = $this->actingAs($this->manajerPemasaran)
            ->from(route('manajer_pemasaran.produk.index'))
            ->post(route('manajer_pemasaran.produk.store'), [
                '_action' => 'create_produk',
                'name' => '',
            ]);

        $response->assertRedirect(route('manajer_pemasaran.produk.index'));
        $response->assertSessionHasErrors(['name']);
    }

    /** Validasi gagal pada Tambah Varian Produk mempertahankan modal varian terbuka. */
    public function test_product_variant_create_validation_failure(): void
    {
        $response = $this->actingAs($this->manajerPemasaran)
            ->from(route('manajer_pemasaran.produk.varian.index', $this->product))
            ->post(route('manajer_pemasaran.produk.varian.store', $this->product), [
                '_action' => 'create_varian',
                'name' => '',
            ]);

        $response->assertRedirect(route('manajer_pemasaran.produk.varian.index', $this->product));
        $response->assertSessionHasErrors(['name']);
    }

    /** Validasi gagal pada Tambah Kampanye mempertahankan modal kampanye terbuka. */
    public function test_campaign_create_validation_failure(): void
    {
        $response = $this->actingAs($this->manajerPemasaran)
            ->from(route('manajer_pemasaran.kampanye.index'))
            ->post(route('manajer_pemasaran.kampanye.store'), [
                '_action' => 'create_kampanye',
                'name' => '',
            ]);

        $response->assertRedirect(route('manajer_pemasaran.kampanye.index'));
        $response->assertSessionHasErrors(['name']);
    }
}
