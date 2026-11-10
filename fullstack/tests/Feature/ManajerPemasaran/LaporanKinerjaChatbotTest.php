<?php

namespace Tests\Feature\ManajerPemasaran;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanKinerjaChatbotTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Brand $brand;
    private Lead $lead;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Agency AI',
            'slug' => 'razen-agency-ai',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manager->brands()->attach($this->brand->id);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Bpk. Ahmad Fauzi',
            'telepon' => '081234567890',
            'status' => 'new',
        ]);

        // 1. Percakapan selesai otomatis oleh bot
        ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'tipe_interaksi' => 'whatsapp',
            'kanal' => 'whatsapp_bot',
            'ringkasan' => 'Menjawab pertanyaan brosur paket umroh 2026 secara otomatis',
            'waktu_interaksi' => now()->subDay(),
        ]);

        // 2. Percakapan eskalasi serah-terima ke manusia
        ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'tipe_interaksi' => 'whatsapp',
            'kanal' => 'whatsapp_bot',
            'user_id' => $this->manager->id,
            'ringkasan' => 'Serah terima penanganan ke staf CS karena negosiasi diskon',
            'waktu_interaksi' => now()->subHours(5),
        ]);
    }

    /** Menguji manajer pemasaran dapat mengakses halaman laporan kinerja chatbot (DB-03). */
    public function test_manager_can_view_chatbot_performance_report(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.laporan.chatbot.index'));

        $response->assertOk();
        $response->assertSee('Laporan Kinerja Chatbot AI');
        $response->assertSee('Total Percakapan Bot');
        $response->assertSee('Selesai Tanpa Manusia');
        $response->assertSee('Tingkat Serah-Terima (CS)');
    }

    /** Menguji ekspor CSV laporan kinerja chatbot mengembalikan file unduhan valid (DB-03). */
    public function test_manager_can_export_chatbot_performance_csv(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.laporan.chatbot.export'));

        $response->assertOk();
        $this->assertTrue($response->headers->get('content-type') === 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
    }
}
