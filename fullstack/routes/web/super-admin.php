<?php

use App\Http\Controllers\SuperAdmin\AuditLog\AuditLogController;
use App\Http\Controllers\SuperAdmin\Brand\BrandController;
use App\Http\Controllers\SuperAdmin\DaftarBlokir\DaftarBlokirController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\SuperAdmin\KonfigurasiBobot\KonfigurasiBobotController;
use App\Http\Controllers\SuperAdmin\Pengguna\PenggunaController;
use App\Http\Controllers\SuperAdmin\TemplateRiset\TemplateRisetController;
use App\Http\Controllers\SuperAdmin\TipeProduk\TipeProdukController;
use Illuminate\Support\Facades\Route;

// Dashboard Super Admin
Route::get('/dashboard', [SuperAdminDashboard::class, 'index'])->name('dashboard');

// Manajemen Pengguna (AK-01)
Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/', [PenggunaController::class, 'index'])->name('index');
    Route::get('/create', [PenggunaController::class, 'create'])->name('create');
    Route::post('/', [PenggunaController::class, 'store'])->name('store');
    Route::get('/{pengguna}', [PenggunaController::class, 'show'])->name('show');
    Route::get('/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('edit');
    Route::put('/{pengguna}', [PenggunaController::class, 'update'])->name('update');
    Route::patch('/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('toggle-status');
});

// Manajemen Brand (MP-07)
Route::prefix('brand')->name('brand.')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/create', [BrandController::class, 'create'])->name('create');
    Route::post('/', [BrandController::class, 'store'])->name('store');
    Route::get('/{brand:slug}', [BrandController::class, 'show'])->name('show');
    Route::get('/{brand:slug}/edit', [BrandController::class, 'edit'])->name('edit');
    Route::put('/{brand:slug}', [BrandController::class, 'update'])->name('update');
    Route::patch('/{brand:slug}/toggle-status', [BrandController::class, 'toggleStatus'])->name('toggle-status');
});

// Manajemen Tipe Produk Dinamis (MP-01)
Route::prefix('tipe-produk')->name('tipe_produk.')->group(function () {
    Route::get('/', [TipeProdukController::class, 'index'])->name('index');
    Route::get('/create', [TipeProdukController::class, 'create'])->name('create');
    Route::post('/', [TipeProdukController::class, 'store'])->name('store');
    Route::get('/{tipe_produk:slug}', [TipeProdukController::class, 'show'])->name('show');
    Route::get('/{tipe_produk:slug}/edit', [TipeProdukController::class, 'edit'])->name('edit');
    Route::put('/{tipe_produk:slug}', [TipeProdukController::class, 'update'])->name('update');
    Route::patch('/{tipe_produk:slug}/toggle-status', [TipeProdukController::class, 'toggleStatus'])->name('toggle-status');
});

// Log Audit Aktivitas (AK-02)
Route::prefix('audit-log')->name('audit-log.')->group(function () {
    Route::get('/', [AuditLogController::class, 'index'])->name('index');
});

// Daftar Pemblokiran Global Lintas Brand (SG-07)
Route::prefix('daftar-blokir')->name('daftar_blokir.')->group(function () {
    Route::get('/', [DaftarBlokirController::class, 'index'])->name('index');
    Route::post('/', [DaftarBlokirController::class, 'store'])->name('store');
    Route::delete('/{daftar_blokir}', [DaftarBlokirController::class, 'destroy'])->name('destroy');
});

// Template Riset Prospek (Tahap 7)
Route::prefix('template-riset')->name('template-riset.')->group(function () {
    Route::get('/', [TemplateRisetController::class, 'index'])->name('index');
    Route::get('/create', [TemplateRisetController::class, 'create'])->name('create');
    Route::post('/', [TemplateRisetController::class, 'store'])->name('store');
    Route::get('/{templateRiset}', [TemplateRisetController::class, 'show'])->name('show');
    Route::delete('/{templateRiset}', [TemplateRisetController::class, 'destroy'])->name('destroy');
});

// Konfigurasi Bobot Penilaian Skor Kecocokan (Tahap 7)
Route::prefix('konfigurasi-bobot')->name('konfigurasi-bobot.')->group(function () {
    Route::get('/', [KonfigurasiBobotController::class, 'index'])->name('index');
    Route::post('/', [KonfigurasiBobotController::class, 'store'])->name('store');
});

// Pusat Kepatuhan dan Retensi Data (AK-07)
Route::prefix('pusat-kepatuhan')->name('pusat_kepatuhan.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\PusatKepatuhan\PusatKepatuhanController::class, 'index'])->name('index');
    Route::post('/kebijakan', [\App\Http\Controllers\SuperAdmin\PusatKepatuhan\PusatKepatuhanController::class, 'storeKebijakan'])->name('kebijakan.store');
    Route::patch('/kebijakan/{kebijakan}/toggle', [\App\Http\Controllers\SuperAdmin\PusatKepatuhan\PusatKepatuhanController::class, 'toggleKebijakan'])->name('kebijakan.toggle');
    Route::post('/kebijakan/{kebijakan}/eksekusi', [\App\Http\Controllers\SuperAdmin\PusatKepatuhan\PusatKepatuhanController::class, 'eksekusi'])->name('kebijakan.eksekusi');
});

// Permintaan Penghapusan Data / Hak untuk Dilupakan PDP (S20)
Route::prefix('permintaan-penghapusan')->name('permintaan_penghapusan.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\PermintaanPenghapusan\PermintaanPenghapusanController::class, 'index'])->name('index');
    Route::post('/', [\App\Http\Controllers\SuperAdmin\PermintaanPenghapusan\PermintaanPenghapusanController::class, 'store'])->name('store');
    Route::post('/{permintaan}/verifikasi', [\App\Http\Controllers\SuperAdmin\PermintaanPenghapusan\PermintaanPenghapusanController::class, 'verifikasi'])->name('verifikasi');
    Route::post('/{permintaan}/eksekusi', [\App\Http\Controllers\SuperAdmin\PermintaanPenghapusan\PermintaanPenghapusanController::class, 'eksekusi'])->name('eksekusi');
    Route::post('/{permintaan}/tolak', [\App\Http\Controllers\SuperAdmin\PermintaanPenghapusan\PermintaanPenghapusanController::class, 'tolak'])->name('tolak');
});

// Pencadangan dan Pemulihan Basis Data (AK-06)
Route::prefix('pencadangan')->name('pencadangan.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\Pencadangan\PencadanganController::class, 'index'])->name('index');
    Route::post('/buat', [\App\Http\Controllers\SuperAdmin\Pencadangan\PencadanganController::class, 'store'])->name('store');
    Route::get('/unduh/{filename}', [\App\Http\Controllers\SuperAdmin\Pencadangan\PencadanganController::class, 'download'])->name('download');
    Route::post('/pulihkan/{filename}', [\App\Http\Controllers\SuperAdmin\Pencadangan\PencadanganController::class, 'restore'])->name('restore');
});

// Mesin Alur Kerja dan Otomasi (AK-09)
Route::prefix('aturan-otomasi')->name('aturan_otomasi.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\AturanOtomasi\AturanOtomasiController::class, 'index'])->name('index');
    Route::post('/', [\App\Http\Controllers\SuperAdmin\AturanOtomasi\AturanOtomasiController::class, 'store'])->name('store');
    Route::patch('/{rule}/toggle', [\App\Http\Controllers\SuperAdmin\AturanOtomasi\AturanOtomasiController::class, 'toggle'])->name('toggle');
    Route::delete('/{rule}', [\App\Http\Controllers\SuperAdmin\AturanOtomasi\AturanOtomasiController::class, 'destroy'])->name('destroy');
});

// Integrasi Webhook Keluar (AK-10)
Route::prefix('webhook-keluar')->name('webhook_keluar.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\WebhookKeluar\WebhookKeluarController::class, 'index'])->name('index');
    Route::post('/', [\App\Http\Controllers\SuperAdmin\WebhookKeluar\WebhookKeluarController::class, 'store'])->name('store');
    Route::post('/{webhook}/ping', [\App\Http\Controllers\SuperAdmin\WebhookKeluar\WebhookKeluarController::class, 'ping'])->name('ping');
    Route::patch('/{webhook}/toggle', [\App\Http\Controllers\SuperAdmin\WebhookKeluar\WebhookKeluarController::class, 'toggle'])->name('toggle');
    Route::delete('/{webhook}', [\App\Http\Controllers\SuperAdmin\WebhookKeluar\WebhookKeluarController::class, 'destroy'])->name('destroy');
});

