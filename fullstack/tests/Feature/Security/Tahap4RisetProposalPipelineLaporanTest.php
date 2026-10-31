<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\ProspectResearch;
use App\Models\Segment;
use App\Models\SolutionProposal;
use App\Models\User;
use App\Services\AnalitikManajerialService;
use App\Services\PipelineService;
use App\Services\ProposalMassalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap4RisetProposalPipelineLaporanTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected User $sales;
    protected Brand $brand;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->brand = Brand::create(['nama' => 'Brand Flow', 'slug' => 'brand-flow', 'apakah_aktif' => true]);
        $this->manager = User::factory()->create(['role' => 'manajer_pemasaran', 'is_active' => true]);
        $this->sales = User::factory()->create(['role' => 'staf_cs_sales', 'is_active' => true]);
        $this->manager->brands()->attach($this->brand->id);
        $this->sales->brands()->attach($this->brand->id);

        $type = ProductType::create(['nama' => 'Jasa IT', 'slug' => 'jasa-it']);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Layanan Cloud ERP',
            'slug' => 'layanan-cloud-erp',
            'harga' => 5000000,
            'status' => 'active',
        ]);
        $this->product->ensureDefaultPipelineStages();
    }

    /** C18: Manajer dapat melihat detail proposal yang sudah approved tanpa 403. */
    public function test_c18_manajer_dapat_melihat_proposal_yang_sudah_approved(): void
    {
        $lead = Lead::create(['brand_id' => $this->brand->id, 'created_by' => $this->manager->id, 'name' => 'PT Sukses']);
        $proposal = SolutionProposal::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-202610-001',
            'title' => 'Proposal Penawaran ERP',
            'version' => 1,
            'status' => 'approved',
            'author_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.peninjauan_proposal.show', $proposal));

        $response->assertStatus(200);
    }

    /** C16: Kalkulasi harga proposal mengambil harga master varian produk. */
    public function test_c16_kalkulasi_harga_proposal_menggunakan_master_varian(): void
    {
        $variant = ProductVariant::create([
            'produk_id' => $this->product->id,
            'nama' => 'Paket Enterprise Tahunan',
            'harga' => 15000000,
            'apakah_aktif' => true,
        ]);
        $lead = Lead::create(['brand_id' => $this->brand->id, 'created_by' => $this->sales->id, 'name' => 'PT Maju']);

        $proposal = SolutionProposal::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-202610-002',
            'title' => 'Proposal Paket Enterprise',
            'version' => 1,
            'status' => 'draft',
            'author_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
        ]);

        $this->actingAs($this->sales)->put(route('staf_cs_sales.proposal.update', $proposal), [
            'title' => 'Proposal Paket Enterprise Updated',
            'proposal_date' => now()->toDateString(),
            'valid_until' => now()->addDays(14)->toDateString(),
            'executive_summary' => 'Ringkasan solusi',
            'discount_amount' => 1000000,
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'product_variant_id' => $variant->id,
                    'solution_description' => 'Solusi Enterprise',
                    'quantity' => 1,
                    'unit_price' => 1000, // manipulasi payload harga murah
                    'discount_percentage' => 0,
                ],
            ],
        ]);

        $proposal->refresh();
        // Server side memverifikasi harga master varian (Rp 15.000.000) bukan Rp 1.000
        $this->assertEquals(15000000, $proposal->subtotal);
        $this->assertEquals(14000000, $proposal->total_harga);
    }

    /** C08/C09: Proposal massal berfungsi untuk segmen dinamis dan menyalin rekomendasi riset. */
    public function test_c08_c09_proposal_massal_dukung_segmen_dinamis_dan_riset(): void
    {
        $lead = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->sales->id,
            'name' => 'Lead Target Riset',
            'city' => 'Jakarta',
            'status' => 'new',
            'apakah_digabung' => false,
        ]);

        $template = \App\Models\ResearchTemplate::create([
            'merek_id' => $this->brand->id,
            'kode' => 'TPL-B2B',
            'judul' => 'Template B2B Standard',
            'nama' => 'Template B2B Standard',
            'slug' => 'template-b2b-standard',
            'apakah_aktif' => true,
        ]);

        $riset = ProspectResearch::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $lead->id,
            'template_riset_id' => $template->id,
            'research_number' => 'RST-202610-001',
            'title' => 'Riset Kebutuhan IT',
            'status' => 'approved',
            'is_locked' => true,
            'analyst_user_id' => $this->sales->id,
            'research_date' => now()->toDateString(),
        ]);

        $riset->productRecommendations()->create([
            'merek_id' => $this->brand->id,
            'product_id' => $this->product->id,
            'match_reason' => 'Kebutuhan ERP Cloud',
        ]);

        $segment = Segment::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->manager->id,
            'name' => 'Segmen Korporat Jakarta',
            'slug' => 'segmen-korporat-jakarta',
            'type' => 'dynamic',
            'filters' => ['city' => 'Jakarta'],
            'is_active' => true,
        ]);

        $service = app(ProposalMassalService::class);
        $result = $service->generateForSegment($segment, [
            'judul_awalan' => 'Penawaran Solusi Khusus',
            'berlaku_hingga' => now()->addDays(30)->toDateString(),
        ], $this->sales);

        $this->assertEquals(1, $result['berhasil']);
        $this->assertDatabaseHas('proposal_solusi', [
            'prospek_id' => $lead->id,
            'merek_id' => $this->brand->id,
            'status' => 'draft',
        ]);
    }

    /** C10: MarkResult diterima mensinkronisasi lead won dan pipeline stage menang. */
    public function test_c10_mark_result_sinkronisasi_stage_menang_dan_lead(): void
    {
        $lead = Lead::create(['brand_id' => $this->brand->id, 'created_by' => $this->sales->id, 'name' => 'PT Mandiri Jaya']);
        $initialStage = $this->product->pipelineStages()->where('jenis_tahap', 'biasa')->firstOrFail();
        $item = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->product->id,
            'tahapan_id' => $initialStage->id,
        ]);

        $proposal = SolutionProposal::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-202610-003',
            'title' => 'Proposal Deal Cloud',
            'version' => 1,
            'status' => 'presented',
            'author_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
        ]);
        $proposal->items()->create([
            'merek_id' => $this->brand->id,
            'product_id' => $this->product->id,
            'solution_description' => 'Paket Cloud ERP',
            'quantity' => 1,
            'unit_price' => 5000000,
            'discount_percentage' => 0,
            'subtotal' => 5000000,
            'order_index' => 1,
        ]);

        $this->actingAs($this->sales)->post(route('staf_cs_sales.proposal.result', $proposal), [
            'result' => 'accepted',
        ]);

        $lead->refresh();
        $item->refresh();
        $this->assertEquals('won', $lead->status);
        $this->assertEquals('menang', $item->stage->jenis_tahap);
    }

    /** C19: GET pipeline data tidak memutasi database (read-only Kanban). */
    public function test_c19_get_pipeline_data_tidak_memutasi_database(): void
    {
        $lead = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->sales->id,
            'produk_id' => $this->product->id,
            'name' => 'Lead Baru Belum Ada Kartu',
        ]);

        $initialItemCount = ProductPipelineItem::count();

        $service = app(PipelineService::class);
        $data = $service->getPipelineData($this->product, $this->sales);

        $this->assertIsArray($data);
        // Memastikan tidak ada kartu baru dibuat hanya karena GET / fetch pipeline data
        $this->assertEquals($initialItemCount, ProductPipelineItem::count());
    }

    /** C11/C12: Laporan manajerial menghitung pendapatan riil dan SLA secara konsisten. */
    public function test_c11_c12_laporan_manajerial_pendapatan_riil_dan_sla(): void
    {
        $lead = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->sales->id,
            'ditugaskan_ke_id' => $this->sales->id,
            'name' => 'PT Transaksi Berhasil',
            'status' => 'won',
            'waktu_ditugaskan' => now()->subMinutes(10),
            'waktu_respons_pertama' => now()->subMinutes(5),
            'status_sla' => 'selesai',
        ]);

        Order::create([
            'nomor_pesanan' => 'ORD-202610-001',
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'prospek_id' => $lead->id,
            'total_harga' => 7500000,
            'status' => 'dibayar',
        ]);

        $service = app(AnalitikManajerialService::class);
        $ringkasan = $service->getRingkasanEksekutif($this->manager);
        $this->assertEquals(7500000, $ringkasan['pendapatan_riil']);

        $laporanCS = $service->getLaporanKinerjaCS($this->manager);
        $stafKinerja = $laporanCS->firstWhere('staf_id', $this->sales->id);
        $this->assertNotNull($stafKinerja);
        $this->assertEquals(100.0, $stafKinerja['kepatuhan_sla_persen']);
        $this->assertEquals(5.0, $stafKinerja['rata_respons_menit']);
    }
}
