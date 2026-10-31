<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Jobs\ProcessLeadImportBatchJob;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadImportBatch;
use App\Models\User;
use App\Support\LeadImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class LeadImportDatabaseQueueVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $stafBrandA;
    private User $stafBrandB;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

        config(['queue.default' => 'database']);

        $this->brandA = Brand::create(['nama' => 'Brand Alfa Verifikasi', 'slug' => 'brand-alfa-verif', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand Beta Verifikasi', 'slug' => 'brand-beta-verif', 'is_active' => true]);

        $this->stafBrandA = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $this->stafBrandA->brands()->attach($this->brandA->id);

        $this->stafBrandB = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $this->stafBrandB->brands()->attach($this->brandB->id);
    }

    private function makeCsv(int $count, string $prefix = 'p'): string
    {
        $rows = ["Nama,Telepon,Email,Kota,Perusahaan"];
        for ($i = 1; $i <= $count; $i++) {
            $num = str_pad((string)$i, 6, '0', STR_PAD_LEFT);
            $rows[] = "{$prefix} {$i},0812{$num},{$prefix}{$i}@example.com,Kota {$i},PT Mitra {$i}";
        }
        $content = implode("\n", $rows);
        $path = 'imports/' . uniqid() . "_{$prefix}.csv";
        Storage::disk('local')->put($path, $content);
        return $path;
    }

    /** 1 & 2: HTTP segera return status queued & Job tercatat di tabel jobs database */
    public function test_1_and_2_http_immediately_returns_queued_and_job_in_db(): void
    {
        $csv = "Nama,Telepon,Email\nBudi,081211110001,budi@example.com\nSiti,081211110002,siti@example.com";
        $file = UploadedFile::fake()->createWithContent('leads.csv', $csv);

        $parse = $this->actingAs($this->stafBrandA)->post(route('staf_riset_data.lead.import.parse'), [
            'merek_id' => $this->brandA->id,
            'file' => $file,
        ]);
        $token = $parse->viewData('importToken');

        $response = $this->actingAs($this->stafBrandA)->post(route('staf_riset_data.lead.import.store'), [
            'import_token' => $token,
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
        ]);

        $batch = LeadImportBatch::where('merek_id', $this->brandA->id)->latest()->first();
        $this->assertNotNull($batch);
        $response->assertRedirect(route('staf_riset_data.lead.import.status', $batch->uuid));

        $this->assertEquals('queued', $batch->status);
        $this->assertEquals(0, Lead::where('merek_id', $this->brandA->id)->count());

        $queuedJobCount = DB::table('jobs')->where('payload', 'like', '%ProcessLeadImportBatchJob%')->count();
        $this->assertEquals(1, $queuedJobCount);
    }

    /** 3: Worker lokal memproses antrean: status queued -> processing -> completed */
    public function test_3_local_queue_worker_processes_job_to_completed(): void
    {
        $path = $this->makeCsv(10, 'worker_step');
        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'step.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email', 'city' => 'Kota', 'company_name' => 'Perusahaan'],
            'total_rows' => 10,
        ]);

        ProcessLeadImportBatchJob::dispatch($batch->id);
        $this->assertEquals(1, DB::table('jobs')->count());

        Artisan::call('queue:work', ['connection' => 'database', '--once' => true]);

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(10, $batch->processed_rows);
        $this->assertEquals(10, $batch->imported_rows);
        $this->assertEquals(10, $batch->checkpoint_offset);
        $this->assertEquals(10, Lead::where('merek_id', $this->brandA->id)->count());
        $this->assertEquals(0, DB::table('jobs')->count());
    }

    /** 4: Impor 1.000 baris asinkron via antrean database cocok dengan data di basis data */
    public function test_4_bulk_1000_rows_database_queue_benchmark(): void
    {
        $path = $this->makeCsv(1000, 'bulk_1000');
        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'bulk_1000.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email', 'city' => 'Kota', 'company_name' => 'Perusahaan'],
            'total_rows' => 1000,
        ]);

        ProcessLeadImportBatchJob::dispatch($batch->id);
        $this->assertEquals(1, DB::table('jobs')->count());

        $startTime = microtime(true);
        Artisan::call('queue:work', ['connection' => 'database', '--once' => true]);
        $duration = microtime(true) - $startTime;

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(1000, $batch->total_rows);
        $this->assertEquals(1000, $batch->processed_rows);
        $this->assertEquals(1000, $batch->imported_rows);
        $this->assertEquals(0, $batch->failed_rows);
        $this->assertEquals(1000, $batch->checkpoint_offset);
        $this->assertEquals(1000, Lead::where('merek_id', $this->brandA->id)->count());
        $this->assertLessThan(20.0, $duration);
    }

    /** 5: Simulasi worker terhenti di tengah jalan dan melanjutkan dari checkpoint secara aman */
    public function test_5_worker_crash_simulation_and_checkpoint_resumption(): void
    {
        $path = $this->makeCsv(60, 'resumption');
        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'resumption.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
            'total_rows' => 60,
        ]);

        LeadImporter::processBatch($batch, chunkSize: 20, limitRows: 20);
        $batch->update(['status' => 'failed', 'error_message' => 'Simulasi Worker Crash']);

        $this->assertEquals(20, Lead::where('merek_id', $this->brandA->id)->count());
        $this->assertEquals(20, $batch->checkpoint_offset);

        $resumeRes = $this->actingAs($this->stafBrandA)->post(route('staf_riset_data.lead.import.resume', $batch->uuid));
        $resumeRes->assertRedirect(route('staf_riset_data.lead.import.status', $batch->uuid));

        $batch->refresh();
        $this->assertEquals('queued', $batch->status);
        $this->assertEquals(1, DB::table('jobs')->count());

        Artisan::call('queue:work', ['connection' => 'database', '--once' => true]);

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(60, $batch->processed_rows);
        $this->assertEquals(60, $batch->imported_rows);
        $this->assertEquals(60, $batch->checkpoint_offset);
        $this->assertEquals(60, Lead::where('merek_id', $this->brandA->id)->count());
    }

    /** 6: Uji konkurensi dua worker dan retry impor idempoten */
    public function test_6_concurrent_worker_guard_and_retry_idempotency(): void
    {
        $path1 = $this->makeCsv(15, 'conc_first');
        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path1,
            'original_filename' => 'conc_first.csv',
            'extension' => 'csv',
            'status' => 'processing',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
            'total_rows' => 15,
        ]);

        $job = new ProcessLeadImportBatchJob($batch->id);
        $job->handle();

        $batch->refresh();
        $this->assertEquals('processing', $batch->status);
        $this->assertEquals(0, Lead::where('merek_id', $this->brandA->id)->count());

        $batch->update(['status' => 'queued']);
        $job->handle();
        $this->assertEquals(15, Lead::where('merek_id', $this->brandA->id)->count());

        $path2 = $this->makeCsv(15, 'conc_first');
        $batchRetry = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path2,
            'original_filename' => 'conc_retry.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
            'total_rows' => 15,
        ]);
        $jobRetry = new ProcessLeadImportBatchJob($batchRetry->id);
        $jobRetry->handle();

        $this->assertEquals(15, Lead::where('merek_id', $this->brandA->id)->count());
    }

    /** 7: Isolasi brand, persetujuan consent, dan proteksi otorisasi batch */
    public function test_7_brand_isolation_consent_and_authorization(): void
    {
        $path = $this->makeCsv(5, 'brand_a_iso');
        $batchA = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'brand_a.csv',
            'extension' => 'csv',
            'status' => 'failed',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
            'total_rows' => 5,
            'failed_details' => [['row' => 2, 'name' => '=CMD()', 'phone' => '', 'email' => '', 'reason' => 'Uji formula injection']],
        ]);

        $this->actingAs($this->stafBrandB)->get(route('staf_riset_data.lead.import.status', $batchA->uuid))->assertStatus(403);
        $this->actingAs($this->stafBrandB)->post(route('staf_riset_data.lead.import.resume', $batchA->uuid))->assertStatus(403);
        $this->actingAs($this->stafBrandB)->get(route('staf_riset_data.lead.import.download_failed_batch', $batchA->uuid))->assertStatus(403);

        $download = $this->actingAs($this->stafBrandA)->get(route('staf_riset_data.lead.import.download_failed_batch', $batchA->uuid));
        $download->assertStatus(200);
        $content = $download->streamedContent();
        $this->assertStringContainsString("'=CMD()", $content);
    }
}
