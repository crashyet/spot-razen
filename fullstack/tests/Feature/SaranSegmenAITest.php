<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SaranSegmenAITest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected Brand $brand;
    protected ProductType $productType;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->productType = ProductType::create([
            'nama' => 'Software ERP',
            'slug' => 'software-erp',
            'deskripsi' => 'Aplikasi ERP Cloud B2B',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'name' => 'Manajer Pemasaran',
            'email' => 'marketing@razen.co.id',
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->manager->brands()->attach($this->brand->id);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->productType->id,
            'pemilik_id' => $this->manager->id,
            'nama' => 'Razen ERP Cloud Premium',
            'slug' => 'razen-erp-cloud-premium',
            'deskripsi' => 'ERP lengkap untuk manajemen inventori, keuangan, dan SDM',
            'target_pasar' => 'Perusahaan manufaktur dan logistik skala menengah di Surabaya dan Jakarta',
            'status' => 'active',
        ]);
    }

    public function test_manajer_bisa_mengakses_halaman_saran_segmen_ai()
    {
        Http::fake([
            '*/api/v1/ai/segment/suggest' => Http::response([
                'product_name' => 'Razen ERP Cloud Premium',
                'analysis_summary' => 'Produk ini sangat cocok untuk perusahaan manufaktur dan distribusi di kota-kota industri.',
                'suggestions' => [
                    [
                        'segment_name' => 'Manufaktur Jawa Timur',
                        'target_audience' => 'Pemilik pabrik dan logistik di Surabaya dan Sidoarjo',
                        'match_score' => 92,
                        'match_reason' => 'Tingginya konsentrasi pergudangan membutuhkan fitur inventori otomatis.',
                        'filter_criteria' => [
                            'city' => 'Surabaya',
                            'industry_category' => 'Manufaktur',
                            'scale' => 'Menengah',
                        ],
                        'recommended_channels' => ['whatsapp', 'email'],
                    ]
                ]
            ], 200),
        ]);

        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.produk.saran-segmen.index', $this->product));

        $response->assertOk();
        $response->assertViewIs('manajer_pemasaran.produk.saran_segmen');
        $response->assertSee('Manufaktur Jawa Timur');
        $response->assertSee('92%');
        $response->assertSee('Kepatuhan UU PDP Otomatis');
    }

    public function test_manajer_dapat_menerapkan_saran_ai_menjadi_segmen_resmi_berizin_sah()
    {
        // Siapkan dua lead: 1 dengan consent granted, 1 revoked
        Lead::create([
            'merek_id' => $this->brand->id,
            'nama_lengkap' => 'Budi Santoso',
            'nomor_telepon' => '6281234567890',
            'kota' => 'Surabaya',
            'produk_id' => $this->product->id,
            'status_persetujuan_whatsapp' => 'granted',
            'status' => 'baru',
        ]);

        Lead::create([
            'merek_id' => $this->brand->id,
            'nama_lengkap' => 'Joko Anwar',
            'nomor_telepon' => '6281234567891',
            'kota' => 'Surabaya',
            'produk_id' => $this->product->id,
            'status_persetujuan_whatsapp' => 'revoked', // Tidak boleh masuk segmen
            'status' => 'baru',
        ]);

        $payload = [
            'segment_name' => 'UKM Logistik Surabaya Terpilih',
            'match_reason' => 'Kesesuaian tinggi dengan sistem pergudangan',
            'filter_criteria' => [
                'city' => 'Surabaya',
            ],
        ];

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.produk.saran-segmen.apply', $this->product), $payload);

        $response->assertRedirect();

        // Verifikasi Segmen di DB
        $segment = Segment::where('merek_id', $this->brand->id)
            ->where('nama', 'UKM Logistik Surabaya Terpilih')
            ->first();

        $this->assertNotNull($segment);
        $this->assertEquals('dynamic', $segment->type);
        
        // Verifikasi bahwa kriteria filter otomatis disuntik izin kontak UU PDP & product_id
        $filters = $segment->filters;
        $this->assertEquals('granted', $filters['whatsapp_consent_status']);
        $this->assertEquals($this->product->id, $filters['product_id']);
        $this->assertEquals('Surabaya', $filters['city']);

        // Hanya 1 lead berstatus granted yang terhitung
        $this->assertEquals(1, $segment->jumlah_anggota);

        // Verifikasi Audit Log tercatat
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'create_segment_from_ai_suggestion',
            'tipe_entitas' => Segment::class,
            'id_entitas' => $segment->id,
        ]);
    }
}
