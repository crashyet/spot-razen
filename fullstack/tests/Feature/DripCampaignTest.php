<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\DripCampaign;
use App\Models\DripParticipant;
use App\Models\DripStep;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use App\Services\DripService;
use App\Services\OutboundGateway;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DripCampaignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Set fixed test time to 11:00 WIB (inside working hours)
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 11, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createDripFixture(): array
    {
        $brand = Brand::create([
            'nama' => 'Razen Agency',
            'slug' => 'razen-agency',
            'apakah_aktif' => true,
        ]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Hendra Setiawan',
            'telepon' => '081233445566',
            'telepon_ternormalisasi' => '6281233445566',
            'email' => 'hendra@example.com',
            'status' => 'proposal',
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        $proposal = SolutionProposal::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'nomor_proposal' => 'PROP-DRIP-001',
            'judul' => 'Penawaran Solusi CRM WhatsApp',
            'versi' => 1,
            'status' => 'presented',
            'total_harga' => 5000000,
            'persentase_dp' => 30.00,
        ]);

        $campaign = DripCampaign::create([
            'merek_id' => $brand->id,
            'nama' => 'Follow-up Penawaran Proposal CRM',
            'slug' => 'follow-up-proposal-crm',
            'pemicu' => 'proposal_sent',
            'apakah_aktif' => true,
        ]);

        $step1 = DripStep::create([
            'urutan_drip_id' => $campaign->id,
            'nomor_langkah' => 1,
            'jeda_hari' => 1,
            'jeda_jam' => 0,
            'template_pesan' => 'Halo Kak {nama}, bagaimana pertimbangan proposal {link_proposal} dari {merek}?',
            'apakah_aktif' => true,
        ]);

        $step2 = DripStep::create([
            'urutan_drip_id' => $campaign->id,
            'nomor_langkah' => 2,
            'jeda_hari' => 3,
            'jeda_jam' => 0,
            'template_pesan' => 'Halo Kak {nama}, kami menyediakan diskon DP khusus jika disetujui minggu ini: {link_proposal}',
            'apakah_aktif' => true,
        ]);

        return compact('brand', 'lead', 'proposal', 'campaign', 'step1', 'step2');
    }

    /** Menguji pendaftaran prospek ke alur drip dan penetapan jadwal langkah pertama (BC-05). */
    public function test_daftarkan_prospek_ke_alur_drip_terjadwal(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];
        $campaign = $fixture['campaign'];

        $service = app(DripService::class);
        $participant = $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        $this->assertNotNull($participant);
        $this->assertEquals('active', $participant->status);
        $this->assertEquals(0, $participant->langkah_saat_ini);
        $this->assertEquals($campaign->id, $participant->urutan_drip_id);

        // Jadwal pertama harus 1 hari dari sekarang (29 Oktober 2026 11:00)
        $expectedSchedule = Carbon::create(2026, 10, 29, 11, 0, 0, 'Asia/Jakarta');
        $this->assertEquals($expectedSchedule->toDateTimeString(), $participant->jadwal_eksekusi_berikutnya->setTimezone('Asia/Jakarta')->toDateTimeString());

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'enroll_drip_participant',
            'tipe_entitas' => Lead::class,
            'id_entitas' => $lead->id,
        ]);
    }

    /** Menguji eksekusi langkah 1 drip saat jadwal tiba dan pembentukan jadwal langkah 2 (BC-05, Aturan Emas #2). */
    public function test_eksekusi_langkah_drip_dan_lanjut_ke_jadwal_berikutnya(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];

        $service = app(DripService::class);
        $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        // Majukan waktu 1 hari ke depan agar jadwal eksekusi tercapai
        Carbon::setTestNow(Carbon::create(2026, 10, 29, 11, 0, 0, 'Asia/Jakarta'));

        // Mock OutboundGateway untuk memverifikasi pesan langkah 1 terkirim dengan placeholder yang terisi
        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->withArgs(function ($recipientLead, $channel, $message, $options) use ($lead, $proposal) {
                return $recipientLead->id === $lead->id
                    && $channel === 'whatsapp'
                    && str_contains($message, 'Halo Kak Hendra Setiawan')
                    && str_contains($message, $proposal->getPublicUrl())
                    && str_contains($message, 'Razen Agency');
            })
            ->andReturn([
                'success' => true,
                'message' => 'Pesan drip langkah #1 terkirim.',
                'log_id' => 888,
            ]);

        $service = app(DripService::class);
        $result = $service->prosesLangkahTerjadwal();

        $this->assertEquals(1, $result['diproses']);
        $this->assertEquals(1, $result['terkirim']);

        $participant = DripParticipant::where('prospek_id', $lead->id)->first();
        $this->assertEquals(1, $participant->langkah_saat_ini);
        $this->assertEquals('active', $participant->status);

        // Jadwal langkah 2 dijadwalkan 3 hari setelah langkah 1 (1 November 2026 11:00)
        $expectedScheduleStep2 = Carbon::create(2026, 11, 1, 11, 0, 0, 'Asia/Jakarta');
        $this->assertEquals($expectedScheduleStep2->toDateTimeString(), $participant->jadwal_eksekusi_berikutnya->setTimezone('Asia/Jakarta')->toDateTimeString());
    }

    /** Menguji penyelesaian alur drip ketika langkah terakhir telah terkirim (BC-05). */
    public function test_drip_selesai_ketika_seluruh_langkah_terkirim(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];

        $service = app(DripService::class);
        $participant = $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        // Langsung simulasikan peserta sudah di langkah 1 dan menunggu langkah 2
        $participant->update([
            'langkah_saat_ini' => 1,
            'jadwal_eksekusi_berikutnya' => now()->subMinute(),
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Pesan drip langkah #2 terkirim.',
                'log_id' => 889,
            ]);

        $service = app(DripService::class);
        $result = $service->prosesLangkahTerjadwal();

        $this->assertEquals(1, $result['terkirim']);
        $participant->refresh();
        $this->assertEquals(2, $participant->langkah_saat_ini);
        $this->assertEquals('completed', $participant->status);
        $this->assertNull($participant->jadwal_eksekusi_berikutnya);
        $this->assertNotNull($participant->selesai_pada);
    }

    /** Menguji Auto-Stop seketika jika prospek membalas pesan WhatsApp (BC-05). */
    public function test_auto_stop_saat_prospek_membalas_pesan_masuk(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];

        $service = app(DripService::class);
        $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        $participant = DripParticipant::where('prospek_id', $lead->id)->first();
        $this->assertEquals('active', $participant->status);

        // Simulasikan pesan balasan masuk dari pelanggan via WhatsApp Webhook
        $payload = [
            'event' => 'messages.upsert',
            'data' => [
                'text' => 'Halo, penawarannya menarik, bisa jadwalkan demo besok?',
                'key' => [
                    'remoteJid' => "{$lead->telepon_ternormalisasi}@s.whatsapp.net",
                    'fromMe' => false,
                    'id' => 'MSG-REPLY-01',
                ],
                'pushName' => 'Hendra Setiawan',
            ],
        ];

        $response = $this->postJson(route('api.webhook.whatsapp'), $payload);
        $response->assertOk();

        // Alur drip wajib otomatis gugur (stopped_replied)
        $participant->refresh();
        $this->assertEquals('stopped_replied', $participant->status);
        $this->assertNull($participant->jadwal_eksekusi_berikutnya);
        $this->assertNotNull($participant->selesai_pada);

        // Majukan waktu ke jadwal drip, pastikan tidak ada pengiriman pesan lagi
        Carbon::setTestNow(Carbon::create(2026, 10, 29, 11, 0, 0, 'Asia/Jakarta'));
        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldNotReceive('kirimPesan');

        $result = $service->prosesLangkahTerjadwal();
        $this->assertEquals(0, $result['diproses']);
        $this->assertEquals(0, $result['terkirim']);
    }

    /** Menguji Auto-Stop seketika jika prospek melakukan pembayaran lunas via Duitku (BC-05). */
    public function test_auto_stop_saat_prospek_melakukan_pembayaran_lunas(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];
        $brand = $fixture['brand'];

        $productType = ProductType::create(['merek_id' => $brand->id, 'nama' => 'Paket', 'slug' => 'paket']);
        $product = Product::create(['merek_id' => $brand->id, 'tipe_produk_id' => $productType->id, 'nama' => 'CRM WA', 'slug' => 'crm-wa', 'status' => 'active']);

        $service = app(DripService::class);
        $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        $order = Order::create([
            'nomor_pesanan' => 'ORD-DRIP-PAID-01',
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'proposal_solusi_id' => $proposal->id,
            'produk_id' => $product->id,
            'total_harga' => 1500000,
            'status' => 'menunggu_pembayaran',
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')->andReturn(['success' => true]);

        $merchantCode = config('services.duitku.merchant_code', 'DS36573');
        $apiKey = config('services.duitku.api_key', '02b6b330f5f9e502c72151458f0ac96a');
        $amount = '1500000';
        $signature = md5($merchantCode . $amount . $order->nomor_pesanan . $apiKey);

        $payload = [
            'merchantCode' => $merchantCode,
            'amount' => $amount,
            'merchantOrderId' => $order->nomor_pesanan,
            'resultCode' => '00',
            'reference' => 'DUITKU-REF-DRIP-PAID',
            'paymentCode' => 'QRIS',
            'signature' => $signature,
        ];

        $this->post(route('api.payment.duitku.callback'), $payload)->assertOk();

        $participant = DripParticipant::where('prospek_id', $lead->id)->first();
        $this->assertEquals('stopped_paid', $participant->status);
    }

    /** Menguji Auto-Stop saat prospek mengirim kata kunci STOP/opt-out (BC-05). */
    public function test_auto_stop_saat_prospek_mengirim_stop_opt_out(): void
    {
        $fixture = $this->createDripFixture();
        $lead = $fixture['lead'];
        $proposal = $fixture['proposal'];

        $service = app(DripService::class);
        $service->daftarkanProspek($lead, 'proposal_sent', $proposal);

        // Pelanggan membalas STOP
        $payload = [
            'event' => 'messages.upsert',
            'data' => [
                'text' => 'STOP',
                'key' => [
                    'remoteJid' => "{$lead->telepon_ternormalisasi}@s.whatsapp.net",
                    'fromMe' => false,
                    'id' => 'MSG-OPT-OUT-01',
                ],
                'pushName' => 'Hendra Setiawan',
            ],
        ];

        $this->postJson(route('api.webhook.whatsapp'), $payload)->assertOk();

        $participant = DripParticipant::where('prospek_id', $lead->id)->first();
        $this->assertEquals('stopped_opt_out', $participant->status);
    }

    /** Menguji eksekusi artisan command drip:process (BC-05). */
    public function test_command_artisan_drip_process_berjalan_sukses(): void
    {
        $this->artisan('drip:process')
            ->expectsOutputToContain('Memulai pemrosesan alur pesan otomatis')
            ->expectsOutputToContain('Pemrosesan selesai:')
            ->assertSuccessful();
    }
}
