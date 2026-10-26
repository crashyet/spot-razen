<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProspectInteraction;
use App\Services\AIService;
use App\Services\DuitkuService;
use App\Services\WhatsAppService;
use App\Support\ContactNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    /** Menangani pesan WhatsApp masuk dari wa-service Baileys Gateway (CS-01, LP-05). */
    public function handle(Request $request, WhatsAppService $wa, AIService $ai, DuitkuService $duitku): JsonResponse
    {
        $payload = $request->all();
        $event = $payload['event'] ?? '';
        $instance = $payload['instance'] ?? config('services.wa_service.default_instance', 'razen_main');

        // Hanya proses event pesan masuk teks
        if ($event !== 'messages.upsert') {
            return response()->json(['status' => 'ignored', 'reason' => 'non-message event']);
        }

        $messageData = $payload['data'] ?? [];
        $text = trim($messageData['text'] ?? '');
        $senderJid = $messageData['key']['remoteJid'] ?? '';
        $pushName = $messageData['pushName'] ?? 'Customer';

        if (empty($text) || empty($senderJid)) {
            return response()->json(['status' => 'ignored', 'reason' => 'empty content']);
        }

        // Ekstrak dan normalisasi nomor telepon
        $rawNumber = explode('@', $senderJid)[0];
        $normalizedPhone = ContactNormalizer::normalizePhone($rawNumber);

        // Cari atau buat data Brand default
        $brand = Brand::first();
        if (!$brand) {
            $brand = Brand::create([
                'nama' => config('smartservice.company.name', 'PT. Razen Smart Service'),
                'slug' => 'razen-smart-service',
                'nomor_whatsapp' => config('smartservice.company.whatsapp_bot_number', '085183700720'),
                'email_pengirim' => config('smartservice.company.email', 'kontak@razen.co.id'),
                'apakah_aktif' => true,
            ]);
        }

        // Cari atau buat data Prospek (Lead)
        $lead = Lead::where('telepon_ternormalisasi', $normalizedPhone)
            ->orWhere('telepon', $rawNumber)
            ->first();

        if (!$lead) {
            $lead = Lead::create([
                'merek_id' => $brand->id,
                'nama' => $pushName ?: 'Prospek Baru',
                'telepon' => $rawNumber,
                'telepon_ternormalisasi' => $normalizedPhone,
                'status' => 'new',
            ]);
        }

        // Cek referensi produk dari teks pesan (misal Ref: PRD-XXX atau Ref: slug)
        $detectedProduct = null;
        if (preg_match('/Ref:\s*([a-zA-Z0-9\-_]+)/i', $text, $matches)) {
            $refSlug = trim($matches[1]);
            $detectedProduct = Product::where('slug', $refSlug)->first();
            if ($detectedProduct) {
                $lead->update(['produk_id' => $detectedProduct->id]);
            }
        }

        // Deteksi produk secara dinamis jika pelanggan menyebut kata kunci tertentu di pesan
        if (!$detectedProduct) {
            if (preg_match('/\b(alat berat|excavator|komatsu|bulldozer|d65p|konstruksi)\b/i', $text)) {
                $detectedProduct = Product::where('slug', 'sewa-rental-alat-berat')->first();
            } elseif (preg_match('/\b(mobil|avanza|hiace|premio|kendaraan|transportasi|sewa mobil|rental mobil)\b/i', $text)) {
                $detectedProduct = Product::where('slug', 'rental-transportasi-kendaraan')->first();
            } elseif (preg_match('/\b(umroh|haji|ibadah|mekkah|madinah)\b/i', $text)) {
                $detectedProduct = Product::where('slug', 'layanan-umroh-haji')->first();
            }

            if ($detectedProduct) {
                $lead->update(['produk_id' => $detectedProduct->id]);
            }
        }

        if (!$detectedProduct && $lead->produk_id) {
            $detectedProduct = Product::find($lead->produk_id);
        }

        // Simpan riwayat pesan masuk ke interaksi prospek
        ProspectInteraction::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => $lead->nama,
            'waktu_interaksi' => now(),
            'ringkasan' => "Pesan Masuk: {$text}",
            'sentimen_prospek' => 'neutral',
            'apakah_selesai' => true,
        ]);

        // Cek apakah pesan mengarah ke pembelian atau pembuatan pembayaran
        $wantsToBuy = preg_match('/(beli|pesan|order|bayar|checkout|invoice|booking|pembayaran|tagihan|ambil|buatkan|proses)/i', $text);
        if ($wantsToBuy && $detectedProduct) {
            $allVariants = $detectedProduct->variants()->where('status', 'available')->get();
            $recentLogs = ProspectInteraction::where('prospek_id', $lead->id)->where('tipe_interaksi', 'whatsapp')->latest()->take(3)->pluck('ringkasan')->implode(' ');
            $historyText = strtolower($text . ' ' . $recentLogs);

            $variant = null;
            foreach ($allVariants as $v) {
                foreach (explode(' ', strtolower($v->nama)) as $kw) {
                    if (strlen($kw) > 3 && str_contains($historyText, $kw)) {
                        $variant = $v;
                        break 2;
                    }
                }
            }
            $variant = $variant ?: $allVariants->first();

            $jumlah = 1;
            if (preg_match('/(\d+)\s*(hari|bulan|minggu|orang|pax|unit)/i', $historyText, $qtyMatch)) {
                $jumlah = max(1, (int)$qtyMatch[1]);
            }

            $unitPrice = $variant && (float)$variant->harga > 0 ? (float)$variant->harga : 150000;
            $totalHarga = $unitPrice * $jumlah;

            $order = Order::create([
                'nomor_pesanan' => Order::generateOrderNumber(),
                'merek_id' => $brand->id,
                'prospek_id' => $lead->id,
                'produk_id' => $detectedProduct->id,
                'varian_produk_id' => $variant ? $variant->id : null,
                'sumber' => 'whatsapp',
                'jumlah' => $jumlah,
                'total_harga' => $totalHarga,
                'status' => 'menunggu_pembayaran',
            ]);

            $invoiceResult = $duitku->createInvoice($order, [
                'nama' => $lead->nama,
                'telepon' => $lead->telepon,
            ]);

            $paymentUrl = $invoiceResult['payment_url'] ?? url("/pesanan/{$order->nomor_pesanan}");
            $qrImageUrl = $invoiceResult['qr_image_url'] ?? null;
            $vaNumber = $invoiceResult['va_number'] ?? null;
            $nominalFormatted = number_format($totalHarga, 0, ',', '.');
            $detailLayanan = $detectedProduct->nama . ($variant ? " ({$variant->nama})" : "") . ($jumlah > 1 ? " x {$jumlah}" : "");

            if ($qrImageUrl) {
                $caption = "Terima kasih Kak {$lead->nama}! Pesanan untuk *{$detailLayanan}* berhasil dibuat.\n\n" .
                    "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                    "• Total Tagihan: *Rp {$nominalFormatted}*\n\n" .
                    "📲 *Pindai QRIS di atas* untuk pembayaran instan via GoPay, OVO, DANA, BCA, ShopeePay, atau m-Banking.\n\n" .
                    "Tautan pembayaran bank lain & faktur resmi:\n👉 {$paymentUrl}\n\n" .
                    "Pembayaran otomatis terverifikasi!";
                $wa->sendMediaMessage($senderJid, $qrImageUrl, $caption, 'qris-pembayaran.jpg', 'image', $instance);
            } else {
                $vaText = $vaNumber ? "• Bank: *BCA Virtual Account*\n• No. Rekening VA: *{$vaNumber}*\n\n💡 _Salin nomor VA di atas untuk bayar cepat via m-Banking/ATM BCA._\n\n" : "";
                $orderReply = "Terima kasih Kak {$lead->nama}! Pesanan untuk *{$detailLayanan}* berhasil dibuat.\n\n" .
                    "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                    "• Total Tagihan: *Rp {$nominalFormatted}*\n" .
                    $vaText .
                    "Pilihan pembayaran bank lain & kartu kredit:\n👉 {$paymentUrl}\n\n" .
                    "Pembayaran otomatis terverifikasi!";
                $wa->sendTextMessage($senderJid, $orderReply, $instance);
            }

            return response()->json([
                'status' => 'order_created',
                'order_number' => $order->nomor_pesanan,
                'payment_url' => $paymentUrl,
            ]);
        }

        // Ambil seluruh katalog produk resmi beserta varian harga untuk konteks bot AI
        $allProducts = Product::where('merek_id', $brand->id)
            ->where('status', 'active')
            ->with(['variants' => fn($q) => $q->where('status', 'available')])
            ->get();

        $catalogSummary = $allProducts->map(function ($p) {
            $variants = $p->variants->map(function ($v) {
                $hargaFmt = (float)$v->harga > 0 ? 'Rp ' . number_format((float)$v->harga, 0, ',', '.') : 'Sesuai Penawaran';
                $syarat = $v->syarat_khusus ? " ({$v->syarat_khusus})" : '';
                return "    * {$v->nama}: {$hargaFmt}{$syarat}";
            })->implode("\n");

            return "• Layanan: {$p->nama}\n  Deskripsi: {$p->deskripsi}\n  Paket & Harga:\n{$variants}";
        })->implode("\n\n");

        $contextText = "Identitas Perusahaan: " . config('smartservice.company.name', 'PT. Razen Smart Service') . "\n\n" .
            ($detectedProduct ? "Produk yang sedang diminati pelanggan: {$detectedProduct->nama}\n\n" : "") .
            "KATALOG LENGKAP LAYANAN & HARGA RESMI KAMI:\n" . $catalogSummary;

        // Kirimkan pesan ke AI Microservice (FastAPI) untuk analisis konteks RAG
        $aiResponse = $ai->queryChat([
            'session_id' => "wa_{$rawNumber}",
            'product_id' => $detectedProduct ? (string)$detectedProduct->id : 'prod_general',
            'brand_id' => (string)$brand->id,
            'lead_profile' => [
                'name' => $lead->nama,
                'phone' => $rawNumber,
            ],
            'latest_user_message' => $text,
            'custom_context' => $contextText,
        ]);

        $replyText = $aiResponse['data']['reply_text'] ?? "Halo Kak {$lead->nama}, terima kasih telah menghubungi Razen Smart Service. Ada yang bisa kami bantu seputar layanan kami?";

        // Kirimkan balasan otomatis kembali ke WhatsApp pengguna
        $wa->sendTextMessage($senderJid, $replyText, $instance);

        // Catat balasan bot ke interaksi prospek
        ProspectInteraction::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'nama_kontak' => 'Razen AI Bot',
            'waktu_interaksi' => now(),
            'ringkasan' => "Balasan Bot: {$replyText}",
            'sentimen_prospek' => 'positive',
            'apakah_selesai' => true,
        ]);

        return response()->json([
            'status' => 'replied',
            'reply' => $replyText,
        ]);
    }
}
