<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SegmentExportTest extends TestCase
{
    use RefreshDatabase;

    private User $stafRiset;
    private User $desainer;
    private Brand $brandA;
    private Brand $brandB;
    private Segment $segmentA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::create(['nama' => 'Brand A', 'slug' => 'brand-a', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand B', 'slug' => 'brand-b', 'is_active' => true]);

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $this->desainer->brands()->attach($this->brandA->id);

        $this->segmentA = Segment::create([
            'merek_id' => $this->brandA->id,
            'created_by' => $this->stafRiset->id,
            'name' => 'Segmen Prioritas',
            'slug' => 'segmen-prioritas',
            'type' => 'static',
            'description' => 'Target prioritas',
        ]);

        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'city' => 'Jakarta',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $this->segmentA->leads()->attach($lead->id, ['added_at' => now()]);
    }

    /** Ekspor segmen berhasil dengan streaming CSV dan mencatat Audit Log. */
    public function test_staf_riset_can_export_segment_and_logs_audit(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.segmen.export', $this->segmentA), [
                'reason' => 'Keperluan analisis riset kuartal pertama',
                'mask_sensitive' => '0',
            ]);

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('Content-Type'));

        // Pastikan audit log tercatat
        $log = AuditLog::where('tindakan', 'export_segment')->first();
        $this->assertNotNull($log);
        $this->assertEquals('Segmen Prospek', $log->objectLabel());
        $this->assertStringContainsString('Keperluan analisis', $log->description);
    }

    /** Ekspor dengan masking data menyamarkan nomor telepon dan email. */
    public function test_export_with_masking_masks_sensitive_data(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.segmen.export', $this->segmentA), [
                'reason' => 'Analisis tim eksternal',
                'mask_sensitive' => '1',
            ]);

        $response->assertStatus(200);
        $content = $response->streamedContent();

        $this->assertStringContainsString('b***@example.com', $content);
        $this->assertStringNotContainsString('budi@example.com', $content);
    }

    /** Alasan ekspor wajib diisi. */
    public function test_export_requires_reason(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.segmen.export', $this->segmentA), [
                'reason' => '',
            ]);

        $response->assertSessionHasErrors('reason');
    }

    /** Role tanpa hak akses dilarang mengekspor segmen. */
    public function test_unauthorized_role_cannot_export_segment(): void
    {
        $response = $this->actingAs($this->desainer)
            ->post(route('staf_riset_data.segmen.export', $this->segmentA), [
                'reason' => 'Coba ekspor ilegal',
            ]);

        $response->assertStatus(403);
    }
}
