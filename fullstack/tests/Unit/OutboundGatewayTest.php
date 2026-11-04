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
}
