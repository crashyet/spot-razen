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

        $merchantOrderId = (string) ($params['merchantOrderId'] ?? '');
        $normalizedOrderNumber = preg_replace('/-QR$/i', '', $merchantOrderId);
        $resultCode = $params['resultCode'] ?? '';
        $amount = (float) ($params['amount'] ?? 0);

        $order = Order::where('nomor_pesanan', $merchantOrderId)
            ->when($normalizedOrderNumber !== $merchantOrderId, fn ($q) => $q->orWhere('nomor_pesanan', $normalizedOrderNumber))
            ->with(['lead', 'product', 'proposal'])
            ->first();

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
