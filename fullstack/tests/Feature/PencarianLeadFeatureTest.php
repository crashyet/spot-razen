<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\LeadDiscoveryCandidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PencarianLeadFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->user = User::factory()->create([
            'role' => 'staf_riset_data',
            'is_active' => true,
        ]);

        $this->user->brands()->attach($this->brand->id);
    }

    public function test_staf_riset_data_can_access_pencarian_index_page()
    {
        $response = $this->actingAs($this->user)->get(route('staf_riset_data.lead.pencarian.index'));

        $response->assertStatus(200);
        $response->assertSee('Pencarian Bisnis Baru');
        $response->assertSee('Antrean Calon Lead');
    }

    public function test_staf_riset_data_can_execute_search_and_see_staged_candidates()
    {
        Http::fake([
            'https://google.serper.dev/places' => Http::response([
                'places' => [
                    [
                        'title' => 'PT Kontraktor Real',
                        'address' => 'Jl. Sudirman No. 1, Jakarta',
                        'phoneNumber' => '081234567890',
                        'category' => 'Kontraktor',
                        'cid' => '123456789',
                    ]
                ]
            ], 200),
        ]);

        $payload = [
            'query' => 'Kontraktor',
            'location' => 'Jakarta',
            'limit' => 5,
            'provider' => 'serper',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('staf_riset_data.lead.pencarian.search'), $payload);

        $response->assertRedirect(route('staf_riset_data.lead.pencarian.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('calon_prospek_pencarian', [
            'merek_id' => $this->brand->id,
            'status' => 'pending',
            'nama_bisnis' => 'PT Kontraktor Real',
        ]);
    }

    public function test_staf_riset_data_can_import_selected_candidates()
    {
        $candidate = LeadDiscoveryCandidate::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'penyedia' => 'serper',
            'tempat_id_eksternal' => 'serper_pl_999',
            'nama_bisnis' => 'PT Mitra Sejahtera Sentosa',
            'kategori' => 'Konstruksi',
            'telepon' => '081299887766',
            'kota' => 'Jakarta',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('staf_riset_data.lead.pencarian.import'), [
                'candidate_ids' => [$candidate->id],
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $candidate->refresh();
        $this->assertEquals('imported', $candidate->status);

        $this->assertDatabaseHas('prospek', [
            'id' => $candidate->prospek_id,
            'nama' => 'PT Mitra Sejahtera Sentosa',
            'dasar_hukum' => 'public_business_data',
        ]);
    }

    public function test_staf_riset_data_can_ignore_candidate()
    {
        $candidate = LeadDiscoveryCandidate::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'penyedia' => 'serper',
            'tempat_id_eksternal' => 'serper_pl_888',
            'nama_bisnis' => 'Bisnis Tidak Relevan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('staf_riset_data.lead.pencarian.ignore', $candidate));

        $response->assertRedirect();
        $candidate->refresh();
        $this->assertEquals('ignored', $candidate->status);
    }
}
