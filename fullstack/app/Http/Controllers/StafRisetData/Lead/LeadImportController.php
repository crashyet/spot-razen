<?php

namespace App\Http\Controllers\StafRisetData\Lead;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Support\LeadImporter;
use Illuminate\Contracts\View\View;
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

        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();

        return view('staf_riset_data.lead.import', [
            'brands' => $brands,
            'step' => 'upload',
            'previewData' => null,
            'importToken' => null,
            'originalName' => null,
            'selectedBrand' => null,
            'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Membaca pratinjau kolom berkas dan menerbitkan token sesi impor aman terkendali server. */
    public function parse(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $request->validate([
            'merek_id' => ['required', 'integer', 'in:' . $brandIds->implode(',')],
            'file' => ['required', 'file', 'max:10240', 'mimes:csv,txt,xlsx'],
        ], [
            'brand_id.required' => 'Pilih brand entitas tujuan impor prospek.',
            'brand_id.in' => 'Anda tidak memiliki hak akses ke brand yang dipilih.',
            'file.required' => 'Unggah berkas CSV atau XLSX yang valid.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
            'file.mimes' => 'Format berkas harus berupa CSV atau XLSX.',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        $tempPath = $file->storeAs('imports', 'import_' . $user->id . '_' . Str::random(16) . '.' . $extension);

        $previewData = LeadImporter::preview($file, 20);

        if (empty($previewData['headers'])) {
            Storage::delete($tempPath);
            return back()->withErrors(['file' => 'Berkas tidak memiliki baris data atau tidak dapat dibaca.']);
        }

        // Terbitkan token impor unik terkontrol server untuk mencegah path traversal dan manipulasi parameter
        $importToken = (string) Str::uuid();
        $merekId = (int) ($request->input('merek_id') ?? $request->input('brand_id'));
        session()->put("lead_import_{$importToken}", [
            'user_id' => $user->id,
            'merek_id' => $merekId,
            'brand_id' => $merekId,
            'temp_path' => $tempPath,
            'extension' => $extension,
            'original_name' => $originalName,
            'created_at' => now()->timestamp,
            'processed' => false,
        ]);

        $selectedBrand = Brand::find($merekId);
        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();

        return view('staf_riset_data.lead.import', [
            'brands' => $brands,
            'step' => 'mapping',
            'previewData' => $previewData,
            'importToken' => $importToken,
            'originalName' => $originalName,
            'selectedBrand' => $selectedBrand,
            'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Memproses penyimpanan data prospek setelah pemetaan kolom divalidasi. */
    public function store(Request $request): View|RedirectResponse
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
        $fullPath = Storage::path($tempPath);

        if (! file_exists($fullPath)) {
            return redirect()->route('staf_riset_data.lead.import.create')
                ->withErrors(['file' => 'Berkas fisik sementara tidak ditemukan. Silakan unggah kembali berkas Anda.']);
        }

        // Tandai sesi telah diproses untuk mencegah eksekusi ulang
        session()->put("{$sessionKey}.processed", true);

        $result = LeadImporter::import(
            filePath: $fullPath,
            extension: $importSession['extension'],
            brandId: $brandId,
            sourceType: $request->source_type,
            legalBasis: $request->legal_basis,
            columnMapping: $request->mapping,
            user: $user
        );

        // Bersihkan berkas sementara setelah pemrosesan selesai
        Storage::delete($tempPath);
        session()->forget($sessionKey);

        // Simpan baris gagal ke sesi untuk unduhan laporan CSV
        session()->put('import_failed_rows', $result['failed_rows'] ?? []);

        $brand = Brand::find($brandId);
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        return view('staf_riset_data.lead.import', [
            'step' => 'result',
            'result' => $result,
            'brand' => $brand,
            'brands' => Brand::whereIn('id', $brandIds)->get(),
            'previewData' => null,
            'importToken' => null,
            'originalName' => null,
            'selectedBrand' => null,
            'mappableFields' => LeadImporter::getMappableFields(),
        ]);
    }

    /** Mengunduh berkas laporan CSV berisi daftar baris yang gagal diimpor. */
    public function downloadFailed(): StreamedResponse|RedirectResponse
    {
        $failedRows = session()->get('import_failed_rows', []);
        if (empty($failedRows)) {
            return redirect()->route('staf_riset_data.lead.index')
                ->with('status', 'Tidak ada data kegagalan impor untuk diunduh.');
        }

        $csvContent = LeadImporter::generateFailedReportCsv($failedRows);
        $fileName = 'laporan-gagal-impor-lead-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
