<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Landing\CheckoutController;
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Api\WhatsAppWebhookController;
use App\Http\Controllers\Api\DuitkuCallbackController;
use Illuminate\Support\Facades\Route;

// Pengalihan bahasa aktif aplikasi (ID / EN) dengan validasi ketat
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        session(['locale' => $locale]);
        cookie()->queue(cookie('locale', $locale, 60 * 24 * 365, null, null, false, false));
    }
    return redirect()->back(fallback: route('landing'));
})->name('locale.switch');

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/tentang-kami', [LandingController::class, 'about'])->name('landing.tentang');
Route::get('/produk', [LandingController::class, 'allProducts'])->name('landing.produk.index');
Route::get('/produk/{product:slug}', [LandingController::class, 'show'])->name('landing.produk.show');
Route::post('/produk/{product:slug}/pesan', [CheckoutController::class, 'store'])
    ->middleware('throttle:60,1')
    ->name('landing.produk.checkout');
Route::post('/produk/{product:slug}/jadwalkan', [\App\Http\Controllers\Landing\JadwalKonsultasiPublicController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('landing.produk.jadwal.store');
Route::post('/chat-web/kirim', [\App\Http\Controllers\Landing\ChatWebController::class, 'kirim'])
    ->middleware('throttle:20,1')
    ->name('landing.chat_web.kirim');
Route::get('/jadwal/{tiket}', [\App\Http\Controllers\Landing\JadwalKonsultasiPublicController::class, 'show'])->name('landing.jadwal.show');
Route::post('/jadwal/{tiket}/batal', [\App\Http\Controllers\Landing\JadwalKonsultasiPublicController::class, 'cancel'])->name('landing.jadwal.cancel');
Route::get('/hubungi-kami', [LandingController::class, 'contact'])->name('landing.kontak');
Route::post('/hubungi-kami', [LandingController::class, 'storeContact'])->name('landing.kontak.store');
Route::get('/kampanye-publik/{slug}', [\App\Http\Controllers\Landing\LandingCampaignController::class, 'show'])->name('kampanye.publik');
Route::get('/kampanye-publik-ukur/{template}', [\App\Http\Controllers\Landing\LandingCampaignController::class, 'speedPreview'])
    ->middleware('signed:relative')
    ->name('kampanye.publik.speed_preview');
Route::get('/pesanan/{order:nomor_pesanan}/bayar', [CheckoutController::class, 'paymentPage'])
    ->middleware('throttle:60,1')
    ->name('pesanan.bayar');
Route::get('/pesanan/selesai', [CheckoutController::class, 'success'])
    ->middleware('throttle:60,1')
    ->name('pesanan.selesai');

// Akses Produk Digital & Survei Pasca-Pembelian (OP-03, OP-08)
Route::get('/unduh-digital/{token}', function (string $token) {
    $order = \App\Models\Order::where('metadata->produk_digital->token_unduh', $token)
        ->with(['product', 'brand'])
        ->firstOrFail();
    $digital = $order->metadata['produk_digital'] ?? [];
    return response()->view('landing.digital_akses', compact('order', 'digital'));
})->middleware('throttle:60,1')->name('pesanan.unduh_digital');

Route::get('/survei/{order:nomor_pesanan}', function (\App\Models\Order $order) {
    $order->load(['product', 'brand', 'lead']);
    return response()->view('landing.survei_pelanggan', compact('order'));
})->middleware('throttle:60,1')->name('pesanan.survei.show');

Route::post('/survei/{order:nomor_pesanan}', function (\Illuminate\Http\Request $request, \App\Models\Order $order) {
    $validated = $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'komentar' => ['nullable', 'string', 'max:1000'],
    ]);
    $meta = $order->metadata ?? [];
    $meta['survei_pelanggan'] = [
        'rating' => (int) $validated['rating'],
        'komentar' => $validated['komentar'] ?? null,
        'dikirim_pada' => now()->toIso8601String(),
    ];
    $order->update(['metadata' => $meta]);
    return back()->with('status', 'Terima kasih atas penilaian dan masukan Anda!');
})->middleware('throttle:30,1')->name('pesanan.survei.store');

// Simulasi Pembayaran Khusus Pengujian Otomatis (Hanya Lingkungan Testing Terdaftar & Super Admin)
if (app()->environment('testing')) {
    Route::post('/pesanan/{order:nomor_pesanan}/simulasi-lunas', [CheckoutController::class, 'simulateSuccessPayment'])
        ->middleware(['auth', 'role:super_admin'])
        ->name('pesanan.simulasi_lunas');
}

// Halaman Publik Dokumen Penawaran & Pembayaran DP (PR-04, PR-05, PR-06, PR-07, OP-04)
Route::get('/p/{token}', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'show'])->name('public.proposal.show');
Route::post('/p/{token}/accept', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'accept'])->name('public.proposal.accept');
Route::post('/p/{token}/interest', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'markInterested'])->name('public.proposal.interest');
Route::post('/p/{token}/schedule', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'requestSchedule'])->name('public.proposal.schedule');
Route::post('/p/{token}/reject', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'reject'])->name('public.proposal.reject');
Route::get('/p/{token}/cetak', [\App\Http\Controllers\Landing\ProposalPublicController::class, 'print'])->name('public.proposal.print');

// Halaman Publik Jalur Masuk Undangan & QR Code Komunitas (LD-05)
Route::get('/u/{code}', [\App\Http\Controllers\Landing\UndanganKomunitasPublicController::class, 'show'])->name('undangan.show');
Route::post('/u/{code}', [\App\Http\Controllers\Landing\UndanganKomunitasPublicController::class, 'store'])->name('undangan.store');

// Halaman Publik Berhenti Berlangganan Email 1-Klik (RFC 8058, BC-04)
Route::get('/unsubscribe/{lead}/{token}', [\App\Http\Controllers\Landing\EmailUnsubscribeController::class, 'show'])->name('email.unsubscribe.show');
Route::post('/unsubscribe/{lead}/{token}', [\App\Http\Controllers\Landing\EmailUnsubscribeController::class, 'unsubscribe'])->name('email.unsubscribe.submit');

// Webhook Eksternal (WhatsApp Baileys & Duitku Payment Gateway & Lead Ads Webhook)
Route::prefix('api')->name('api.')->group(function () {
    Route::post('/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('webhook.whatsapp');
    Route::post('/payment/duitku/callback', [DuitkuCallbackController::class, 'handle'])->name('payment.duitku.callback');

    // Webhook Iklan Berbayar / Instant Lead Forms (AD-04)
    Route::prefix('webhook/lead-ads')->name('webhook.lead_ads.')->group(function () {
        Route::get('/meta', [\App\Http\Controllers\Api\LeadAdsWebhookController::class, 'verifyMetaWebhook'])->name('meta.verify');
        Route::post('/meta', [\App\Http\Controllers\Api\LeadAdsWebhookController::class, 'handleMetaLead'])->name('meta.handle');
        Route::post('/google', [\App\Http\Controllers\Api\LeadAdsWebhookController::class, 'handleGoogleLead'])->name('google.handle');
        Route::post('/tiktok', [\App\Http\Controllers\Api\LeadAdsWebhookController::class, 'handleTikTokLead'])->name('tiktok.handle');
    });
});

// Autentikasi Pengguna Internal & Tantangan 2FA (S17)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/dashboard', function () {
    if (! \Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('login');
    }

    return app(LoginController::class)->redirectBasedOnRole(\Illuminate\Support\Facades\Auth::user());
})->name('dashboard');

Route::get('/two-factor-challenge', [\App\Http\Controllers\Auth\TwoFactorChallengeController::class, 'show'])->name('two_factor.challenge');
Route::post('/two-factor-challenge', [\App\Http\Controllers\Auth\TwoFactorChallengeController::class, 'verify'])->name('two_factor.verify');
Route::post('/two-factor-challenge/cancel', [LoginController::class, 'cancelTwoFactor'])->name('two_factor.cancel');
Route::post('/keamanan/two-factor/confirm', [\App\Http\Controllers\Auth\TwoFactorSetupController::class, 'confirm'])->name('two_factor.confirm');
Route::post('/keamanan/two-factor/reset-pending', [\App\Http\Controllers\Auth\TwoFactorSetupController::class, 'resetPending'])->name('two_factor.reset_pending');

Route::middleware('guest')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');

    // Alur Lupa Kata Sandi & Pengaturan Ulang Kata Sandi
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
        ->middleware('throttle:10,1')
        ->name('password.update');
});

// Sesi Pengguna Terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Notifikasi Internal Terpadu Pengguna (AK-04)
    Route::get('/notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/{id}/buka', [\App\Http\Controllers\NotifikasiController::class, 'open'])->name('notifikasi.open');
    Route::post('/notifikasi/{id}/baca', [\App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.read_all');

    // Pengaturan Keamanan 2FA (S17)
    Route::get('/keamanan/two-factor', [\App\Http\Controllers\Auth\TwoFactorSetupController::class, 'index'])->name('two_factor.setup');
    Route::post('/keamanan/two-factor/recovery-codes', [\App\Http\Controllers\Auth\TwoFactorSetupController::class, 'regenerateRecoveryCodes'])->name('two_factor.regenerate_recovery');
    Route::post('/keamanan/two-factor/disable', [\App\Http\Controllers\Auth\TwoFactorSetupController::class, 'disable'])->name('two_factor.disable');

    // Dashboard Internal terlindungi verifikasi 2FA (S17)
    Route::middleware('two_factor.verified')->group(function () {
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
});
