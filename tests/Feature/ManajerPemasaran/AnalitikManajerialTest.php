<?php

namespace Tests\Feature\ManajerPemasaran;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalitikManajerialTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji dashboard manajer pemasaran menampilkan metrik riil dan corong penjualan (DB-01 & DB-02). */
    public function test_dashboard_manajer_pemasaran_menampilkan_analitik_dan_corong(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => 'manajer_pemasaran']);
        $manajer->brands()->attach($brand->id);

        $productType = ProductType::create(['nama' => 'Layanan SaaS', 'slug' => 'layanan-saas']);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Smart ERP',
            'slug' => 'smart-erp',
            'status' => 'active',
        ]);

        $campaign = Campaign::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'nama' => 'Kampanye Ramadhan',
            'slug' => 'kampanye-ramadhan',
            'kanal' => 'whatsapp',
            'tujuan' => 'Konversi',
            'anggaran' => 5000000,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
            'status' => 'running',
        ]);

        Lead::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'kampanye_id' => $campaign->id,
            'nama' => 'Prospek Satu',
            'telepon' => '081234567890',
            'status' => 'new',
            'created_at' => now(),
        ]);

        Lead::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'kampanye_id' => $campaign->id,
            'nama' => 'Prospek Dua',
            'telepon' => '081234567891',
            'status' => 'won',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($manajer)->get(route('manajer_pemasaran.dashboard'));

        $response->assertOk();
        $response->assertSee('Selamat Datang, Manajer Pemasaran');
        $response->assertSee('Analitik Corong Konversi Penjualan');
        $response->assertSee('Brand Alfa');
        $response->assertSee('Data belum tersedia');
    }

    /** Menguji laporan kinerja staf CS menghitung waktu respons dan SLA (DB-04). */
    public function test_laporan_kinerja_cs_menampilkan_data_aktual(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => 'manajer_pemasaran']);
        $manajer->brands()->attach($brand->id);

        $staf = User::factory()->create(['name' => 'Staf Maya', 'role' => 'staf_cs_sales']);
        $staf->brands()->attach($brand->id);

        Lead::create([
            'merek_id' => $brand->id,
            'ditugaskan_ke_id' => $staf->id,
            'nama' => 'Prospek Maya',
            'telepon' => '081234567892',
            'status' => 'won',
            'waktu_ditugaskan' => now()->subMinutes(60),
            'waktu_respons_pertama' => now()->subMinutes(30),
            'status_sla' => 'tercapai',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($manajer)->get(route('manajer_pemasaran.laporan.kinerja_cs.index'));

        $response->assertOk();
        $response->assertSee('Staf Maya');
        $response->assertSee('100%');
    }

    /** Menguji ekspor laporan kinerja CS dengan sanitasi formula injection. */
    public function test_ekspor_laporan_kinerja_cs_csv(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => 'manajer_pemasaran']);
        $manajer->brands()->attach($brand->id);

        $staf = User::factory()->create(['name' => '=CmdInjection', 'role' => 'staf_cs_sales']);
        $staf->brands()->attach($brand->id);

        $response = $this->actingAs($manajer)->get(route('manajer_pemasaran.laporan.kinerja_cs.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $response->streamedContent();

        $this->assertStringContainsString("'=CmdInjection", $content);
        $this->assertDatabaseHas('log_audit', ['tindakan' => 'ekspor_laporan']);
    }
}
