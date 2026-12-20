<?php

use App\Http\Controllers\ManajerPemasaran\DashboardController as ManajerPemasaranDashboard;
use App\Http\Controllers\ManajerPemasaran\Kampanye\KampanyeController;
use App\Http\Controllers\ManajerPemasaran\Kampanye\StatusKampanyeController;
use App\Http\Controllers\ManajerPemasaran\Produk\PengetahuanProdukController;
use App\Http\Controllers\ManajerPemasaran\Produk\ProdukController;
use App\Http\Controllers\ManajerPemasaran\Produk\StatusProdukController;
use App\Http\Controllers\ManajerPemasaran\Produk\VarianProdukController;
use App\Http\Controllers\ManajerPemasaran\Proposal\PeninjauanProposalController;
use App\Http\Controllers\ManajerPemasaran\Riset\PeninjauanRisetController;
use App\Http\Controllers\ManajerPemasaran\Broadcast\BroadcastController;
use App\Http\Controllers\StafRisetData\Segmen\SegmenController;
use Illuminate\Support\Facades\Route;

// Dashboard Manajer Pemasaran (Ketat Khusus Role Manajer Pemasaran)
Route::middleware('role:manajer_pemasaran')->group(function () {
    Route::get('/dashboard', [ManajerPemasaranDashboard::class, 'index'])->name('dashboard');
});

// Master Produk & Kampanye Pemasaran (Dapat diakses oleh Manajer Pemasaran serta Super Admin)
Route::middleware('role:manajer_pemasaran,super_admin')->group(function () {
    // Peninjauan Riset Prospek (Tahap 7)
    Route::prefix('peninjauan-riset')->name('peninjauan-riset.')->group(function () {
        Route::get('/', [PeninjauanRisetController::class, 'index'])->name('index');
        Route::get('/{riset}', [PeninjauanRisetController::class, 'show'])->name('show');
        Route::post('/{riset}/review', [PeninjauanRisetController::class, 'review'])->name('review');
    });

    // Master Produk
    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::get('/create', [ProdukController::class, 'create'])->name('create');
        Route::post('/', [ProdukController::class, 'store'])->name('store');
        Route::get('/{produk:slug}', [ProdukController::class, 'show'])->name('show');
        Route::get('/{produk:slug}/edit', [ProdukController::class, 'edit'])->name('edit');
        Route::put('/{produk:slug}', [ProdukController::class, 'update'])->name('update');
        Route::patch('/{produk:slug}/toggle-status', [StatusProdukController::class, 'toggleStatus'])->name('toggle-status');

        // Varian dan Paket Produk
        Route::prefix('{product:slug}/varian')->name('varian.')->scopeBindings()->group(function () {
            Route::get('/', [VarianProdukController::class, 'index'])->name('index');
            Route::get('/create', [VarianProdukController::class, 'create'])->name('create');
            Route::post('/', [VarianProdukController::class, 'store'])->name('store');
            Route::get('/{variant}/edit', [VarianProdukController::class, 'edit'])->name('edit');
            Route::put('/{variant}', [VarianProdukController::class, 'update'])->name('update');
            Route::delete('/{variant}', [VarianProdukController::class, 'destroy'])->name('destroy');
        });

        // Basis Pengetahuan Produk (Knowledge Base / RAG Qdrant) (MP-04, CB-01)
        Route::prefix('{produk:slug}/pengetahuan')->name('pengetahuan.')->group(function () {
            Route::get('/', [PengetahuanProdukController::class, 'index'])->name('index');
            Route::post('/', [PengetahuanProdukController::class, 'store'])->name('store');
            Route::post('/faq-sync', [PengetahuanProdukController::class, 'syncFaq'])->name('sync-faq');
            Route::post('/{dokumen}/sync', [PengetahuanProdukController::class, 'sync'])->name('sync');
            Route::delete('/{dokumen}', [PengetahuanProdukController::class, 'destroy'])->name('destroy');
        });

        // Pemetaan & Saran Segmen AI untuk Produk (SG-05)
        Route::get('/{produk:slug}/saran-segmen', [\App\Http\Controllers\ManajerPemasaran\Produk\SaranSegmenController::class, 'index'])->name('saran-segmen.index');
        Route::post('/{produk:slug}/saran-segmen/apply', [\App\Http\Controllers\ManajerPemasaran\Produk\SaranSegmenController::class, 'apply'])->name('saran-segmen.apply');
    });

    // Manajemen Kampanye
    Route::prefix('kampanye')->name('kampanye.')->group(function () {
        Route::get('/', [KampanyeController::class, 'index'])->name('index');
        Route::get('/create', [KampanyeController::class, 'create'])->name('create');
        Route::post('/', [KampanyeController::class, 'store'])->name('store');
        Route::get('/{kampanye:slug}', [KampanyeController::class, 'show'])->name('show');
        Route::get('/{kampanye:slug}/edit', [KampanyeController::class, 'edit'])->name('edit');
        Route::put('/{kampanye:slug}', [KampanyeController::class, 'update'])->name('update');
        Route::patch('/{kampanye:slug}/toggle-status', [StatusKampanyeController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Jalur Undangan Komunitas & QR Code (LD-05)
    Route::prefix('undangan-komunitas')->name('undangan_komunitas.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ManajerPemasaran\Kampanye\UndanganKomunitasController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\ManajerPemasaran\Kampanye\UndanganKomunitasController::class, 'store'])->name('store');
        Route::patch('/{invite}/toggle', [\App\Http\Controllers\ManajerPemasaran\Kampanye\UndanganKomunitasController::class, 'toggle'])->name('toggle');
        Route::delete('/{invite}', [\App\Http\Controllers\ManajerPemasaran\Kampanye\UndanganKomunitasController::class, 'destroy'])->name('destroy');
    });

    // Kampanye Broadcast Berpemanas (Warmup Engine - BC-03, BC-08)
    Route::prefix('broadcast')->name('broadcast.')->group(function () {
        Route::get('/', [BroadcastController::class, 'index'])->name('index');
        Route::get('/create', [BroadcastController::class, 'create'])->name('create');
        Route::post('/', [BroadcastController::class, 'store'])->name('store');
        Route::post('/generate-ai-copy', [BroadcastController::class, 'generateAiCopy'])->name('generate-ai-copy');
        Route::get('/{broadcast}', [BroadcastController::class, 'show'])->name('show');
        Route::post('/{broadcast}/launch', [BroadcastController::class, 'launch'])->name('launch');
        Route::post('/{broadcast}/toggle-pause', [BroadcastController::class, 'togglePause'])->name('toggle-pause');
    });

    // Akses Segmentasi Prospek untuk Manajer Pemasaran (SG-04)
    Route::prefix('segmen')->name('segmen.')->group(function () {
        Route::get('/', [SegmenController::class, 'index'])->name('index');
        Route::get('/create', [SegmenController::class, 'create'])->name('create');
        Route::post('/', [SegmenController::class, 'store'])->name('store');
        Route::get('/{segmen:slug}', [SegmenController::class, 'show'])->name('show');
        Route::put('/{segmen:slug}', [SegmenController::class, 'update'])->name('update');
    });

    // Peninjauan Proposal Solusi (Tahap 8)
    Route::prefix('peninjauan-proposal')->name('peninjauan_proposal.')->group(function () {
        Route::get('/', [PeninjauanProposalController::class, 'index'])->name('index');
        Route::get('/{proposal}', [PeninjauanProposalController::class, 'show'])->name('show');
        Route::post('/{proposal}/review', [PeninjauanProposalController::class, 'review'])->name('review');
        Route::post('/{proposal}/assign-sales', [PeninjauanProposalController::class, 'assignSales'])->name('assign_sales');
    });

    // Tahapan Penjualan Prospek per Produk (CS-04)
    Route::prefix('tahapan-penjualan')->name('tahapan_penjualan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'index'])->name('index');
        Route::post('/item/{item}/move', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'moveStage'])->name('move');
        Route::post('/produk/{product}/tahap', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'storeStage'])->name('stage.store');
        Route::put('/tahap/{stage}', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'updateStage'])->name('stage.update');
        Route::delete('/tahap/{stage}', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'deleteStage'])->name('stage.destroy');
        Route::post('/produk/{product}/tahap/reorder', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'reorderStages'])->name('stage.reorder');
    });

    // Laporan Kinerja Operasional CS & Sales (DB-04) serta Atribusi Multi-Touch & Terjadwal (DB-07, DB-08)
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/kinerja-cs', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanKinerjaCSController::class, 'index'])->name('kinerja_cs.index');
        Route::get('/kinerja-cs/ekspor', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanKinerjaCSController::class, 'export'])->name('kinerja_cs.export');
        Route::get('/chatbot', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanChatbotController::class, 'index'])->name('chatbot.index');
        Route::get('/chatbot/ekspor', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanChatbotController::class, 'export'])->name('chatbot.export');
        Route::get('/atribusi', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanAtribusiController::class, 'index'])->name('atribusi.index');
        Route::get('/atribusi/ekspor', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanAtribusiController::class, 'export'])->name('atribusi.export');
        Route::post('/kirim-terjadwal', [\App\Http\Controllers\ManajerPemasaran\Laporan\LaporanAtribusiController::class, 'kirimLaporanSekarang'])->name('kirim_terjadwal');
    });

    // Alias kompatibilitas rute lama pipeline
    Route::prefix('pipeline')->name('pipeline.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'index'])->name('index');
        Route::post('/item/{item}/move', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'moveStage'])->name('move');
        Route::post('/produk/{product}/tahap', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'storeStage'])->name('stage.store');
        Route::put('/tahap/{stage}', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'updateStage'])->name('stage.update');
        Route::delete('/tahap/{stage}', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'deleteStage'])->name('stage.destroy');
        Route::post('/produk/{product}/tahap/reorder', [\App\Http\Controllers\TahapanPenjualan\TahapanPenjualanController::class, 'reorderStages'])->name('stage.reorder');
    });

    // Integrasi Iklan & Diagnostik Pelacakan (AD-01, AD-05, AD-06)
    Route::prefix('iklan')->name('iklan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ManajerPemasaran\Iklan\IklanController::class, 'index'])->name('index');
        Route::post('/koneksi', [\App\Http\Controllers\ManajerPemasaran\Iklan\IklanController::class, 'storeConnection'])->name('koneksi.store');
        Route::get('/diagnostik', [\App\Http\Controllers\ManajerPemasaran\Iklan\IklanController::class, 'diagnostik'])->name('diagnostik');
        Route::post('/diagnostik/test-event', [\App\Http\Controllers\ManajerPemasaran\Iklan\IklanController::class, 'testConversionEvent'])->name('diagnostik.test_event');
        Route::post('/sync-biaya', [\App\Http\Controllers\ManajerPemasaran\Iklan\IklanController::class, 'syncBiaya'])->name('sync_biaya');
    });

    // Penilaian Kualitas Percakapan & Pembinaan Tim CS / Bot (CS-10)
    Route::prefix('evaluasi-cs')->name('evaluasi_cs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ManajerPemasaran\EvaluasiCS\EvaluasiKualitasPercakapanController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\ManajerPemasaran\EvaluasiCS\EvaluasiKualitasPercakapanController::class, 'store'])->name('store');
    });

    // Manajemen Pesanan, Pembayaran, Produk Digital, Refund & Pasca-Pembelian (OP-01 s/d OP-08)
    Route::prefix('pesanan')->name('pesanan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'index'])->name('index');
        Route::get('/ekspor', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'export'])->name('export');
        Route::get('/{pesanan}', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'show'])->name('show');
        Route::post('/{pesanan}/refund/request', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'requestRefund'])->name('refund.request');
        Route::post('/{pesanan}/refund/approve', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'approveRefund'])->name('refund.approve');
        Route::post('/{pesanan}/kirim-digital', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'resendDigitalDelivery'])->name('digital.resend');
        Route::post('/{pesanan}/kirim-survei', [\App\Http\Controllers\ManajerPemasaran\Pesanan\PesananController::class, 'resendPostPurchase'])->name('survey.resend');
    });
});

