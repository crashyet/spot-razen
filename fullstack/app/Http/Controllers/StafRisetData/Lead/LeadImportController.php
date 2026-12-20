<?php

namespace App\Http\Controllers\StafRisetData\Lead;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessLeadImportBatchJob;
use App\Models\Brand;
use App\Models\LeadImportBatch;
use App\Support\LeadImporter;
use App\Support\SpreadsheetReader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadImportController extends Controller
{
    /** Menampilkan formulir awal unggah berkas impor prospek. */
    public function create(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        return view('staf_riset_data.lead.import', [
            'brands' => Brand::whereIn('id', $brandIds)->orderBy('nama')->get(),
            'step' => 'upload',
            'previewData' => null, 'importToken' => null, 'originalName' => null,
            'selectedBrand' => null, 'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Membaca pratinjau kolom berkas dan menerbitkan token sesi impor aman. */
    public function parse(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        if (! $request->filled('merek_id') && $request->filled('brand_id')) {
            $request->merge(['merek_id' => $request->input('brand_id')]);
        }

        $request->validate([
            'merek_id' => ['required', 'integer', 'in:' . $brandIds->implode(',')],
            'file' => ['required', 'file', 'max:10240', 'mimes:csv,txt,xlsx'],
        ], [
            'merek_id.required' => 'Pilih brand entitas tujuan impor prospek.',
            'merek_id.in' => 'Anda tidak memiliki hak akses ke brand yang dipilih.',
            'brand_id.required' => 'Pilih brand entitas tujuan impor prospek.',
            'brand_id.in' => 'Anda tidak memiliki hak akses ke brand yang dipilih.',
            'file.required' => 'Unggah berkas CSV atau XLSX yang valid.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
            'file.mimes' => 'Format berkas harus berupa CSV atau XLSX.',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $tempPath = $file->storeAs('imports', 'import_' . $user->id . '_' . Str::random(16) . '.' . $ext);

        $previewData = LeadImporter::preview($file, 20);
        if (empty($previewData['headers'])) {
            Storage::delete($tempPath);
            return back()->withErrors(['file' => 'Berkas tidak memiliki baris data atau tidak dapat dibaca.']);
        }

        $importToken = (string) Str::uuid();
        $merekId = (int) ($request->input('merek_id') ?? $request->input('brand_id'));
        session()->put("lead_import_{$importToken}", [
            'user_id' => $user->id, 'merek_id' => $merekId, 'brand_id' => $merekId,
            'temp_path' => $tempPath, 'extension' => $ext, 'original_name' => $file->getClientOriginalName(),
            'created_at' => now()->timestamp, 'processed' => false,
        ]);

        return view('staf_riset_data.lead.import', [
            'brands' => Brand::whereIn('id', $brandIds)->orderBy('nama')->get(),
            'step' => 'mapping', 'previewData' => $previewData, 'importToken' => $importToken,
            'originalName' => $file->getClientOriginalName(), 'selectedBrand' => Brand::find($merekId),
            'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Memproses validasi form, mencatat batch persisten, dan mendelegasikan ke Job antrean (R11). */
    public function store(Request $request): View|JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $request->validate([
            'import_token' => ['required', 'uuid'],
            'source_type' => ['required', 'string', 'in:manual_input,campaign_inbound,public_directory,referral,csv_import'],
            'legal_basis' => ['required', 'string', 'in:legitimate_interest,consent,contract,public_data'],
            'mapping' => ['required', 'array'],
            'mapping.name' => ['required', 'string'],
        ], [
            'import_token.required' => 'Token sesi impor tidak valid.',
            'legal_basis.required' => 'Dasar hukum penggunaan data wajib ditentukan sebelum impor.',
            'mapping.name.required' => 'Kolom nama prospek wajib dipetakan.',
        ]);

        $sessionKey = "lead_import_{$request->import_token}";
        $importSession = session()->get($sessionKey);
        if (! $importSession || ($importSession['user_id'] ?? null) !== $user->id) {
            return redirect()->route('staf_riset_data.lead.import.create')
                ->withErrors(['file' => 'Sesi berkas impor kedaluwarsa atau tidak sah. Silakan unggah kembali berkas Anda.']);
        }
        if (! empty($importSession['processed'])) {
            return redirect()->route('staf_riset_data.lead.import.create')
                ->withErrors(['file' => 'Berkas ini sudah pernah diproses. Silakan unggah berkas baru jika diperlukan.']);
        }

        $brandId = (int) ($importSession['merek_id'] ?? $importSession['brand_id'] ?? 0);
        if (! $user->canAccessBrand($brandId)) {
            abort(403, 'Akses ke brand tidak diizinkan.');
        }

        $tempPath = $importSession['temp_path'];
        $fullTempPath = Storage::path($tempPath);
        if (! file_exists($fullTempPath)) {
            return redirect()->route('staf_riset_data.lead.import.create')
                ->withErrors(['file' => 'Berkas fisik sementara tidak ditemukan. Silakan unggah kembali berkas Anda.']);
        }

        session()->put("{$sessionKey}.processed", true);
        $privatePath = 'imports/batch_' . $user->id . '_' . Str::random(20) . '.' . $importSession['extension'];
        Storage::disk('local')->put($privatePath, file_get_contents($fullTempPath));
        Storage::delete($tempPath);
        session()->forget($sessionKey);

        $fullPrivatePath = Storage::disk('local')->path($privatePath);
        $preview = ($importSession['extension'] === 'xlsx') ? SpreadsheetReader::readXlsx($fullPrivatePath) : SpreadsheetReader::readCsv($fullPrivatePath);
        $totalRows = max(0, count($preview) - 1);

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(), 'merek_id' => $brandId, 'user_id' => $user->id,
            'file_path' => $privatePath, 'original_filename' => $importSession['original_name'],
            'extension' => $importSession['extension'], 'status' => 'queued',
            'source_type' => $request->source_type, 'legal_basis' => $request->legal_basis,
            'column_mapping' => $request->mapping, 'total_rows' => $totalRows,
            'processed_rows' => 0, 'imported_rows' => 0, 'failed_rows' => 0, 'checkpoint_offset' => 0,
        ]);

        // LD-02: Untuk berkas kecil-menengah (<= 500 baris), jalankan segera agar tidak macet 0% jika worker antrean sedang tidak aktif
        if ($totalRows <= 500) {
            ProcessLeadImportBatchJob::dispatchSync($batch->id);
        } else {
            ProcessLeadImportBatchJob::dispatch($batch->id);
        }
        $batch->refresh();

        if ($batch->isCompleted()) {
            session()->put('import_failed_rows', $batch->failed_details ?? []);
            $brandIds = $user->isSuperAdmin() ? Brand::where('apakah_aktif', true)->pluck('id') : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');
            return view('staf_riset_data.lead.import', [
                'step' => 'result', 'batch' => $batch, 'brand' => Brand::find($brandId),
                'result' => ['total' => $batch->total_rows, 'imported' => $batch->imported_rows, 'failed' => $batch->failed_rows, 'failed_rows' => $batch->failed_details ?? []],
                'brands' => Brand::whereIn('id', $brandIds)->get(), 'previewData' => null, 'importToken' => null, 'originalName' => null,
                'selectedBrand' => null, 'mappableFields' => LeadImporter::getMappableFields(),
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'queued',
                'message' => 'Proses impor prospek berhasil dimasukkan ke antrean.',
                'batch_uuid' => $batch->uuid,
                'status_url' => route('staf_riset_data.lead.import.status', $batch->uuid),
            ], 202);
        }

        return redirect()->route('staf_riset_data.lead.import.status', $batch->uuid);
    }

    /** Menampilkan antarmuka status pemantauan progres batch secara persisten (R11). */
    public function status(Request $request, string $uuid): View|JsonResponse
    {
        $user = $request->user();
        /** @var LeadImportBatch $batch */
        $batch = LeadImportBatch::where('uuid', $uuid)->firstOrFail();
        if (! $user->canAccessBrand($batch->merek_id)) {
            abort(403, 'Akses ke batch impor brand ini ditolak.');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'uuid' => $batch->uuid, 'status' => $batch->status, 'total_rows' => $batch->total_rows,
                'processed_rows' => $batch->processed_rows, 'imported_rows' => $batch->imported_rows,
                'failed_rows' => $batch->failed_rows, 'checkpoint_offset' => $batch->checkpoint_offset,
                'progress_percent' => $batch->progressPercent(), 'can_resume' => $batch->canResume(),
                'error_message' => $batch->error_message, 'is_completed' => $batch->isCompleted(),
            ]);
        }

        $brandIds = $user->isSuperAdmin() ? Brand::where('apakah_aktif', true)->pluck('id') : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');
        return view('staf_riset_data.lead.import', [
            'step' => $batch->isCompleted() ? 'result' : 'status', 'batch' => $batch, 'brand' => $batch->brand,
            'result' => ['total' => $batch->total_rows, 'imported' => $batch->imported_rows, 'failed' => $batch->failed_rows, 'failed_rows' => $batch->failed_details ?? []],
            'brands' => Brand::whereIn('id', $brandIds)->get(), 'previewData' => null, 'importToken' => null, 'originalName' => null,
            'selectedBrand' => $batch->brand, 'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Melanjutkan kembali pemrosesan batch yang terhenti dari titik checkpoint terakhir (R11). */
    public function resume(Request $request, string $uuid): RedirectResponse
    {
        $user = $request->user();
        /** @var LeadImportBatch $batch */
        $batch = LeadImportBatch::where('uuid', $uuid)->firstOrFail();
        if (! $user->canAccessBrand($batch->merek_id)) {
            abort(403, 'Akses ke batch brand ini ditolak.');
        }

        if (! $batch->canResume()) {
            return redirect()->route('staf_riset_data.lead.import.status', $batch->uuid)
                ->withErrors(['batch' => 'Batch impor tidak dapat dilanjutkan atau sudah selesai.']);
        }

        $batch->update(['status' => 'queued', 'error_message' => null]);
        ProcessLeadImportBatchJob::dispatch($batch->id);

        return redirect()->route('staf_riset_data.lead.import.status', $batch->uuid)
            ->with('status', "Pekerjaan impor dilanjutkan dari checkpoint baris #{$batch->checkpoint_offset}.");
    }

    /** Mengunduh berkas laporan CSV baris gagal dari sesi. */
    public function downloadFailed(): StreamedResponse|RedirectResponse
    {
        $failedRows = session()->get('import_failed_rows', []);
        if (empty($failedRows)) {
            return redirect()->route('staf_riset_data.lead.index')->with('status', 'Tidak ada data kegagalan impor untuk diunduh.');
        }

        return $this->streamFailedCsv($failedRows, 'laporan-gagal-impor-lead-' . date('Y-m-d-His') . '.csv');
    }

    /** Mengunduh berkas laporan CSV baris gagal dari rekaman batch persisten (R11). */
    public function downloadFailedBatch(Request $request, string $uuid): StreamedResponse|RedirectResponse
    {
        $user = $request->user();
        /** @var LeadImportBatch $batch */
        $batch = LeadImportBatch::where('uuid', $uuid)->firstOrFail();
        if (! $user->canAccessBrand($batch->merek_id)) {
            abort(403, 'Akses ke batch brand ini ditolak.');
        }

        $failedRows = is_array($batch->failed_details) ? $batch->failed_details : [];
        if (empty($failedRows)) {
            return redirect()->route('staf_riset_data.lead.import.status', $batch->uuid)->with('status', 'Tidak ada data baris gagal pada batch ini.');
        }

        return $this->streamFailedCsv($failedRows, 'laporan-gagal-batch-' . $batch->id . '-' . date('Ymd-His') . '.csv');
    }

    /** Mengalirkan konten berkas CSV aman formula injection ke respons unduhan. */
    protected function streamFailedCsv(array $failedRows, string $fileName): StreamedResponse
    {
        $csvContent = LeadImporter::generateFailedReportCsv($failedRows);
        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
