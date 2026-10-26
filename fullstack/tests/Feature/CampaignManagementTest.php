<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignManagementTest extends TestCase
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

    /** Kampanye pemasaran harus konsisten antar-brand, divalidasi anggaran dan tanggalnya. */
    public function test_campaign_management_and_cross_brand_validation(): void
    {
        $type = ProductType::create(['name' => 'Layanan', 'slug' => 'layanan', 'is_active' => true]);
        $productAlpha = Product::create([
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'name' => 'Layanan Alpha',
            'slug' => 'layanan-alpha',
            'status' => 'active',
        ]);
        $productBeta = Product::create([
            'merek_id' => $this->brandB->id,
            'product_type_id' => $type->id,
            'name' => 'Layanan Beta',
            'slug' => 'layanan-beta',
            'status' => 'active',
        ]);

        // Gagal jika produk tidak berada di bawah naungan brand yang dipilih
        $mismatchResponse = $this->actingAs($this->superAdmin)->post(route('manajer_pemasaran.kampanye.store'), [
            'merek_id' => $this->brandA->id,
            'product_id' => $productBeta->id,
            'name' => 'Kampanye Silang Brand',
            'channel' => 'outbound',
            'budget' => 5000000,
            'target_metric' => 50,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'draft',
        ]);

        $mismatchResponse->assertSessionHasErrors(['product_id']);

        // Berhasil membuat kampanye yang valid
        $validResponse = $this->actingAs($this->manajerPemasaran)->post(route('manajer_pemasaran.kampanye.store'), [
            'merek_id' => $this->brandA->id,
            'product_id' => $productAlpha->id,
            'name' => 'Promo Akhir Tahun Alpha',
            'channel' => 'ads',
            'budget' => 10000000,
            'target_metric' => 200,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(14)->format('Y-m-d'),
            'status' => 'draft',
        ]);

        $validResponse->assertRedirect();
        $campaign = Campaign::where('nama', 'Promo Akhir Tahun Alpha')->firstOrFail();

        // Transisi status kampanye ke running
        $runResponse = $this->actingAs($this->manajerPemasaran)
            ->patch(route('manajer_pemasaran.kampanye.toggle-status', $campaign), [
                'target_status' => 'running',
            ]);

        $runResponse->assertRedirect();
        $this->assertEquals('running', $campaign->fresh()->status);
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'transition_campaign_status',
            'id_entitas' => $campaign->id,
        ]);
    }
}
