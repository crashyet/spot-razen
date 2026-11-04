<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\BroadcastCampaign;
use App\Models\BroadcastRecipient;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\Segment;
use App\Models\User;
use App\Services\BroadcastWarmupService;
use App\Services\OutboundGateway;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BroadcastWarmupEngineTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-28 10:00:00');

        $this->brand = Brand::create([
            'nama' => 'Razen Studio Testing',
            'slug' => 'razen-studio-testing',
            'kode' => 'RST',
            'deskripsi' => 'Brand untuk pengujian broadcast warmup',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'name' => 'Manajer Pemasaran Test',
            'email' => 'marketing@razen.co.id',
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->manager->brands()->attach($this->brand->id);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Test 1: Pembuatan kampanye broadcast dan pre-filtering calon penerima melalui OutboundGateway (BC-03). */
    public function test_manajer_pemasaran_can_create_broadcast_and_prefilter_recipients(): void
    {
        // 1. Prospek lolos (ada consent WhatsApp)
        $leadLolos = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567891',
            'email' => 'budi@example.com',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'diberikan',
            'persetujuan_whatsapp_pada' => now(),
        ]);

        // 2. Prospek ditolak (tanpa consent WhatsApp)
        $leadTanpaConsent = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Joko Widodo',
            'telepon' => '081234567892',
            'email' => 'joko@example.com',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'belum_diminta',
        ]);

        // 3. Prospek ditolak (masuk global block list)
        $leadDiblokir = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Siti Aminah',
            'telepon' => '081234567893',
            'email' => 'siti@example.com',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'diberikan',
            'persetujuan_whatsapp_pada' => now(),
        ]);

        GlobalBlock::create([
            'tipe_blokir' => 'whatsapp',
            'nilai_pengenal' => '6281234567893',
            'alasan' => 'Permintaan stop pengguna',
            'dibuat_oleh_id' => $this->manager->id,
        ]);

        $response = $this->actingAs($this->manager)->post(route('manajer_pemasaran.broadcast.store'), [
            'merek_id' => $this->brand->id,
            'nama' => 'Broadcast Promo Akhir Tahun',
            'kanal' => 'whatsapp',
            'pesan' => 'Halo {nama}, nikmati penawaran spesial dari {merek}!',
            'kuota_harian' => 50,
            'jeda_min_detik' => 15,
            'jeda_maks_detik' => 45,
            'ambang_gagal_persen' => 3.0,
        ]);

        $response->assertRedirect();

        $campaign = BroadcastCampaign::first();
        $this->assertNotNull($campaign);
        $this->assertEquals('Broadcast Promo Akhir Tahun', $campaign->nama);
        $this->assertEquals('draf', $campaign->status);
        $this->assertEquals(3, $campaign->total_target);
        $this->assertEquals(1, $campaign->total_lolos_filter);
        $this->assertEquals(2, $campaign->total_ditolak_filter);

        // Pastikan penerima tercatat dengan status yang tepat
        $this->assertDatabaseHas('penerima_broadcast', [
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $leadLolos->id,
            'status' => 'menunggu',
        ]);

        $this->assertDatabaseHas('penerima_broadcast', [
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $leadTanpaConsent->id,
            'status' => 'ditolak_filter',
        ]);

        $this->assertDatabaseHas('penerima_broadcast', [
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $leadDiblokir->id,
            'status' => 'ditolak_filter',
        ]);
    }

    /** Test 2: Pengiriman broadcast batch via OutboundGateway dengan update status dan riwayat interaksi (BC-03). */
    public function test_broadcast_processing_sends_messages_via_outbound_gateway_and_records_interaction(): void
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama' => 'Kampanye Berjalan',
            'kanal' => 'whatsapp',
            'pesan' => 'Halo {nama}, selamat datang di {merek}!',
            'status' => 'berjalan',
            'kuota_harian' => 50,
            'jeda_min_detik' => 1,
            'jeda_maks_detik' => 2,
            'ambang_gagal_persen' => 5.0,
        ]);

        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Andi Wijaya',
            'telepon' => '081234567890',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        $recipient = BroadcastRecipient::create([
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $lead->id,
            'nomor_tujuan' => '081234567890',
            'status' => 'menunggu',
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('isWithinOperatingHours')->andReturn(true);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->withArgs(function ($l, $kanal, $pesan, $metadata) use ($lead) {
                return $l->id === $lead->id &&
                       $kanal === 'whatsapp' &&
                       str_contains($pesan, 'Andi Wijaya') &&
                       ($metadata['is_broadcast'] ?? false) === true;
            })
            ->andReturn([
                'success' => true,
                'message' => 'Pesan WhatsApp berhasil dikirim.',
            ]);

        $service = app(BroadcastWarmupService::class);
        $result = $service->prosesBroadcast($campaign, 10);

        $this->assertTrue($result['success']);
        $this->assertEquals(1, $result['terkirim']);
        $this->assertEquals(0, $result['gagal']);
        $this->assertTrue($result['completed']);

        $recipient->refresh();
        $this->assertEquals('terkirim', $recipient->status);
        $this->assertNotNull($recipient->terkirim_pada);

        $campaign->refresh();
        $this->assertEquals(1, $campaign->total_terkirim);
        $this->assertEquals('selesai', $campaign->status);

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
        ]);
    }

    /** Test 3: Circuit Breaker otomatis menghentikan kampanye jika tingkat kegagalan melampaui ambang batas (BC-08). */
    public function test_circuit_breaker_automatically_triggers_when_failure_rate_exceeds_threshold(): void
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama' => 'Kampanye Resiko Tinggi',
            'kanal' => 'whatsapp',
            'pesan' => 'Pesan massal',
            'status' => 'berjalan',
            'kuota_harian' => 100,
            'jeda_min_detik' => 1,
            'jeda_maks_detik' => 1,
            'ambang_gagal_persen' => 3.0, // Ambang gagal 3%
            'total_terkirim' => 8,
            'total_gagal' => 2, // Total diproses = 10, gagal = 20% (> 3%)
        ]);

        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Target Lead',
            'telepon' => '081234567899',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        BroadcastRecipient::create([
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $lead->id,
            'nomor_tujuan' => '081234567899',
            'status' => 'menunggu',
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('isWithinOperatingHours')->andReturn(true);

        $service = app(BroadcastWarmupService::class);
        $result = $service->prosesBroadcast($campaign, 5);

        $this->assertFalse($result['success']);
        $this->assertTrue($result['circuit_breaker']);

        $campaign->refresh();
        $this->assertEquals('dihentikan_circuit_breaker', $campaign->status);
        $this->assertStringContainsString('Circuit Breaker aktif otomatis', $campaign->alasan_jeda);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'circuit_breaker_triggered',
            'tipe_entitas' => BroadcastCampaign::class,
            'id_entitas' => $campaign->id,
        ]);
    }

    /** Test 4: Manajer Pemasaran dapat menjeda dan melanjutkan kampanye broadcast (BC-03). */
    public function test_broadcast_can_be_paused_and_resumed(): void
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama' => 'Kampanye Kontrol',
            'kanal' => 'whatsapp',
            'pesan' => 'Pesan',
            'status' => 'berjalan',
            'kuota_harian' => 50,
        ]);

        // Jeda kampanye
        $responsePause = $this->actingAs($this->manager)->post(route('manajer_pemasaran.broadcast.toggle-pause', $campaign));
        $responsePause->assertRedirect();

        $campaign->refresh();
        $this->assertEquals('dijeda', $campaign->status);

        // Lanjutkan kampanye
        $responseResume = $this->actingAs($this->manager)->post(route('manajer_pemasaran.broadcast.toggle-pause', $campaign));
        $responseResume->assertRedirect();

        $campaign->refresh();
        $this->assertEquals('berjalan', $campaign->status);
    }

    /** Test 5: Artisan command broadcast:process memproses kampanye aktif. */
    public function test_artisan_command_processes_active_broadcast_campaigns(): void
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama' => 'Kampanye Scheduler',
            'kanal' => 'whatsapp',
            'pesan' => 'Halo {nama}',
            'status' => 'berjalan',
            'kuota_harian' => 50,
        ]);

        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Dewi Sartika',
            'telepon' => '081234567888',
            'status' => 'kontak',
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        BroadcastRecipient::create([
            'kampanye_broadcast_id' => $campaign->id,
            'prospek_id' => $lead->id,
            'nomor_tujuan' => '081234567888',
            'status' => 'menunggu',
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('isWithinOperatingHours')->andReturn(true);
        $mockGateway->shouldReceive('kirimPesan')->once()->andReturn([
            'success' => true,
            'message' => 'Terkirim',
        ]);

        $this->artisan('broadcast:process', ['--campaign' => $campaign->id])
            ->assertSuccessful()
            ->expectsOutputToContain('Kampanye #');

        $campaign->refresh();
        $this->assertEquals(1, $campaign->total_terkirim);
    }

    /** Test 6: Broadcast menghormati jam operasional (08:00 - 20:00 WIB) (BC-09). */
    public function test_broadcast_respects_operating_hours(): void
    {
        $campaign = BroadcastCampaign::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama' => 'Kampanye Malam Hari',
            'kanal' => 'whatsapp',
            'pesan' => 'Pesan',
            'status' => 'berjalan',
            'kuota_harian' => 50,
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('isWithinOperatingHours')->andReturn(false);
        $mockGateway->shouldNotReceive('kirimPesan');

        $service = app(BroadcastWarmupService::class);
        $result = $service->prosesBroadcast($campaign);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Di luar jam operasional', $result['message']);
        $this->assertEquals(0, $result['diproses']);
    }
}
