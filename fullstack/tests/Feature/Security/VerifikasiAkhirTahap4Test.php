<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProductType;
use App\Models\ProspectResearch;
use App\Models\ResearchTemplate;
use App\Models\Segment;
use App\Models\SolutionProposal;
use App\Models\User;
use App\Services\AnalitikManajerialService;
use App\Services\ProposalMassalService;
use App\Support\LeadImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiAkhirTahap4Test extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected User $sales;
    protected User $researcher;
    protected Brand $brandA;
    protected Brand $brandB;
    protected ProductType $type;
    protected Product $product1;
    protected Product $product2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->brandA = Brand::create(['nama' => 'Merek Alpha', 'slug' => 'merek-alpha', 'apakah_aktif' => true]);
        $this->brandB = Brand::create(['nama' => 'Merek Beta', 'slug' => 'merek-beta', 'apakah_aktif' => true]);

        $this->manager = User::factory()->create(['role' => 'manajer_pemasaran', 'is_active' => true]);
        $this->sales = User::factory()->create(['role' => 'staf_cs_sales', 'is_active' => true]);
        $this->researcher = User::factory()->create(['role' => 'staf_riset_data', 'is_active' => true]);

        $this->manager->brands()->attach([$this->brandA->id, $this->brandB->id]);
        $this->sales->brands()->attach([$this->brandA->id, $this->brandB->id]);
        $this->researcher->brands()->attach([$this->brandA->id, $this->brandB->id]);

        $this->type = ProductType::create(['nama' => 'Software Enterprise', 'slug' => 'software-enterprise']);
        $this->product1 = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $this->type->id,
            'nama' => 'ERP Core Modul',
            'slug' => 'erp-core-modul',
            'harga' => 10000000,
            'status' => 'active',
        ]);
        $this->product1->ensureDefaultPipelineStages();

        $this->product2 = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $this->type->id,
            'nama' => 'Modul CRM Tambahan',
            'slug' => 'modul-crm-tambahan',
            'harga' => 4000000,
            'status' => 'active',
        ]);
        $this->product2->ensureDefaultPipelineStages();
    }

    /** C10: Satu lead dengan dua produk: satu menang dan satu masih berjalan di pipeline. */
    public function test_c10_satu_lead_dua_produk_satu_menang_satu_berjalan(): void
    {
        $lead = Lead::create(['brand_id' => $this->brandA->id, 'created_by' => $this->sales->id, 'name' => 'PT Multi Solusi', 'status' => 'negotiation']);
        $stage1Biasa = $this->product1->pipelineStages()->where('jenis_tahap', 'biasa')->firstOrFail();
        $stage2Biasa = $this->product2->pipelineStages()->where('jenis_tahap', 'biasa')->firstOrFail();

        $itemProduct1 = ProductPipelineItem::create(['prospek_id' => $lead->id, 'produk_id' => $this->product1->id, 'tahapan_id' => $stage1Biasa->id]);
        $itemProduct2 = ProductPipelineItem::create(['prospek_id' => $lead->id, 'produk_id' => $this->product2->id, 'tahapan_id' => $stage2Biasa->id]);

        $proposal = SolutionProposal::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $lead->id,
            'proposal_number' => 'PROP-202610-P1',
            'title' => 'Proposal Modul ERP Core',
            'version' => 1,
            'status' => 'presented',
            'author_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
        ]);
        $proposal->items()->create([
            'merek_id' => $this->brandA->id,
            'product_id' => $this->product1->id,
            'solution_description' => 'ERP Core',
            'quantity' => 1,
            'unit_price' => 10000000,
            'discount_percentage' => 0,
            'subtotal' => 10000000,
            'order_index' => 1,
        ]);

        $this->actingAs($this->sales)->post(route('staf_cs_sales.proposal.result', $proposal), ['result' => 'accepted']);
        $itemProduct1->refresh();
        $itemProduct2->refresh();
        $lead->refresh();

        // Kartu Product 1 menang, Product 2 tetap berjalan di tahap biasa
        $this->assertEquals('menang', $itemProduct1->stage->jenis_tahap);
        $this->assertEquals('biasa', $itemProduct2->stage->jenis_tahap);
        $this->assertEquals($stage2Biasa->id, $itemProduct2->tahapan_id);
        $this->assertEquals(0, Order::where('prospek_id', $lead->id)->count());

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'keputusan_proposal',
            'proposal_solusi_id' => $proposal->id,
        ]);
    }

    /** C12: Pendapatan riil, estimasi proposal, pipeline, dan budget terpisah secara ketat. */
    public function test_c12_metrik_keuangan_terpisah_dan_mengecualikan_order_batal(): void
    {
        $lead = Lead::create(['brand_id' => $this->brandA->id, 'created_by' => $this->sales->id, 'name' => 'PT Keuangan Riil', 'status' => 'won']);

        // Order batal & belum dibayar (tidak boleh dihitung)
        Order::create(['nomor_pesanan' => 'ORD-BATAL-01', 'merek_id' => $this->brandA->id, 'produk_id' => $this->product1->id, 'prospek_id' => $lead->id, 'total_harga' => 50000000, 'status' => 'dibatalkan']);
        Order::create(['nomor_pesanan' => 'ORD-PENDING-02', 'merek_id' => $this->brandA->id, 'produk_id' => $this->product1->id, 'prospek_id' => $lead->id, 'total_harga' => 20000000, 'status' => 'menunggu_pembayaran']);

        // Order riil terbayar sah
        Order::create(['nomor_pesanan' => 'ORD-LUNAS-03', 'merek_id' => $this->brandA->id, 'produk_id' => $this->product1->id, 'prospek_id' => $lead->id, 'total_harga' => 10000000, 'status' => 'dibayar', 'dibayar_pada' => now()]);

        // Pipeline aktif berjalan
        $stageBiasa = $this->product1->pipelineStages()->where('jenis_tahap', 'biasa')->firstOrFail();
        ProductPipelineItem::create(['prospek_id' => $lead->id, 'produk_id' => $this->product1->id, 'tahapan_id' => $stageBiasa->id, 'nilai_estimasi' => 15000000]);

        // Budget kampanye
        Campaign::create(['merek_id' => $this->brandA->id, 'produk_id' => $this->product1->id, 'dibuat_oleh_id' => $this->manager->id, 'nama' => 'Kampanye Q4', 'slug' => 'kampanye-q4', 'anggaran' => 5000000, 'tanggal_mulai' => now()->toDateString(), 'tanggal_selesai' => now()->addDays(30)->toDateString()]);

        $service = app(AnalitikManajerialService::class);
        $ringkasan = $service->getRingkasanEksekutif($this->manager, ['merek_id' => $this->brandA->id]);

        $this->assertEquals(10000000, $ringkasan['pendapatan_riil']);
        $this->assertEquals(15000000, $ringkasan['nilai_pipeline']);
        $this->assertEquals(5000000, $ringkasan['biaya_kampanye']);
        $this->assertEquals(2.0, $ringkasan['roas']);
    }

    /** C17: Form riset menolak produk non-aktif dan hanya menerima status active resmi. */
    public function test_c17_modul_riset_hanya_menerima_produk_berstatus_active(): void
    {
        $inactiveProduct = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $this->type->id,
            'nama' => 'Produk Lama Non-Aktif',
            'slug' => 'produk-lama-non-aktif',
            'harga' => 1000000,
            'status' => 'inactive',
        ]);

        $lead = Lead::create(['brand_id' => $this->brandA->id, 'created_by' => $this->researcher->id, 'name' => 'PT Riset C17']);
        $template = ResearchTemplate::create(['merek_id' => $this->brandA->id, 'kode' => 'TPL-17', 'judul' => 'Tpl 17', 'nama' => 'Tpl 17', 'slug' => 'tpl-17', 'apakah_aktif' => true]);

        $riset = ProspectResearch::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $lead->id,
            'template_riset_id' => $template->id,
            'research_number' => 'RST-C17-001',
            'title' => 'Riset Evaluasi Produk',
            'status' => 'draft',
            'analyst_user_id' => $this->researcher->id,
            'research_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->researcher)->put(route('staf_riset_data.riset.update', $riset), [
            'title' => 'Riset Evaluasi Produk Updated',
            'research_date' => now()->toDateString(),
            'recommendations' => [['product_id' => $inactiveProduct->id, 'match_reason' => 'Rekomendasi non-aktif']],
        ]);

        $response->assertSessionHasErrors(['recommendations.0.product_id']);
    }

    /** C20: Retry impor tidak menggandakan lead dan menjaga isolasi antar brand. */
    public function test_c20_retry_impor_idempoten_dan_isolasi_brand(): void
    {
        $csvContent = "Nama,Nomor Telepon,Email\nBambang Wijaya,081999888777,bambang@alpha.com\n";
        $tempFile = tempnam(sys_get_temp_dir(), 'csv_c20');
        file_put_contents($tempFile, $csvContent);

        // Impor pertama Brand A
        LeadImporter::import($tempFile, 'csv', $this->brandA->id, 'csv_import', 'consent', ['name' => 'Nama', 'phone' => 'Nomor Telepon', 'email' => 'Email'], $this->manager);
        $this->assertEquals(1, Lead::where('merek_id', $this->brandA->id)->count());

        // Retry impor file sama pada Brand A (tidak duplikat)
        $retryResult = LeadImporter::import($tempFile, 'csv', $this->brandA->id, 'csv_import', 'consent', ['name' => 'Nama', 'phone' => 'Nomor Telepon', 'email' => 'Email'], $this->manager);
        $this->assertEquals(1, $retryResult['imported']);
        $this->assertEquals(1, Lead::where('merek_id', $this->brandA->id)->count());

        // Impor kontak sama pada Brand B (harus membuat lead baru di Brand B karena isolasi brand)
        LeadImporter::import($tempFile, 'csv', $this->brandB->id, 'csv_import', 'consent', ['name' => 'Nama', 'phone' => 'Nomor Telepon', 'email' => 'Email'], $this->manager);
        $this->assertEquals(1, Lead::where('merek_id', $this->brandB->id)->count());

        unlink($tempFile);
    }

    /** C08/C09: Proposal massal memproses seluruh field form dan menolak membuat proposal kosong. */
    public function test_c08_c09_proposal_massal_tolak_riset_tanpa_rekomendasi_aktif(): void
    {
        $lead = Lead::create(['brand_id' => $this->brandA->id, 'created_by' => $this->sales->id, 'name' => 'PT Tanpa Produk', 'city' => 'Semarang', 'apakah_digabung' => false]);
        $template = ResearchTemplate::create(['merek_id' => $this->brandA->id, 'kode' => 'TPL-08', 'judul' => 'Tpl 08', 'nama' => 'Tpl 08', 'slug' => 'tpl-08', 'apakah_aktif' => true]);

        ProspectResearch::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $lead->id,
            'template_riset_id' => $template->id,
            'research_number' => 'RST-C08-001',
            'title' => 'Riset Kosong',
            'status' => 'approved',
            'is_locked' => true,
            'analyst_user_id' => $this->sales->id,
            'research_date' => now()->toDateString(),
        ]);

        $segment = Segment::create(['merek_id' => $this->brandA->id, 'dibuat_oleh_id' => $this->manager->id, 'name' => 'Segmen Semarang', 'slug' => 'segmen-semarang', 'type' => 'dynamic', 'filters' => ['city' => 'Semarang'], 'is_active' => true]);

        $service = app(ProposalMassalService::class);
        $result = $service->generateForSegment($segment, [
            'title' => 'Proposal Massal Uji C08',
            'valid_days' => 14,
            'notes' => 'Catatan pengantar resmi',
        ], $this->sales);

        $this->assertEquals(0, $result['berhasil']);
        $this->assertEquals(1, $result['dilewati']);
        $this->assertNotEmpty($result['kegagalan']);
        $this->assertStringContainsString('tidak memiliki rekomendasi produk', $result['kegagalan'][0]['alasan']);
        $this->assertEquals(0, SolutionProposal::where('prospek_id', $lead->id)->count());
    }
}
