<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Services\OutboundGateway;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OutboundGatewayTest extends TestCase
{
    use RefreshDatabase;

    protected OutboundGateway $gateway;
    protected Brand $brand;
    protected Lead $lead;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gateway = app(OutboundGateway::class);

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Ahmad Dani',
            'telepon' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'status' => 'new',
            'status_persetujuan_whatsapp' => 'granted',
        ]);
    }

    /** Menguji nomor dalam daftar pemblokiran global langsung ditolak (SG-07, BC-07). */
    public function test_boleh_kirim_rejects_globally_blocked_number(): void
    {
        GlobalBlock::create([
            'tipe_blokir' => 'whatsapp',
            'nilai_pengenal' => '6281234567890',
            'alasan' => 'Permintaan komplain pengguna stop',
        ]);

        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp');

        $this->assertFalse($result['allowed']);
        $this->assertEquals('GLOBAL_BLOCKED', $result['code']);
    }

    /** Menguji deteksi kata kunci opt-out STOP menolak pengiriman. */
    public function test_boleh_kirim_rejects_stop_keyword_in_content(): void
    {
        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp', 'Tolong STOP kirim pesan.');

        $this->assertFalse($result['allowed']);
        $this->assertEquals('OPT_OUT_DETECTED', $result['code']);
    }

    /** Menguji pesan keluar tanpa consent ditolak jika bukan balasan langsung (AK-03). */
    public function test_boleh_kirim_rejects_unconsented_outbound_broadcast(): void
    {
        $unconsentedLead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Budi Santoso',
            'telepon' => '089911223344',
            'telepon_ternormalisasi' => '6289911223344',
            'status' => 'new',
            'status_persetujuan_whatsapp' => 'unverified',
        ]);

        // Outbound biasa (bukan reply)
        $result = $this->gateway->boleh_kirim($unconsentedLead, 'whatsapp', 'Pesan Promo', false);

        $this->assertFalse($result['allowed']);
        $this->assertEquals('NO_CONSENT', $result['code']);
    }

    /** Menguji pesan balasan langsung diizinkan merespons pertanyaan inbound (Customer Care). */
    public function test_boleh_kirim_allows_customer_initiated_reply(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 14, 0, 0, 'Asia/Jakarta'));

        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp', 'Halo Kak, ada yang bisa dibantu?', true);

        $this->assertTrue($result['allowed']);
        $this->assertEquals('ALLOWED', $result['code']);
    }

    /** Menguji pengiriman di luar jam kerja (08.00–20.00 WIB) ditolak untuk pesan outbound broadcast. */
    public function test_boleh_kirim_rejects_outside_operating_hours(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 23, 30, 0, 'Asia/Jakarta'));

        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp', 'Pesan Malam', false);

        $this->assertFalse($result['allowed']);
        $this->assertEquals('OUTSIDE_OPERATING_HOURS', $result['code']);
    }

    /** Menguji batas kuota harian WhatsApp menolak pengiriman jika kuota terlampaui (BC-07). */
    public function test_boleh_kirim_rejects_when_daily_quota_exceeded(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 11, 0, 0, 'Asia/Jakarta'));

        $instance = config('services.wa_service.default_instance', 'razen_main');
        $today = Carbon::today()->format('Y-m-d');
        Cache::put("outbound:wa_count:{$instance}:{$today}", 500, 3600);

        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp', 'Pesan', false);

        $this->assertFalse($result['allowed']);
        $this->assertEquals('DAILY_QUOTA_EXCEEDED', $result['code']);
    }

    /** Menguji kirimPesan berhasil mengirim via wa-service dan mencatat interaksi prospek. */
    public function test_kirim_pesan_sends_via_service_and_logs_interaction(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 10, 0, 0, 'Asia/Jakarta'));

        Http::fake([
            '*/message/sendText/*' => Http::response([
                'status' => 'SENT',
                'messageId' => 'MSG-12345',
            ], 200),
        ]);

        $result = $this->gateway->kirimPesan($this->lead, 'whatsapp', 'Halo Kak Dani!', [
            'is_reply' => true,
            'sender_name' => 'CS Razen',
        ]);

        $this->assertTrue($result['success']);
        $this->assertEquals('SENT', $result['code']);

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $this->lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => 'CS Razen',
            'ringkasan' => 'Pesan Keluar (WA): Halo Kak Dani!',
        ]);
    }

    /** Menguji metode isWithinOperatingHours bekerja sesuai zona waktu dan rentang jam kerja. */
    public function test_is_within_operating_hours(): void
    {
        // 07:59 WIB -> Di luar jam kerja
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 7, 59, 59, 'Asia/Jakarta'));
        $this->assertFalse($this->gateway->isWithinOperatingHours());

        // 08:00 WIB -> Masuk jam kerja
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 8, 0, 0, 'Asia/Jakarta'));
        $this->assertTrue($this->gateway->isWithinOperatingHours());

        // 19:59 WIB -> Masuk jam kerja
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 19, 59, 59, 'Asia/Jakarta'));
        $this->assertTrue($this->gateway->isWithinOperatingHours());

        // 20:00 WIB -> Di luar jam kerja
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 20, 0, 0, 'Asia/Jakarta'));
        $this->assertFalse($this->gateway->isWithinOperatingHours());
    }

    /** Menguji pergantian driver ke Log Driver untuk pengujian tanpa service eksternal. */
    public function test_driver_switching_to_log_driver(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 10, 0, 0, 'Asia/Jakarta'));

        config(['services.wa_service.driver' => 'log']);

        $manager = app(\App\Services\WhatsAppManager::class);
        $gatewayWithLog = new OutboundGateway($manager);

        $result = $gatewayWithLog->kirimPesan($this->lead, 'whatsapp', 'Pesan Test Log Driver', [
            'is_reply' => true,
        ]);

        $this->assertTrue($result['success']);
        $this->assertEquals('SENT', $result['code']);
    }

    /** Menguji pergantian driver ke Meta WhatsApp Business Cloud API Driver (BC-01). */
    public function test_driver_switching_to_meta_cloud_driver(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 10, 0, 0, 'Asia/Jakarta'));

        config([
            'services.wa_service.driver' => 'meta_cloud',
            'services.wa_service.meta_cloud' => [
                'access_token' => 'test-token-meta',
                'phone_number_id' => '10987654321',
                'api_version' => 'v21.0',
            ],
        ]);

        Http::fake([
            'https://graph.facebook.com/v21.0/10987654321/messages' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234567890', 'wa_id' => '6281234567890']],
                'messages' => [['id' => 'wamid.HBgLMjE...']],
            ], 200),
        ]);

        $manager = app(\App\Services\WhatsAppManager::class);
        $gatewayWithMeta = new OutboundGateway($manager);

        $result = $gatewayWithMeta->kirimPesan($this->lead, 'whatsapp', 'Pesan via Official Meta Cloud API', [
            'is_reply' => true,
        ]);

        $this->assertTrue($result['success']);
        $this->assertEquals('SENT', $result['code']);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'graph.facebook.com/v21.0/10987654321/messages') &&
                   $request->hasHeader('Authorization', 'Bearer test-token-meta') &&
                   $request['to'] === '6281234567890';
        });
    }

    /** Menguji penolakan pengiriman jika nomor telah diverifikasi tidak valid di WA (SG-02). */
    public function test_boleh_kirim_rejects_invalid_whatsapp_number(): void
    {
        $this->lead->is_whatsapp_valid = false;
        $this->lead->save();

        $result = $this->gateway->boleh_kirim($this->lead, 'whatsapp');

        $this->assertFalse($result['allowed']);
        $this->assertEquals('INVALID_WHATSAPP_NUMBER', $result['code']);
    }

    /** Menguji validasi nomor WhatsApp real-time dan update kolom is_whatsapp_valid pada lead (SG-02). */
    public function test_validasi_nomor_whatsapp_updates_lead_status(): void
    {
        Http::fake([
            '*/chat/whatsappNumbers/*' => Http::response([
                [
                    'number' => '6281234567890',
                    'exists' => true,
                    'jid' => '6281234567890@s.whatsapp.net',
                ]
            ], 200),
        ]);

        $result = $this->gateway->validasiNomorWhatsApp($this->lead);

        $this->assertTrue($result['registered']);
        $this->assertEquals('6281234567890@s.whatsapp.net', $result['jid']);

        $this->lead->refresh();
        $this->assertTrue($this->lead->is_whatsapp_valid);
    }
}
