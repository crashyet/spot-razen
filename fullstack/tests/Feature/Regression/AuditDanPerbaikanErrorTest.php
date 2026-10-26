<?php

namespace Tests\Feature\Regression;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditDanPerbaikanErrorTest extends TestCase
{
    use RefreshDatabase;

    /** Memastikan halaman prospek staf riset data dapat dibuka tanpa error kolom is_merged. */
    public function test_staf_riset_data_lead_index_berjalan_tanpa_error_is_merged(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value]);
        $staf->brands()->attach($brand->id);

        Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'status' => 'new',
            'apakah_digabung' => false,
        ]);

        $response = $this->actingAs($staf)->get(route('staf_riset_data.lead.index'));

        $response->assertOk();
        $response->assertSee('Budi Santoso');
    }

    /** Memastikan halaman tipe produk super admin memuat variabel productTypes tanpa error. */
    public function test_super_admin_tipe_produk_index_memuat_product_types(): void
    {
        $superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        ProductType::create([
            'nama' => 'Paket Konsultasi',
            'slug' => 'paket-konsultasi',
            'apakah_aktif' => true,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('super_admin.tipe_produk.index'));

        $response->assertOk();
        $response->assertSee('Paket Konsultasi');
        $response->assertViewHas('productTypes');
        $response->assertViewHas('tipeProdukList');
    }

    /** Memastikan halaman kampanye manajer pemasaran dapat dibuka tanpa error order by nama pada users. */
    public function test_manajer_pemasaran_kampanye_index_berjalan_tanpa_error_query(): void
    {
        $brand = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value]);
        $manajer->brands()->attach($brand->id);

        $pic = User::factory()->create(['name' => 'Doni Pemasaran', 'is_active' => true]);
        $pic->brands()->attach($brand->id);

        $type = ProductType::create(['nama' => 'Digital Service', 'slug' => 'digital-service']);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Software HR',
            'slug' => 'software-hr',
            'status' => 'active',
        ]);

        Campaign::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'penanggung_jawab_id' => $pic->id,
            'nama' => 'Promo Akhir Tahun',
            'slug' => 'promo-akhir-tahun',
            'kanal' => 'meta_ads',
            'tujuan' => 'Penjualan',
            'anggaran' => 10000000,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
            'status' => 'running',
        ]);

        $response = $this->actingAs($manajer)->get(route('manajer_pemasaran.kampanye.index'));

        $response->assertOk();
        $response->assertSee('Promo Akhir Tahun');
    }
}
