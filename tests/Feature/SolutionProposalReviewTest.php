<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolutionProposalReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $manajer;
    private User $sales;
    private Brand $brand;
    private Lead $lead;
    private ProspectResearch $research;
    private SolutionProposal $submittedProposal;
    private Product $prod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->sales = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $this->brand = Brand::create(['nama' => 'Brand Review A', 'slug' => 'brand-review-a', 'is_active' => true]);

        $this->manajer->brands()->attach($this->brand->id);
        $this->sales->brands()->attach($this->brand->id);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'name' => 'PT Klien Utama',
            'stage' => 'qualified',
            'status' => 'active',
        ]);

        $template = \App\Models\ResearchTemplate::create([
            'scope_type' => 'global',
            'code' => 'TPL-REV-01',
            'title' => 'Template Proposal Review Test',
            'version' => 1,
            'is_active' => true,
            'created_by' => $this->manajer->id,
        ]);

        $this->research = ProspectResearch::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $this->lead->id,
            'template_id' => $template->id,
            'analyst_user_id' => $this->manajer->id,
            'research_number' => 'RES-REV-001',
            'title' => 'Riset Kebutuhan',
            'research_date' => now()->toDateString(),
            'status' => 'approved',
            'is_locked' => true,
        ]);

        $this->submittedProposal = SolutionProposal::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $this->lead->id,
            'research_id' => $this->research->id,
            'proposal_number' => 'PROP-202610-SUB01',
            'title' => 'Proposal Diajukan',
            'status' => 'submitted',
            'version' => 1,
            'author_user_id' => $this->sales->id,
            'assigned_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
            'valid_until' => now()->addDays(14)->toDateString(),
            'total_original_value' => 1000000,
            'discount_amount' => 100000,
            'final_offered_value' => 900000,
        ]);

        $type = ProductType::create(['name' => 'Paket Layanan', 'slug' => 'paket-layanan', 'is_active' => true]);
        $this->prod = Product::create([
            'merek_id' => $this->brand->id,
            'product_type_id' => $type->id,
            'owner_id' => $this->manajer->id,
            'name' => 'Produk Lisensi Cloud',
            'slug' => 'produk-lisensi-cloud',
            'price' => 1000000,
            'status' => 'published',
        ]);

        $this->submittedProposal->items()->create([
            'merek_id' => $this->brand->id,
            'product_id' => $this->prod->id,
            'solution_description' => 'Solusi Lisensi',
            'quantity' => 1,
            'unit_price' => 1000000,
            'discount_percentage' => 0,
            'subtotal' => 1000000,
            'order_index' => 1,
        ]);
    }

    /** Memastikan manajer dapat menyetujui proposal dan dokumen terkunci beserta snapshot. */
    public function test_manager_can_approve_proposal_and_lock_document(): void
    {
        $payload = [
            'action' => 'approved',
            'review_notes' => 'Disetujui untuk dipresentasikan.',
        ];

        $response = $this->actingAs($this->manajer)
            ->post(route('manajer_pemasaran.peninjauan_proposal.review', $this->submittedProposal), $payload);

        $response->assertRedirect();

        $fresh = $this->submittedProposal->fresh();
        $this->assertEquals('approved', $fresh->status);
        $this->assertTrue($fresh->is_locked);
        $this->assertNotNull($fresh->approved_at);

        $this->assertDatabaseHas('peninjauan_proposal', [
            'proposal_solusi_id' => $this->submittedProposal->id,
            'tindakan' => 'approved',
            'versi_proposal' => 1,
            'peninjau_user_id' => $this->manajer->id,
        ]);

        $review = SolutionProposalReview::where('proposal_solusi_id', $this->submittedProposal->id)->first();
        $this->assertNotNull($review->approved_snapshot);
        $this->assertEquals(900000, $review->approved_snapshot['final_offered_value']);
    }

    /** Memastikan manajer dapat meminta revisi dan versi proposal dinaikkan. */
    public function test_manager_can_request_revision_and_increment_version(): void
    {
        $payload = [
            'action' => 'request_revision',
            'review_notes' => 'Tolong sesuaikan diskon maksimal 5%.',
        ];

        $response = $this->actingAs($this->manajer)
            ->post(route('manajer_pemasaran.peninjauan_proposal.review', $this->submittedProposal), $payload);

        $response->assertRedirect();

        $fresh = $this->submittedProposal->fresh();
        $this->assertEquals('draft', $fresh->status);
        $this->assertEquals(2, $fresh->version);
        $this->assertFalse($fresh->is_locked);

        $this->assertDatabaseHas('peninjauan_proposal', [
            'proposal_solusi_id' => $this->submittedProposal->id,
            'tindakan' => 'request_revision',
            'versi_proposal' => 1,
        ]);
    }

    /** Memastikan proposal yang telah disetujui tidak dapat diedit secara langsung. */
    public function test_approved_and_locked_proposal_cannot_be_updated_directly(): void
    {
        $this->submittedProposal->update(['status' => 'approved', 'is_locked' => true]);

        $payload = [
            'title' => 'Judul Berubah Tanpa Izin',
            'proposal_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $this->prod->id,
                    'solution_description' => 'Ubah',
                    'quantity' => 5,
                    'unit_price' => 500000,
                ],
            ],
        ];

        $response = $this->actingAs($this->sales)
            ->put(route('staf_cs_sales.proposal.update', $this->submittedProposal), $payload);

        $response->assertForbidden();
    }

    /** Memastikan alur pencatatan presentasi dan hasil penawaran (deal won). */
    public function test_sales_can_present_proposal_and_mark_deal_won(): void
    {
        $this->submittedProposal->update(['status' => 'approved', 'is_locked' => true]);

        // Presentasi
        $presResponse = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.present', $this->submittedProposal));
        $presResponse->assertRedirect();
        $this->assertEquals('presented', $this->submittedProposal->fresh()->status);

        // Keputusan deal won
        $resultResponse = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.result', $this->submittedProposal), ['result' => 'accepted']);
        $resultResponse->assertRedirect();
        $this->assertEquals('accepted', $this->submittedProposal->fresh()->status);
    }
}
