<?php

namespace Tests\Feature\StafCSSales;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectResearch;
use App\Models\ResearchTemplate;
use App\Models\Segment;
use App\Models\SolutionProposal;
use App\Models\User;
use App\Services\DistribusiProspekService;
use App\Services\ProposalMassalService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperasionalCSSalesTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji distribusi prospek otomatis round-robin per brand (CS-03). */
    public function test_distribusi_prospek_otomatis_round_robin_antar_staf_aktif(): void
    {
        $brand = Brand::create(['nama' => 'Brand Solusi A', 'slug' => 'brand-solusi-a', 'is_active' => true]);
        $brandLain = Brand::create(['nama' => 'Brand Solusi B', 'slug' => 'brand-solusi-b', 'is_active' => true]);

        $staff1 = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff1->brands()->attach($brand->id);

        $staff2 = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff2->brands()->attach($brand->id);

        // Staf brand lain tidak boleh mendapat giliran penugasan
        $staffLain = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staffLain->brands()->attach($brandLain->id);

        $service = app(DistribusiProspekService::class);

        $lead1 = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Satu',
            'status' => 'active',
            'ditugaskan_ke_id' => null,
        ]);
        $assigned1 = $service->distribusikanOtomatis($lead1);

        $this->assertNotNull($assigned1);
        $this->assertTrue(in_array($assigned1->id, [$staff1->id, $staff2->id]));
        $this->assertEquals($assigned1->id, $lead1->fresh()->ditugaskan_ke_id);

        $lead2 = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Dua',
            'status' => 'active',
            'ditugaskan_ke_id' => null,
        ]);
        $assigned2 = $service->distribusikanOtomatis($lead2);

        $this->assertNotNull($assigned2);
        // Round robin harus memilih staf yang berbeda karena giliran bergeser
        $this->assertNotEquals($assigned1->id, $assigned2->id);
    }

    /** Menguji pemantauan dan pencatatan respons pertama SLA (CS-05). */
    public function test_pemantauan_dan_pencatatan_respons_pertama_sla(): void
    {
        $brand = Brand::create(['nama' => 'Brand Solusi SLA', 'slug' => 'brand-solusi-sla', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $service = app(DistribusiProspekService::class);

        // Lead baru ditugaskan 10 menit lalu (SLA 120 menit) -> status tepat_waktu
        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Uji SLA',
            'status' => 'active',
            'ditugaskan_ke_id' => $staff->id,
            'waktu_ditugaskan' => Carbon::now()->subMinutes(10),
            'waktu_respons_pertama' => null,
            'status_sla' => 'tepat_waktu',
        ]);

        $status = $service->hitungStatusSla($lead);
        $this->assertEquals('tepat_waktu', $status);

        // Uji fleksibilitas batas SLA via konfigurasi bisnis (misal diset 5 menit)
        config(['smartservice.sla_respons_pertama_menit' => 5]);
        $statusKustom = $service->hitungStatusSla($lead);
        $this->assertEquals('terlambat', $statusKustom);

        // Kembalikan konfigurasi dan catat respons pertama
        config(['smartservice.sla_respons_pertama_menit' => 120]);
        $service->catatResponsPertama($lead, $staff);
        $lead->refresh();

        $this->assertNotNull($lead->waktu_respons_pertama);
        $this->assertEquals('selesai', $lead->status_sla);
    }

    /** Menguji pustaka balasan cepat CRUD dan filter brand (CS-06). */
    public function test_pustaka_balasan_cepat_dapat_dikelola_dan_diakses(): void
    {
        $brand = Brand::create(['nama' => 'Brand Solusi Cepat', 'slug' => 'brand-solusi-cepat', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        // Buat balasan cepat via POST request
        $response = $this->actingAs($staff)->post(route('staf_cs_sales.balasan_cepat.store'), [
            'judul' => 'Salam Pembuka WhatsApp',
            'kategori' => 'Pembuka',
            'isi_pesan' => 'Halo Kak, terima kasih telah menghubungi Smart Service!',
            'merek_id' => $brand->id,
            'apakah_aktif' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('balasan_cepat', [
            'judul' => 'Salam Pembuka WhatsApp',
            'dibuat_oleh_id' => $staff->id,
        ]);

        // Cek endpoint json
        $jsonResponse = $this->actingAs($staff)->getJson(route('staf_cs_sales.balasan_cepat.json'));
        $jsonResponse->assertOk();
        $jsonResponse->assertJsonFragment(['judul' => 'Salam Pembuka WhatsApp']);
    }

    /** Menguji command penanganan otomatis proposal kedaluwarsa (PR-08). */
    public function test_command_proposal_kedaluwarsa_mengubah_status_proposal_terlewat(): void
    {
        $brand = Brand::create(['nama' => 'Brand Solusi Prop', 'slug' => 'brand-solusi-prop', 'is_active' => true]);
        $lead = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Proposal Test',
            'status' => 'active',
        ]);

        // Proposal yang sudah lewat batas berlaku
        $proposalKedaluwarsa = SolutionProposal::create([
            'merek_id' => $brand->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-TEST-001',
            'title' => 'Proposal Kedaluwarsa',
            'status' => 'presented',
            'proposal_date' => Carbon::now()->subDays(40),
            'valid_until' => Carbon::now()->subDays(5),
            'total_amount' => 1000000,
        ]);

        // Proposal yang masih berlaku
        $proposalAktif = SolutionProposal::create([
            'merek_id' => $brand->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-TEST-002',
            'title' => 'Proposal Aktif',
            'status' => 'presented',
            'proposal_date' => Carbon::now()->subDays(5),
            'valid_until' => Carbon::now()->addDays(20),
            'total_amount' => 2000000,
        ]);

        // Jalankan artisan command
        $this->artisan('proposal:cek-kedaluwarsa')->assertSuccessful();

        $this->assertEquals('expired', $proposalKedaluwarsa->fresh()->status);
        $this->assertEquals('presented', $proposalAktif->fresh()->status);
    }

    /** Menguji pembuatan proposal massal berdasarkan segmen prospek (PR-09). */
    public function test_pembuatan_proposal_massal_berdasarkan_segmen(): void
    {
        $brand = Brand::create(['nama' => 'Brand Segmen Test', 'slug' => 'brand-segmen-test', 'is_active' => true]);
        $staff = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staff->brands()->attach($brand->id);

        $segment = Segment::create([
            'merek_id' => $brand->id,
            'nama' => 'Segmen Korporasi',
            'slug' => 'segmen-korporasi',
            'is_active' => true,
        ]);

        $lead1 = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Segmen 1',
            'status' => 'active',
        ]);
        $lead2 = Lead::create([
            'merek_id' => $brand->id,
            'name' => 'Lead Segmen 2',
            'status' => 'active',
        ]);
        $segment->leads()->attach([$lead1->id, $lead2->id]);

        $template = ResearchTemplate::create([
            'scope_type' => 'global',
            'code' => 'TPL-MASSAL-01',
            'title' => 'Template Massal Test',
            'version' => 1,
            'is_active' => true,
            'created_by' => $staff->id,
        ]);

        $productType = \App\Models\ProductType::create(['merek_id' => $brand->id, 'nama' => 'Layanan Solusi', 'slug' => 'layanan-solusi']);
        $product = \App\Models\Product::create(['merek_id' => $brand->id, 'tipe_produk_id' => $productType->id, 'nama' => 'Paket Massal', 'slug' => 'paket-massal', 'status' => 'active', 'harga' => 1500000]);

        // Berikan riset berstatus approved untuk lead1 beserta rekomendasi produk aktif
        $riset = ProspectResearch::create([
            'merek_id' => $brand->id,
            'lead_id' => $lead1->id,
            'template_id' => $template->id,
            'analyst_user_id' => $staff->id,
            'research_number' => 'RES-MASSAL-001',
            'title' => 'Riset Kebutuhan Lead 1',
            'research_date' => now()->toDateString(),
            'status' => 'approved',
        ]);
        $riset->productRecommendations()->create([
            'merek_id' => $brand->id,
            'product_id' => $product->id,
            'match_reason' => 'Sesuai kebutuhan',
        ]);

        $service = app(ProposalMassalService::class);
        $result = $service->generateForSegment($segment, [
            'title' => 'Proposal Massal Segmen A',
            'valid_days' => 30,
        ], $staff);

        $this->assertEquals(1, $result['berhasil']);
        $this->assertDatabaseHas('proposal_solusi', [
            'prospek_id' => $lead1->id,
            'status' => 'draft',
        ]);
    }
}
