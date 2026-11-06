<?php

use App\Http\Controllers\StafCSSales\DashboardController as StafCSSalesDashboard;
use App\Http\Controllers\StafCSSales\Komunikasi\KomunikasiController;
use App\Http\Controllers\StafCSSales\Proposal\ProposalController;
use App\Http\Controllers\StafCSSales\Proposal\StatusProposalController;
use Illuminate\Support\Facades\Route;

// Dashboard Staf CS / Sales (Ketat Khusus Role Staf CS / Sales)
Route::middleware('role:staf_cs_sales')->group(function () {
    Route::get('/dashboard', [StafCSSalesDashboard::class, 'index'])->name('dashboard');
});

// Modul Operasional Staf CS / Sales (Dapat diakses oleh Staf CS / Sales serta Super Admin)
Route::middleware('role:staf_cs_sales,super_admin')->group(function () {
    // Proposal Solusi dan Penawaran Produk
    Route::prefix('proposal')->name('proposal.')->group(function () {
        Route::get('/', [ProposalController::class, 'index'])->name('index');
        Route::get('/create', [ProposalController::class, 'create'])->name('create');
        Route::post('/', [ProposalController::class, 'store'])->name('store');
        Route::get('/{proposal}', [ProposalController::class, 'show'])->name('show');
        Route::get('/{proposal}/edit', [ProposalController::class, 'edit'])->name('edit');
        Route::put('/{proposal}', [ProposalController::class, 'update'])->name('update');
        Route::post('/{proposal}/submit', [StatusProposalController::class, 'submit'])->name('submit');
        Route::post('/{proposal}/present', [StatusProposalController::class, 'present'])->name('present');
        Route::post('/{proposal}/send-whatsapp', [StatusProposalController::class, 'sendWhatsApp'])->name('send_whatsapp');
        Route::post('/{proposal}/result', [StatusProposalController::class, 'markResult'])->name('result');
        Route::post('/massal', [\App\Http\Controllers\StafCSSales\Proposal\ProposalMassalController::class, 'store'])->name('bulk.store');
    });

    // Live Chat CS Inbox Terpadu (CS-01, CS-02, CS-08)
    Route::prefix('inbox')->name('inbox.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'index'])->name('index');
        Route::get('/{lead:id_publik}', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'show'])->name('show');
        Route::get('/{lead:id_publik}/messages', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'getMessages'])->name('messages');
        Route::post('/{lead:id_publik}/send', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'send'])->name('send');
        Route::match(['post', 'patch'], '/{lead:id_publik}/status', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'updateStatus'])->name('status');
        Route::post('/{lead:id_publik}/orders/{order}/remind', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'remindOrder'])->name('remind_order');
        Route::post('/{lead:id_publik}/ai-draft', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'generateAiDraft'])->name('ai_draft');
        Route::post('/{lead:id_publik}/correct-ai', [\App\Http\Controllers\StafCSSales\Inbox\ChatInboxController::class, 'correctAiAnswer'])->name('correct_ai');
    });

    // Manajemen Komunikasi Manual dan Tindak Lanjut
    Route::prefix('komunikasi')->name('komunikasi.')->group(function () {
        Route::get('/', [KomunikasiController::class, 'index'])->name('index');
        Route::post('/', [KomunikasiController::class, 'store'])->name('store');
        Route::patch('/{interaction}/complete', [KomunikasiController::class, 'updateStatus'])->name('complete');
    });

    // Tahapan Penjualan Prospek per Produk (CS-04)
    Route::prefix('tahapan-penjualan')->name('tahapan_penjualan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'index'])->name('index');
        Route::post('/item/{item}/move', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'moveStage'])->name('move');
    });
    Route::post('/pipeline/item/{item}/move', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'moveStage'])->name('pipeline.move');

    // Pustaka Balasan Cepat (CS-06)
    Route::prefix('balasan-cepat')->name('balasan_cepat.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StafCSSales\BalasanCepat\BalasanCepatController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\StafCSSales\BalasanCepat\BalasanCepatController::class, 'store'])->name('store');
        Route::put('/{balasanCepat}', [\App\Http\Controllers\StafCSSales\BalasanCepat\BalasanCepatController::class, 'update'])->name('update');
        Route::delete('/{balasanCepat}', [\App\Http\Controllers\StafCSSales\BalasanCepat\BalasanCepatController::class, 'destroy'])->name('destroy');
        Route::get('/json', [\App\Http\Controllers\StafCSSales\BalasanCepat\BalasanCepatController::class, 'jsonList'])->name('json');
    });

    // Otomasi Distribusi Prospek dengan Otorisasi Brand (CS-03, S01)
    Route::post('/prospek/{lead}/distribusikan', function (\Illuminate\Http\Request $request, \App\Models\Lead $lead, \App\Services\DistribusiProspekService $service) {
        if (! $request->user()->can('assign', $lead)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang menugaskan prospek pada merek ini.');
        }

        $staf = $service->distribusikanOtomatis($lead, $request->user());
        if ($staf) {
            return back()->with('status', "Prospek {$lead->nama} berhasil ditugaskan ke {$staf->name}.");
        }
        return back()->with('status', 'Tidak ada staf CS/Sales aktif yang tersedia untuk merek ini.');
    })->name('prospek.distribusikan');
});
