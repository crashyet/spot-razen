<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProspectResearch;
use App\Models\ResearchNeed;
use App\Models\ResearchScoringWeight;
use App\Models\ResearchSource;
use App\Models\ResearchTemplate;
use App\Models\ResearchTemplateQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProspectResearchTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $stafRiset;
    protected User $manajerPemasaran;
    protected Brand $brandAlpha;
    protected Brand $brandBeta;
    protected Lead $leadAlpha;
    protected Product $productAlpha;
    protected ResearchTemplate $templateGlobal;
    protected ResearchTemplate $templateBeta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandAlpha = Brand::create(['nama' => 'Brand Alpha', 'slug' => 'brand-alpha', 'is_active' => true]);
        $this->brandBeta = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'is_active' => true]);

        $this->superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->stafRiset = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $this->manajerPemasaran = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);

        // Hubungkan staf & manajer ke brand Alpha
        $this->stafRiset->brands()->attach($this->brandAlpha);
        $this->manajerPemasaran->brands()->attach($this->brandAlpha);

        // Produk
        $type = ProductType::create(['name' => 'Software', 'slug' => 'software', 'is_active' => true]);
        $this->productAlpha = Product::create([
            'merek_id' => $this->brandAlpha->id,
            'product_type_id' => $type->id,
            'owner_id' => $this->superAdmin->id,
            'name' => 'ERP Alpha Cloud',
            'slug' => 'erp-alpha-cloud',
            'status' => 'published',
        ]);

        // Lead
        $this->leadAlpha = Lead::create([
            'merek_id' => $this->brandAlpha->id,
            'name' => 'PT Megah Nusantara',
            'email' => 'kontak@megah.co.id',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        // Template Global
        $this->templateGlobal = ResearchTemplate::create([
            'scope_type' => 'global',
            'code' => 'TPL-GLOBAL-TEST',
            'title' => 'Template Global Uji',
            'version' => 1,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);

        ResearchTemplateQuestion::create([
            'template_id' => $this->templateGlobal->id,
            'section_name' => 'Profil Usaha',
            'question_text' => 'Berapa jumlah karyawan tetap?',
            'field_type' => 'text',
            'scoring_factor_key' => 'business_scale',
            'weight_contribution' => 50.00,
            'is_mandatory' => true,
            'order_index' => 1,
        ]);

        // Template Khusus Brand Beta
        $this->templateBeta = ResearchTemplate::create([
            'merek_id' => $this->brandBeta->id,
            'scope_type' => 'brand',
            'code' => 'TPL-BETA-SPECIFIC',
            'title' => 'Template Khusus Beta',
            'version' => 1,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);

        // Bobot Skor Global (Total 100%)
        ResearchScoringWeight::create([
            'scope_type' => 'global',
            'scope_id' => 0,
            'version' => 1,
            'factor_key' => 'business_scale',
            'factor_label' => 'Skala Bisnis',
            'weight_percentage' => 50.00,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);

        ResearchScoringWeight::create([
            'scope_type' => 'global',
            'scope_id' => 0,
            'version' => 1,
            'factor_key' => 'need_alignment',
            'factor_label' => 'Kesesuaian Kebutuhan',
            'weight_percentage' => 50.00,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);
    }

    /** Uji Staf Riset Data dapat melihat daftar riset dan membuat draf baru. */
    public function test_staf_riset_can_create_research_draft(): void
    {
        $response = $this->actingAs($this->stafRiset)->post(route('staf_riset_data.riset.store'), [
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'title' => 'Riset Kebutuhan ERP PT Megah Nusantara',
            'research_date' => '2026-10-17',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('riset_prospek', [
            'prospek_id' => $this->leadAlpha->id,
            'merek_id' => $this->brandAlpha->id,
            'template_riset_id' => $this->templateGlobal->id,
            'status' => 'draft',
            'versi' => 1,
            'apakah_dikunci' => false,
        ]);

        // Memastikan baris jawaban kuesioner template terinisialisasi
        $research = ProspectResearch::first();
        $this->assertDatabaseHas('jawaban_riset', [
            'riset_prospek_id' => $research->id,
            'template_riset_id' => $this->templateGlobal->id,
        ]);
    }

    /** Uji isolasi template antar brand: template khusus Brand B ditolak untuk lead Brand A. */
    public function test_template_isolation_across_brands(): void
    {
        $response = $this->actingAs($this->stafRiset)->post(route('staf_riset_data.riset.store'), [
            'lead_id' => $this->leadAlpha->id, // Brand Alpha
            'template_id' => $this->templateBeta->id, // Template Khusus Brand Beta
            'title' => 'Riset Percobaan Salah Template',
            'research_date' => '2026-10-17',
        ]);

        $response->assertSessionHasErrors('template_id');
        $this->assertDatabaseCount('riset_prospek', 0);
    }

    /** Uji pembaruan analisis, kuesioner, fakta, sumber bukti, dan rekomendasi produk. */
    public function test_update_research_calculates_fit_score_deterministically(): void
    {
        $research = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-TEST-001',
            'title' => 'Riset PT Megah',
            'status' => 'draft',
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'version' => 1,
        ]);

        $question = $this->templateGlobal->questions()->first();

        $response = $this->actingAs($this->stafRiset)->put(route('staf_riset_data.riset.update', $research), [
            'title' => 'Riset Lengkap PT Megah',
            'research_date' => '2026-10-17',
            'answers' => [
                [
                    'question_id' => $question->id,
                    'answer_text' => 'Perusahaan memiliki 250 karyawan aktif di 3 kantor cabang',
                    'score_value' => 85.0,
                ],
            ],
            'needs' => [
                [
                    'statement_type' => 'fact',
                    'category' => 'problem',
                    'need_statement' => 'Sinkronisasi data stok barang antar cabang lambat',
                    'priority_level' => 'high',
                    'confidence_level' => 'high',
                    'validation_status' => 'verified',
                    'evidence_summary' => 'Audit internal Q3 2026',
                ],
            ],
            'sources' => [
                [
                    'source_type' => 'annual_report',
                    'title' => 'Laporan Tahunan 2025 PT Megah',
                    'url_or_reference' => 'https://megah.co.id/annual-2025.pdf',
                    'retrieval_date' => '2026-10-17',
                    'extracted_data_snippet' => 'Keterlambatan data persediaan rata-rata 3 hari',
                    'credibility_score' => 'high',
                ],
            ],
            'recommendations' => [
                [
                    'product_id' => $this->productAlpha->id,
                    'match_reason' => 'ERP Alpha Cloud modul persediaan menyelesaikan keterlambatan data stok.',
                    'estimated_value' => 75000000,
                    'priority_score' => 1,
                    'is_active' => true,
                ],
            ],
        ]);

        $response->assertRedirect(route('staf_riset_data.riset.show', $research));

        $research->refresh();
        $this->assertNotNull($research->fit_score);
        $this->assertGreaterThan(0, (float) $research->fit_score);
        $this->assertNotEmpty($research->scoring_breakdown);
        $this->assertDatabaseHas('kebutuhan_riset', ['riset_prospek_id' => $research->id, 'tipe_pernyataan' => 'fact']);
        $this->assertDatabaseHas('sumber_fakta_riset', ['riset_prospek_id' => $research->id, 'judul' => 'Laporan Tahunan 2025 PT Megah']);
        $this->assertDatabaseHas('rekomendasi_produk_riset', ['riset_prospek_id' => $research->id, 'produk_id' => $this->productAlpha->id]);
    }

    /** Uji penolakan pengajuan review jika terdapat fakta tanpa referensi sumber bukti. */
    public function test_fact_without_sources_cannot_be_submitted_for_review(): void
    {
        $research = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-TEST-002',
            'title' => 'Riset Tanpa Bukti',
            'status' => 'draft',
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'version' => 1,
        ]);

        // Buat fakta tanpa tautan sumber di research_sources
        ResearchNeed::create([
            'research_id' => $research->id,
            'statement_type' => 'fact',
            'category' => 'problem',
            'need_statement' => 'Fakta klaim sepihak tanpa dokumen rujukan',
            'priority_level' => 'high',
            'confidence_level' => 'high',
            'validation_status' => 'verified',
        ]);

        $response = $this->actingAs($this->stafRiset)->post(route('staf_riset_data.riset.submit', $research));

        $response->assertSessionHasErrors('submit');
        $this->assertEquals('draft', $research->fresh()->status);
    }

    /** Uji isolasi multi-brand: pengguna tanpa akses brand ditolak mengakses riset brand lain. */
    public function test_multi_brand_isolation_prevents_unauthorized_access(): void
    {
        $stafBrandBeta = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $stafBrandBeta->brands()->attach($this->brandBeta);

        $researchAlpha = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-ALPHA-001',
            'title' => 'Riset Brand Alpha',
            'status' => 'draft',
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'version' => 1,
        ]);

        // Coba akses show riset brand Alpha oleh staf brand Beta
        $response = $this->actingAs($stafBrandBeta)->get(
            route('staf_riset_data.riset.show', $researchAlpha)
        );

        $response->assertStatus(403);
    }
}
