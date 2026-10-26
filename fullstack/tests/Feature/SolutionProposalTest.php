<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolutionProposalTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $manajer;
    private User $sales;
    private User $desainer;
    private Brand $brandA;
    private Brand $brandB;
    private Lead $leadA;
    private ProspectResearch $approvedResearch;
    private Product $productA;
    private ProductVariant $variantA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $this->sales = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $this->desainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value, 'is_active' => true]);

        $this->brandA = Brand::create(['nama' => 'Brand Solusi A', 'slug' => 'brand-solusi-a', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand Solusi B', 'slug' => 'brand-solusi-b', 'is_active' => true]);

        $this->sales->brands()->attach($this->brandA->id);
        $this->manajer->brands()->attach($this->brandA->id);

        $this->leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'PT Pelanggan Prioritas',
            'email' => 'kontak@pelanggan.com',
            'whatsapp_number' => '081234567890',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
            'stage' => 'qualified',
            'status' => 'active',
        ]);

        $template = \App\Models\ResearchTemplate::create([
            'scope_type' => 'global',
            'code' => 'TPL-PROP-01',
            'title' => 'Template Proposal Test',
            'version' => 1,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);

        $this->approvedResearch = ProspectResearch::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $this->leadA->id,
            'template_id' => $template->id,
            'analyst_user_id' => $this->superAdmin->id,
            'research_number' => 'RES-2026-0001',
            'title' => 'Riset Kebutuhan ERP PT Pelanggan',
            'research_date' => now()->toDateString(),
            'status' => 'approved',
            'is_locked' => true,
            'fit_score' => 88.5,
            'approved_at' => now(),
        ]);

        $type = ProductType::create(['name' => 'Layanan Cloud', 'slug' => 'layanan-cloud', 'is_active' => true]);
        $this->productA = Product::create([
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'owner_id' => $this->superAdmin->id,
            'name' => 'Cloud ERP Pro',
            'slug' => 'cloud-erp-pro',
            'price' => 1000000,
            'status' => 'published',
        ]);

        $this->variantA = ProductVariant::create([
            'product_id' => $this->productA->id,
            'name' => 'Lisensi Tahunan',
            'sku' => 'VAR-001',
            'price_difference' => 200000,
            'is_active' => true,
        ]);
    }

    /** Memastikan penolakan pembuatan proposal dari riset yang belum disetujui. */
    public function test_cannot_create_proposal_from_unapproved_research(): void
    {
        $draftResearch = ProspectResearch::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $this->leadA->id,
            'template_id' => $this->approvedResearch->template_id,
            'analyst_user_id' => $this->superAdmin->id,
            'research_number' => 'RES-2026-0002',
            'title' => 'Riset Draf',
            'research_date' => now()->toDateString(),
            'status' => 'draft',
            'is_locked' => false,
        ]);

        $payload = [
            'research_id' => $draftResearch->id,
            'lead_id' => $this->leadA->id,
            'title' => 'Proposal Solusi Draf',
            'proposal_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $this->productA->id,
                    'solution_description' => 'Solusi awal',
                    'quantity' => 1,
                    'unit_price' => 1000000,
                    'discount_percentage' => 0,
                ],
            ],
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.store'), $payload);

        $response->assertSessionHasErrors('research_id');
        $this->assertDatabaseCount('proposal_solusi', 0);
    }

    /** Memastikan penolakan proposal yang merujuk lead dan riset lintas brand berbeda. */
    public function test_cannot_create_proposal_across_different_brands(): void
    {
        $leadB = Lead::create([
            'merek_id' => $this->brandB->id,
            'name' => 'PT Brand B',
            'stage' => 'qualified',
            'status' => 'active',
        ]);

        $payload = [
            'research_id' => $this->approvedResearch->id,
            'lead_id' => $leadB->id,
            'title' => 'Proposal Lintas Brand',
            'proposal_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $this->productA->id,
                    'solution_description' => 'Solusi ilegal',
                    'quantity' => 1,
                    'unit_price' => 1000000,
                ],
            ],
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.store'), $payload);

        $response->assertSessionHasErrors('lead_id');
    }

    /** Memastikan sales dapat membuat proposal draf dan kalkulasi harga server-side akurat. */
    public function test_sales_can_create_proposal_draft_with_server_calculation(): void
    {
        $payload = [
            'research_id' => $this->approvedResearch->id,
            'lead_id' => $this->leadA->id,
            'title' => 'Proposal Penawaran Solusi Unggulan',
            'proposal_date' => now()->toDateString(),
            'valid_until' => now()->addDays(14)->toDateString(),
            'discount_amount' => 50000,
            'items' => [
                [
                    'product_id' => $this->productA->id,
                    'product_variant_id' => $this->variantA->id,
                    'solution_description' => 'Implementasi Pro',
                    'quantity' => 2,
                    'unit_price' => 1000000,
                    'discount_percentage' => 10, // 2 * 1jt * 0.9 = 1.800.000
                ],
            ],
        ];

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.store'), $payload);

        $response->assertRedirect();

        $proposal = SolutionProposal::first();
        $this->assertNotNull($proposal);
        $this->assertEquals(1800000, (float) $proposal->total_original_value);
        $this->assertEquals(50000, (float) $proposal->discount_amount);
        $this->assertEquals(1750000, (float) $proposal->final_offered_value);
        $this->assertEquals('draft', $proposal->status);
        $this->assertEquals(1, $proposal->version);
    }

    /** Memastikan proposal dapat diajukan untuk tinjauan manajer. */
    public function test_sales_can_submit_proposal_for_review(): void
    {
        $proposal = SolutionProposal::create([
            'merek_id' => $this->brandA->id,
            'lead_id' => $this->leadA->id,
            'research_id' => $this->approvedResearch->id,
            'proposal_number' => 'PROP-202610-001',
            'title' => 'Proposal Uji',
            'version' => 1,
            'status' => 'draft',
            'author_user_id' => $this->sales->id,
            'assigned_user_id' => $this->sales->id,
            'proposal_date' => now()->toDateString(),
            'valid_until' => now()->addDays(14)->toDateString(),
            'total_original_value' => 500000,
            'final_offered_value' => 500000,
        ]);

        $proposal->items()->create([
            'merek_id' => $this->brandA->id,
            'product_id' => $this->productA->id,
            'solution_description' => 'Deskripsi',
            'quantity' => 1,
            'unit_price' => 500000,
            'discount_percentage' => 0,
            'subtotal' => 500000,
            'order_index' => 1,
        ]);

        $response = $this->actingAs($this->sales)
            ->post(route('staf_cs_sales.proposal.submit', $proposal));

        $response->assertRedirect();
        $this->assertEquals('submitted', $proposal->fresh()->status);
        $this->assertNotNull($proposal->fresh()->submitted_at);
    }

    /** Memastikan desainer konten tidak memiliki akses ke proposal solusi. */
    public function test_content_designer_cannot_access_proposals(): void
    {
        $response = $this->actingAs($this->desainer)
            ->get(route('staf_cs_sales.proposal.index'));

        $response->assertForbidden();
    }
}
