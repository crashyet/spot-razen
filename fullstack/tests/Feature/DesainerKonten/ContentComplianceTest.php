<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentComplianceTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private User $manajer;
    private Brand $brand;
    private ProductType $productType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::factory()->create(['nama' => 'Herbal Sehat', 'is_active' => true]);
        $this->productType = ProductType::create(['name' => 'Produk Fisik', 'slug' => 'produk-fisik', 'is_active' => true]);

        $this->desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);
        $this->desainer->brands()->attach($this->brand->id);

        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->manajer->brands()->attach($this->brand->id);

        // Buat aturan kepatuhan merek (MP-08)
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

    /** Pemindai kepatuhan menandai konten yang mengandung klaim terlarang (MP-08). */
    public function test_scanner_flags_prohibited_claims(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'tajuk_utama' => 'Produk Ajaib Pasti Sembuh 100%!',
            'isi_konten' => 'Ramuan alami terbukti tanpa efek samping.',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $hasil = $service->periksa($template);

        $this->assertFalse($hasil['apakah_lolos']);
        $this->assertCount(2, $hasil['frasa_terlarang_ditemukan']);

        $template->refresh();
        $this->assertEquals('flagged', $template->status_kepatuhan);
    }

    /** Pemindai kepatuhan menandai konten yang belum mencantumkan penafian wajib (MP-08). */
    public function test_scanner_flags_missing_mandatory_disclaimer(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'tajuk_utama' => 'Suplemen Kesehatan Keluarga',
            'isi_konten' => 'Menjaga stamina setiap hari dengan nomor BPOM-TR-123456789.',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $service = app(KepatuhanKontenService::class);
        $hasil = $service->periksa($template);

        $this->assertFalse($hasil['apakah_lolos']);
        $this->assertNotEmpty($hasil['penafian_hilang']);
    }

    /** Template yang berstatus flagged tidak dapat disetujui publikasi secara reguler (MP-08). */
    public function test_flagged_template_cannot_be_approved_without_exception(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'status_kepatuhan' => 'flagged',
            'status' => 'submitted',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $payload = [
            'tindakan' => 'approve',
            'catatan_peninjauan' => 'Disetujui publikasi',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.kepatuhan_konten.review', $template), $payload);

        $response->assertSessionHas('pesan_error');
        $template->refresh();
        $this->assertNotEquals('approved', $template->status);
    }

    /** Pemilik produk yang sah dan tercatat dapat memberikan dispensasi sah dengan alasan tercatat (MP-08). */
    public function test_authorized_user_can_grant_exception_with_valid_reason(): void
    {
        $product = Product::create([
            'nama' => 'Madu Herbal Alami',
            'slug' => 'madu-herbal-alami',
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->productType->id,
            'pemilik_id' => $this->manajer->id,
            'status' => 'active',
        ]);

        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $product->id,
            'status_kepatuhan' => 'flagged',
            'status' => 'submitted',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $payload = [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'dokumen_hukum_tervalidasi',
            'catatan_peninjauan' => 'Telah terlampir surat izin khusus dari BPOM dan legalitas lengkap.',
        ];

        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.kepatuhan_konten.review', $template), $payload);

        $response->assertSessionHas('pesan_sukses');

        $template->refresh();
        $this->assertEquals('exception_granted', $template->status_kepatuhan);
        $this->assertEquals('approved', $template->status);

        $this->assertDatabaseHas('peninjauan_kepatuhan_konten', [
            'template_pemasaran_id' => $template->id,
            'tindakan' => 'grant_exception',
            'apakah_pengecualian' => true,
            'kategori_alasan_pengecualian' => 'dokumen_hukum_tervalidasi',
        ]);
    }

    /** Manajer lain atau Super Admin yang bukan pemilik produk ditolak memberikan dispensasi (MP-08). */
    public function test_manager_or_super_admin_without_product_ownership_cannot_grant_exception(): void
    {
        $product = Product::create([
            'nama' => 'Madu Herbal Khusus',
            'slug' => 'madu-herbal-khusus',
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->productType->id,
            'pemilik_id' => $this->manajer->id,
            'status' => 'active',
        ]);

        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => $product->id,
            'status_kepatuhan' => 'flagged',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $otherManager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $otherManager->brands()->attach($this->brand->id);

        $superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $payload = [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'dokumen_hukum_tervalidasi',
            'catatan_peninjauan' => 'Mencoba memberi dispensasi tanpa kepemilikan produk.',
        ];

        // Manajer lain ditolak
        $response1 = $this->actingAs($otherManager)
            ->post(route('desainer_konten.kepatuhan_konten.review', $template), $payload);
        $response1->assertForbidden();

        // Super Admin non-pemilik ditolak
        $response2 = $this->actingAs($superAdmin)
            ->post(route('desainer_konten.kepatuhan_konten.review', $template), $payload);
        $response2->assertForbidden();
    }

    /** Template tanpa produk terkait atau produk tanpa pemilik tidak dapat diberi dispensasi. */
    public function test_template_without_product_or_owner_cannot_be_granted_exception(): void
    {
        $templateTanpaProduk = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'produk_id' => null,
            'status_kepatuhan' => 'flagged',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $payload = [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'izin_khusus_direksi',
            'catatan_peninjauan' => 'Dispensasi pada template tanpa produk.',
        ];

        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.kepatuhan_konten.review', $templateTanpaProduk), $payload);
        $response->assertForbidden();
    }

    /** Desainer biasa ditolak jika mencoba memberikan dispensasi pengecualian sendiri. */
    public function test_designer_cannot_grant_exception(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brand->id,
            'status_kepatuhan' => 'flagged',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $payload = [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'persetujuan_pemilik_produk',
            'catatan_peninjauan' => 'Mencoba menyetujui sendiri.',
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.kepatuhan_konten.review', $template), $payload);

        $response->assertForbidden();
    }

    /** Menguji integrasi FastAPI AI Compliance Engine menandai klaim terlarang periklanan (MP-08, LP-08). */
    public function test_compliance_engine_flags_via_fastapi_ai(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            '*/api/v1/ai/compliance/audit' => \Illuminate\Support\Facades\Http::response([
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
        \Illuminate\Support\Facades\Http::fake([
            '*/api/v1/ai/compliance/audit' => \Illuminate\Support\Facades\Http::response([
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

        // Coba publish template yang berstatus flagged
        $response = $this->actingAs($this->manajer)
            ->post(route('desainer_konten.template_pemasaran.publish', $template));

        $response->assertSessionHasErrors('publikasi');
        $this->assertNotEquals('published', $template->fresh()->status);
    }

    /** Menguji endpoint real-time AJAX audit kepatuhan untuk editor draf (MP-08, LP-08). */
    public function test_designer_can_audit_realtime_via_ajax(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            '*/api/v1/ai/compliance/audit' => \Illuminate\Support\Facades\Http::response([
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
