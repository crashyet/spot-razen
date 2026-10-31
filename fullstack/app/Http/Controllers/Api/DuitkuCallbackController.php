<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DuitkuService;
use App\Services\StatusPembayaranService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class DuitkuCallbackController extends Controller
{
    /** Menangani notifikasi webhook callback pembayaran dari payment gateway Duitku (OP-02). */
    public function handle(
        Request $request,
        DuitkuService $duitku,
        StatusPembayaranService $statusService,
        WhatsAppService $wa
    ): Response {
        $params = $request->all();
        Log::info('Duitku callback diterima:', $params);

        // Validasi keaslian signature webhook Duitku
        if (!$duitku->validateCallbackSignature($params)) {
            Log::warning('Duitku callback ditolak: Signature tidak valid', $params);
            return response('Invalid Signature', 400);
        }

        $merchantOrderId = $params['merchantOrderId'] ?? '';
        $resultCode = $params['resultCode'] ?? '';
        $amount = (float) ($params['amount'] ?? 0);

        $order = Order::where('nomor_pesanan', $merchantOrderId)->with(['lead', 'product'])->first();

        if (!$order) {
            Log::warning("Duitku callback: Pesanan {$merchantOrderId} tidak ditemukan.");
            return response('Order Not Found', 404);
        }

        // Kode '00' pada Duitku menandakan pembayaran berhasil / lunas
        if ($resultCode === '00') {
            $wasAlreadyPaid = ($order->status === 'dibayar');

            $statusService->markAsPaid(
                order: $order,
                paymentDetails: [
                    'nomor_transaksi' => $params['reference'] ?? null,
                    'penyedia' => 'duitku',
                    'metode_pembayaran' => $params['paymentCode'] ?? 'ONLINE',
                    'referensi_pembayaran' => $params['reference'] ?? null,
                    'jumlah' => $amount > 0 ? $amount : (float) $order->total_harga,
                    'data_callback' => $params,
                ],
                source: 'duitku_callback'
            );

            // Kirim notifikasi konfirmasi lunas otomatis ke WhatsApp pembeli (OP-03)
            if (!$wasAlreadyPaid && $order->lead && $order->lead->telepon) {
                $productName = $order->product ? $order->product->nama : 'Layanan Pilihan';
                $nominal = number_format((float) $order->total_harga, 0, ',', '.');
                $message = "🎉 *PEMBAYARAN TERKONFIRMASI LUNAS*\n\n" .
                    "Halo Kak *{$order->lead->nama}*,\n" .
                    "Pembayaran untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominal}* telah berhasil diterima.\n\n" .
                    "Status pesanan Anda kini *DIPROSES*. Bukti kwitansi dan konfirmasi resmi telah dicatat ke sistem kami. Terima kasih atas kepercayaan Anda bersama Razen Smart Service!";

                $wa->sendTextMessage($order->lead->telepon, $message);
            }

            Log::info("Pesanan {$order->nomor_pesanan} sukses dibayar via Duitku.");
        } else {
            $statusService->markAsFailed(
                order: $order,
                paymentDetails: ['data_callback' => $params],
                source: 'duitku_callback'
            );
            Log::warning("Pembayaran pesanan {$order->nomor_pesanan} gagal dengan kode: {$resultCode}");
        }

        return response('OK', 200);
    }
}
