<?php

use App\Http\Controllers\DesainerKonten\AsetMerekController;
use App\Http\Controllers\DesainerKonten\DashboardController as DesainerKontenDashboard;
use App\Http\Controllers\DesainerKonten\KepatuhanKontenController;
use App\Http\Controllers\DesainerKonten\TemplatePemasaranController;
use App\Http\Controllers\DesainerKonten\VersiTemplateController;
use Illuminate\Support\Facades\Route;

// Dashboard Desainer / Konten (Ketat Khusus Role Desainer / Konten)
Route::middleware('role:desainer_konten')->group(function () {
    Route::get('/dashboard', [DesainerKontenDashboard::class, 'index'])->name('dashboard');
});

// Modul Operasional Desainer / Konten, Manajer Pemasaran, dan Super Admin (Otorisasi Diperiksa Policy)
Route::middleware('role:desainer_konten,manajer_pemasaran,super_admin')->group(function () {
    // 1. Manajemen Aset Merek (MP-07)
    Route::prefix('aset-merek')->name('aset_merek.')->group(function () {
        Route::get('/', [AsetMerekController::class, 'index'])->name('index');
        Route::get('/create', [AsetMerekController::class, 'create'])->name('create');
        Route::post('/', [AsetMerekController::class, 'store'])->name('store');
        Route::get('/{asset}', [AsetMerekController::class, 'show'])->name('show');
        Route::get('/{asset}/edit', [AsetMerekController::class, 'edit'])->name('edit');
        Route::put('/{asset}', [AsetMerekController::class, 'update'])->name('update');
        Route::delete('/{asset}', [AsetMerekController::class, 'destroy'])->name('destroy');
        Route::get('/{asset}/download', [AsetMerekController::class, 'download'])->name('download');
        Route::post('/{asset}/toggle-status', [AsetMerekController::class, 'toggleStatus'])->name('toggle-status');
    });

    // 2. Manajemen Template Pemasaran (LP-01, LP-02, PR-01, BC-02, BC-04)
    Route::prefix('template-pemasaran')->name('template_pemasaran.')->group(function () {
        Route::get('/', [TemplatePemasaranController::class, 'index'])->name('index');
        Route::get('/create', [TemplatePemasaranController::class, 'create'])->name('create');
        Route::post('/', [TemplatePemasaranController::class, 'store'])->name('store');
        Route::post('/ai-draft', [TemplatePemasaranController::class, 'generateAiDraft'])->name('ai_draft');
        Route::get('/{template}', [TemplatePemasaranController::class, 'show'])->name('show');
        Route::get('/{template}/edit', [TemplatePemasaranController::class, 'edit'])->name('edit');
        Route::put('/{template}', [TemplatePemasaranController::class, 'update'])->name('update');
        Route::delete('/{template}', [TemplatePemasaranController::class, 'destroy'])->name('destroy');
        Route::get('/{template}/preview', [TemplatePemasaranController::class, 'preview'])->name('preview');
        Route::post('/{template}/submit', [TemplatePemasaranController::class, 'submitForReview'])->name('submit');
        Route::post('/{template}/approve', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'approve'])->name('approve');
        Route::post('/{template}/reject', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'reject'])->name('reject');
        Route::post('/{template}/publish', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'publish'])->name('publish');
        Route::post('/{template}/unpublish', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'unpublish'])->name('unpublish');
        Route::get('/{template}/kecepatan', [\App\Http\Controllers\DesainerKonten\KecepatanLandingPageController::class, 'show'])->name('kecepatan.show');
        Route::post('/{template}/kecepatan/ukur', [\App\Http\Controllers\DesainerKonten\KecepatanLandingPageController::class, 'measure'])->name('kecepatan.measure');
        Route::post('/{template}/submit-meta', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'submitToMeta'])->name('submit_meta');
        Route::post('/{template}/sync-meta', [\App\Http\Controllers\DesainerKonten\PublikasiTemplateController::class, 'syncMetaStatus'])->name('sync_meta');

        // 3. Riwayat Versi Template (LP-02)
        Route::prefix('{template}/versi')->name('versi.')->group(function () {
            Route::get('/', [VersiTemplateController::class, 'index'])->name('index');
            Route::get('/{version}', [VersiTemplateController::class, 'show'])->name('show');
            Route::post('/{version}/restore', [VersiTemplateController::class, 'restore'])->name('restore');
        });
    });

    // 4. Peninjauan Kepatuhan Konten & Dispensasi Klaim (MP-08)
    Route::prefix('kepatuhan-konten')->name('kepatuhan_konten.')->group(function () {
        Route::get('/', [KepatuhanKontenController::class, 'index'])->name('index');
        Route::post('/audit-realtime', [KepatuhanKontenController::class, 'auditRealtime'])->name('audit_realtime');
        Route::get('/{template}', [KepatuhanKontenController::class, 'show'])->name('show');
        Route::post('/{template}/check', [KepatuhanKontenController::class, 'check'])->name('check');
        Route::post('/{template}/review', [KepatuhanKontenController::class, 'recordReview'])->name('review');
    });
});
