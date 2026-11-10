<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\ProductType;
use App\Models\User;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContentComplianceAITest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private User $manajer;
    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::factory()->create(['nama' => 'Herbal Sehat', 'is_active' => true]);
        ProductType::create(['name' => 'Produk Fisik', 'slug' => 'produk-fisik', 'is_active' => true]);

        $this->desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);
        $this->desainer->brands()->attach($this->brand->id);

        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->manajer->brands()->attach($this->brand->id);

        BrandAsset::create([
            'merek_id' => $this->brand->id,
            'nama_aset' => 'Aturan Klaim Herbal',
            'tipe_aset' => 'aturan_klaim',
            'apakah_aktif' => true,
            'muatan_aturan' => [
                'klaim_terlarang' => ['pasti sembuh 100%', 'tanpa efek samping'],
                'teks_wajib' => ['Hasil dapat bervariasi pada setiap individu.'],
                'nomor_izin' => 'BPOM-TR-123456789',
            ],
            'dibuat_oleh_id' => $this->desainer->id,
        ]);
    }

    /** Menguji integrasi FastAPI AI Compliance Engine menandai klaim terlarang periklanan (MP-08, LP-08). */
    public function test_compliance_engine_flags_via_fastapi_ai(): void
    {
        Http::fake([
            '*/api/v1/ai/compliance/audit' => Http::response([
                'status' => 'FLAGGED',
                'is_safe_to_publish' => false,
                'risk_score' => 85,
                'issues_found' => [
                    [
                        'rule_category' => 'META_ADS_POLICY',
                        'severity' => 'HIGH',
                        'violating_phrase' => 'dijamin 100% untung',
                        'reason' => 'Klaim hasil finansial absolut dilarang.',
                        'suggested_fix' => 'Gunakan studi kasus dengan disclaimer.',
                    ],
                ],
                'suggested_revised_text' => 'Program investasi dengan [studi kasus riil].',
            ], 200),
        ]);

        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'kategori' => 'landing_page',
            'tajuk_utama' => 'Investasi Properti Dijamin 100% Untung!',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $hasil = $service->periksa($template);

        $this->assertFalse($hasil['apakah_lolos']);
        $this->assertEquals(85, $hasil['skor_risiko_ai']);
        $this->assertFalse($hasil['aman_diterbitkan_ai']);
        $this->assertNotEmpty($hasil['isu_ai']);

        $template->refresh();
        $this->assertEquals('flagged', $template->status_kepatuhan);
    }

    /** Menguji publikasi template dilarang jika melanggar kepatuhan (LP-08). */
    public function test_unapproved_or_flagged_template_cannot_be_published_lp08(): void
    {
        Http::fake([
            '*/api/v1/ai/compliance/audit' => Http::response([
                'status' => 'FLAGGED',
                'is_safe_to_publish' => false,
                'risk_score' => 90,
                'issues_found' => [
                    [
                        'rule_category' => 'META_ADS_POLICY',
                        'severity' => 'HIGH',
                        'violating_phrase' => 'tanpa risiko',
                        'reason' => 'Klaim menyesatkan.',
                        'suggested_fix' => 'Sertakan syarat ketentuan.',
                    ],
                ],
            ], 200),
        ]);

        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'status' => 'approved',
            'status_kepatuhan' => 'flagged',
            'tajuk_utama' => 'Paket Bisnis Tanpa Risiko Total!',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.template_pemasaran.publish', $template));

        $response->assertSessionHasErrors('publikasi');
        $this->assertNotEquals('published', $template->fresh()->status);
    }

    /** Menguji endpoint real-time AJAX audit kepatuhan untuk editor draf (MP-08, LP-08). */
    public function test_designer_can_audit_realtime_via_ajax(): void
    {
        Http::fake([
            '*/api/v1/ai/compliance/audit' => Http::response([
                'status' => 'FLAGGED',
                'is_safe_to_publish' => false,
                'risk_score' => 70,
                'issues_found' => [
                    [
                        'rule_category' => 'META_ADS_POLICY',
                        'severity' => 'HIGH',
                        'violating_phrase' => 'pasti kaya',
                        'reason' => 'Klaim dilarang.',
                        'suggested_fix' => 'Hindari janji kekayaan instan.',
                    ],
                ],
                'suggested_revised_text' => 'Teks yang sudah diperbaiki.',
            ], 200),
        ]);

        $response = $this->actingAs($this->desainer)
            ->postJson(route('desainer_konten.kepatuhan_konten.audit_realtime'), [
                'content_text' => 'Gabung sekarang pasti kaya dalam 7 hari!',
                'channel' => 'LANDING_PAGE',
                'brand_id' => $this->brand->id,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'SUCCESS',
            'data' => [
                'is_safe' => false,
                'risk_score' => 70,
            ],
        ]);
    }
}
