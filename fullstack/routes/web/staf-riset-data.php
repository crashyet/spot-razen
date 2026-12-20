<?php

use App\Http\Controllers\StafRisetData\DashboardController as StafRisetDataDashboard;
use App\Http\Controllers\StafRisetData\Duplikat\DuplikatController;
use App\Http\Controllers\StafRisetData\Lead\LeadConsentController;
use App\Http\Controllers\StafRisetData\Lead\LeadController;
use App\Http\Controllers\StafRisetData\Lead\LeadImportController;
use App\Http\Controllers\StafRisetData\Lead\PencarianLeadController;
use App\Http\Controllers\StafRisetData\Perusahaan\PerusahaanController;
use App\Http\Controllers\StafRisetData\Riset\PengajuanRisetController;
use App\Http\Controllers\StafRisetData\Riset\RisetController;
use App\Http\Controllers\StafRisetData\Segmen\SegmenController;
use Illuminate\Support\Facades\Route;

// Dashboard Staf Riset dan Data (Ketat Khusus Role Staf Riset dan Data)
Route::middleware('role:staf_riset_data')->group(function () {
    Route::get('/dashboard', [StafRisetDataDashboard::class, 'index'])->name('dashboard');
});

// Manajemen Lead, Perusahaan, Duplikat, dan Segmentasi (Dapat diakses oleh Staf Riset dan Data serta Super Admin)
Route::middleware('role:staf_riset_data,super_admin')->group(function () {
    // Profil Perusahaan Klien (SG-01)
    Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
        Route::get('/', [PerusahaanController::class, 'index'])->name('index');
        Route::get('/create', [PerusahaanController::class, 'create'])->name('create');
        Route::post('/', [PerusahaanController::class, 'store'])->name('store');
        Route::get('/{perusahaan:slug}', [PerusahaanController::class, 'show'])->name('show');
        Route::get('/{perusahaan:slug}/edit', [PerusahaanController::class, 'edit'])->name('edit');
        Route::put('/{perusahaan:slug}', [PerusahaanController::class, 'update'])->name('update');
        Route::post('/{perusahaan:slug}/enrich', [PerusahaanController::class, 'enrich'])->name('enrich');
    });

    // Manajemen Prospek / Lead (LD-02, SG-01, SG-06)
    Route::prefix('lead')->name('lead.')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::post('/', [LeadController::class, 'store'])->name('store');

        // Impor Prospek Batch CSV & XLSX (LD-02, R11)
        Route::get('/import', [LeadImportController::class, 'create'])->name('import.create');
        Route::post('/import/parse', [LeadImportController::class, 'parse'])->name('import.parse');
        Route::post('/import/process', [LeadImportController::class, 'store'])->name('import.store');
        Route::get('/import/batch/{uuid}', [LeadImportController::class, 'status'])->name('import.status');
        Route::post('/import/batch/{uuid}/resume', [LeadImportController::class, 'resume'])->name('import.resume');
        Route::get('/import/failed-report', [LeadImportController::class, 'downloadFailed'])->name('import.download_failed');
        Route::get('/import/batch/{uuid}/failed-report', [LeadImportController::class, 'downloadFailedBatch'])->name('import.download_failed_batch');

        // Pencarian Bisnis Google Places & Antrean Tinjau (LD-01, LD-03, LD-04, LD-06)
        Route::get('/pencarian', [PencarianLeadController::class, 'index'])->name('pencarian.index');
        Route::post('/pencarian/cari', [PencarianLeadController::class, 'search'])->name('pencarian.search');
        Route::post('/pencarian/scrape', [PencarianLeadController::class, 'scrapeUrl'])->name('pencarian.scrape');
        Route::post('/pencarian/impor', [PencarianLeadController::class, 'importSelected'])->name('pencarian.import');
        Route::post('/pencarian/{candidate}/abaikan', [PencarianLeadController::class, 'ignore'])->name('pencarian.ignore');

        // Pencarian Terjadwal Berulang dengan Kuota (LD-06)
        Route::post('/pencarian/jadwal', [PencarianLeadController::class, 'storeJadwal'])->name('pencarian.jadwal.store');
        Route::post('/pencarian/jadwal/{jadwal}/toggle', [PencarianLeadController::class, 'toggleJadwal'])->name('pencarian.jadwal.toggle');
        Route::delete('/pencarian/jadwal/{jadwal}', [PencarianLeadController::class, 'destroyJadwal'])->name('pencarian.jadwal.destroy');
        Route::post('/pencarian/jadwal/{jadwal}/run', [PencarianLeadController::class, 'runJadwalNow'])->name('pencarian.jadwal.run');

        // OCR Ekstraksi Kartu Nama AI (LD-02)
        Route::post('/scan-kartu', [LeadController::class, 'scanBusinessCard'])->name('scan_kartu');

        Route::get('/{lead:id_publik}', [LeadController::class, 'show'])->name('show');
        Route::get('/{lead:id_publik}/edit', [LeadController::class, 'edit'])->name('edit');
        Route::put('/{lead:id_publik}', [LeadController::class, 'update'])->name('update');
        Route::delete('/{lead:id_publik}', [LeadController::class, 'destroy'])->name('destroy');
        Route::post('/{lead:id_publik}/consent', [LeadConsentController::class, 'store'])->name('consent.store');
    });

    // Pemeriksaan dan Penggabungan Duplikat (LD-08)
    Route::prefix('duplikat')->name('duplikat.')->group(function () {
        Route::get('/', [DuplikatController::class, 'index'])->name('index');
        Route::post('/{duplicate}/merge', [DuplikatController::class, 'merge'])->name('merge');
        Route::post('/{duplicate}/unmerge', [DuplikatController::class, 'unmerge'])->name('unmerge');
        Route::post('/{duplicate}/ignore', [DuplikatController::class, 'ignore'])->name('ignore');
    });

    // Segmentasi Prospek (SG-04)
    Route::prefix('segmen')->name('segmen.')->group(function () {
        Route::get('/', [SegmenController::class, 'index'])->name('index');
        Route::get('/create', [SegmenController::class, 'create'])->name('create');
        Route::post('/', [SegmenController::class, 'store'])->name('store');
        Route::get('/{segmen:slug}', [SegmenController::class, 'show'])->name('show');
        Route::get('/{segmen:slug}/edit', [SegmenController::class, 'edit'])->name('edit');
        Route::put('/{segmen:slug}', [SegmenController::class, 'update'])->name('update');
        Route::post('/{segmen:slug}/export', [SegmenController::class, 'export'])->name('export');
    });

    // Riset dan Analisis Kebutuhan Prospek (Tahap 7, RS-01)
    Route::prefix('riset')->name('riset.')->group(function () {
        Route::get('/', [RisetController::class, 'index'])->name('index');
        Route::get('/create', [RisetController::class, 'create'])->name('create');
        Route::post('/', [RisetController::class, 'store'])->name('store');
        Route::post('/ai-generate', [RisetController::class, 'generateAi'])->name('ai_generate');
        Route::get('/{riset}', [RisetController::class, 'show'])->name('show');
        Route::get('/{riset}/edit', [RisetController::class, 'edit'])->name('edit');
        Route::put('/{riset}', [RisetController::class, 'update'])->name('update');
        Route::post('/{riset}/submit', PengajuanRisetController::class)->name('submit');
    });
});
