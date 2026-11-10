<?php

namespace Tests\Feature\ManajerPemasaran;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\PenilaianKualitasPercakapan;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluasiKualitasPercakapanTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private User $csStaff;
    private Brand $brand;
    private Lead $lead;
    private ProspectInteraction $interaction;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Agency Pro',
            'slug' => 'razen-agency-pro',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manager->brands()->attach($this->brand->id);

        $this->csStaff = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'name' => 'Aditya Pratama CS',
            'is_active' => true,
        ]);
        $this->csStaff->brands()->attach($this->brand->id);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'PT Makmur Sentosa',
            'telepon' => '081299887766',
            'status' => 'qualified',
            'ditugaskan_ke_id' => $this->csStaff->id,
        ]);

        $this->interaction = ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'user_id' => $this->csStaff->id,
            'tipe_interaksi' => 'whatsapp',
            'ringkasan' => 'Konsultasi paket pemasaran digital dan garansi leads',
            'waktu_interaksi' => now()->subHours(2),
        ]);
    }

    /** Menguji manajer pemasaran dapat mengakses halaman evaluasi kualitas percakapan (CS-10). */
    public function test_manager_can_view_evaluation_index_page(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.evaluasi_cs.index'));

        $response->assertOk();
        $response->assertSee('Penilaian Kualitas Percakapan');
        $response->assertSee('Tambah Penilaian');
    }

    /** Menguji manajer dapat menyimpan evaluasi kualitas percakapan untuk staf CS (CS-10). */
    public function test_manager_can_evaluate_cs_staff_conversation(): void
    {
        $payload = [
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'interaksi_id' => $this->interaction->id,
            'staf_id' => $this->csStaff->id,
            'tipe_subjek' => 'cs',
            'skor_kecepatan' => 90,
            'skor_ketepatan' => 85,
            'skor_nada' => 95,
            'skor_kepatuhan_klaim' => 90,
            'catatan_pembinaan' => 'Pelayanan sangat santun dan sigap dalam menjawab spesifikasi.',
        ];

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.evaluasi_cs.store'), $payload);

        $response->assertRedirect(route('manajer_pemasaran.evaluasi_cs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('penilaian_kualitas_percakapan', [
            'prospek_id' => $this->lead->id,
            'staf_id' => $this->csStaff->id,
            'tipe_subjek' => 'cs',
            'skor_akhir' => 90,
            'status_pembinaan' => 'sangat_baik',
        ]);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'evaluate_conversation_quality',
        ]);
    }

    /** Menguji evaluasi asisten bot otomatis terhitung dan menandai perlunya pembinaan jika skor rendah (CS-10). */
    public function test_evaluation_for_bot_calculates_coaching_status(): void
    {
        $payload = [
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'interaksi_id' => $this->interaction->id,
            'staf_id' => null,
            'tipe_subjek' => 'bot',
            'skor_kecepatan' => 95,
            'skor_ketepatan' => 50,
            'skor_nada' => 70,
            'skor_kepatuhan_klaim' => 60,
            'catatan_pembinaan' => 'Bot kurang tepat dalam menjelaskan harga sewa truk.',
        ];

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.evaluasi_cs.store'), $payload);

        $response->assertRedirect(route('manajer_pemasaran.evaluasi_cs.index'));

        $this->assertDatabaseHas('penilaian_kualitas_percakapan', [
            'prospek_id' => $this->lead->id,
            'tipe_subjek' => 'bot',
            'skor_akhir' => 69,
            'status_pembinaan' => 'perlu_pembinaan',
        ]);
    }

    /** Menguji validasi skor tidak boleh di luar rentang 1-100. */
    public function test_score_validation_enforces_range(): void
    {
        $payload = [
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'tipe_subjek' => 'cs',
            'skor_kecepatan' => 150, // invalid
            'skor_ketepatan' => 85,
            'skor_nada' => 90,
            'skor_kepatuhan_klaim' => 90,
        ];

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.evaluasi_cs.store'), $payload);

        $response->assertSessionHasErrors(['skor_kecepatan']);
    }
}
