<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\LeadBusiness;
use App\Models\User;
use App\Services\PengayaanDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PengayaanDataTest extends TestCase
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

    public function test_enrich_business_extracts_social_media_and_metadata()
    {
        Http::fake([
            'https://kontraktor-jaya.co.id*' => Http::response('
                <!DOCTYPE html>
                <html>
                <head><title>PT Kontraktor Jaya Abadi</title></head>
                <body>
                    <p>Ikuti kami di medsos:
                        <a href="https://linkedin.com/company/kontraktor-jaya">LinkedIn</a>
                        <a href="https://instagram.com/kontraktorjaya">Instagram</a>
                    </p>
                    <p>Jam Operasional: Senin - Jumat 08:00 - 17:00 WIB</p>
                    <p>Kami memiliki 35 karyawan berpengalaman.</p>
                </body>
                </html>
            ', 200),
        ]);

        $business = LeadBusiness::create([
            'merek_id' => $this->brand->id,
            'nama' => 'PT Kontraktor Jaya Abadi',
            'situs_web' => 'https://kontraktor-jaya.co.id',
            'kota' => 'Jakarta',
        ]);

        $service = new PengayaanDataService();
        $result = $service->enrichBusiness($business);

        $this->assertTrue($result['success']);
        $business->refresh();

        $this->assertNotNull($business->data_pengayaan);
        $this->assertEquals('public_web_and_directory', $business->data_pengayaan['sumber']);
        $this->assertNotNull($business->data_pengayaan['tanggal']);
        $this->assertEquals('https://linkedin.com/company/kontraktor-jaya', $business->data_pengayaan['media_sosial']['linkedin']);
        $this->assertEquals('https://instagram.com/kontraktorjaya', $business->data_pengayaan['media_sosial']['instagram']);
    }

    public function test_enrich_business_never_overwrites_manually_filled_fields()
    {
        Http::fake([
            'https://baja-sentosa.co.id*' => Http::response('<html><body>30 karyawan</body></html>', 200),
        ]);

        $business = LeadBusiness::create([
            'merek_id' => $this->brand->id,
            'nama' => 'CV Baja Sentosa',
            'situs_web' => 'https://baja-sentosa.co.id',
            'skala' => 'kecil', // Diisi manual oleh staf
            'kategori_industri' => 'Supplier Material Khusus', // Diisi manual
        ]);

        // Tandai sebagai manual
        $business->markFieldAsManual('skala');
        $business->markFieldAsManual('kategori_industri');
        $business->save();

        $service = new PengayaanDataService();
        $service->enrichBusiness($business);

        $business->refresh();

        // Bidang manual tidak boleh berubah
        $this->assertEquals('kecil', $business->skala);
        $this->assertEquals('Supplier Material Khusus', $business->kategori_industri);
    }
}

