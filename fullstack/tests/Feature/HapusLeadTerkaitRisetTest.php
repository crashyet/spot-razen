<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectResearch;
use App\Models\ResearchTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HapusLeadTerkaitRisetTest extends TestCase
{
    use RefreshDatabase;

    /** Lead yang masih memiliki riset ditolak dengan pesan jelas, bukan galat 500. */
    public function test_hapus_lead_dengan_riset_ditolak_dengan_pesan(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alpha', 'slug' => 'brand-alpha', 'is_active' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $staf->brands()->attach($brand->id);

        $lead = Lead::create(['merek_id' => $brand->id, 'name' => 'Prospek Riset', 'phone' => '081200000001']);
        $template = ResearchTemplate::create([
            'scope_type' => 'global', 'code' => 'TPL-HAPUS', 'title' => 'Template Uji',
            'version' => 1, 'is_active' => true, 'created_by' => $staf->id,
        ]);
        ProspectResearch::create([
            'merek_id' => $brand->id, 'lead_id' => $lead->id, 'template_id' => $template->id,
            'analyst_user_id' => $staf->id, 'research_number' => 'RES-UJI-0001', 'title' => 'Riset Uji',
            'research_date' => now()->toDateString(), 'status' => 'draft',
        ]);

        $this->actingAs($staf)
            ->from(route('staf_riset_data.lead.show', $lead))
            ->delete(route('staf_riset_data.lead.destroy', $lead))
            ->assertRedirect(route('staf_riset_data.lead.show', $lead))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('prospek', ['id' => $lead->id]);
        $this->actingAs($staf)->get(route('staf_riset_data.lead.show', $lead))->assertOk();
    }
}
