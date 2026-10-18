<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\ResearchTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchConfigurationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $stafRiset;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create(['nama' => 'Brand Utama', 'slug' => 'brand-utama', 'is_active' => true]);
        $this->superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->stafRiset = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
    }

    /** Uji Super Admin dapat mengelola template riset kuesioner. */
    public function test_super_admin_can_create_template_with_questions(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('super_admin.template-riset.store'),
            [
                'scope_type' => 'global',
                'code' => 'TPL-SAAS-B2B',
                'title' => 'Template Evaluasi SaaS B2B',
                'description' => 'Kuesioner evaluasi kebutuhan prospek segmen software',
                'questions' => [
                    [
                        'section_name' => 'Kebutuhan Teknis',
                        'question_text' => 'Berapa kapasitas server on-premise saat ini?',
                        'field_type' => 'text',
                        'scoring_factor_key' => 'technology_fit',
                        'weight_contribution' => 40.0,
                        'is_mandatory' => 1,
                    ],
                ],
            ]
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('template_riset', [
            'kode' => 'TPL-SAAS-B2B',
            'tipe_cakupan' => 'global',
        ]);
        $this->assertDatabaseHas('pertanyaan_template_riset', [
            'teks_pertanyaan' => 'Berapa kapasitas server on-premise saat ini?',
            'kunci_faktor_skor' => 'technology_fit',
        ]);
    }

    /** Uji role selain Super Admin dilarang membuat template. */
    public function test_non_super_admin_cannot_create_template(): void
    {
        $response = $this->actingAs($this->stafRiset)->post(
            route('super_admin.template-riset.store'),
            [
                'scope_type' => 'global',
                'code' => 'TPL-ILLEGAL',
                'title' => 'Template Ilegal',
                'questions' => [],
            ]
        );

        $response->assertStatus(403);
    }

    /** Uji konfigurasi bobot skor oleh Super Admin wajib bernilai total 100%. */
    public function test_scoring_weights_validation_must_sum_to_100_percent(): void
    {
        // 1. Gagal jika total bobot bukan 100% (misal 90%)
        $responseFail = $this->actingAs($this->superAdmin)->post(
            route('super_admin.konfigurasi-bobot.store'),
            [
                'scope_type' => 'global',
                'factors' => [
                    ['factor_key' => 'business_scale', 'factor_label' => 'Skala Usaha', 'weight_percentage' => 40.0],
                    ['factor_key' => 'budget_adequacy', 'factor_label' => 'Kecukupan Anggaran', 'weight_percentage' => 50.0],
                ],
            ]
        );

        $responseFail->assertSessionHasErrors('factors');

        // 2. Berhasil jika total bobot tepat 100%
        $responseSuccess = $this->actingAs($this->superAdmin)->post(
            route('super_admin.konfigurasi-bobot.store'),
            [
                'scope_type' => 'global',
                'factors' => [
                    ['factor_key' => 'business_scale', 'factor_label' => 'Skala Usaha', 'weight_percentage' => 50.0],
                    ['factor_key' => 'budget_adequacy', 'factor_label' => 'Kecukupan Anggaran', 'weight_percentage' => 50.0],
                ],
            ]
        );

        $responseSuccess->assertRedirect(route('super_admin.konfigurasi-bobot.index'));
        $this->assertDatabaseHas('bobot_skor_riset', [
            'tipe_cakupan' => 'global',
            'kunci_faktor' => 'business_scale',
            'bobot' => 50.0,
            'apakah_aktif' => true,
        ]);
    }
}
