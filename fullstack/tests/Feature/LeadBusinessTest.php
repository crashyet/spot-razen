<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\LeadBusiness;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadBusinessTest extends TestCase
{
    use RefreshDatabase;

    private User $stafRiset;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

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

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);
    }

    /** Pendaftaran entitas bisnis / perusahaan klien. */
    public function test_staf_riset_can_create_and_view_lead_business(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.perusahaan.store'), [
                'merek_id' => $this->brandA->id,
                'name' => 'PT Maju Terus Bersama',
                'industry_category' => 'Manufaktur Tekstil',
                'scale' => 'medium',
                'phone' => '021-5556677',
                'email' => 'halo@majuterus.co.id',
                'city' => 'Semarang',
                'address' => 'Kawasan Industri Candi Blok A',
            ]);

        $response->assertRedirect(route('staf_riset_data.perusahaan.index'));

        $this->assertDatabaseHas('perusahaan_prospek', [
            'merek_id' => $this->brandA->id,
            'nama' => 'PT Maju Terus Bersama',
            'kategori_industri' => 'Manufaktur Tekstil',
            'skala' => 'medium',
            'kota' => 'Semarang',
        ]);
    }

    /** Validasi form request menolak relasi bisnis lintas brand. */
    public function test_validation_rejects_cross_brand_relations(): void
    {
        $bizBeta = LeadBusiness::create([
            'merek_id' => $this->brandB->id,
            'name' => 'Perusahaan Brand Beta',
            'slug' => 'perusahaan-brand-beta',
            'industry_category' => 'Konsultan',
        ]);

        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.store'), [
                'merek_id' => $this->brandA->id,
                'business_id' => $bizBeta->id,
                'name' => 'Kontak Tabrakan Brand',
                'source_type' => 'manual_input',
                'legal_basis' => 'legitimate_interest',
                'whatsapp_consent_status' => 'unverified',
                'email_consent_status' => 'unverified',
            ]);

        $response->assertSessionHasErrors(['business_id']);
    }
}
