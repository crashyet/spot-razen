<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StatusPembayaranService
{
    /** Daftar sumber perubahan status finansial yang sah. */
    protected const SUMBER_SAH = [
        'duitku_callback',
        'manual_super_admin',
        'simulasi_internal',
        'testing',
    ];

    /** Peta transisi status pesanan yang diizinkan. */
    protected const TRANSISI_PESANAN = [
        'menunggu_pembayaran' => ['dibayar', 'dibatalkan'],
        'dibayar' => ['diproses', 'selesai', 'dibatalkan'],
        'diproses' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    /** Peta transisi status pembayaran yang diizinkan. */
    protected const TRANSISI_PEMBAYARAN = [
        'pending' => ['sukses', 'gagal', 'kedaluwarsa'],
        'sukses' => [],
        'gagal' => [],
        'kedaluwarsa' => [],
    ];

    /** Pintu gerbang pengiriman pesan keluar terpusat (Aturan Emas #2). */
    protected ?OutboundGateway $outboundGateway;

    /** Inisialisasi dependensi layanan status pembayaran. */
    public function __construct(?OutboundGateway $outboundGateway = null)
    {
        $this->outboundGateway = $outboundGateway;
    }

    /** Memvalidasi apakah transisi status pesanan diizinkan. */
    public function canTransitionOrder(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return in_array($to, self::TRANSISI_PESANAN[$from] ?? [], true);
    }

    /** Memvalidasi apakah transisi status pembayaran diizinkan. */
    public function canTransitionPayment(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return in_array($to, self::TRANSISI_PEMBAYARAN[$from] ?? [], true);
    }

    /** Memvalidasi otorisasi sumber kejadian status finansial. */
    public function validateSource(string $source): void
    {
        if (!in_array($source, self::SUMBER_SAH, true)) {
            throw new \DomainException("Sumber kejadian finansial tidak berwenang: {$source}");
        }
    }

    /** Menandai pesanan lunas secara aman dengan proteksi konkurensi dan audit log. */
    public function markAsPaid(Order $order, array $paymentDetails = [], string $source = 'duitku_callback'): bool
    {
        $this->validateSource($source);

        return DB::transaction(function () use ($order, $paymentDetails, $source) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            // Idempotensi: jika sudah dibayar, abaikan pemrosesan ulang
            if ($lockedOrder->status === 'dibayar') {
                Log::info("Idempotensi pembayaran: Pesanan {$lockedOrder->nomor_pesanan} sudah berstatus lunas.");
                return true;
            }

            if (!$this->canTransitionOrder($lockedOrder->status, 'dibayar')) {
                throw new \DomainException("Transisi pesanan dari {$lockedOrder->status} ke dibayar ditolak.");
            }

            $oldValues = [
                'status' => $lockedOrder->status,
                'dibayar_pada' => $lockedOrder->dibayar_pada?->toIso8601String(),
            ];

            $now = now();
            $lockedOrder->update([
                'status' => 'dibayar',
                'dibayar_pada' => $now,
            ]);

            // Mutasi status pembayaran induk
            $payment = $lockedOrder->latestPayment;
            if ($payment) {
                if ($payment->status !== 'sukses' && !$this->canTransitionPayment($payment->status, 'sukses')) {
                    throw new \DomainException("Transisi pembayaran dari {$payment->status} ke sukses ditolak.");
                }
                $payment->update([
                    'status' => 'sukses',
                    'waktu_dibayar' => $now,
                    'metode_pembayaran' => $paymentDetails['metode_pembayaran'] ?? $payment->metode_pembayaran ?? 'ONLINE',
                    'referensi_pembayaran' => $paymentDetails['referensi_pembayaran'] ?? $payment->referensi_pembayaran,
                    'data_callback' => $paymentDetails['data_callback'] ?? $payment->data_callback,
                ]);
            } else {
                $payment = Payment::create([
                    'pesanan_id' => $lockedOrder->id,
                    'nomor_transaksi' => $paymentDetails['nomor_transaksi'] ?? Payment::generateTransactionNumber(),
                    'penyedia' => $paymentDetails['penyedia'] ?? 'duitku',
                    'metode_pembayaran' => $paymentDetails['metode_pembayaran'] ?? 'ONLINE',
                    'referensi_pembayaran' => $paymentDetails['referensi_pembayaran'] ?? null,
                    'jumlah' => $paymentDetails['jumlah'] ?? $lockedOrder->total_harga,
                    'status' => 'sukses',
                    'data_callback' => $paymentDetails['data_callback'] ?? null,
                    'waktu_dibayar' => $now,
                ]);
            }

            // Catat rekam jejak pada tabel log audit
            AuditLog::record(
                action: 'konfirmasi_pembayaran_lunas',
                auditable: $lockedOrder,
                description: "Pesanan {$lockedOrder->nomor_pesanan} dinyatakan lunas via {$source}.",
                oldValues: $oldValues,
                newValues: [
                    'status' => 'dibayar',
                    'dibayar_pada' => $now->toIso8601String(),
                    'pembayaran_id' => $payment->id,
                    'nomor_transaksi' => $payment->nomor_transaksi,
                ]
            );

            // Kirim notifikasi WhatsApp jika layanan tersedia
            $this->sendWhatsAppNotification($lockedOrder);

            return true;
        });
    }

    /** Menandai pesanan dan pembayaran gagal / dibatalkan secara aman. */
    public function markAsFailed(Order $order, array $paymentDetails = [], string $source = 'duitku_callback'): bool
    {
        $this->validateSource($source);

        return DB::transaction(function () use ($order, $paymentDetails, $source) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status === 'dibatalkan') {
                return true;
            }

            if (!$this->canTransitionOrder($lockedOrder->status, 'dibatalkan')) {
                throw new \DomainException("Transisi pesanan dari {$lockedOrder->status} ke dibatalkan ditolak.");
            }

            $oldStatus = $lockedOrder->status;
            $lockedOrder->update(['status' => 'dibatalkan']);

            if ($lockedOrder->latestPayment && $lockedOrder->latestPayment->status !== 'gagal') {
                $lockedOrder->latestPayment->update([
                    'status' => 'gagal',
                    'data_callback' => $paymentDetails['data_callback'] ?? null,
                ]);
            }

            AuditLog::record(
                action: 'pembatalan_pesanan',
                auditable: $lockedOrder,
                description: "Pesanan {$lockedOrder->nomor_pesanan} dibatalkan via {$source}.",
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => 'dibatalkan']
            );

            return true;
        });
    }

    /** Menjalankan simulasi pelunasan khusus pengguna internal Super Admin di lingkungan non-produksi. */
    public function simulateSuccess(Order $order, User $actor): bool
    {
        if (app()->environment('production')) {
            throw new \DomainException('Simulasi pelunasan dilarang pada lingkungan produksi.');
        }

        if (!$actor->hasRole(\App\Enums\Role::SUPER_ADMIN)) {
            throw new \DomainException('Hanya Super Admin yang berhak menjalankan simulasi pelunasan.');
        }

        return $this->markAsPaid(
            order: $order,
            paymentDetails: [
                'nomor_transaksi' => 'SIM-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2))),
                'penyedia' => 'simulasi_lokal',
                'metode_pembayaran' => 'SIMULASI',
                'referensi_pembayaran' => 'SIM-ADMIN-' . $actor->id,
                'jumlah' => $order->total_harga,
            ],
            source: 'simulasi_internal'
        );
    }

    /** Mengirim pesan notifikasi pelunasan WhatsApp jika nomor prospek tersedia (Aturan Emas #2). */
    protected function sendWhatsAppNotification(Order $order): void
    {
        if (!$order->lead || empty($order->lead->telepon)) {
            return;
        }

        try {
            $productName = $order->product ? $order->product->nama : 'Layanan Pilihan';
            $nominal = number_format((float) $order->total_harga, 0, ',', '.');
            $msg = "🎉 *PEMBAYARAN TERKONFIRMASI LUNAS*\n\n" .
                "Halo Kak *{$order->lead->nama}*,\n" .
                "Pembayaran Anda untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominal}* telah BERHASIL dan LUNAS.\n\n" .
                "Terima kasih atas pesanan Anda!";

            $gateway = $this->outboundGateway ?: app(OutboundGateway::class);
            $gateway->kirimPesan($order->lead, 'whatsapp', $msg, [
                'is_reply' => true,
                'is_template' => true,
                'sender_name' => 'Notifikasi Pembayaran SPOT',
            ]);
        } catch (\Throwable $e) {
            Log::warning("Pengiriman notifikasi WhatsApp pembayaran gagal: " . $e->getMessage());
        }
    }
}

