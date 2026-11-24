<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadDiscoveryCandidate;
use App\Models\User;
use App\Services\LeadDiscovery\LeadDiscoveryManager;
use App\Services\LeadDiscovery\Providers\GooglePlacesProvider;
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

    public function test_discovery_manager_search_and_stage_stores_candidates()
    {
        Http::fake([
            'https://google.serper.dev/places' => Http::response([
                'places' => [
                    [
                        'title' => 'PT Barokah Umroh Nyata',
                        'address' => 'Jl. Manyar No. 10, Surabaya',
                        'phoneNumber' => '08123456789',
                        'website' => 'https://barokah.id',
                        'rating' => 4.8,
                        'ratingCount' => 30,
                        'category' => 'Travel Umroh',
                        'cid' => '998877665544',
                    ]
                ]
            ], 200),
        ]);

        $manager = new LeadDiscoveryManager();

        $result = $manager->searchAndStage(
            [
                'query' => 'umroh',
                'location' => 'Surabaya',
                'limit' => 5,
            ],
            $this->brand->id,
            $this->user->id,
            'serper'
        );

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('calon_prospek_pencarian', [
            'merek_id' => $this->brand->id,
            'status' => 'pending',
            'nama_bisnis' => 'PT Barokah Umroh Nyata',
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

    public function test_serper_is_default_provider_in_discovery_manager()
    {
        $manager = new LeadDiscoveryManager();
        $provider = $manager->provider();

        $this->assertEquals('serper', $provider->getIdentifier());
        $this->assertInstanceOf(\App\Services\LeadDiscovery\Providers\SerperPlacesProvider::class, $provider);
    }

    public function test_serper_places_provider_parses_response_correctly()
    {
        Cache::flush();

        Http::fake([
            'https://google.serper.dev/places*' => Http::response([
                'places' => [
                    [
                        'position' => 1,
                        'title' => 'PT Kontraktor Gemilang Surabaya',
                        'address' => 'Jl. Pemuda No. 12, Surabaya, East Java 60271',
                        'latitude' => -7.2654,
                        'longitude' => 112.7489,
                        'rating' => 4.9,
                        'ratingCount' => 88,
                        'category' => 'Kontraktor Umum',
                        'phoneNumber' => '0812-3456-7890',
                        'website' => 'https://kontraktorsurabaya.co.id',
                        'cid' => '1234567891011',
                    ],
                ],
            ], 200),
        ]);

        $provider = new \App\Services\LeadDiscovery\Providers\SerperPlacesProvider([
            'api_key' => 'dummy_serper_key',
        ]);

        $result = $provider->search([
            'query' => 'Kontraktor',
            'location' => 'Surabaya',
            'limit' => 1,
        ]);

        $this->assertTrue($result['success']);
        $this->assertCount(1, $result['data']);

        $item = $result['data'][0];
        $this->assertEquals('PT Kontraktor Gemilang Surabaya', $item['name']);
        $this->assertEquals('0812-3456-7890', $item['phone']);
        $this->assertEquals('https://kontraktorsurabaya.co.id', $item['website']);
        $this->assertEquals('Jawa Timur', $item['province']);
        $this->assertEquals(4.9, $item['rating']);
        $this->assertEquals('serper_1234567891011', $item['place_id']);
    }

    public function test_google_places_provider_uses_live_public_directory_without_mock_catalog()
    {
        Cache::flush();

        Http::fake([
            'https://nominatim.openstreetmap.org/search*' => Http::response([
                [
                    'place_id' => 987654,
                    'name' => 'Klinik Pratama Sehat Mandiri Real',
                    'type' => 'clinic',
                    'class' => 'amenity',
                    'display_name' => 'Klinik Pratama Sehat Mandiri Real, Jl. Riau No. 50, Kota Bandung, Jawa Barat, Indonesia',
                    'lat' => '-6.9123',
                    'lon' => '107.6123',
                    'place_rank' => 30,
                    'importance' => 0.45,
                    'address' => [
                        'amenity' => 'Klinik Pratama Sehat Mandiri Real',
                        'city' => 'Kota Bandung',
                        'state' => 'Jawa Barat',
                    ],
                    'extratags' => [
                        'phone' => '+62 22 7123456',
                        'website' => 'https://klinikmandiri.id',
                    ],
                ]
            ], 200),
        ]);

        // Provider tanpa API key (bukan mock)
        $provider = new GooglePlacesProvider(['api_key' => '']);

        $result = $provider->search([
            'query' => 'Klinik',
            'location' => 'Bandung',
            'limit' => 1,
        ]);

        $this->assertTrue($result['success']);
        $this->assertCount(1, $result['data']);

        $place = $result['data'][0];
        $this->assertEquals('Klinik Pratama Sehat Mandiri Real', $place['name']);
        $this->assertEquals('+62 22 7123456', $place['phone']);
        $this->assertEquals('Kota Bandung', $place['city']);
        $this->assertEquals('https://klinikmandiri.id', $place['website']);
        $this->assertStringStartsWith('osm_', $place['place_id']);
    }
}
