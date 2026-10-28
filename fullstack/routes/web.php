<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Landing\CheckoutController;
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Api\WhatsAppWebhookController;
use App\Http\Controllers\Api\DuitkuCallbackController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Transaksi Produk (LP-04, OP-01)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/produk', [LandingController::class, 'allProducts'])->name('landing.produk.index');
Route::get('/produk/{product:slug}', [LandingController::class, 'show'])->name('landing.produk.show');
Route::post('/produk/{product:slug}/pesan', [CheckoutController::class, 'store'])->name('landing.produk.checkout');
Route::get('/hubungi-kami', [LandingController::class, 'contact'])->name('landing.kontak');
Route::post('/hubungi-kami', [LandingController::class, 'storeContact'])->name('landing.kontak.store');
Route::get('/pesanan/{order:nomor_pesanan}/bayar', [CheckoutController::class, 'paymentPage'])->name('pesanan.bayar');
Route::post('/pesanan/{order:nomor_pesanan}/simulasi-lunas', [CheckoutController::class, 'simulateSuccessPayment'])->name('pesanan.simulasi_lunas');
Route::get('/pesanan/selesai', [CheckoutController::class, 'success'])->name('pesanan.selesai');

// Webhook Eksternal (WhatsApp Baileys & Duitku Payment Gateway)
Route::prefix('api')->name('api.')->group(function () {
    Route::post('/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('webhook.whatsapp');
    Route::post('/payment/duitku/callback', [DuitkuCallbackController::class, 'handle'])->name('payment.duitku.callback');
});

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
