<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BusinessCardOCRTest extends TestCase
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

    public function test_staf_riset_data_can_scan_business_card_and_receive_extracted_data()
    {
        Http::fake([
            '*/api/v1/ai/lead/ocr-card' => Http::response([
                'name' => 'Ir. Hendra Gunawan',
                'job_title' => 'Direktur Utama',
                'company_name' => 'PT Cipta Sarana Mandiri',
                'phone' => '081234567890',
                'email' => 'hendra@ciptasarana.co.id',
                'address' => 'Kawasan Niaga Terpadu Blok C-4, Jakarta Selatan',
                'website' => 'https://ciptasarana.co.id',
                'confidence_score' => 0.95,
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kartu_nama.jpg', 600, 400);

        $response = $this->actingAs($this->user)
            ->postJson(route('staf_riset_data.lead.scan_kartu'), [
                'image' => $file,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Ir. Hendra Gunawan',
                    'company_name' => 'PT Cipta Sarana Mandiri',
                    'phone' => '081234567890',
                    'email' => 'hendra@ciptasarana.co.id',
                ],
            ]);
    }

    public function test_scan_business_card_validates_image()
    {
        $response = $this->actingAs($this->user)
            ->postJson(route('staf_riset_data.lead.scan_kartu'), [
                'image' => 'bukan_file_gambar',
            ]);

        $response->assertStatus(422);
    }
}

