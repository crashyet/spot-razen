<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadDuplicate;
use App\Models\Segment;
use App\Models\User;
use App\Support\DuplicateDetector;
use App\Support\LeadImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Tahap4LeadDeduplikasiSegmenImportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();
        $this->brand = Brand::create(['nama' => 'Brand Uji 4', 'slug' => 'brand-uji-4', 'apakah_aktif' => true]);
        $this->admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    /** C06: Lead tanpa kontak tidak boleh menduplikasi seluruh prospek lain. */
    public function test_c06_lead_tanpa_identitas_kontak_tidak_dianggap_duplikat(): void
    {
        $lead1 = Lead::create(['brand_id' => $this->brand->id, 'created_by' => $this->admin->id, 'name' => 'Budi 1']);
        $lead2 = Lead::create(['brand_id' => $this->brand->id, 'created_by' => $this->admin->id, 'name' => 'Santoso']);

        DuplicateDetector::detectForLead($lead2);

        $this->assertDatabaseMissing('duplikat_prospek', [
            'merek_id' => $this->brand->id,
            'prospek_utama_id' => min($lead1->id, $lead2->id),
            'prospek_duplikat_id' => max($lead1->id, $lead2->id),
        ]);
    }

    /** C05: Penggabungan lead idempoten dan mengalihkan relasi serta dapat di-unmerge. */
    public function test_c05_merge_lead_idempoten_dan_satukan_relasi(): void
    {
        $primary = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->admin->id,
            'name' => 'Klien Utama',
            'phone' => '081234567890',
        ]);
        $secondary = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->admin->id,
            'name' => 'Klien Duplikat',
            'phone' => '081234567890',
            'email' => 'klien@example.com',
            'city' => 'Surabaya',
        ]);

        DuplicateDetector::detectForLead($secondary);
        $duplicate = LeadDuplicate::where('prospek_utama_id', min($primary->id, $secondary->id))
            ->where('prospek_duplikat_id', max($primary->id, $secondary->id))
            ->firstOrFail();

        // Eksekusi merge
        DuplicateDetector::merge($duplicate, $primary->id, $this->admin);
        $duplicate->refresh();
        $primary->refresh();
        $secondary->refresh();

        $this->assertEquals('merged', $duplicate->status);
        $this->assertTrue((bool) $secondary->apakah_digabung);
        $this->assertEquals($primary->id, $secondary->digabung_ke_prospek_id);
        $this->assertEquals('klien@example.com', $primary->email);
        $this->assertEquals('Surabaya', $primary->kota);

        // Eksekusi ulang tidak merusak data (idempoten)
        DuplicateDetector::merge($duplicate, $primary->id, $this->admin);
        $this->assertEquals('merged', $duplicate->status);

        // Eksekusi unmerge
        DuplicateDetector::unmerge($duplicate, $this->admin);
        $duplicate->refresh();
        $secondary->refresh();
        $primary->refresh();

        $this->assertEquals('pending', $duplicate->status);
        $this->assertFalse((bool) $secondary->apakah_digabung);
        $this->assertNull($secondary->digabung_ke_prospek_id);
        $this->assertNull($primary->email);
    }

    /** C14: Evaluasi segmen statis dan dinamis mengecualikan prospek yang digabung. */
    public function test_c14_segmen_eksklusikan_prospek_digabung_dan_dukung_filter(): void
    {
        $leadActive = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->admin->id,
            'name' => 'Lead Aktif',
            'city' => 'Bandung',
            'status' => 'new',
            'apakah_digabung' => false,
        ]);
        $leadMerged = Lead::create([
            'brand_id' => $this->brand->id,
            'created_by' => $this->admin->id,
            'name' => 'Lead Merged',
            'city' => 'Bandung',
            'status' => 'new',
            'apakah_digabung' => true,
        ]);

        // Segmen dinamis
        $dynamicSegment = Segment::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->admin->id,
            'name' => 'Segmen Bandung',
            'slug' => 'segmen-bandung',
            'type' => 'dynamic',
            'filters' => ['city' => 'Bandung', 'lead_status' => 'new'],
            'is_active' => true,
        ]);

        $matchedIds = $dynamicSegment->buildQuery()->pluck('id')->toArray();
        $this->assertContains($leadActive->id, $matchedIds);
        $this->assertNotContains($leadMerged->id, $matchedIds);

        // Segmen statis
        $staticSegment = Segment::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->admin->id,
            'name' => 'Segmen Statis',
            'slug' => 'segmen-statis',
            'type' => 'static',
            'is_active' => true,
        ]);
        $staticSegment->leads()->attach([$leadActive->id, $leadMerged->id]);

        $staticMatchedIds = $staticSegment->buildQuery()->pluck('prospek.id')->toArray();
        $this->assertContains($leadActive->id, $staticMatchedIds);
        $this->assertNotContains($leadMerged->id, $staticMatchedIds);
    }

    /** C20: Impor prospek mendukung retry tanpa gagal duplikasi basis data. */
    public function test_c20_import_prospek_idempoten_pada_kontak_sama(): void
    {
        $csvContent = "Nama,Nomor Telepon,Email\nBudi Santoso,081234567899,budi@example.com\n";
        $tempFile = tempnam(sys_get_temp_dir(), 'csv_test');
        file_put_contents($tempFile, $csvContent);

        $result1 = LeadImporter::import(
            filePath: $tempFile,
            extension: 'csv',
            brandId: $this->brand->id,
            sourceType: 'csv_import',
            legalBasis: 'consent',
            columnMapping: ['name' => 'Nama', 'phone' => 'Nomor Telepon', 'email' => 'Email'],
            user: $this->admin
        );
        $this->assertEquals(1, $result1['imported']);
        $this->assertEquals(0, $result1['failed']);

        // Retry impor file yang sama
        $result2 = LeadImporter::import(
            filePath: $tempFile,
            extension: 'csv',
            brandId: $this->brand->id,
            sourceType: 'csv_import',
            legalBasis: 'consent',
            columnMapping: ['name' => 'Nama', 'phone' => 'Nomor Telepon', 'email' => 'Email'],
            user: $this->admin
        );
        $this->assertEquals(1, $result2['imported']);
        $this->assertEquals(0, $result2['failed']);

        // Prospek di database tetap 1 (tidak duplikat)
        $this->assertEquals(1, Lead::where('merek_id', $this->brand->id)->count());
        unlink($tempFile);
    }
}

