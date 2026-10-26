<?php

namespace Tests\Feature\Pipeline;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\PipelineService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PipelineManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $managerUser;
    protected User $salesUser;
    protected User $unauthorizedUser;
    protected Brand $brandA;
    protected Brand $brandB;
    protected Product $productA;
    protected Product $productB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->managerUser = User::factory()->create([
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->salesUser = User::factory()->create([
            'role' => 'staf_cs_sales',
            'is_active' => true,
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'role' => 'desainer_konten',
            'is_active' => true,
        ]);

        $this->brandA = Brand::factory()->create([
            'nama' => 'Merek Alpha',
            'apakah_aktif' => true,
            'is_active' => true,
        ]);
        $this->brandB = Brand::factory()->create([
            'nama' => 'Merek Beta',
            'apakah_aktif' => true,
            'is_active' => true,
        ]);

        // Tugaskan merek ke user
        $this->managerUser->brands()->attach([$this->brandA->id, $this->brandB->id]);
        $this->salesUser->brands()->attach([$this->brandA->id]);

        $productType = \App\Models\ProductType::create([
            'name' => 'Layanan Solusi',
            'slug' => 'layanan-solusi',
            'is_active' => true,
        ]);

        $this->productA = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk Solusi ERP',
            'slug' => 'produk-solusi-erp',
            'status' => 'active',
            'pemilik_id' => $this->managerUser->id,
        ]);

        $this->productB = Product::create([
            'merek_id' => $this->brandB->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Produk Cloud Hosting',
            'slug' => 'produk-cloud-hosting',
            'status' => 'active',
            'pemilik_id' => $this->managerUser->id,
        ]);
    }

    /** 1. Pipeline produk A memiliki tahapan independen dari produk B. */
    public function test_pipeline_stages_are_independent_per_product(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stagesB = $this->productB->ensureDefaultPipelineStages();

        $this->assertCount(6, $stagesA);
        $this->assertCount(6, $stagesB);

        // Tambahkan tahap kustom pada produk A saja
        $response = $this->actingAs($this->managerUser)->post(
            route('manajer_pemasaran.pipeline.stage.store', $this->productA->id),
            [
                'nama' => 'Demo Teknis Spesial',
                'tipe_tahap' => 'kustom',
                'warna_hex' => '#4338CA',
            ]
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('tahapan_penjualan_produk', [
            'produk_id' => $this->productA->id,
            'nama' => 'Demo Teknis Spesial',
        ]);

        // Pastikan produk B tidak terpengaruh oleh tahap kustom produk A
        $this->assertDatabaseMissing('tahapan_penjualan_produk', [
            'produk_id' => $this->productB->id,
            'nama' => 'Demo Teknis Spesial',
        ]);
    }

    /** Helper membuat objek Lead untuk pengujian. */
    protected function createLead(array $attributes = []): Lead
    {
        return Lead::create(array_merge([
            'merek_id' => $this->brandA->id,
            'name' => 'Budi Santoso',
            'organisasi' => 'PT Maju Bersama',
            'stage' => 'lead',
            'status' => 'active',
        ], $attributes));
    }

    /** 2. Manajer Pemasaran dapat mengakses papan kanban dan melihat prospek pada tahap yang tepat. */
    public function test_manager_can_view_kanban_pipeline(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaru = $stagesA->firstWhere('kunci_tahap', 'baru');

        $lead = $this->createLead([
            'merek_id' => $this->brandA->id,
            'name' => 'Budi Santoso',
            'organisasi' => 'PT Maju Bersama',
        ]);

        ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaru->id,
            'masuk_tahapan_pada' => now(),
        ]);

        $response = $this->actingAs($this->managerUser)->get(
            route('manajer_pemasaran.pipeline.index', [
                'brand_id' => $this->brandA->id,
                'product_id' => $this->productA->id,
            ])
        );

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('PT Maju Bersama');
        $response->assertSee($stageBaru->nama);
    }

    /** 3. Pemindahan prospek antar tahap reguler berhasil dan tercatat di histori interaksi. */
    public function test_moving_lead_stage_succeeds_and_creates_interaction_history(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaru = $stagesA->firstWhere('kunci_tahap', 'baru');
        $stageTerkualifikasi = $stagesA->firstWhere('kunci_tahap', 'terkualifikasi');

        $lead = $this->createLead(['merek_id' => $this->brandA->id]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaru->id,
            'masuk_tahapan_pada' => now()->subDay(),
        ]);

        $response = $this->actingAs($this->managerUser)->postJson(
            route('manajer_pemasaran.pipeline.move', $item->id),
            [
                'tahapan_id' => $stageTerkualifikasi->id,
            ]
        );

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $item->id,
            'tahapan_id' => $stageTerkualifikasi->id,
        ]);

        // Verifikasi pencatatan histori pada ProspectInteraction
        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'perubahan_tahap_pipeline',
        ]);
    }

    /** 4. Pemindahan ke tahap Kalah TANPA alasan kalah wajib ditolak (422). */
    public function test_moving_to_loss_stage_without_reason_is_rejected(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaru = $stagesA->firstWhere('kunci_tahap', 'baru');
        $stageKalah = $stagesA->firstWhere('kunci_tahap', 'kalah');

        $lead = $this->createLead(['merek_id' => $this->brandA->id]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaru->id,
        ]);

        $response = $this->actingAs($this->managerUser)->postJson(
            route('manajer_pemasaran.pipeline.move', $item->id),
            [
                'tahapan_id' => $stageKalah->id,
                // Tanpa kategori_alasan_kalah
            ]
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['kategori_alasan_kalah']);

        // Pastikan status tidak berubah di database
        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $item->id,
            'tahapan_id' => $stageBaru->id,
        ]);
    }

    /** 5. Pemindahan ke tahap Kalah DENGAN alasan sah berhasil dan menyimpan detail alasan. */
    public function test_moving_to_loss_stage_with_valid_reason_succeeds(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaru = $stagesA->firstWhere('kunci_tahap', 'baru');
        $stageKalah = $stagesA->firstWhere('kunci_tahap', 'kalah');

        $lead = $this->createLead(['merek_id' => $this->brandA->id]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaru->id,
        ]);

        $response = $this->actingAs($this->managerUser)->postJson(
            route('manajer_pemasaran.pipeline.move', $item->id),
            [
                'tahapan_id' => $stageKalah->id,
                'kategori_alasan_kalah' => 'harga_tidak_sesuai',
                'catatan_alasan_kalah' => 'Klien mencari opsi yang lebih ekonomis.',
            ]
        );

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $item->id,
            'tahapan_id' => $stageKalah->id,
            'kategori_alasan_kalah' => 'harga_tidak_sesuai',
            'alasan_kalah' => 'Klien mencari opsi yang lebih ekonomis.',
        ]);
    }

    /** 6. Staf CS / Sales dapat memindahkan prospek pada merek binaannya. */
    public function test_sales_staff_can_move_pipeline_item_in_authorized_brand(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaru = $stagesA->firstWhere('kunci_tahap', 'baru');
        $stageProposal = $stagesA->firstWhere('kunci_tahap', 'proposal');

        $lead = $this->createLead(['merek_id' => $this->brandA->id]);

        $item = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaru->id,
        ]);

        $response = $this->actingAs($this->salesUser)->postJson(
            route('staf_cs_sales.pipeline.move', $item->id),
            [
                'tahapan_id' => $stageProposal->id,
            ]
        );

        $response->assertOk();
        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $item->id,
            'tahapan_id' => $stageProposal->id,
        ]);
    }

    /** 7. Akses lintas merek yang tidak berwenang ditolak (403 Forbidden). */
    public function test_unauthorized_brand_access_is_forbidden(): void
    {
        // Staf CS Sales hanya punya hak ke Brand A, bukan Brand B
        $stagesB = $this->productB->ensureDefaultPipelineStages();
        $stageBaruB = $stagesB->firstWhere('kunci_tahap', 'baru');
        $stageKualifikasiB = $stagesB->firstWhere('kunci_tahap', 'terkualifikasi');

        $leadB = $this->createLead(['merek_id' => $this->brandB->id]);

        $itemB = ProductPipelineItem::create([
            'prospek_id' => $leadB->id,
            'produk_id' => $this->productB->id,
            'tahapan_id' => $stageBaruB->id,
        ]);

        $response = $this->actingAs($this->salesUser)->postJson(
            route('staf_cs_sales.pipeline.move', $itemB->id),
            [
                'tahapan_id' => $stageKualifikasiB->id,
            ]
        );

        $response->assertStatus(403);
    }

    /** 8. Prospek kalah pada produk A tidak merusak atau menimpa status prospek pada produk B. */
    public function test_lead_status_on_product_b_is_not_corrupted_when_lost_on_product_a(): void
    {
        $stagesA = $this->productA->ensureDefaultPipelineStages();
        $stageBaruA = $stagesA->firstWhere('kunci_tahap', 'baru');
        $stageKalahA = $stagesA->firstWhere('kunci_tahap', 'kalah');

        $stagesB = $this->productB->ensureDefaultPipelineStages();
        $stageProposalB = $stagesB->firstWhere('kunci_tahap', 'proposal');

        $lead = $this->createLead([
            'merek_id' => $this->brandA->id,
            'status' => 'qualified',
        ]);

        // Prospek terdaftar di Produk A dan Produk B
        $itemA = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productA->id,
            'tahapan_id' => $stageBaruA->id,
        ]);

        $itemB = ProductPipelineItem::create([
            'prospek_id' => $lead->id,
            'produk_id' => $this->productB->id,
            'tahapan_id' => $stageProposalB->id,
        ]);

        // Pindahkan produk A ke tahap Kalah
        $response = $this->actingAs($this->managerUser)->postJson(
            route('manajer_pemasaran.tahapan_penjualan.move', $itemA->id),
            [
                'tahapan_id' => $stageKalahA->id,
                'kategori_alasan_kalah' => 'harga_tidak_sesuai',
                'catatan_alasan_kalah' => 'Terlalu mahal untuk produk A.',
            ]
        );

        $response->assertOk();

        // Pastikan Produk A tersimpan kalah
        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $itemA->id,
            'tahapan_id' => $stageKalahA->id,
        ]);

        // Pastikan Produk B tetap pada tahap Proposal (TIDAK BERUBAH)
        $this->assertDatabaseHas('prospek_tahapan_penjualan', [
            'id' => $itemB->id,
            'tahapan_id' => $stageProposalB->id,
        ]);

        // Pastikan status global lead TIDAK ditimpa menjadi 'lost' karena masih aktif di Produk B
        $lead->refresh();
        $this->assertNotEquals('lost', $lead->status);
    }
}
