<?php

namespace App\Services;

use App\Models\OutgoingWebhook;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OutgoingWebhookService
{
    /**
     * Dispatch webhook keluar untuk event tertentu.
     *
     * @param string $event Contoh: 'order.paid', 'refund.approved', 'lead.created'
     * @param array $payload Data payload
     * @param int|null $brandId Opsional ID merek
     * @return array Hasil pengiriman tiap webhook
     */
    public function dispatch(string $event, array $payload, ?int $brandId = null): array
    {
        $query = OutgoingWebhook::query()
            ->where('apakah_aktif', true)
            ->where(function ($q) use ($event) {
                $q->where('pemicu_event', $event)
                  ->orWhere('pemicu_event', '*');
            });

        if ($brandId !== null) {
            $query->where(function ($q) use ($brandId) {
                $q->where('merek_id', $brandId)
                  ->orWhereNull('merek_id');
            });
        }

        $webhooks = $query->get();
        $results = [];

        foreach ($webhooks as $webhook) {
            $results[] = $this->send($webhook, $event, $payload);
        }

        return $results;
    }

    /**
     * Kirim HTTP POST ke webhook tujuan.
     */
    public function send(OutgoingWebhook $webhook, string $event, array $payload): array
    {
        $jsonPayload = json_encode([
            'event' => $event,
            'timestamp' => now()->toISOString(),
            'data' => $payload,
        ]);

        $headers = [
            'Content-Type' => 'application/json',
            'X-Razen-Event' => $event,
        ];

        if (!empty($webhook->kunci_rahasia)) {
            $headers['X-Razen-Signature'] = hash_hmac('sha256', $jsonPayload, $webhook->kunci_rahasia);
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($headers)
                ->withBody($jsonPayload, 'application/json')
                ->post($webhook->url_tujuan);

            $status = $response->status();
            $body = substr($response->body(), 0, 500);

            $webhook->update([
                'terakhir_dipicu_pada' => now(),
                'respons_terakhir_status' => $status,
                'respons_terakhir_pesan' => $body,
            ]);

            return [
                'webhook_id' => $webhook->id,
                'url' => $webhook->url_tujuan,
                'status' => $status,
                'success' => $response->successful(),
            ];
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim outgoing webhook ID: {$webhook->id} ke {$webhook->url_tujuan}: " . $e->getMessage());

            $webhook->update([
                'terakhir_dipicu_pada' => now(),
                'respons_terakhir_status' => 500,
                'respons_terakhir_pesan' => substr($e->getMessage(), 0, 500),
            ]);

            return [
                'webhook_id' => $webhook->id,
                'url' => $webhook->url_tujuan,
                'status' => 500,
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Uji koneksi / test ping webhook dari UI manajemen.
     */
    public function ping(OutgoingWebhook $webhook): array
    {
        $testPayload = [
            'type' => 'ping',
            'message' => 'Tes koneksi webhook keluar dari Razen Studio ERP integration.',
            'timestamp' => now()->toISOString(),
        ];

        return $this->send($webhook, 'system.ping', $testPayload);
    }
}
