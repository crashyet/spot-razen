<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BroadcastCampaign;
use App\Models\BroadcastRecipient;
use App\Models\Lead;
use App\Models\User;
use App\Services\BroadcastWarmupService;
use App\Services\OutboundGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BroadcastAbTest extends TestCase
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
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->user->brands()->attach($this->brand->id);
        \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 11, 8, 10, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        \Carbon\Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_can_create_broadcast_campaign_with_ab_testing_configuration()
    {
        $response = $this->actingAs($this->user)->post(route('manajer_pemasaran.broadcast.store'), [
            'merek_id' => $this->brand->id,
            'nama' => 'Uji Coba Promo Akhir Tahun',
            'kanal' => 'whatsapp',
            'pesan' => 'Halo {nama}, promo akhir tahun diskon 20%!',
            'apakah_ab_test' => 1,
            'subjek_a' => 'Diskon 20% Khusus Anda',
            'pesan_a' => 'Halo {nama}, varian A diskon 20%!',
            'subjek_b' => 'Gratis Konsultasi 1 Bulan',
            'pesan_b' => 'Halo {nama}, varian B free consultation!',
            'rasio_varian_a' => 50,
        ]);

        $response->assertSessionHasNoErrors();

        $campaign = BroadcastCampaign::where('nama', 'Uji Coba Promo Akhir Tahun')->first();
        $this->assertNotNull($campaign);
        $this->assertTrue($campaign->apakah_ab_test);
        $this->assertEquals('Halo {nama}, varian B free consultation!', $campaign->pesan_b);
        $this->assertEquals(50, $campaign->rasio_varian_a);
    }

    public function test_ab_testing_splits_recipients_into_variant_a_and_variant_b()
    {
        // Buat 4 lead dengan izin WhatsApp sah
        for ($i = 1; $i <= 4; $i++) {
            Lead::create([
                'merek_id' => $this->brand->id,
                'nama' => "Lead {$i}",
                'telepon' => "08123456789{$i}",
                'telepon_ternormalisasi' => "628123456789{$i}",
                'status' => 'new',
                'status_persetujuan_whatsapp' => 'granted',
                'is_whatsapp_valid' => true,
            ]);
        }

        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'nama' => 'Kampanye Split A/B Test',
            'kanal' => 'whatsapp',
            'pesan' => 'Default message',
            'apakah_ab_test' => true,
            'pesan_a' => 'Pesan A untuk {nama}',
            'pesan_b' => 'Pesan B untuk {nama}',
            'rasio_varian_a' => 50,
            'status' => 'draf',
        ]);

        $service = app(BroadcastWarmupService::class);
        $result = $service->siapkanPenerima($campaign);

        $this->assertEquals(4, $result['lolos']);

        $countA = $campaign->recipients()->where('varian_ab', 'A')->count();
        $countB = $campaign->recipients()->where('varian_ab', 'B')->count();

        $this->assertEquals(2, $countA);
        $this->assertEquals(2, $countB);
    }

    public function test_ab_metrics_calculation_and_winner_identification()
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'nama' => 'Evaluasi Pemenang A/B',
            'kanal' => 'whatsapp',
            'pesan' => 'Default',
            'apakah_ab_test' => true,
            'subjek_a' => 'Subjek A',
            'pesan_a' => 'Pesan A',
            'subjek_b' => 'Subjek B',
            'pesan_b' => 'Pesan B',
            'status' => 'berjalan',
        ]);

        $leadA = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Lead A',
            'telepon' => '081200000001',
            'status' => 'qualified',
        ]);

        $leadB = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Lead B',
            'telepon' => '081200000002',
            'status' => 'qualified',
        ]);

        // Recipient Varian A: terkirim tapi tidak dibalas
        BroadcastRecipient::create([
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $leadA->id,
            'nomor_tujuan' => $leadA->telepon,
            'varian_ab' => 'A',
            'status' => 'terkirim',
            'apakah_dibalas' => false,
        ]);

        // Recipient Varian B: terkirim dan dibalas
        BroadcastRecipient::create([
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $leadB->id,
            'nomor_tujuan' => $leadB->telepon,
            'varian_ab' => 'B',
            'status' => 'terkirim',
            'apakah_dibalas' => true,
            'dibalas_pada' => now(),
        ]);

        $metrics = $campaign->hitungMetrikAb();

        $this->assertTrue($metrics['is_ab_test']);
        $this->assertEquals(0.0, $metrics['varian_a']['tingkat_balasan']);
        $this->assertEquals(100.0, $metrics['varian_b']['tingkat_balasan']);
    }
}
