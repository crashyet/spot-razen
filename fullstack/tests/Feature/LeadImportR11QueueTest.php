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
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class LeadImportR11QueueTest extends TestCase
{
    use RefreshDatabase;

    private User $stafBrandA;
    private User $stafBrandB;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::create(['nama' => 'Merek Alfa R11', 'slug' => 'merek-alfa-r11', 'is_active' => true]);
        $this->brandB = Brand::create(['nama' => 'Merek Beta R11', 'slug' => 'merek-beta-r11', 'is_active' => true]);

        $this->stafBrandA = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafBrandA->brands()->attach($this->brandA->id);

        $this->stafBrandB = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafBrandB->brands()->attach($this->brandB->id);
    }

    /** Helper membuat file CSV sintetis di storage private */
    private function createSyntheticCsv(int $count, string $filename = 'test_r11.csv'): string
    {
        $rows = ["Nama,Telepon,Email,Kota,Perusahaan"];
        for ($i = 1; $i <= $count; $i++) {
            $num = str_pad((string)$i, 6, '0', STR_PAD_LEFT);
            $rows[] = "Prospek {$i},0812{$num},prospek{$i}@example.com,Kota {$i},PT Mitra {$i}";
        }
        $content = implode("\n", $rows);
        $path = 'imports/' . uniqid() . '_' . $filename;
        Storage::disk('local')->put($path, $content);
        return $path;
    }

    /** R11.1: Permintaan HTTP memisahkan ke antrean Job dan mengembalikan token/UUID pelacakan */
    public function test_http_dispatches_async_job_and_tracks_batch(): void
    {
        Queue::fake();

        $csv = "Nama,Telepon,Email\nBudi,081211110001,budi@example.com\nSiti,081211110002,siti@example.com";
        $file = UploadedFile::fake()->createWithContent('leads10.csv', $csv);

        $parse = $this->actingAs($this->stafBrandA)->post(route('staf_riset_data.lead.import.parse'), [
            'merek_id' => $this->brandA->id,
            'file' => $file,
        ]);
        $token = $parse->viewData('importToken');

        $response = $this->actingAs($this->stafBrandA)->postJson(route('staf_riset_data.lead.import.store'), [
            'import_token' => $token,
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
        ]);

        $response->assertStatus(202);
        $response->assertJsonStructure(['status', 'message', 'batch_uuid', 'status_url']);
        Queue::assertPushed(ProcessLeadImportBatchJob::class);

        $this->assertDatabaseHas('lead_import_batches', [
            'merek_id' => $this->brandA->id,
            'status' => 'queued',
            'total_rows' => 2,
        ]);
    }

    /** R11.2: Pemrosesan 100 baris dengan chunking dan checkpoint persisten di database */
    public function test_100_rows_chunking_and_checkpoint_persistence(): void
    {
        $path = $this->createSyntheticCsv(100, 'chunk_100.csv');

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'chunk_100.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email', 'city' => 'Kota', 'company_name' => 'Perusahaan'],
            'total_rows' => 100,
        ]);

        $importer = app(LeadImporter::class);
        $importer->processBatch($batch, chunkSize: 25);

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(100, $batch->processed_rows);
        $this->assertEquals(100, $batch->imported_rows);
        $this->assertEquals(100, $batch->checkpoint_offset);
        $this->assertEquals(0, $batch->failed_rows);

        $leadCount = Lead::where('merek_id', $this->brandA->id)->count();
        $this->assertEquals(100, $leadCount);
    }

    /** R11.3: Worker mati di tengah proses lalu dilanjutkan tanpa duplikasi data */
    public function test_interrupted_worker_resumes_from_checkpoint_without_duplication(): void
    {
        $path = $this->createSyntheticCsv(60, 'interrupted.csv');

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'interrupted.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email', 'city' => 'Kota'],
            'total_rows' => 60,
        ]);

        $importer = app(LeadImporter::class);
        // Pekerja 1 hanya menjalankan 20 baris pertama lalu terputus
        $importer->processBatch($batch, chunkSize: 20, limitRows: 20);

        // Simulasikan worker dihentikan/gagal di offset 20
        $batch->update(['status' => 'failed', 'error_message' => 'Simulasi worker terbunuh OOM/timeout']);

        $this->assertEquals(20, Lead::where('merek_id', $this->brandA->id)->count());

        // Lanjutkan batch melalui route resume
        $response = $this->actingAs($this->stafBrandA)
            ->post(route('staf_riset_data.lead.import.resume', $batch->uuid));

        $batch->refresh();
        // Pada koneksi queue sync, resume langsung menuntaskan sisa 40 baris
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(60, $batch->processed_rows);
        $this->assertEquals(60, $batch->imported_rows);
        $this->assertEquals(60, Lead::where('merek_id', $this->brandA->id)->count());
    }

    /** R11.4: Dua worker tidak dapat memproses batch yang sama secara bersamaan */
    public function test_concurrent_worker_execution_is_prevented(): void
    {
        $path = $this->createSyntheticCsv(10, 'concurrency.csv');

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'concurrency.csv',
            'extension' => 'csv',
            'status' => 'processing', // Sedang dikerjakan worker lain
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon'],
            'total_rows' => 10,
        ]);

        $job = new ProcessLeadImportBatchJob($batch->id);
        $job->handle(app(LeadImporter::class));

        $batch->refresh();
        // Tetap processing, tidak ditimpa/diulang
        $this->assertEquals('processing', $batch->status);
        $this->assertEquals(0, Lead::where('merek_id', $this->brandA->id)->count());
    }

    /** R11.5: Isolasi brand multi-tenant pada status, resume, dan unduhan kegagalan */
    public function test_brand_isolation_on_import_batch(): void
    {
        $batchA = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => 'dummy.csv',
            'original_filename' => 'batch_a.csv',
            'extension' => 'csv',
            'status' => 'failed',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => [],
            'total_rows' => 10,
        ]);

        // Staf Brand B tidak boleh melihat status batch Brand A
        $this->actingAs($this->stafBrandB)
            ->get(route('staf_riset_data.lead.import.status', $batchA->uuid))
            ->assertStatus(403);

        // Staf Brand B tidak boleh me-resume batch Brand A
        $this->actingAs($this->stafBrandB)
            ->post(route('staf_riset_data.lead.import.resume', $batchA->uuid))
            ->assertStatus(403);

        // Staf Brand B tidak boleh mengunduh log kegagalan batch Brand A
        $this->actingAs($this->stafBrandB)
            ->get(route('staf_riset_data.lead.import.download_failed_batch', $batchA->uuid))
            ->assertStatus(403);
    }

    /** R11.6: Baris tidak valid dicatat terperinci tanpa menggagalkan seluruh batch */
    public function test_invalid_rows_are_recorded_without_aborting_batch(): void
    {
        $csv = "Nama,Telepon,Email\nValid 1,081234567891,valid1@example.com\nKontak Rusak,123,bukan-email\nValid 2,081234567892,valid2@example.com";
        $path = 'imports/' . uniqid() . '_partial.csv';
        Storage::disk('local')->put($path, $csv);

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'partial.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email'],
            'total_rows' => 3,
        ]);

        $importer = app(LeadImporter::class);
        $importer->processBatch($batch);

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(3, $batch->processed_rows);
        $this->assertEquals(2, $batch->imported_rows);
        $this->assertEquals(1, $batch->failed_rows);
        $this->assertCount(1, $batch->failed_details);
        $this->assertEquals(3, $batch->failed_details[0]['row']); // Baris ke-3 (data baris ke-2 setelah header)

        // Verifikasi unduh berkas CSV kegagalan
        $download = $this->actingAs($this->stafBrandA)
            ->get(route('staf_riset_data.lead.import.download_failed_batch', $batch->uuid));
        $download->assertStatus(200);
        $download->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    /** R11.7: Uji beban 1000 baris dengan chunking dan proteksi performa */
    public function test_1000_rows_bulk_import_benchmark(): void
    {
        $path = $this->createSyntheticCsv(1000, 'bench_1000.csv');

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $this->brandA->id,
            'user_id' => $this->stafBrandA->id,
            'file_path' => $path,
            'original_filename' => 'bench_1000.csv',
            'extension' => 'csv',
            'status' => 'queued',
            'source_type' => 'csv_import',
            'legal_basis' => 'consent',
            'column_mapping' => ['name' => 'Nama', 'phone' => 'Telepon', 'email' => 'Email', 'city' => 'Kota', 'company_name' => 'Perusahaan'],
            'total_rows' => 1000,
        ]);

        $startTime = microtime(true);
        $importer = app(LeadImporter::class);
        $importer->processBatch($batch, chunkSize: 100);
        $duration = microtime(true) - $startTime;

        $batch->refresh();
        $this->assertEquals('completed', $batch->status);
        $this->assertEquals(1000, $batch->imported_rows);
        $this->assertEquals(1000, Lead::where('merek_id', $this->brandA->id)->count());

        // Pastikan eksekusi per 1000 baris dalam batas wajar (< 20 detik pada MySQL)
        $this->assertLessThan(20.0, $duration);
    }
}
