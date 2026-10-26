<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectResearch;
use App\Models\ResearchTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProspectResearchReviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $stafRiset;
    protected User $manajerPemasaran;
    protected Brand $brandAlpha;
    protected Lead $leadAlpha;
    protected ResearchTemplate $templateGlobal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandAlpha = Brand::create(['nama' => 'Brand Alpha', 'slug' => 'brand-alpha', 'is_active' => true]);

        $this->superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->stafRiset = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $this->manajerPemasaran = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);

        $this->stafRiset->brands()->attach($this->brandAlpha);
        $this->manajerPemasaran->brands()->attach($this->brandAlpha);

        $this->leadAlpha = Lead::create([
            'merek_id' => $this->brandAlpha->id,
            'name' => 'PT Megah Nusantara',
            'email' => 'kontak@megah.co.id',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $this->templateGlobal = ResearchTemplate::create([
            'scope_type' => 'global',
            'code' => 'TPL-GLOBAL-TEST',
            'title' => 'Template Global Uji',
            'version' => 1,
            'is_active' => true,
            'created_by' => $this->superAdmin->id,
        ]);
    }

    /** Uji alur approval oleh manajer menghasilkan snapshot dokumen dan mengunci riset. */
    public function test_approval_workflow_creates_immutable_snapshot_and_locks_document(): void
    {
        $research = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-TEST-003',
            'title' => 'Riset Siap Disetujui',
            'status' => 'submitted',
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'fit_score' => 85.50,
            'version' => 1,
            'is_locked' => false,
        ]);

        $response = $this->actingAs($this->manajerPemasaran)->post(
            route('manajer_pemasaran.peninjauan-riset.review', $research),
            [
                'action' => 'approved',
                'review_notes' => 'Analisis komprehensif, siap untuk penawaran solusi produk.',
            ]
        );

        $response->assertRedirect(route('manajer_pemasaran.peninjauan-riset.index'));

        $research->refresh();
        $this->assertEquals('approved', $research->status);
        $this->assertTrue($research->is_locked);
        $this->assertNotNull($research->approved_at);

        $this->assertDatabaseHas('peninjauan_riset', [
            'riset_prospek_id' => $research->id,
            'peninjau_user_id' => $this->manajerPemasaran->id,
            'tindakan' => 'approved',
            'versi_dokumen' => 1,
        ]);
    }

    /** Uji alur permintaan revisi menaikkan nomor versi dokumen riset. */
    public function test_request_revision_increments_version_number(): void
    {
        $research = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-TEST-004',
            'title' => 'Riset Perlu Revisi',
            'status' => 'submitted',
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'version' => 1,
        ]);

        $response = $this->actingAs($this->manajerPemasaran)->post(
            route('manajer_pemasaran.peninjauan-riset.review', $research),
            [
                'action' => 'request_revision',
                'review_notes' => 'Mohon tambahkan bukti sitasi dari laporan keuangan kuartal 3.',
            ]
        );

        $response->assertRedirect(route('manajer_pemasaran.peninjauan-riset.index'));

        $research->refresh();
        $this->assertEquals('draft', $research->status);
        $this->assertEquals(2, $research->version);
        $this->assertFalse($research->is_locked);
        $this->assertDatabaseHas('peninjauan_riset', [
            'riset_prospek_id' => $research->id,
            'tindakan' => 'request_revision',
            'versi_dokumen' => 1,
        ]);
    }

    /** Uji riset yang telah dikunci tidak dapat diperbarui kembali. */
    public function test_locked_or_approved_research_cannot_be_updated(): void
    {
        $research = ProspectResearch::create([
            'merek_id' => $this->brandAlpha->id,
            'lead_id' => $this->leadAlpha->id,
            'template_id' => $this->templateGlobal->id,
            'research_number' => 'RES-LOCKED-001',
            'title' => 'Riset Sudah Disetujui',
            'status' => 'approved',
            'is_locked' => true,
            'research_date' => '2026-10-17',
            'analyst_user_id' => $this->stafRiset->id,
            'version' => 1,
        ]);

        $response = $this->actingAs($this->stafRiset)->put(
            route('staf_riset_data.riset.update', $research),
            [
                'title' => 'Perubahan Ilegal Pada Dokumen Terkunci',
                'research_date' => '2026-10-18',
            ]
        );

        $response->assertStatus(403);
    }
}
