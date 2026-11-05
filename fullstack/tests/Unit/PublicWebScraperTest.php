<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\User;
use App\Services\LeadDiscovery\PublicWebLeadScraper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicWebScraperTest extends TestCase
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

    public function test_scraper_respects_robots_txt_disallow_all()
    {
        Http::fake([
            'https://private-site.com/robots.txt' => Http::response("User-agent: *\nDisallow: /\n", 200),
        ]);

        $scraper = new PublicWebLeadScraper();
        $allowed = $scraper->isAllowedByRobotsTxt('https://private-site.com/profile');

        $this->assertFalse($allowed);

        $result = $scraper->scrapeAndStage('https://private-site.com/profile', $this->brand->id, $this->user->id);
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('robots.txt', $result['error']);
    }

    public function test_scraper_extracts_public_business_info_when_allowed()
    {
        Http::fake([
            'https://public-kontraktor.co.id/robots.txt' => Http::response("User-agent: *\nDisallow: /admin\n", 200),
            'https://public-kontraktor.co.id/kontak' => Http::response('
                <!DOCTYPE html>
                <html>
                <head>
                    <title>PT Mega Konstruksi Sejahtera | Jasa Konstruksi Gedung</title>
                    <meta name="description" content="Kontraktor bangunan dan infrastruktur terbaik di Jawa Timur.">
                </head>
                <body>
                    <p>Hubungi kantor pemasaran kami: 081234567899 atau telp 031-5544332</p>
                    <p>Email: info@megakonstruksi.co.id</p>
                </body>
                </html>
            ', 200),
        ]);

        $scraper = new PublicWebLeadScraper();
        $result = $scraper->scrapeAndStage('https://public-kontraktor.co.id/kontak', $this->brand->id, $this->user->id);

        $this->assertTrue($result['success']);

        $this->assertDatabaseHas('calon_prospek_pencarian', [
            'merek_id' => $this->brand->id,
            'nama_bisnis' => 'PT Mega Konstruksi Sejahtera',
            'penyedia' => 'public_web_scraper',
            'status' => 'pending',
        ]);
    }
}

