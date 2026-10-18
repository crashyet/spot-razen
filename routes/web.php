<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Landing\LandingController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/produk/{product:slug}', [LandingController::class, 'show'])->name('landing.produk.show');

// Autentikasi Pengguna Internal
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

// Sesi Pengguna Terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Rute Khusus Super Admin
    Route::middleware('role:super_admin')
        ->prefix('super-admin')
        ->name('super_admin.')
        ->group(base_path('routes/web/super-admin.php'));

    // Rute Manajer Pemasaran
    Route::prefix('manajer-pemasaran')
        ->name('manajer_pemasaran.')
        ->group(base_path('routes/web/manajer-pemasaran.php'));

    // Rute Staf Riset dan Data
    Route::prefix('staf-riset-data')
        ->name('staf_riset_data.')
        ->group(base_path('routes/web/staf-riset-data.php'));

    // Rute Staf CS / Sales
    Route::prefix('staf-cs-sales')
        ->name('staf_cs_sales.')
        ->group(base_path('routes/web/staf-cs-sales.php'));

    // Rute Desainer / Konten
    Route::prefix('desainer-konten')
        ->name('desainer_konten.')
        ->group(base_path('routes/web/desainer-konten.php'));
});
