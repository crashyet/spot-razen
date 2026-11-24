<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\CheckoutPesananService;
use App\Services\DuitkuService;
use App\Services\OutboundGateway;
use App\Services\StatusPembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /** Memproses checkout pesanan mandiri dari halaman produk (LP-04, OP-01, R02, R03, R05). */
    public function store(
        Request $request,
        Product $product,
        CheckoutPesananService $checkoutService,
        DuitkuService $duitku,
        OutboundGateway $outboundGateway
    ): RedirectResponse {
        $result = $checkoutService->validateAndProcessCheckout($request, $product);
        $order = $result['order'];
        $token = $result['token'];
        $validated = $result['validated'];
        $lead = $result['lead'];

        // Tangkap data atribusi iklan (AD-03)
        $attribution = array_filter([
            'gclid' => $request->input('gclid'),
            'fbclid' => $request->input('fbclid'),
            'ttclid' => $request->input('ttclid'),
            'utm_source' => $request->input('utm_source'),
            'utm_medium' => $request->input('utm_medium'),
            'utm_campaign' => $request->input('utm_campaign'),
            'utm_content' => $request->input('utm_content'),
            'utm_term' => $request->input('utm_term'),
            'halaman_mendarat' => $request->input('halaman_mendarat'),
        ]);

        if ($request->filled('first_touch_atribusi')) {
            $firstTouch = $request->input('first_touch_atribusi');
            $attribution['first_touch_atribusi'] = is_array($firstTouch) ? $firstTouch : json_decode($firstTouch, true);
        }

        if (!empty($attribution) && $lead) {
            $lead->update($attribution);
        }

        // Berikan hak akses sesi untuk pelanggan pada browser saat ini (R05)
        $request->session()->put("order_access_{$order->nomor_pesanan}", $token);

        // Buat tautan pembayaran gateway Duitku
        $invoiceResult = $duitku->createInvoice($order, [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'],
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
        ]);

        if (empty($invoiceResult['success'])) {
            return back()->withInput()->with('error', $invoiceResult['error'] ?? 'Gagal membuat tagihan pembayaran pada gateway Duitku.');
        }

        $defaultPaymentUrl = route('pesanan.bayar', [
            'order' => $order->nomor_pesanan,
            'token' => $token,
        ]);

        $paymentUrl = $invoiceResult['payment_url'] ?? $defaultPaymentUrl;
        if (str_contains($paymentUrl, '/pesanan/') && !str_contains($paymentUrl, 'token=')) {
            $paymentUrl .= (str_contains($paymentUrl, '?') ? '&' : '?') . 'token=' . urlencode($token);
        }

        // Kirim notifikasi konfirmasi checkout via OutboundGateway (Aturan Emas #2)
        $formattedPrice = number_format((float) $order->total_harga, 0, ',', '.');
        if (!empty($invoiceResult['qr_image_url'])) {
            $caption = "Halo Kak *{$lead->nama}*,\n" .
                "Pesanan Anda untuk *{$product->nama}* berhasil dibuat!\n\n" .
                "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                "• Total: *Rp {$formattedPrice}*\n\n" .
                "📲 *Pindai QRIS di atas* untuk pembayaran instan via GoPay, OVO, DANA, BCA, ShopeePay, atau m-Banking.\n\n" .
                "Metode bayar lain / faktur:\n{$paymentUrl}\n\n" .
                "Terima kasih!";
            $outboundGateway->kirimMedia($lead, 'whatsapp', $invoiceResult['qr_image_url'], $caption, [
                'is_reply' => true,
                'is_template' => true,
                'file_name' => 'qris.jpg',
                'media_type' => 'image',
                'sender_name' => 'Konfirmasi Pesanan SPOT',
            ]);
        } else {
            $vaInfo = !empty($invoiceResult['va_number']) ? "• Bank: *BCA Virtual Account*\n• No. VA: *{$invoiceResult['va_number']}*\n\n" : "";
            $msg = "Halo Kak *{$lead->nama}*,\n" .
                "Pesanan Anda untuk *{$product->nama}* berhasil dibuat!\n\n" .
                "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                "• Total: *Rp {$formattedPrice}*\n\n" .
                $vaInfo .
                "Silakan selesaikan pembayaran melalui tautan berikut:\n{$paymentUrl}\n\n" .
                "Terima kasih!";
            $outboundGateway->kirimPesan($lead, 'whatsapp', $msg, [
                'is_reply' => true,
                'is_template' => true,
                'sender_name' => 'Konfirmasi Pesanan SPOT',
            ]);
        }

        // Alihkan pembeli ke URL pembayaran resmi atau portal bayar aman
        return redirect()->away($paymentUrl);
    }

    /** Menampilkan halaman portal pembayaran resmi dengan kontrol akses kepemilikan (OP-02, R05). */
    public function paymentPage(Request $request, Order $order, CheckoutPesananService $checkoutService): View
    {
        if (!$checkoutService->canAccessOrder($request, $order)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk melihat rincian pesanan ini.');
        }

        $order->load(['product', 'variant', 'lead', 'latestPayment']);
        return view('landing.bayar', compact('order'));
    }

    /** Memproses simulasi pembayaran lunas khusus pengujian internal terotorisasi (OP-02). */
    public function simulateSuccessPayment(Order $order, StatusPembayaranService $statusService): RedirectResponse
    {
        if (app()->environment('production')) {
            abort(404, 'Simulasi pembayaran tidak tersedia di lingkungan produksi.');
        }

        $user = auth()->user();
        if (!$user || !$user->hasRole(\App\Enums\Role::SUPER_ADMIN)) {
            abort(403, 'Akses ditolak: Simulasi pembayaran memerlukan otorisasi Super Admin.');
        }

        $statusService->simulateSuccess($order, $user);

        return redirect()->route('pesanan.selesai', [
            'merchantOrderId' => $order->nomor_pesanan,
            'token' => $order->getAccessToken(),
        ]);
    }

    /** Menampilkan halaman terima kasih dan status pesanan dengan kontrol akses (LP-09, R05). */
    public function success(Request $request, CheckoutPesananService $checkoutService): View
    {
        $orderNumber = $request->query('merchantOrderId');
        $order = null;
        if ($orderNumber) {
            $order = Order::where('nomor_pesanan', $orderNumber)->with(['product', 'lead'])->first();
            if ($order && !$checkoutService->canAccessOrder($request, $order)) {
                abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk melihat rincian pesanan ini.');
            }
        }

        return view('landing.selesai', compact('order'));
    }
}
