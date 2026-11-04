<?php

namespace Tests\Feature\StafCSSales;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\OutboundGateway;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatInboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Set operating hours to 11:00 WIB so OutboundGateway passes operating hours check
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 11, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Menguji akses ke halaman inbox live chat (CS-01). */
    public function test_staf_cs_dapat_mengakses_halaman_inbox_live_chat(): void
    {
        $brand = Brand::create(['nama' => 'Brand Chat A', 'slug' => 'brand-chat-a', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'status' => 'need_followup',
            'ditugaskan_ke_id' => $staff->id,
        ]);

        ProspectInteraction::create([
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => 'Budi Santoso',
            'ringkasan' => 'Pesan Masuk: Halo, saya tertarik dengan paket umroh',
            'waktu_interaksi' => now(),
            'apakah_selesai' => false,
        ]);

        $response = $this->actingAs($staff)->get(route('staf_cs_sales.inbox.index'));

        $response->assertOk();
        $response->assertViewIs('staf_cs_sales.inbox.index');
        $response->assertSee('Budi Santoso');
        $response->assertSee('paket umroh');
    }

    /** Menguji akses ke thread detail lead tertentu di inbox (CS-01). */
    public function test_staf_cs_dapat_melihat_detail_obrolan_lead(): void
    {
        $brand = Brand::create(['nama' => 'Brand Chat B', 'slug' => 'brand-chat-b', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Siti Rahma',
            'phone' => '08987654321',
            'telepon_ternormalisasi' => '628987654321',
            'status' => 'need_followup',
        ]);

        $response = $this->actingAs($staff)->get(route('staf_cs_sales.inbox.show', $lead->id_publik));

        $response->assertOk();
        $response->assertViewIs('staf_cs_sales.inbox.index');
        $response->assertSee('Siti Rahma');
    }

    /** Menguji endpoint JSON pesan untuk polling / real-time updates (CS-01). */
    public function test_endpoint_json_messages_mengembalikan_riwayat_obrolan(): void
    {
        $brand = Brand::create(['nama' => 'Brand Chat C', 'slug' => 'brand-chat-c', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Ahmad Dani',
            'phone' => '08111222333',
            'telepon_ternormalisasi' => '628111222333',
            'status' => 'need_followup',
        ]);

        ProspectInteraction::create([
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => 'Ahmad Dani',
            'ringkasan' => 'Pesan Masuk: Berapa harga mobil ini?',
            'waktu_interaksi' => now()->subMinutes(5),
            'apakah_selesai' => false,
        ]);

        $response = $this->actingAs($staff)->getJson(route('staf_cs_sales.inbox.messages', $lead->id_publik));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'lead_id' => $lead->id,
        ]);
        $response->assertJsonFragment([
            'is_incoming' => true,
            'ringkasan' => 'Pesan Masuk: Berapa harga mobil ini?',
        ]);
    }

    /** Menguji pengiriman pesan CS via OutboundGateway, update status & SLA (CS-01, Aturan Emas #2). */
    public function test_staf_cs_dapat_mengirim_balasan_via_outbound_gateway_dan_update_sla(): void
    {
        $brand = Brand::create(['nama' => 'Brand Chat D', 'slug' => 'brand-chat-d', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Dewi Lestari',
            'phone' => '081299998888',
            'telepon_ternormalisasi' => '6281299998888',
            'status' => 'need_followup',
            'ditugaskan_ke_id' => $staff->id,
            'waktu_ditugaskan' => now()->subMinutes(15),
            'waktu_respons_pertama' => null,
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        // Interaksi masuk yang memicu need_followup
        $incomingMsg = ProspectInteraction::create([
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => 'Dewi Lestari',
            'ringkasan' => 'Pesan Masuk: Mau tanya ketersediaan stok.',
            'waktu_interaksi' => now()->subMinutes(10),
            'apakah_selesai' => false,
        ]);

        // Mock OutboundGateway agar tidak memanggil WhatsApp gateway fisik
        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Pesan berhasil dikirim via WhatsApp.',
                'log_id' => 999,
            ]);

        $response = $this->actingAs($staff)->post(route('staf_cs_sales.inbox.send', $lead->id_publik), [
            'message' => 'Halo Kak Dewi, stok ready! Mau dikirim hari ini?',
        ]);

        $response->assertRedirect(route('staf_cs_sales.inbox.show', $lead->id_publik));

        $lead->refresh();
        // Pastikan status lead berpindah dari need_followup menjadi qualified
        $this->assertEquals('qualified', $lead->status);
        // Pastikan waktu respons pertama SLA tercatat
        $this->assertNotNull($lead->waktu_respons_pertama);
        $this->assertEquals('selesai', $lead->status_sla);

        // Pastikan interaksi sebelumnya ditandai selesai
        $this->assertTrue((bool)$incomingMsg->fresh()->apakah_selesai);

        // Pastikan ada log audit pengiriman CS
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'send_cs_chat',
            'tipe_entitas' => Lead::class,
            'id_entitas' => $lead->id,
        ]);
    }

    /** Menguji pembaruan status prospek langsung dari header inbox (CS-04). */
    public function test_staf_cs_dapat_memperbarui_status_prospek_dari_inbox(): void
    {
        $brand = Brand::create(['nama' => 'Brand Chat E', 'slug' => 'brand-chat-e', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Fajar Nugraha',
            'phone' => '081333444555',
            'telepon_ternormalisasi' => '6281333444555',
            'status' => 'qualified',
        ]);

        $response = $this->actingAs($staff)->patch(route('staf_cs_sales.inbox.status', $lead->id_publik), [
            'status' => 'negotiation',
            'catatan' => 'Tertarik dengan opsi diskon 10%',
        ]);

        $response->assertRedirect();
        $lead->refresh();
        $this->assertEquals('negotiation', $lead->status);
        $this->assertStringContainsString('Tertarik dengan opsi diskon 10%', (string)$lead->catatan);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'update_lead_status_from_inbox',
            'tipe_entitas' => Lead::class,
            'id_entitas' => $lead->id,
        ]);
    }
}
