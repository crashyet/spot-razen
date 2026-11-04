<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\OutboundGateway;
use App\Services\PengingatTagihanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengingatJatuhTempoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Set test time to 11:00 WIB (within working hours)
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 11, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createOrderFixture(string $orderStatus = 'menunggu_pembayaran', int $jumlahPengingat = 0): array
    {
        $brand = Brand::create([
            'nama' => 'Razen Payment Solutions',
            'slug' => 'razen-payment-solutions',
            'apakah_aktif' => true,
        ]);

        $productType = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Layanan Software',
            'slug' => 'layanan-software',
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Aplikasi Kasir POS',
            'slug' => 'aplikasi-kasir-pos',
            'status' => 'active',
        ]);

        $staff = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Bambang Supriyadi',
            'telepon' => '081299887766',
            'telepon_ternormalisasi' => '6281299887766',
            'email' => 'bambang@example.com',
            'status' => 'qualified',
            'ditugaskan_ke_id' => $staff->id,
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        $order = Order::create([
            'nomor_pesanan' => 'ORD-TEST-REMIND-01',
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'total_harga' => 3500000,
            'status' => $orderStatus,
            'tipe_tagihan' => 'lunas',
            'jatuh_tempo_pada' => now()->addHours(12), // Menjelang jatuh tempo
            'jumlah_pengingat' => $jumlahPengingat,
        ]);

        return compact('brand', 'product', 'staff', 'lead', 'order');
    }

    /** Menguji bahwa pengingat otomatis mengirim pesan WhatsApp untuk pesanan yang mendekati jatuh tempo (OP-05). */
    public function test_pengingat_otomatis_mengirim_pesan_ke_pesanan_menjelang_jatuh_tempo(): void
    {
        $fixture = $this->createOrderFixture();
        $order = $fixture['order'];
        $lead = $fixture['lead'];

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->withArgs(function ($recipientLead, $channel, $message, $options) use ($lead, $order) {
                return $recipientLead->id === $lead->id
                    && $channel === 'whatsapp'
                    && str_contains($message, 'Bambang Supriyadi')
                    && str_contains($message, $order->nomor_pesanan)
                    && str_contains($message, '3.500.000')
                    && str_contains($message, $order->payment_url);
            })
            ->andReturn([
                'success' => true,
                'message' => 'Pengingat tagihan berhasil dikirim.',
                'log_id' => 777,
            ]);

        $service = app(PengingatTagihanService::class);
        $result = $service->kirimPengingatJatuhTempo();

        $this->assertEquals(1, $result['diproses']);
        $this->assertEquals(1, $result['terkirim']);

        $order->refresh();
        $this->assertEquals(1, $order->jumlah_pengingat);
        $this->assertNotNull($order->pengingat_terakhir_pada);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'send_payment_reminder',
            'tipe_entitas' => Order::class,
            'id_entitas' => $order->id,
        ]);

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
        ]);
    }

    /** Menguji bahwa sistem tidak mengirim ulang pengingat jika belum lewat 20 jam dari pengingat sebelumnya (OP-05). */
    public function test_pengingat_otomatis_tidak_mengirim_ulang_dalam_20_jam(): void
    {
        $fixture = $this->createOrderFixture('menunggu_pembayaran', 1);
        $order = $fixture['order'];

        // Pengingat terakhir dikirim 5 jam yang lalu
        $order->update(['pengingat_terakhir_pada' => now()->subHours(5)]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldNotReceive('kirimPesan');

        $service = app(PengingatTagihanService::class);
        $result = $service->kirimPengingatJatuhTempo();

        $this->assertEquals(0, $result['diproses']);
        $this->assertEquals(0, $result['terkirim']);
    }

    /** Menguji bahwa pesanan yang sudah dibayar dilewati dan tidak dikirimkan pengingat (OP-05). */
    public function test_pengingat_otomatis_melewati_pesanan_yang_sudah_lunas(): void
    {
        $this->createOrderFixture('dibayar', 0);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldNotReceive('kirimPesan');

        $service = app(PengingatTagihanService::class);
        $result = $service->kirimPengingatJatuhTempo();

        $this->assertEquals(0, $result['terkirim']);
    }

    /** Menguji bahwa pengingat berhenti setelah mencapai batas maksimal 3 kali (OP-05). */
    public function test_pengingat_otomatis_berhenti_setelah_3_kali(): void
    {
        $fixture = $this->createOrderFixture('menunggu_pembayaran', 3);
        $order = $fixture['order'];
        $order->update(['pengingat_terakhir_pada' => now()->subDays(2)]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldNotReceive('kirimPesan');

        $service = app(PengingatTagihanService::class);
        $result = $service->kirimPengingatJatuhTempo();

        $this->assertEquals(0, $result['diproses']);
        $this->assertEquals(0, $result['terkirim']);
    }

    /** Menguji staf CS dapat mengirimkan pengingat pembayaran manual dari Live Chat CS Inbox (OP-05, CS-01). */
    public function test_staf_cs_dapat_mengirim_pengingat_manual_dari_inbox(): void
    {
        $fixture = $this->createOrderFixture();
        $order = $fixture['order'];
        $lead = $fixture['lead'];
        $staff = $fixture['staff'];

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Pengingat manual terkirim.',
                'log_id' => 778,
            ]);

        $response = $this->actingAs($staff)->post(route('staf_cs_sales.inbox.remind_order', [
            'lead' => $lead->id_publik,
            'order' => $order->id,
        ]));

        $response->assertRedirect();
        $order->refresh();
        $this->assertEquals(1, $order->jumlah_pengingat);
        $this->assertNotNull($order->pengingat_terakhir_pada);
    }

    /** Menguji artisan command pesanan:ingatkan-jatuh-tempo (OP-05). */
    public function test_command_artisan_pesanan_ingatkan_jatuh_tempo_berjalan_sukses(): void
    {
        $this->artisan('pesanan:ingatkan-jatuh-tempo')
            ->expectsOutputToContain('Memulai pemindaian pesanan yang menunggu pembayaran')
            ->expectsOutputToContain('Proses pengingat tagihan selesai:')
            ->assertSuccessful();
    }
}
