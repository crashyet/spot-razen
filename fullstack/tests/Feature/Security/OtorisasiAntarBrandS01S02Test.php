<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\BalasanCepat;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\User;
use App\Services\DistribusiProspekService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisasiAntarBrandS01S02Test extends TestCase
{
    use RefreshDatabase;

    /** Helper membuat brand aktif. */
    protected function createBrand(string $name, string $slug): Brand
    {
        return Brand::create(['nama' => $name, 'slug' => $slug, 'apakah_aktif' => true]);
    }

    /** Helper membuat user staf CS/Sales dengan alokasi brand tertentu. */
    protected function createStaff(Brand $brand, string $email = 'staf@example.com'): User
    {
        $user = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
            'email' => $email,
        ]);
        $user->brands()->attach($brand->id);

        return $user;
    }

    /** Helper membuat prospek lead pada brand tertentu. */
    protected function createLead(Brand $brand, string $phone = '081234567890'): Lead
    {
        return Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Uji',
            'telepon' => $phone,
            'telepon_ternormalisasi' => '62' . ltrim($phone, '0'),
            'status' => 'baru',
        ]);
    }

    /** S01: Staf Brand A dilarang menugaskan lead Brand B melalui HTTP request (403). */
    public function test_s01_staf_brand_a_tidak_bisa_menugaskan_lead_brand_b(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');

        $staffA = $this->createStaff($brandA, 'staf.a@example.com');
        $targetStaff = $this->createStaff($brandA, 'target.a@example.com');
        $leadB = $this->createLead($brandB, '089876543210');

        $response = $this->actingAs($staffA)->post(
            route('staf_cs_sales.prospek.distribusikan', $leadB),
            [
                'target_id' => $targetStaff->id,
                'catatan' => 'Mencoba menugaskan prospek brand lain',
            ]
        );

        $response->assertStatus(403);
        $leadB->refresh();
        $this->assertNull($leadB->ditugaskan_ke_id);
    }

    /** S01: Staf Brand A sah mendistribusikan lead Brand A secara otomatis ke staf se-brand. */
    public function test_s01_staf_brand_a_dapat_menugaskan_lead_brand_a_ke_staf_sebrand(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $staffA = $this->createStaff($brandA, 'staf.a@example.com');
        $leadA = $this->createLead($brandA, '081234567890');

        $response = $this->actingAs($staffA)->post(
            route('staf_cs_sales.prospek.distribusikan', $leadA)
        );

        $response->assertSessionHasNoErrors();
        $leadA->refresh();
        $this->assertEquals($staffA->id, $leadA->ditugaskan_ke_id);
    }

    /** S01: DistribusiProspekService menolak aktor yang tidak berwenang atas brand lead. */
    public function test_s01_service_distribusi_melempar_eksepsi_jika_aktor_tidak_berwenang(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');

        $staffA = $this->createStaff($brandA, 'staf.a@example.com');
        $leadB = $this->createLead($brandB, '089876543210');

        $service = app(DistribusiProspekService::class);

        $this->expectException(DomainException::class);
        $service->distribusikanOtomatis($leadB, $staffA);
    }

    /** S02: Staf CS biasa dilarang membuat balasan cepat global (merek_id null). */
    public function test_s02_staf_biasa_tidak_bisa_membuat_balasan_cepat_global(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $staffA = $this->createStaff($brandA, 'staf.a@example.com');

        $response = $this->actingAs($staffA)->post(
            route('staf_cs_sales.balasan_cepat.store'),
            [
                'judul' => 'Balasan Global Ilegal',
                'kategori' => 'umum',
                'isi_pesan' => 'Konten balasan',
                'merek_id' => null,
            ]
        );

        $response->assertStatus(403);
        $this->assertDatabaseMissing('balasan_cepat', ['judul' => 'Balasan Global Ilegal']);
    }

    /** S02: Staf Brand A dilarang memindahkan balasan cepat ke Brand B. */
    public function test_s02_staf_brand_a_tidak_bisa_memindahkan_balasan_ke_brand_b(): void
    {
        $brandA = $this->createBrand('Brand A', 'brand-a');
        $brandB = $this->createBrand('Brand B', 'brand-b');
        $staffA = $this->createStaff($brandA, 'staf.a@example.com');

        $balasan = BalasanCepat::create([
            'merek_id' => $brandA->id,
            'dibuat_oleh_id' => $staffA->id,
            'judul' => 'Balasan Awal',
            'kategori' => 'umum',
            'isi_pesan' => 'Isi pesan',
        ]);

        $response = $this->actingAs($staffA)->put(
            route('staf_cs_sales.balasan_cepat.update', $balasan),
            [
                'judul' => 'Balasan Berpindah',
                'kategori' => 'umum',
                'isi_pesan' => 'Isi baru',
                'merek_id' => $brandB->id,
            ]
        );

        $response->assertStatus(403);
        $balasan->refresh();
        $this->assertEquals($brandA->id, $balasan->merek_id);
    }
}
