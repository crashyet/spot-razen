<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Services\DripService;
use App\Services\DuitkuService;
use App\Services\OutboundGateway;
use App\Services\StatusPembayaranService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class DuitkuCallbackController extends Controller
{
    /** Menangani notifikasi webhook callback pembayaran dari payment gateway Duitku (OP-02, OP-03, PR-07). */
    public function handle(
        Request $request,
        DuitkuService $duitku,
        StatusPembayaranService $statusService,
        OutboundGateway $gateway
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

        $order = Order::where('nomor_pesanan', $merchantOrderId)->with(['lead', 'product', 'proposal'])->first();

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

            // Jika pesanan berasal dari proposal solusi B2B, otomatis tandai Proposal & Lead sebagai DEAL WON (PR-07)
            if ($order->proposal) {
                $order->proposal->update(['status' => 'won']);

                AuditLog::record(
                    action: 'proposal_deal_won_by_payment',
                    auditable: $order->proposal,
                    description: "Proposal {$order->proposal->nomor_proposal} resmi DEAL WON melalui pembayaran pesanan {$order->nomor_pesanan}."
                );
            }

            if ($order->lead) {
                $order->lead->update(['status' => 'won']);

                // Auto-Stop Drip Sequence saat pesanan telah dibayar (BC-05)
                if (class_exists(DripService::class)) {
                    app(DripService::class)->hentikanDrip($order->lead, 'stopped_paid');
                }
            }

            // Kirim notifikasi konfirmasi lunas otomatis ke WhatsApp pembeli via OutboundGateway (OP-03, BC-01)
            if (!$wasAlreadyPaid && $order->lead && $order->lead->telepon) {
                $productName = $order->product ? $order->product->nama : ($order->proposal ? $order->proposal->judul : 'Layanan Pilihan');
                $nominal = number_format((float) $order->total_harga, 0, ',', '.');
                $tipeKet = ($order->tipe_tagihan ?? 'lunas') === 'dp' ? 'UANG MUKA (DP)' : 'LUNAS';

                $message = "🎉 *PEMBAYARAN TERKONFIRMASI ({$tipeKet})*\n\n" .
                    "Halo Kak *{$order->lead->nama}*,\n" .
                    "Pembayaran untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominal}* telah berhasil diterima sistem.\n\n" .
                    "Status pesanan Anda kini *DIPROSES*. Bukti transaksi dan dokumen resmi telah dicatat ke sistem kami. Terima kasih atas kepercayaan Anda bersama Razen Smart Service!";

                $gateway->kirimPesan($order->lead, 'whatsapp', $message, [
                    'is_reply' => true,
                    'sender_name' => 'Finance Gateway',
                ]);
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
