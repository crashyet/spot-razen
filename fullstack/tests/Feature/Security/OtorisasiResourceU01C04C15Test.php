<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisasiResourceU01C04C15Test extends TestCase
{
    use RefreshDatabase;

    /** Helper membuat brand aktif. */
    protected function createBrand(string $nama, string $slug): Brand
    {
        return Brand::create(['nama' => $nama, 'slug' => $slug, 'apakah_aktif' => true]);
    }

    /** Helper membuat user manajer pemasaran. */
    protected function createManager(Brand $brand, string $email = 'manajer@example.com'): User
    {
        $user = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
            'email' => $email,
        ]);
        $user->brands()->attach($brand->id);

        return $user;
    }

    /** Helper membuat produk aktif. */
    protected function createProduct(Brand $brand, string $nama, string $slug): Product
    {
        $type = ProductType::firstOrCreate(
            ['slug' => 'tipe-' . $slug],
            ['merek_id' => $brand->id, 'nama' => 'Tipe ' . $nama]
        );

        return Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => $nama,
            'slug' => $slug,
            'status' => 'active',
        ]);
    }

    /** U01: Mengakses varian produk B lewat URL produk A ditolak 404. */
    public function test_u01_akses_varian_produk_b_melalui_url_produk_a_ditolak_404(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');

        $managerA = $this->createManager($brandA, 'manajer.a@example.com');
        $productA = $this->createProduct($brandA, 'Produk A', 'produk-a');
        $productB = $this->createProduct($brandB, 'Produk B', 'produk-b');

        $variantB = ProductVariant::create([
            'produk_id' => $productB->id,
            'nama' => 'Varian B',
            'sku' => 'VAR-B-01',
            'harga' => 200000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($managerA)->get(
            route('manajer_pemasaran.produk.varian.edit', [
                'product' => $productA->slug,
                'variant' => $variantB->id,
            ])
        );

        $response->assertStatus(404);
    }

    /** C04: Penghapusan tahapan dengan fallback lintas produk ditolak. */
    public function test_c04_penghapusan_tahap_dengan_fallback_lintas_produk_ditolak(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $managerA = $this->createManager($brandA, 'manajer.a@example.com');

        $productA = $this->createProduct($brandA, 'Produk A', 'produk-a');
        $productB = $this->createProduct($brandA, 'Produk B', 'produk-b');

        $stageA1 = ProductPipelineStage::create([
            'produk_id' => $productA->id,
            'nama' => 'Tahap A1',
            'slug' => 'tahap-a1',
            'urutan' => 1,
            'apakah_aktif' => true,
        ]);

        $stageB1 = ProductPipelineStage::create([
            'produk_id' => $productB->id,
            'nama' => 'Tahap B1',
            'slug' => 'tahap-b1',
            'urutan' => 1,
            'apakah_aktif' => true,
        ]);

        $leadA = Lead::create([
            'merek_id' => $brandA->id,
            'nama' => 'Lead Pipeline',
            'telepon' => '081234567899',
            'status' => 'baru',
        ]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $leadA->id,
            'produk_id' => $productA->id,
            'tahapan_id' => $stageA1->id,
            'posisi' => 1,
        ]);

        $response = $this->actingAs($managerA)->delete(
            route('manajer_pemasaran.tahapan_penjualan.stage.destroy', $stageA1),
            ['fallback_stage_id' => $stageB1->id]
        );

        $response->assertSessionHas('pesan_error');
        $item->refresh();
        $this->assertEquals($stageA1->id, $item->tahapan_id);
        $this->assertDatabaseHas('tahapan_penjualan_produk', ['id' => $stageA1->id]);
    }

    /** C04: Penghapusan tahapan dengan fallback pada produk yang sama berhasil memindahkan item. */
    public function test_c04_penghapusan_tahap_dengan_fallback_produk_sama_berhasil(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $managerA = $this->createManager($brandA, 'manajer.a@example.com');
        $productA = $this->createProduct($brandA, 'Produk A', 'produk-a');

        $stageA1 = ProductPipelineStage::create([
            'produk_id' => $productA->id,
            'nama' => 'Tahap A1',
            'slug' => 'tahap-a1',
            'urutan' => 1,
            'apakah_aktif' => true,
        ]);

        $stageA2 = ProductPipelineStage::create([
            'produk_id' => $productA->id,
            'nama' => 'Tahap A2',
            'slug' => 'tahap-a2',
            'urutan' => 2,
            'apakah_aktif' => true,
        ]);

        $leadA = Lead::create([
            'merek_id' => $brandA->id,
            'nama' => 'Lead Pipeline',
            'telepon' => '081234567899',
            'status' => 'baru',
        ]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $leadA->id,
            'produk_id' => $productA->id,
            'tahapan_id' => $stageA1->id,
            'posisi' => 1,
        ]);

        $response = $this->actingAs($managerA)->delete(
            route('manajer_pemasaran.tahapan_penjualan.stage.destroy', $stageA1),
            ['fallback_stage_id' => $stageA2->id]
        );

        $response->assertSessionHas('pesan_sukses');
        $item->refresh();
        $this->assertEquals($stageA2->id, $item->tahapan_id);
        $this->assertDatabaseMissing('tahapan_penjualan_produk', ['id' => $stageA1->id]);
    }

    /** C15: Staf Riset Data tanpa akses brand ditolak mengekspor segmen (403). */
    public function test_c15_staf_tanpa_akses_brand_ditolak_ekspor_segmen(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');

        $staffRisetA = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
            'email' => 'riset.a@example.com',
        ]);
        $staffRisetA->brands()->attach($brandA->id);

        $segmentB = Segment::create([
            'brand_id' => $brandB->id,
            'created_by' => $staffRisetA->id,
            'name' => 'Segmen Brand B',
            'slug' => 'segmen-brand-b',
            'type' => 'manual',
            'filters' => [],
        ]);

        $response = $this->actingAs($staffRisetA)->post(
            route('staf_riset_data.segmen.export', $segmentB),
            [
                'reason' => 'Audit kebutuhan pemasaran',
            ]
        );

        $response->assertStatus(403);
    }

    /** C15: Staf Riset Data dengan akses brand dapat mengekspor segmen. */
    public function test_c15_staf_berwenang_dengan_akses_brand_dapat_ekspor_segmen(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $staffRisetA = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
            'email' => 'riset.resmi@example.com',
        ]);
        $staffRisetA->brands()->attach($brandA->id);

        $segmentA = Segment::create([
            'brand_id' => $brandA->id,
            'created_by' => $staffRisetA->id,
            'name' => 'Segmen Brand A',
            'slug' => 'segmen-brand-a',
            'type' => 'manual',
            'filters' => [],
        ]);

        $response = $this->actingAs($staffRisetA)->post(
            route('staf_riset_data.segmen.export', $segmentA),
            ['reason' => 'Keperluan ekspor analisis performa']
        );

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
    }

    /** Follow-up Tahap 2A: Staf Brand A dilarang melihat pesanan Brand B tanpa token (403). */
    public function test_tahap2a_staf_brand_a_ditolak_melihat_pesanan_brand_b(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');

        $staffA = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
            'email' => 'cs.a@example.com',
        ]);
        $staffA->brands()->attach($brandA->id);

        $productB = $this->createProduct($brandB, 'Produk B', 'produk-b');
        $variantB = ProductVariant::create([
            'produk_id' => $productB->id,
            'nama' => 'Paket B',
            'harga' => 500000,
            'status' => 'available',
        ]);

        $leadB = Lead::create([
            'merek_id' => $brandB->id,
            'nama' => 'Lead Brand B',
            'telepon' => '089988776655',
            'status' => 'baru',
        ]);

        $orderB = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $brandB->id,
            'prospek_id' => $leadB->id,
            'produk_id' => $productB->id,
            'varian_produk_id' => $variantB->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 500000,
            'status' => 'menunggu_pembayaran',
            'metadata' => ['token_akses' => bin2hex(random_bytes(32))],
        ]);

        session()->flush();
        $response = $this->actingAs($staffA)->get(route('pesanan.bayar', $orderB->nomor_pesanan));

        $response->assertStatus(403);
    }
}
