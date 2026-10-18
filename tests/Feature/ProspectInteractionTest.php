<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProspectInteractionTest extends TestCase
{
    use RefreshDatabase;

    private User $sales;
    private Brand $brandA;
    private Brand $brandB;
    private Lead $leadA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sales = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $this->brandA = Brand::create(['nama' => 'Brand Interaksi A', 'slug' => 'brand-interaksi-a', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand Interaksi B', 'slug' => 'brand-interaksi-b', 'is_active' => true]);

        $this->sales->brands()->attach($this->brandA->id);

        $this->leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'PT Prospek Komunikasi',
            'stage' => 'qualified',
            'status' => 'active',
            'whatsapp_consent_status' => 'pending',
            'email_consent_status' => 'granted',
        ]);
    }

    /** Memastikan sales dapat mencatat komunikasi telepon manual dengan agenda follow up. */
    public function test_sales_can_record_manual_phone_interaction(): void
    {
        $payload = [
            'lead_id' => $this->leadA->id,
            'interaction_type' => 'phone_call',
            'contact_person_name' => 'Budi Santoso',
            'contact_person_role' => 'Direktur Operasional',
            'interaction_date' => now()->toDateTimeString(),
            'summary' => 'Mendiskusikan penawaran paket awal, prospek meminta demo lanjutan.',
            'prospect_sentiment' => 'positive',
            'next_action' => 'Jadwalkan demo sistem via Zoom',
            'next_follow_up_date' => now()->addDays(2)->toDateString(),
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.komunikasi.store'), $payload);

        $response->assertRedirect();

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $this->leadA->id,
            'tipe_interaksi' => 'phone_call',
            'sentimen_prospek' => 'positive',
            'nama_kontak' => 'Budi Santoso',
            'apakah_selesai' => false,
        ]);
    }

    /** Memastikan penolakan komunikasi WhatsApp jika izin prospek belum diberikan (pending/revoked). */
    public function test_rejects_whatsapp_interaction_when_consent_not_granted(): void
    {
        $payload = [
            'lead_id' => $this->leadA->id,
            'interaction_type' => 'whatsapp_manual',
            'interaction_date' => now()->toDateTimeString(),
            'summary' => 'Mencoba chat WA tanpa persetujuan izin.',
            'prospect_sentiment' => 'neutral',
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.komunikasi.store'), $payload);

        $response->assertSessionHasErrors('interaction_type');
        $this->assertDatabaseCount('interaksi_prospek', 0);
    }

    /** Memastikan komunikasi WhatsApp diizinkan jika status izin prospek adalah granted. */
    public function test_allows_whatsapp_interaction_when_consent_granted(): void
    {
        $this->leadA->update(['whatsapp_consent_status' => 'granted']);

        $payload = [
            'lead_id' => $this->leadA->id,
            'interaction_type' => 'whatsapp_manual',
            'interaction_date' => now()->toDateTimeString(),
            'summary' => 'Mengirimkan brosur via WhatsApp sesuai izin prospek.',
            'prospect_sentiment' => 'positive',
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.komunikasi.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseCount('interaksi_prospek', 1);
    }

    /** Memastikan staf sales dapat menandai rencana tindak lanjut selesai. */
    public function test_sales_can_mark_follow_up_as_completed(): void
    {
        $interaction = ProspectInteraction::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $this->leadA->id,
            'user_id' => $this->sales->id,
            'interaction_type' => 'meeting_online',
            'interaction_date' => now(),
            'summary' => 'Diskusi teknis via Zoom',
            'prospect_sentiment' => 'positive',
            'is_completed' => false,
            'next_action' => 'Kirim materi perbandingan',
            'next_follow_up_date' => now()->addDay()->toDateString(),
        ]);

        $response = $this->actingAs($this->sales)
            ->patch(route('staf_cs_sales.komunikasi.complete', $interaction));

        $response->assertRedirect();
        $this->assertTrue($interaction->fresh()->is_completed);
    }

    /** Memastikan penolakan pencatatan komunikasi pada lead di luar brand yang diotorisasi. */
    public function test_cannot_record_interaction_for_unauthorized_brand(): void
    {
        $leadB = Lead::create([
            'merek_id' => $this->brandB->id,
            'name' => 'PT Brand Lain',
            'stage' => 'qualified',
            'status' => 'active',
        ]);

        $payload = [
            'lead_id' => $leadB->id,
            'interaction_type' => 'phone_call',
            'interaction_date' => now()->toDateTimeString(),
            'summary' => 'Percobaan akses lead brand lain',
            'prospect_sentiment' => 'neutral',
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.komunikasi.store'), $payload);

        $response->assertSessionHasErrors('lead_id');
        $this->assertDatabaseCount('interaksi_prospek', 0);
    }
}
