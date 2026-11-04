<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\ProspectInteraction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PengingatTagihanService
{
    public function __construct(
        protected OutboundGateway $gateway
    ) {}

    /** Mengirimkan pengingat jatuh tempo otomatis untuk pesanan yang masih menunggu pembayaran (OP-05). */
    public function kirimPengingatJatuhTempo(): array
    {
        $now = now();

        // Cari pesanan aktif yang menunggu pembayaran dan belum mencapai batas maksimal pengingat (maks 3x)
        $orders = Order::pending()
            ->whereNotNull('prospek_id')
            ->where('jumlah_pengingat', '<', 3)
            ->where(function ($q) use ($now) {
                // Belum pernah diingatkan, atau pengingat terakhir lebih dari 20 jam yang lalu
                $q->whereNull('pengingat_terakhir_pada')
                  ->orWhere('pengingat_terakhir_pada', '<=', $now->copy()->subHours(20));
            })
            ->where(function ($q) use ($now) {
                // Menjelang jatuh tempo (H-1 s/d H+3), atau pesanan dibuat dalam 7 hari terakhir
                $q->whereNull('jatuh_tempo_pada')
                  ->orWhere('jatuh_tempo_pada', '<=', $now->copy()->addDay())
                  ->orWhere('created_at', '>=', $now->copy()->subDays(7));
            })
            ->with(['lead.brand', 'product', 'proposal', 'latestPayment'])
            ->get();

        $diproses = $orders->count();
        $terkirim = 0;
        $gagal = 0;
        $dilewati = 0;

        foreach ($orders as $order) {
            $lead = $order->lead;

            if (!$lead || empty($lead->telepon)) {
                $dilewati++;
                continue;
            }

            // Jika status prospek sudah won atau pesanan sudah dibayar, lewati
            if ($lead->status === 'won' || $order->status !== 'menunggu_pembayaran') {
                $dilewati++;
                continue;
            }

            $result = $this->prosesKirimPengingat($order, $lead);

            if ($result['success']) {
                $terkirim++;
            } else {
                $gagal++;
                Log::warning("Gagal mengirim pengingat tagihan untuk pesanan {$order->nomor_pesanan}: {$result['message']}");
            }
        }

        return [
            'diproses' => $diproses,
            'terkirim' => $terkirim,
            'gagal' => $gagal,
            'dilewati' => $dilewati,
        ];
    }

    /** Mengirimkan pengingat tagihan manual untuk pesanan spesifik oleh staf CS / Admin (OP-05). */
    public function kirimPengingatManual(Order $order, ?User $sender = null): array
    {
        $lead = $order->lead;
        if (!$lead || empty($lead->telepon)) {
            return [
                'success' => false,
                'message' => 'Prospek tidak memiliki nomor WhatsApp yang valid.',
            ];
        }

        if ($order->status === 'dibayar') {
            return [
                'success' => false,
                'message' => 'Pesanan ini sudah dibayar lunas.',
            ];
        }

        return $this->prosesKirimPengingat($order, $lead, $sender);
    }

    /** Proses pembentukan pesan dan eksekusi pengiriman via OutboundGateway. */
    protected function prosesKirimPengingat(Order $order, $lead, ?User $sender = null): array
    {
        $productName = $order->product ? $order->product->nama : ($order->proposal ? $order->proposal->judul : 'Paket Layanan');
        $nominalFormat = number_format($order->total_harga, 0, ',', '.');
        $paymentUrl = $order->payment_url;
        $senderName = $sender ? "CS: {$sender->name}" : 'Sistem Pengingat Invoice';

        $tipeKeterangan = match ($order->tipe_tagihan) {
            'dp' => 'Uang Muka (DP)',
            'pelunasan' => 'Pelunasan Akhir',
            default => 'Pembayaran Penuh',
        };

        $infoJatuhTempo = '';
        if ($order->jatuh_tempo_pada) {
            $tglJatuhTempo = $order->jatuh_tempo_pada->translatedFormat('d F Y');
            if ($order->jatuh_tempo_pada->isPast()) {
                $infoJatuhTempo = "⚠️ *Status: Melewati Batas Waktu ({$tglJatuhTempo})*";
            } else {
                $infoJatuhTempo = "⏳ *Batas Waktu Pembayaran: {$tglJatuhTempo}*";
            }
        }

        $brandName = $order->brand ? $order->brand->nama : ($lead->brand?->nama ?? 'Razen Smart Service');

        $message = "Halo Kak *{$lead->nama}*,\n\n" .
            "Semoga sehat selalu. Kami dari *{$brandName}* ingin menginformasikan bahwa tagihan untuk pesanan *{$order->nomor_pesanan}* ({$productName}) sebesar *Rp {$nominalFormat}* ({$tipeKeterangan}) saat ini masih menunggu penyelesaian.\n\n" .
            ($infoJatuhTempo ? "{$infoJatuhTempo}\n\n" : "") .
            "Agar proses pengerjaan dapat berjalan lancar tanpa kendala, silakan selesaikan pembayaran aman via portal resmi Duitku berikut:\n" .
            "👉 {$paymentUrl}\n\n" .
            "Jika Kakak telah melakukan transfer atau membutuhkan konfirmasi termin/faktur, silakan balas pesan ini. Terima kasih!";

        // Kirim via OutboundGateway (Aturan Emas #2)
        $result = $this->gateway->kirimPesan($lead, 'whatsapp', $message, [
            'is_reply' => true,
            'sender_name' => $senderName,
        ]);

        if ($result['success']) {
            $order->update([
                'pengingat_terakhir_pada' => now(),
                'jumlah_pengingat' => (int) $order->jumlah_pengingat + 1,
            ]);

            AuditLog::record(
                action: 'send_payment_reminder',
                auditable: $order,
                description: "Pengingat pembayaran ke-{$order->jumlah_pengingat} untuk pesanan {$order->nomor_pesanan} berhasil dikirim ke WhatsApp prospek {$lead->nama}."
            );

            ProspectInteraction::create([
                'prospek_id' => $lead->id,
                'proposal_solusi_id' => $order->proposal_solusi_id,
                'tipe_interaksi' => 'whatsapp',
                'nama_kontak' => $lead->nama,
                'ringkasan' => "Pengingat Pembayaran ke-{$order->jumlah_pengingat} dikirim untuk pesanan {$order->nomor_pesanan} (Rp {$nominalFormat}).",
                'waktu_interaksi' => now(),
                'apakah_selesai' => true,
            ]);
        }

        return $result;
    }
}
