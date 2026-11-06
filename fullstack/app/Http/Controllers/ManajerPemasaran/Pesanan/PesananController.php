<?php

namespace App\Http\Controllers\ManajerPemasaran\Pesanan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalitikManajerialService;
use App\Services\StatusPembayaranService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PesananController extends Controller
{
    public function __construct(
        protected StatusPembayaranService $statusPembayaranService,
        protected AnalitikManajerialService $analitikService
    ) {}

    /** Menampilkan daftar pesanan dengan filter dan pencarian (OP-01). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $accessibleBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->orderBy('nama')->get()
            : $user->brands()->where('merek.apakah_aktif', true)->orderBy('nama')->get();

        $accessibleBrandIds = $accessibleBrands->pluck('id');

        $query = Order::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'lead', 'product', 'variant', 'latestPayment'])
            ->latest();

        if ($request->filled('merek_id') && $accessibleBrandIds->contains((int) $request->merek_id)) {
            $query->where('merek_id', (int) $request->merek_id);
        }

        if ($request->filled('produk_id')) {
            $query->where('produk_id', (int) $request->produk_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_pesanan', 'like', "%{$keyword}%")
                  ->orWhereHas('lead', fn ($lq) => $lq->where('nama', 'like', "%{$keyword}%")->orWhere('telepon', 'like', "%{$keyword}%"));
            });
        }

        $pesananList = $query->paginate(15)->withQueryString();

        $products = Product::whereIn('merek_id', $accessibleBrandIds)->orderBy('nama')->get();

        // Ringkasan metrik pesanan
        $totalOmzet = (float) Order::whereIn('merek_id', $accessibleBrandIds)->where('status', 'dibayar')->sum('total_harga');
        $menungguBayarCount = Order::whereIn('merek_id', $accessibleBrandIds)->where('status', 'menunggu_pembayaran')->count();
        $lunasCount = Order::whereIn('merek_id', $accessibleBrandIds)->where('status', 'dibayar')->count();
        $refundPendingCount = Order::whereIn('merek_id', $accessibleBrandIds)->where('status', 'menunggu_pengembalian_dana')->count();

        return view('manajer_pemasaran.pesanan.index', compact(
            'pesananList',
            'accessibleBrands',
            'products',
            'totalOmzet',
            'menungguBayarCount',
            'lunasCount',
            'refundPendingCount'
        ));
    }

    /** Menampilkan detail pesanan, data pembayaran, produk digital, dan refund. */
    public function show(Request $request, Order $pesanan): View
    {
        $user = $request->user();

        if (!$user->isSuperAdmin() && !$user->canAccessBrand($pesanan->merek_id)) {
            abort(403, 'Akses ke data pesanan ini ditolak.');
        }

        $pesanan->load(['brand', 'lead', 'product', 'variant', 'payments', 'proposal']);

        return view('manajer_pemasaran.pesanan.show', compact('pesanan'));
    }

    /** Ekspor daftar transaksi dan rekonsiliasi pembayaran ke format CSV / Excel (OP-07). */
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isActive() || (! $user->isSuperAdmin() && ! $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN))) {
            abort(403, 'Akses ekspor ditolak.');
        }

        $accessibleBrandIds = $this->analitikService->getAccessibleBrandIds($user);

        $query = Order::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'lead', 'product', 'variant', 'latestPayment'])
            ->latest();

        if ($request->filled('merek_id')) {
            $query->where('merek_id', (int) $request->merek_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        $headers = [
            'Nomor Pesanan',
            'Tanggal Dibuat',
            'Tanggal Lunas',
            'Merek',
            'Produk',
            'Varian',
            'Nama Pemesan',
            'Nomor Telepon',
            'Metode Pembayaran',
            'Referensi Transaksi',
            'Status Pesanan',
            'Jumlah',
            'Total Harga (IDR)',
        ];

        $rows = $orders->map(function (Order $o) {
            $payment = $o->latestPayment;
            return [
                $o->nomor_pesanan,
                $o->created_at?->format('Y-m-d H:i:s'),
                $o->dibayar_pada?->format('Y-m-d H:i:s') ?? '-',
                $o->brand?->nama ?? '-',
                $o->product?->nama ?? '-',
                $o->variant?->nama ?? '-',
                $o->lead?->nama ?? '-',
                $o->lead?->telepon ?? '-',
                $payment?->metode_pembayaran ?? 'ONLINE',
                $payment?->referensi_pembayaran ?? ($payment?->nomor_transaksi ?? '-'),
                strtoupper(str_replace('_', ' ', $o->status)),
                $o->jumlah,
                (float) $o->total_harga,
            ];
        })->toArray();

        $filename = 'rekap-transaksi-pesanan-' . now()->format('Ymd-His') . '.csv';

        return $this->analitikService->eksporCsvLaporan($filename, $headers, $rows, 'rekapitulasi transaksi akuntansi');
    }

    /** Mengajukan pengembalian dana (refund) (OP-06). */
    public function requestRefund(Request $request, Order $pesanan): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1000', 'max:' . $pesanan->total_harga],
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        try {
            $this->statusPembayaranService->requestRefund(
                order: $pesanan,
                nominal: (float) $validated['nominal'],
                alasan: $validated['alasan'],
                requester: $user
            );

            return back()->with('status', "Pengajuan pengembalian dana untuk pesanan {$pesanan->nomor_pesanan} berhasil diajukan.");
        } catch (\Throwable $e) {
            return back()->withErrors(['refund' => $e->getMessage()]);
        }
    }

    /** Menyetujui pengembalian dana (refund) (OP-06). */
    public function approveRefund(Request $request, Order $pesanan): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isSuperAdmin() && ! $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN)) {
            abort(403, 'Hanya Manajer atau Super Admin yang dapat menyetujui pengembalian dana.');
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->statusPembayaranService->approveRefund(
                order: $pesanan,
                approver: $user,
                catatan: $validated['catatan'] ?? null
            );

            return back()->with('status', "Pengembalian dana untuk pesanan {$pesanan->nomor_pesanan} berhasil disetujui dan dicatat.");
        } catch (\Throwable $e) {
            return back()->withErrors(['refund' => $e->getMessage()]);
        }
    }

    /** Mengirim ulang akses produk digital (OP-03). */
    public function resendDigitalDelivery(Order $pesanan): RedirectResponse
    {
        $this->statusPembayaranService->deliverDigitalProduct($pesanan);

        return back()->with('status', "Akses produk digital pesanan {$pesanan->nomor_pesanan} berhasil dikirim ulang ke pelanggan via WhatsApp.");
    }

    /** Mengirim ulang survei kepuasan & kode referral (OP-08). */
    public function resendPostPurchase(Order $pesanan): RedirectResponse
    {
        $this->statusPembayaranService->triggerPostPurchaseFlow($pesanan);

        return back()->with('status', "Survei kepuasan pelanggan dan kode referral berhasil dikirim ulang ke WhatsApp pelanggan.");
    }
}
