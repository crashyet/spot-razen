<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Brand;
use App\Models\KebijakanRetensi;
use App\Models\Lead;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PusatKepatuhanTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji pengelolaan kebijakan retensi data dan dry-run pratinjau (AK-07). */
    public function test_super_admin_kelola_kebijakan_retensi_dan_pratinjau(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $brand = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'apakah_aktif' => true]);

        $postData = [
            'nama' => 'Kebijakan 30 Hari',
            'merek_id' => $brand->id,
            'periode_hari' => 30,
            'tindakan' => 'anonimkan',
            'apakah_aktif' => true,
        ];

        $response = $this->actingAs($superAdmin)->post(route('super_admin.pusat_kepatuhan.kebijakan.store'), $postData);
        $response->assertRedirect();
        $this->assertDatabaseHas('kebijakan_retensi', ['nama' => 'Kebijakan 30 Hari']);

        $kebijakan = KebijakanRetensi::where('nama', 'Kebijakan 30 Hari')->first();

        Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Kadaluarsa',
            'telepon' => '081234567899',
            'email' => 'lama@example.com',
            'status' => 'new',
            'created_at' => now()->subDays(45),
            'updated_at' => now()->subDays(45),
        ]);

        $pratinjauResp = $this->actingAs($superAdmin)->get(route('super_admin.pusat_kepatuhan.index'));
        $pratinjauResp->assertOk();
        $pratinjauResp->assertSee('Kebijakan 30 Hari');
    }

    /** Menguji eksekusi retensi mengecualikan prospek yang memiliki proposal aktif. */
    public function test_eksekusi_retensi_mengecualikan_prospek_dengan_proposal_aktif(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $brand = Brand::create(['nama' => 'Brand Gamma', 'slug' => 'brand-gamma', 'apakah_aktif' => true]);

        $leadDenganProposal = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Ada Proposal',
            'telepon' => '081234567801',
            'email' => 'aktif@example.com',
            'status' => 'proposal',
            'created_at' => now()->subDays(60),
            'updated_at' => now()->subDays(60),
        ]);

        SolutionProposal::create([
            'merek_id' => $brand->id,
            'prospek_id' => $leadDenganProposal->id,
            'nomor_proposal' => 'PROP-2026-001',
            'judul' => 'Solusi Perangkat Lunak',
            'status' => 'approved',
            'total_harga' => 15000000,
            'tanggal_proposal' => now()->toDateString(),
        ]);

        $leadPolos = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Tanpa Proposal',
            'telepon' => '081234567802',
            'email' => 'polos@example.com',
            'status' => 'new',
            'created_at' => now()->subDays(60),
            'updated_at' => now()->subDays(60),
        ]);

        $kebijakan = KebijakanRetensi::create([
            'nama' => 'Retensi Prospek 30 Hari',
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $superAdmin->id,
            'periode_hari' => 30,
            'tindakan' => 'anonimkan',
            'apakah_aktif' => true,
        ]);

        $this->actingAs($superAdmin)->post(route('super_admin.pusat_kepatuhan.kebijakan.eksekusi', $kebijakan));

        $this->assertDatabaseHas('prospek', [
            'id' => $leadDenganProposal->id,
            'nama' => 'Prospek Ada Proposal',
            'email' => 'aktif@example.com',
        ]);

        $this->assertDatabaseHas('prospek', [
            'id' => $leadPolos->id,
            'nama' => "Prospek Teranonymisasi #{$leadPolos->id}",
            'telepon' => null,
        ]);
    }

    /** Menguji command scheduler artisan retensi:jalankan. */
    public function test_artisan_retensi_jalankan(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $brand = Brand::create(['nama' => 'Brand Command', 'slug' => 'brand-command', 'apakah_aktif' => true]);

        KebijakanRetensi::create([
            'nama' => 'Retensi Command 15 Hari',
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $superAdmin->id,
            'periode_hari' => 15,
            'tindakan' => 'anonimkan',
            'apakah_aktif' => true,
        ]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Kadaluarsa Command',
            'telepon' => '081234567898',
            'status' => 'new',
            'created_at' => now()->subDays(30),
            'updated_at' => now()->subDays(30),
        ]);

        $this->artisan('retensi:jalankan')->assertSuccessful();

        $this->assertDatabaseHas('prospek', [
            'id' => $lead->id,
            'nama' => "Prospek Teranonymisasi #{$lead->id}",
            'telepon' => null,
        ]);
    }

    /** Menguji staf biasa ditolak dari akses pusat kepatuhan. */
    public function test_staf_biasa_dilarang_akses_pusat_kepatuhan(): void
    {
        $staf = User::factory()->create(['role' => 'staf_cs_sales']);
        $response = $this->actingAs($staf)->get(route('super_admin.pusat_kepatuhan.index'));
        $response->assertForbidden();
    }
}
