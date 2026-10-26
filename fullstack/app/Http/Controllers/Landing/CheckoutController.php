<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\DuitkuService;
use App\Services\WhatsAppService;
use App\Support\ContactNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /** Memproses checkout pesanan mandiri dari halaman produk (LP-04, OP-01). */
    public function store(Request $request, Product $product, DuitkuService $duitku, WhatsAppService $wa): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:100'],
            'varian_produk_id' => ['nullable', 'exists:varian_produk,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['nullable', 'string', 'max:10'],
        ]);

        $normalizedPhone = ContactNormalizer::normalizePhone($validated['telepon']);
        $brandId = $product->merek_id ?: (Brand::first()->id ?? 1);

        // Cari atau buat data prospek
        $lead = Lead::where('telepon_ternormalisasi', $normalizedPhone)->first();
        if (!$lead) {
            $lead = Lead::create([
                'merek_id' => $brandId,
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'telepon' => $validated['telepon'],
                'telepon_ternormalisasi' => $normalizedPhone,
                'produk_id' => $product->id,
                'status' => 'new',
            ]);
        } else {
            $lead->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'produk_id' => $product->id,
            ]);
        }

        // Tentukan varian dan total harga
        $variant = null;
        if (!empty($validated['varian_produk_id'])) {
            $variant = ProductVariant::find($validated['varian_produk_id']);
        }
        if (!$variant) {
            $variant = $product->variants()->where('status', 'available')->orderBy('harga', 'asc')->first();
        }

        $harga = $variant && (float) $variant->harga > 0 ? (float) $variant->harga : 150000;

        // Buat pesanan baru berstatus menunggu_pembayaran
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $brandId,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'varian_produk_id' => $variant ? $variant->id : null,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => $harga,
            'status' => 'menunggu_pembayaran',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        // Buat tautan pembayaran gateway Duitku
        $invoiceResult = $duitku->createInvoice($order, [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'],
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
        ]);

        $paymentUrl = $invoiceResult['payment_url'] ?? url("/pesanan/{$order->nomor_pesanan}");

        // Kirim notifikasi konfirmasi checkout via WhatsApp
        $formattedPrice = number_format($harga, 0, ',', '.');
        if (!empty($invoiceResult['qr_image_url'])) {
            $caption = "Halo Kak *{$lead->nama}*,\n" .
                "Pesanan Anda untuk *{$product->nama}* berhasil dibuat!\n\n" .
                "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                "• Total: *Rp {$formattedPrice}*\n\n" .
                "📲 *Pindai QRIS di atas* untuk pembayaran instan via GoPay, OVO, DANA, BCA, ShopeePay, atau m-Banking.\n\n" .
                "Metode bayar lain / faktur:\n{$paymentUrl}\n\n" .
                "Terima kasih!";
            $wa->sendMediaMessage($validated['telepon'], $invoiceResult['qr_image_url'], $caption, 'qris.jpg', 'image');
        } else {
            $vaInfo = !empty($invoiceResult['va_number']) ? "• Bank: *BCA Virtual Account*\n• No. VA: *{$invoiceResult['va_number']}*\n\n" : "";
            $msg = "Halo Kak *{$lead->nama}*,\n" .
                "Pesanan Anda untuk *{$product->nama}* berhasil dibuat!\n\n" .
                "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                "• Total: *Rp {$formattedPrice}*\n" .
                $vaInfo .
                "Silakan selesaikan pembayaran melalui tautan berikut:\n{$paymentUrl}\n\n" .
                "Terima kasih!";
            $wa->sendTextMessage($validated['telepon'], $msg);
        }

        // Alihkan pembeli ke URL pembayaran resmi atau portal simulasi pembayaran
        return redirect()->away($paymentUrl);
    }

    /** Menampilkan halaman portal pembayaran Duitku / QRIS / VA (OP-02). */
    public function paymentPage(Order $order): View
    {
        $order->load(['product', 'variant', 'lead', 'latestPayment']);
        return view('landing.bayar', compact('order'));
    }

    /** Memproses simulasi pembayaran lunas instan untuk pengujian (OP-02). */
    public function simulateSuccessPayment(Order $order, WhatsAppService $wa): RedirectResponse
    {
        $order->update([
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        if ($order->latestPayment) {
            $order->latestPayment->update([
                'status' => 'sukses',
                'waktu_dibayar' => now(),
            ]);
        }

        // Kirim notifikasi konfirmasi lunas via WhatsApp
        if ($order->lead && $order->lead->telepon) {
            $productName = $order->product ? $order->product->nama : 'Layanan Pilihan';
            $nominal = number_format($order->total_harga, 0, ',', '.');
            $msg = "🎉 *PEMBAYARAN TERKONFIRMASI LUNAS*\n\n" .
                "Halo Kak *{$order->lead->nama}*,\n" .
                "Pembayaran Anda untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominal}* telah BERHASIL dan LUNAS.\n\n" .
                "Terima kasih atas pesanan Anda!";
            $wa->sendTextMessage($order->lead->telepon, $msg);
        }

        return redirect()->route('pesanan.selesai', ['merchantOrderId' => $order->nomor_pesanan]);
    }

    /** Menampilkan halaman terima kasih dan status pesanan (LP-09). */
    public function success(Request $request): View
    {
        $orderNumber = $request->query('merchantOrderId');
        $order = null;
        if ($orderNumber) {
            $order = Order::where('nomor_pesanan', $orderNumber)->with(['product', 'lead'])->first();
        }

        return view('landing.selesai', compact('order'));
    }
}
