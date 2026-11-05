<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadDiscoveryCandidate;
use App\Models\User;
use App\Services\LeadDiscovery\LeadDiscoveryManager;
use App\Services\LeadDiscovery\Providers\GooglePlacesProvider;
use App\Services\LeadDiscovery\Providers\MockB2BDirectoryProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LeadDiscoveryTest extends TestCase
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

    public function test_mock_directory_provider_searches_and_tracks_quota()
    {
        Cache::flush();
        $provider = new MockB2BDirectoryProvider();

        $result = $provider->search([
            'query' => 'konstruksi',
            'location' => 'Jakarta',
            'limit' => 5,
        ]);

        $this->assertTrue($result['success']);
        $this->assertNotEmpty($result['data']);
        $this->assertLessThanOrEqual(5, count($result['data']));

        $quota = $provider->getQuotaStatus();
        $this->assertGreaterThan(0, $quota['used']);
        $this->assertEquals(1000 - $quota['used'], $quota['remaining']);
    }

    public function test_google_places_provider_parses_response_correctly()
    {
        Cache::flush();

        Http::fake([
            'https://maps.googleapis.com/maps/api/place/textsearch/json*' => Http::response([
                'status' => 'OK',
                'results' => [
                    [
                        'place_id' => 'ChIJ1234567890',
                        'name' => 'PT Kontraktor Jaya Abadi',
                        'types' => ['contractor', 'point_of_interest'],
                        'formatted_address' => 'Jl. Sudirman No. 10, Jakarta Selatan',
                        'rating' => 4.7,
                        'user_ratings_total' => 25,
                        'geometry' => [
                            'location' => ['lat' => -6.2146, 'lng' => 106.8451],
                        ],
                    ]
                ],
            ], 200),
            'https://maps.googleapis.com/maps/api/place/details/json*' => Http::response([
                'status' => 'OK',
                'result' => [
                    'formatted_phone_number' => '021-5551234',
                    'international_phone_number' => '+62 21 5551234',
                    'website' => 'https://kontraktorjaya.co.id',
                ],
            ], 200),
        ]);

        $provider = new GooglePlacesProvider([
            'api_key' => 'fake-api-key',
            'daily_limit' => 100,
        ]);

        $result = $provider->search([
            'query' => 'kontraktor',
            'location' => 'Jakarta',
            'limit' => 1,
        ]);

        $this->assertTrue($result['success']);
        $this->assertCount(1, $result['data']);

        $item = $result['data'][0];
        $this->assertEquals('PT Kontraktor Jaya Abadi', $item['name']);
        $this->assertEquals('ChIJ1234567890', $item['place_id']);
        $this->assertStringContainsString('5551234', $item['phone']);
        $this->assertEquals('https://kontraktorjaya.co.id', $item['website']);
        $this->assertEquals(4.7, $item['rating']);
    }

    public function test_discovery_manager_search_and_stage_stores_candidates()
    {
        $manager = new LeadDiscoveryManager();

        $result = $manager->searchAndStage(
            [
                'query' => 'umroh',
                'location' => 'Surabaya',
                'limit' => 5,
            ],
            $this->brand->id,
            $this->user->id,
            'mock_directory'
        );

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('calon_prospek_pencarian', [
            'merek_id' => $this->brand->id,
            'status' => 'pending',
        ]);
    }

    public function test_import_candidates_creates_lead_and_lead_source()
    {
        $candidate = LeadDiscoveryCandidate::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'penyedia' => 'google_places',
            'tempat_id_eksternal' => 'place_abc_123',
            'nama_bisnis' => 'PT Solusi Bangunan Cemerlang',
            'kategori' => 'Kontraktor',
            'telepon' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'alamat' => 'Jl. Pemuda No. 45',
            'kota' => 'Surabaya',
            'situs_web' => 'https://solusibangunan.com',
            'rating' => 4.8,
            'total_ulasan' => 30,
            'status' => 'pending',
        ]);

        $manager = new LeadDiscoveryManager();
        $importResult = $manager->importCandidatesToLeads([$candidate->id], $this->brand->id, $this->user->id);

        $this->assertEquals(1, $importResult['imported']);

        $candidate->refresh();
        $this->assertEquals('imported', $candidate->status);
        $this->assertNotNull($candidate->prospek_id);

        $this->assertDatabaseHas('prospek', [
            'id' => $candidate->prospek_id,
            'merek_id' => $this->brand->id,
            'nama' => 'PT Solusi Bangunan Cemerlang',
            'dasar_hukum' => 'public_business_data',
        ]);

        $this->assertDatabaseHas('sumber_prospek', [
            'prospek_id' => $candidate->prospek_id,
            'merek_id' => $this->brand->id,
            'tipe_sumber' => 'google_places',
            'dasar_hukum' => 'public_business_data',
        ]);
    }
}
