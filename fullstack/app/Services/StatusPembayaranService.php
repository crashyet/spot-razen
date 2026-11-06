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

    /** Peta transisi status pesanan yang diizinkan (OP-01, OP-06). */
    protected const TRANSISI_PESANAN = [
        'menunggu_pembayaran' => ['dibayar', 'dibatalkan'],
        'dibayar' => ['diproses', 'selesai', 'menunggu_pengembalian_dana', 'dikembalikan', 'dibatalkan'],
        'diproses' => ['selesai', 'menunggu_pengembalian_dana', 'dikembalikan', 'dibatalkan'],
        'menunggu_pengembalian_dana' => ['dikembalikan', 'dibayar'],
        'selesai' => ['menunggu_pengembalian_dana', 'dikembalikan'],
        'dikembalikan' => [],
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

            // Pengiriman produk digital otomatis setelah pembayaran (OP-03)
            $this->deliverDigitalProduct($lockedOrder);

            // Alur pasca-pembelian: survei kepuasan pelanggan & kode referral (OP-08)
            $this->triggerPostPurchaseFlow($lockedOrder);

            // Memicu Webhook Keluar (AK-10) & Aturan Otomasi (AK-09)
            $this->triggerOutboundIntegrations($lockedOrder);

            return true;
        });
    }

    /**
     * Mengirimkan akses produk digital (lisensi / berkas unduhan) secara instan (OP-03).
     */
    public function deliverDigitalProduct(Order $order): bool
    {
        $lead = $order->lead;
        if (!$lead) {
            return false;
        }

        $meta = $order->metadata ?? [];
        $licenseKey = 'KEY-' . strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(4)));
        $downloadToken = bin2hex(random_bytes(16));
        $downloadUrl = url("/unduh-digital/{$downloadToken}");

        $meta['produk_digital'] = [
            'kunci_lisensi' => $licenseKey,
            'token_unduh' => $downloadToken,
            'tautan_unduh' => $downloadUrl,
            'dikirim_pada' => now()->toIso8601String(),
        ];
        $order->update(['metadata' => $meta]);

        if (!empty($lead->telepon)) {
            $productName = $order->product ? $order->product->nama : 'Produk Digital SPOT';
            $msg = "📦 *AKSES PRODUK DIGITAL ANDA (OP-03)*\n\n" .
                "Halo Kak *{$lead->nama}*,\n" .
                "Pesanan produk digital untuk *{$productName}* (#{$order->nomor_pesanan}) siap diakses:\n\n" .
                "🔑 Kunci Lisensi: *{$licenseKey}*\n" .
                "📥 Tautan Unduh/Akses: {$downloadUrl}\n\n" .
                "Simpan informasi akses ini dengan aman. Jika ada kendala, tim kami siap membantu!";

            $gateway = $this->outboundGateway ?: app(OutboundGateway::class);
            $gateway->kirimPesan($lead, 'whatsapp', $msg, [
                'is_reply' => true,
                'is_template' => true,
                'sender_name' => 'Pengiriman Digital SPOT',
            ]);
        }

        return true;
    }

    /**
     * Menjalankan otomatisasi pasca-pembelian: survei kepuasan dan kode referral (OP-08).
     */
    public function triggerPostPurchaseFlow(Order $order): bool
    {
        $lead = $order->lead;
        if (!$lead) {
            return false;
        }

        $meta = $order->metadata ?? [];
        $brandName = $order->brand ? preg_replace('/[^a-zA-Z]/', '', $order->brand->nama) : 'RAZEN';
        $brandPrefix = strtoupper(substr($brandName, 0, 4)) ?: 'RAZN';
        $referralCode = "REF-{$brandPrefix}-{$lead->id}-" . strtoupper(bin2hex(random_bytes(2)));
        $surveyUrl = url("/survei/{$order->nomor_pesanan}");

        $meta['pasca_pembelian'] = [
            'kode_referral' => $referralCode,
            'tautan_survei' => $surveyUrl,
            'dikirim_pada' => now()->toIso8601String(),
        ];
        $order->update(['metadata' => $meta]);

        if (!empty($lead->telepon)) {
            $msg = "⭐ *TERIMA KASIH & DUKUNG KAMI (OP-08)*\n\n" .
                "Halo Kak *{$lead->nama}*,\n" .
                "Bagaimana pengalaman pemesanan Anda dengan kami? Kami sangat menghargai masukan Anda.\n\n" .
                "📝 Isi survei singkat 1 menit:\n👉 {$surveyUrl}\n\n" .
                "🎁 *Kode Referral Spesial Kakak*: Bagikan kode *{$referralCode}* ke rekan bisnis Anda untuk mendapatkan reward & potongan harga khusus!";

            $gateway = $this->outboundGateway ?: app(OutboundGateway::class);
            $gateway->kirimPesan($lead, 'whatsapp', $msg, [
                'is_reply' => true,
                'is_template' => true,
                'sender_name' => 'Layanan Pelanggan SPOT',
            ]);
        }

        return true;
    }

    /**
     * Mengajukan pengembalian dana (refund) atas pesanan lunas (OP-06).
     */
    public function requestRefund(Order $order, float $nominal, string $alasan, User $requester): bool
    {
        if (!in_array($order->status, ['dibayar', 'diproses', 'selesai'])) {
            throw new \DomainException("Pengajuan refund hanya berlaku untuk pesanan berstatus lunas atau diproses.");
        }

        $meta = $order->metadata ?? [];
        $meta['refund'] = [
            'status' => 'menunggu_persetujuan',
            'nominal' => $nominal,
            'alasan' => $alasan,
            'diajukan_oleh_id' => $requester->id,
            'diajukan_oleh_nama' => $requester->name,
            'diajukan_pada' => now()->toIso8601String(),
        ];

        $order->update([
            'status' => 'menunggu_pengembalian_dana',
            'metadata' => $meta,
        ]);

        AuditLog::record(
            action: 'pengajuan_refund',
            auditable: $order,
            description: "Pengajuan refund pesanan {$order->nomor_pesanan} sebesar Rp " . number_format($nominal, 0, ',', '.') . " oleh {$requester->name}. Alasan: {$alasan}"
        );

        return true;
    }

    /**
     * Menyetujui pengembalian dana oleh manajer / otoritas yang berwenang (OP-06).
     */
    public function approveRefund(Order $order, User $approver, ?string $catatan = null): bool
    {
        $meta = $order->metadata ?? [];
        $refundData = $meta['refund'] ?? [];

        $nominal = (float) ($refundData['nominal'] ?? $order->total_harga);

        $refundData['status'] = 'disetujui';
        $refundData['disetujui_oleh_id'] = $approver->id;
        $refundData['disetujui_oleh_nama'] = $approver->name;
        $refundData['disetujui_pada'] = now()->toIso8601String();
        $refundData['catatan_persetujuan'] = $catatan;

        $meta['refund'] = $refundData;

        $order->update([
            'status' => 'dikembalikan',
            'metadata' => $meta,
        ]);

        AuditLog::record(
            action: 'persetujuan_refund',
            auditable: $order,
            description: "Refund pesanan {$order->nomor_pesanan} disetujui oleh {$approver->name} sebesar Rp " . number_format($nominal, 0, ',', '.')
        );

        // Notifikasi pelanggan via WhatsApp
        if ($order->lead && !empty($order->lead->telepon)) {
            $msg = "ℹ️ *PENGEMBALIAN DANA (REFUND) DISETUJUI*\n\n" .
                "Halo Kak *{$order->lead->nama}*,\n" .
                "Pengajuan pengembalian dana untuk pesanan *{$order->nomor_pesanan}* sebesar *Rp " . number_format($nominal, 0, ',', '.') . "* telah DISETUJUI dan diproses kembali ke rekening Anda.\n\n" .
                "Terima kasih atas kerja sama Anda.";

            $gateway = $this->outboundGateway ?: app(OutboundGateway::class);
            $gateway->kirimPesan($order->lead, 'whatsapp', $msg, [
                'is_reply' => true,
                'is_template' => true,
                'sender_name' => 'Layanan Keuangan SPOT',
            ]);
        }

        // Webhook Keluar untuk persetujuan pengembalian dana (AK-10)
        try {
            app(OutgoingWebhookService::class)->dispatch('refund.approved', [
                'order_id' => $order->id,
                'nomor_pesanan' => $order->nomor_pesanan,
                'nominal' => $nominal,
                'disetujui_oleh' => $approver->name,
                'status' => 'dikembalikan',
                'disetujui_pada' => now()->toIso8601String(),
            ], $order->lead?->merek_id);
        } catch (\Throwable $e) {
            Log::warning("Gagal dispatch outgoing webhook refund.approved: " . $e->getMessage());
        }

        return true;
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

    /**
     * Memicu integrasi keluar (Webhook ERP/Akuntansi AK-10 & Mesin Alur Kerja AK-09).
     */
    protected function triggerOutboundIntegrations(Order $order): void
    {
        // 1. Webhook Keluar: order.paid (AK-10)
        try {
            app(OutgoingWebhookService::class)->dispatch('order.paid', [
                'order_id' => $order->id,
                'nomor_pesanan' => $order->nomor_pesanan,
                'total_harga' => (float) $order->total_harga,
                'status' => $order->status,
                'lead' => [
                    'id' => $order->lead_id,
                    'nama' => $order->lead?->nama,
                    'telepon' => $order->lead?->telepon,
                    'email' => $order->lead?->email,
                ],
                'produk' => [
                    'id' => $order->product_id,
                    'nama' => $order->product?->nama,
                ],
                'dibayar_pada' => $order->dibayar_pada?->toIso8601String(),
            ], $order->lead?->merek_id);
        } catch (\Throwable $e) {
            Log::warning("Gagal dispatch outgoing webhook order.paid: " . $e->getMessage());
        }

        // 2. Mesin Alur Kerja: pesanan_lunas (AK-09)
        try {
            app(AutomationRuleEngine::class)->trigger('pesanan_lunas', [
                'order' => $order,
                'lead' => $order->lead,
                'total_harga' => (float) $order->total_harga,
                'merek_id' => $order->lead?->merek_id,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Gagal trigger automation rule engine pesanan_lunas: " . $e->getMessage());
        }
    }
}

