<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadSource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class LeadImportTest extends TestCase
{
    use RefreshDatabase;

    private User $stafRiset;
    private User $stafBrandLain;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'is_active' => true]);

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);

        $this->stafBrandLain = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafBrandLain->brands()->attach($this->brandB->id);
    }

    /** Menampilkan form impor lead. */
    public function test_import_page_can_be_viewed(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->get(route('staf_riset_data.lead.import.create'));

        $response->assertStatus(200);
        $response->assertSee('Impor Data Prospek Batch');
    }

    /** Mengunggah berkas CSV dan mendapatkan pratinjau 20 baris serta token sesi aman. */
    public function test_csv_upload_can_be_parsed_for_preview_with_token(): void
    {
        $csvContent = "Nama,Telepon,Email,Kota\nBudi,08123456789,budi@example.com,Surabaya\nSiti,08987654321,siti@example.com,Malang";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csvContent);

        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);

        $response->assertStatus(200);
        $response->assertSee('Pemetaan Kolom');
        $response->assertSee('Budi');
        $response->assertSee('Siti');

        $importToken = $response->viewData('importToken');
        $this->assertNotNull($importToken);
        $this->assertTrue(session()->has("lead_import_{$importToken}"));
    }

    /** Menjalankan proses impor lead valid dengan isolasi brand dan pencatatan sumber. */
    public function test_import_process_creates_leads_and_sources(): void
    {
        GlobalBlock::create([
            'type' => 'whatsapp',
            'identifier' => '628111111111',
            'reason' => 'Permintaan blokir global',
            'created_by' => $this->stafRiset->id,
        ]);

        $csvContent = "Nama,Telepon,Email,Kota,Perusahaan\nAndi,081233334444,andi@example.com,Bandung,PT Maju Jaya\nBlokir,08111111111,blokir@example.com,Jakarta,PT Sukses";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csvContent);

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $parseResponse->assertStatus(200);
        $importToken = $parseResponse->viewData('importToken');
        $this->assertNotNull($importToken);

        $processResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'consent',
                'mapping' => [
                    'name' => 'Nama',
                    'phone' => 'Telepon',
                    'email' => 'Email',
                    'city' => 'Kota',
                    'company_name' => 'Perusahaan',
                ],
            ]);

        $processResponse->assertStatus(200);
        $processResponse->assertSee('Ringkasan Hasil Eksekusi Impor');

        // Lead Andi berhasil disimpan
        $lead = Lead::where('nama', 'Andi')->first();
        $this->assertNotNull($lead);
        $this->assertEquals($this->brandA->id, $lead->merek_id);
        $this->assertEquals('6281233334444', $lead->normalized_phone);

        // Perusahaan dibuat dan terhubung
        $this->assertNotNull($lead->business_id);
        $this->assertEquals('PT Maju Jaya', $lead->business->name);

        // Sumber dicatat
        $source = LeadSource::where('prospek_id', $lead->id)->first();
        $this->assertNotNull($source);
        $this->assertEquals('csv_import', $source->source_type);
        $this->assertEquals('consent', $source->legal_basis);

        // Nomor yang terblokir global tidak tersimpan
        $this->assertNull(Lead::where('nama', 'Blokir')->first());

        // Audit log tercatat
        $log = AuditLog::where('tindakan', 'import_leads')->first();
        $this->assertNotNull($log);
    }

    /** Mendeteksi dan menolak duplikasi nomor telepon/email dalam satu berkas yang sama. */
    public function test_intra_file_duplicates_are_rejected(): void
    {
        $csvContent = "Nama,Telepon,Email\nKontak Pertama,081299998888,pertama@example.com\nKontak Duplikat,081299998888,lain@example.com";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csvContent);

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $importToken = $parseResponse->viewData('importToken');

        $processResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'consent',
                'mapping' => [
                    'name' => 'Nama',
                    'phone' => 'Telepon',
                    'email' => 'Email',
                ],
            ]);

        $processResponse->assertStatus(200);
        $result = $processResponse->viewData('result');

        $this->assertEquals(2, $result['total']);
        $this->assertEquals(1, $result['imported']);
        $this->assertEquals(1, $result['failed']);
        $this->assertStringContainsString('Nomor telepon duplikat dengan baris #2', $result['failed_rows'][0]['reason']);
    }

    /** Token impor yang sudah diproses tidak dapat dieksekusi ulang. */
    public function test_import_token_cannot_be_reused(): void
    {
        $csvContent = "Nama,Telepon\nBudi,08123456789";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csvContent);

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $importToken = $parseResponse->viewData('importToken');

        // Eksekusi pertama
        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'consent',
                'mapping' => ['name' => 'Nama', 'phone' => 'Telepon'],
            ]);

        // Eksekusi kedua dengan token yang sama harus ditolak
        $secondResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'consent',
                'mapping' => ['name' => 'Nama', 'phone' => 'Telepon'],
            ]);

        $secondResponse->assertRedirect(route('staf_riset_data.lead.import.create'));
        $secondResponse->assertSessionHasErrors('file');
    }

    /** Pengguna tidak dapat memproses sesi impor milik pengguna lain atau brand yang tidak diizinkan. */
    public function test_unauthorized_user_cannot_process_other_users_import(): void
    {
        $csvContent = "Nama,Telepon\nRahasia,08123456789";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csvContent);

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $importToken = $parseResponse->viewData('importToken');

        // Pengguna brand lain mencoba mengeksekusi token ini
        $response = $this->actingAs($this->stafBrandLain)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'consent',
                'mapping' => ['name' => 'Nama', 'phone' => 'Telepon'],
            ]);

        $response->assertRedirect(route('staf_riset_data.lead.import.create'));
        $response->assertSessionHasErrors('file');
    }

    /** Laporan baris gagal dapat diunduh dalam format CSV dengan sanitasi formula injection. */
    public function test_failed_report_can_be_downloaded_with_formula_sanitization(): void
    {
        session()->put('import_failed_rows', [
            [
                'row' => 2,
                'name' => '=cmd|"/C calc"!A0',
                'phone' => '08123456789',
                'email' => 'test@example.com',
                'reason' => 'Data tidak valid',
            ],
        ]);

        $response = $this->actingAs($this->stafRiset)
            ->get(route('staf_riset_data.lead.import.download_failed'));

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('Content-Type'));

        $content = $response->streamedContent();
        // Karakter formula injection harus dinetralkan dengan apostrof di awal
        $this->assertStringContainsString("'=cmd|", $content);
        // Detail SQL atau exception database tidak boleh ada
        $this->assertStringNotContainsString('SQLSTATE', $content);
        $this->assertStringNotContainsString('Syntax error', $content);
    }

    /** Uji performa pemrosesan batch besar untuk mengukur konsumsi waktu dan memori. */
    public function test_import_performance_and_memory_consumption(): void
    {
        $rows = ["Nama,Telepon,Email,Kota,Perusahaan"];
        for ($i = 1; $i <= 300; $i++) {
            $phone = '081' . str_pad((string)$i, 8, '0', STR_PAD_LEFT);
            $rows[] = "Prospek Batch {$i},{$phone},prospek{$i}@example.com,Kota {$i},PT Perusahaan {$i}";
        }
        $csvContent = implode("\n", $rows);
        $file = UploadedFile::fake()->createWithContent('large_leads.csv', $csvContent);

        $startTime = microtime(true);
        $startMemory = memory_get_usage();

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $importToken = $parseResponse->viewData('importToken');

        $processResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'legitimate_interest',
                'mapping' => [
                    'name' => 'Nama',
                    'phone' => 'Telepon',
                    'email' => 'Email',
                    'city' => 'Kota',
                    'company_name' => 'Perusahaan',
                ],
            ]);

        $elapsedTime = microtime(true) - $startTime;
        $memoryPeak = memory_get_peak_usage() - $startMemory;

        $processResponse->assertStatus(200);
        $result = $processResponse->viewData('result');

        $this->assertEquals(300, $result['total']);
        $this->assertEquals(300, $result['imported']);
        $this->assertEquals(0, $result['failed']);

        // Pemrosesan 300 baris harus selesai di bawah 10 detik tanpa lonjakan memori tak wajar (< 35MB)
        $this->assertLessThan(10.0, $elapsedTime, "Waktu pemrosesan ({$elapsedTime}s) melebihi batas 10 detik.");
        $this->assertLessThan(35 * 1024 * 1024, $memoryPeak, "Konsumsi memori ({$memoryPeak} bytes) melebihi 35MB.");
    }
}
