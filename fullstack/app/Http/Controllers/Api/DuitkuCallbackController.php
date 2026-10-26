<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\DuitkuService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class DuitkuCallbackController extends Controller
{
    /** Menangani notifikasi webhook callback pembayaran dari payment gateway Duitku (OP-02). */
    public function handle(Request $request, DuitkuService $duitku, WhatsAppService $wa): Response
    {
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
            $order->update([
                'status' => 'dibayar',
                'dibayar_pada' => now(),
            ]);

            Payment::updateOrCreate(
                ['pesanan_id' => $order->id],
                [
                    'nomor_transaksi' => $params['reference'] ?? Payment::generateTransactionNumber(),
                    'penyedia' => 'duitku',
                    'metode_pembayaran' => $params['paymentCode'] ?? 'ONLINE',
                    'referensi_pembayaran' => $params['reference'] ?? null,
                    'jumlah' => $amount > 0 ? $amount : $order->total_harga,
                    'status' => 'sukses',
                    'data_callback' => $params,
                    'waktu_dibayar' => now(),
                ]
            );

            // Kirim notifikasi konfirmasi lunas otomatis ke WhatsApp pembeli (OP-03)
            if ($order->lead && $order->lead->telepon) {
                $productName = $order->product ? $order->product->nama : 'Layanan Pilihan';
                $nominal = number_format($order->total_harga, 0, ',', '.');
                $message = "🎉 *PEMBAYARAN TERKONFIRMASI LUNAS*\n\n" .
                    "Halo Kak *{$order->lead->nama}*,\n" .
                    "Pembayaran untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominal}* telah berhasil diterima.\n\n" .
                    "Status pesanan Anda kini *DIPROSES*. Bukti kwitansi dan konfirmasi resmi telah dicatat ke sistem kami. Terima kasih atas kepercayaan Anda bersama Razen Smart Service!";

                $wa->sendTextMessage($order->lead->telepon, $message);
            }

            Log::info("Pesanan {$order->nomor_pesanan} sukses dibayar via Duitku.");
        } else {
            $order->update(['status' => 'dibatalkan']);
            Payment::where('pesanan_id', $order->id)->update(['status' => 'gagal', 'data_callback' => $params]);
            Log::warning("Pembayaran pesanan {$order->nomor_pesanan} gagal dengan kode: {$resultCode}");
        }

        return response('OK', 200);
    }
}
