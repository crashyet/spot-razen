<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProspectInteraction;
use App\Services\AIService;
use App\Services\DistribusiProspekService;
use App\Services\DuitkuService;
use App\Services\OutboundGateway;
use App\Services\WhatsAppService;
use App\Support\ContactNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    /** Menangani pesan WhatsApp masuk dari wa-service Baileys Gateway (CS-01, LP-05). */
    public function handle(
        Request $request,
        WhatsAppService $wa,
        AIService $ai,
        DuitkuService $duitku,
        DistribusiProspekService $distribusiService,
        OutboundGateway $outboundGateway
    ): JsonResponse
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
        $senderPhone = $messageData['senderPhone'] ?? null;
        if (!$senderPhone && str_ends_with($senderJid, '@lid')) {
            $lidNum = explode('@', $senderJid)[0];
            $sessionFile = base_path('../wa-service/sessions/' . $instance . '/lid-mapping-' . $lidNum . '_reverse.json');
            if (file_exists($sessionFile)) {
                $decoded = json_decode(file_get_contents($sessionFile), true);
                if (!empty($decoded)) {
                    $senderPhone = $decoded;
                }
            }
        }

        $rawNumber = $senderPhone ?: explode('@', $senderJid)[0];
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

        // Auto-Stop Drip Sequence saat ada interaksi pesan masuk dari pelanggan (BC-05)
        $isOptOut = app(\App\Services\OptOutService::class)->adalahPermintaanBerhenti($text);
        app(\App\Services\DripService::class)->hentikanDrip($lead, $isOptOut ? 'stopped_opt_out' : 'stopped_replied');

        // Pelacakan Respon Uji A/B Broadcast (BC-10)
        \App\Models\BroadcastRecipient::where('prospek_id', $lead->id)
            ->where('status', 'terkirim')
            ->where('apakah_dibalas', false)
            ->where('terkirim_pada', '>=', now()->subHours(72))
            ->latest('terkirim_pada')
            ->limit(1)
            ->update([
                'apakah_dibalas' => true,
                'dibalas_pada' => now(),
            ]);

        // Cek referensi produk dari teks pesan (misal Ref: PRD-XXX atau Ref: slug)
        $detectedProduct = null;
        if (preg_match('/Ref:\s*([a-zA-Z0-9\-_]+)/i', $text, $matches)) {
            $refSlug = trim($matches[1]);
            $detectedProduct = Product::where('slug', $refSlug)->first();
            if ($detectedProduct) {
                $lead->update(['produk_id' => $detectedProduct->id]);
            }
        }

        // Deteksi produk secara dinamis jika pelanggan menyebut kata kunci atau nama produk/varian
        if (!$detectedProduct) {
            $activeProducts = Product::where('merek_id', $brand->id)
                ->where('status', 'active')
                ->with(['variants' => fn ($q) => $q->where('status', 'available')])
                ->get();

            $lowerText = strtolower($text);
            $bestMatch = null;
            $bestScore = 0;

            foreach ($activeProducts as $product) {
                $score = 0;
                $productName = strtolower($product->nama);
                if (str_contains($lowerText, $productName)) {
                    $score += 10;
                }

                $productSlug = str_replace('-', ' ', strtolower($product->slug));
                if (str_contains($lowerText, $productSlug)) {
                    $score += 8;
                }

                // Cek kata-kata pada nama produk (>= 4 huruf)
                foreach (explode(' ', $productName) as $word) {
                    $cleanWord = trim($word, " \t\n\r\0\x0B.,()-");
                    if (strlen($cleanWord) >= 4 && str_contains($lowerText, $cleanWord)) {
                        $score += 3;
                    }
                }

                // Cek nama varian
                foreach ($product->variants as $variant) {
                    $variantName = strtolower($variant->nama);
                    if (str_contains($lowerText, $variantName)) {
                        $score += 5;
                    }
                    foreach (explode(' ', $variantName) as $word) {
                        $cleanWord = trim($word, " \t\n\r\0\x0B.,()-");
                        if (strlen($cleanWord) >= 4 && str_contains($lowerText, $cleanWord)) {
                            $score += 2;
                        }
                    }
                }

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestMatch = $product;
                }
            }

            if ($bestMatch && $bestScore >= 3) {
                $detectedProduct = $bestMatch;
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

        // Permintaan berhenti: cabut izin, blokir, konfirmasi, tanpa balasan bot (BC-07)
        if ($isOptOut) {
            app(\App\Services\OptOutService::class)->prosesBerhentiWhatsApp($lead, $text, $instance);

            return response()->json(['status' => 'opted_out']);
        }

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
                $outboundGateway->kirimMedia($lead, 'whatsapp', $qrImageUrl, $caption, [
                    'is_reply' => true,
                    'is_template' => true,
                    'instance' => $instance,
                    'file_name' => 'qris-pembayaran.jpg',
                    'media_type' => 'image',
                    'sender_name' => 'Sistem Pemesanan SPOT',
                ]);
            } else {
                $vaText = $vaNumber ? "• Bank: *BCA Virtual Account*\n• No. Rekening VA: *{$vaNumber}*\n\n💡 _Salin nomor VA di atas untuk bayar cepat via m-Banking/ATM BCA._\n\n" : "";
                $orderReply = "Terima kasih Kak {$lead->nama}! Pesanan untuk *{$detailLayanan}* berhasil dibuat.\n\n" .
                    "• No. Pesanan: *{$order->nomor_pesanan}*\n" .
                    "• Total Tagihan: *Rp {$nominalFormatted}*\n" .
                    $vaText .
                    "Pilihan pembayaran bank lain & kartu kredit:\n👉 {$paymentUrl}\n\n" .
                    "Pembayaran otomatis terverifikasi!";
                $outboundGateway->kirimPesan($lead, 'whatsapp', $orderReply, [
                    'is_reply' => true,
                    'is_template' => true,
                    'instance' => $instance,
                    'target_jid' => $senderJid,
                    'sender_name' => 'Sistem Pemesanan SPOT',
                ]);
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

        // Ambil preferensi bahasa aktif produk (CB-09)
        $activeLanguages = $detectedProduct?->bahasa_aktif ?? ['id'];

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
            'active_languages' => $activeLanguages,
        ]);

        $aiData = $aiResponse['data'] ?? [];
        $isHandover = !empty($aiData['trigger_handover']) || !empty($aiData['should_handover']);
        $handoverReason = $aiData['handover_reason'] ?? 'Permintaan penanganan langsung staf CS atau keluhan';
        $detectedIntent = $aiData['detected_intent'] ?? '';
        $replyText = $aiData['reply_text'] ?? "Halo Kak {$lead->nama}, terima kasih telah menghubungi " . config('smartservice.company.name', 'PT. Razen Smart Service') . ". Ada yang bisa kami bantu seputar layanan kami?";

        // Jika AI mendeteksi eskalasi / handover ke staf CS manusia (CB-04)
        if ($isHandover) {
            // Ubah status lead jika belum ditangani/selesai
            if (!in_array($lead->status, ['won', 'lost'])) {
                $lead->update([
                    'status' => 'need_followup',
                    'catatan' => trim(($lead->catatan ? $lead->catatan . "\n" : '') . "[AI Handover: {$handoverReason}]"),
                ]);
            }

            // Distribusikan ke staf CS/Sales via Round-Robin jika belum ada penugasan
            $assignedStaff = $distribusiService->distribusikanOtomatis($lead);

            // Buat catatan interaksi khusus eskalasi handover
            ProspectInteraction::create([
                'merek_id' => $brand->id,
                'prospek_id' => $lead->id,
                'tipe_interaksi' => 'whatsapp',
                'nama_kontak' => 'Razen AI Bot (Eskalasi)',
                'waktu_interaksi' => now(),
                'ringkasan' => "Eskalasi ke Staf CS: {$handoverReason}. " . ($assignedStaff ? "Ditugaskan ke: {$assignedStaff->name}" : "Menunggu penugasan CS"),
                'sentimen_prospek' => 'neutral',
                'apakah_selesai' => false,
            ]);

            // Kirim pesan transisi ramah kepada pelanggan via OutboundGateway (Aturan Emas #2)
            $handoverMessage = "Baik Kak {$lead->nama}, pesan Anda telah kami teruskan ke staf konsultan kami" .
                ($assignedStaff ? " ({$assignedStaff->name})" : "") .
                " agar dapat dibantu secara langsung. Mohon ditunggu sebentar ya Kak 🙏";

            $outboundGateway->kirimPesan($lead, 'whatsapp', $handoverMessage, [
                'is_reply' => true,
                'instance' => $instance,
                'target_jid' => $senderJid,
                'sender_name' => 'Razen AI Bot (Eskalasi)',
            ]);

            return response()->json([
                'status' => 'handed_over',
                'reason' => $handoverReason,
                'assigned_to' => $assignedStaff?->name,
                'reply' => $handoverMessage,
            ]);
        }

        // CB-08: Penjadwalan konsultasi atau demo produk langsung dari percakapan
        $isScheduleIntent = ($detectedIntent === 'SCHEDULE_CONSULTATION') ||
            !empty($aiData['scheduled_consultation']['is_scheduled']) ||
            (bool) preg_match('/(jadwal|jadwalkan|booking|janji temu|demo produk)\b/i', $text);

        if ($isScheduleIntent) {
            $consultationInfo = $aiData['scheduled_consultation'] ?? [];
            $extractedSlots = $aiData['extracted_slots'] ?? [];
            $consType = $consultationInfo['type'] ?? ($extractedSlots['consultation_type'] ?? (str_contains(strtolower($text), 'demo') ? 'demo' : 'konsultasi'));
            $slotSummary = $consultationInfo['slot_summary'] ?? ($extractedSlots['consultation_time'] ?? 'Besok pukul 10:00 WIB');

            // Parse tanggal konsultasi dari teks jika tersedia
            $scheduledDate = now()->addDay()->setHour(10)->setMinute(0);
            if (!empty($extractedSlots['consultation_date'])) {
                try {
                    $scheduledDate = \Carbon\Carbon::parse($extractedSlots['consultation_date'])->setHour(10)->setMinute(0);
                } catch (\Throwable) {
                    $scheduledDate = now()->addDay()->setHour(10)->setMinute(0);
                }
            }

            $ticketNumber = 'BOOK-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4));

            // Distribusikan ke staf CS/Sales konsultan jika belum memiliki penugasan
            $assignedStaff = $lead->assignedTo ?? $distribusiService->distribusikanOtomatis($lead);

            // Perbarui status prospek ke qualified jika prospek baru
            if ($lead->status === 'new') {
                $lead->update([
                    'status' => 'qualified',
                    'catatan' => trim(($lead->catatan ? $lead->catatan . "\n" : '') . "[Jadwal {$consType} terdaftar: {$ticketNumber} ({$slotSummary})]"),
                ]);
            }

            // Catat jadwal interaksi konsultasi
            ProspectInteraction::create([
                'merek_id' => $brand->id,
                'prospek_id' => $lead->id,
                'user_id' => $assignedStaff?->id,
                'tipe_interaksi' => 'konsultasi',
                'kanal' => 'whatsapp',
                'nama_kontak' => $lead->nama,
                'waktu_interaksi' => $scheduledDate,
                'tanggal_tindak_lanjut' => $scheduledDate,
                'ringkasan' => "Jadwal " . ucfirst($consType) . " terdaftar dari chat bot (Tiket: {$ticketNumber}) untuk produk " . ($detectedProduct ? $detectedProduct->nama : 'Umum') . " - Slot: {$slotSummary}",
                'tindak_lanjut' => "Pelaksanaan sesi " . ucfirst($consType) . " pelanggan",
                'status' => 'terjadwal',
                'sentimen_prospek' => 'positive',
                'apakah_selesai' => false,
            ]);

            $staffName = $assignedStaff ? $assignedStaff->name : 'Tim Konsultan Senior';
            $productTitle = $detectedProduct ? $detectedProduct->nama : 'Layanan Terpadu Smart Service';

            $bookingReply = "📅 *KONFIRMASI JADWAL " . strtoupper($consType) . "*\n" .
                "Terima kasih Kak {$lead->nama}! Permintaan jadwal " . strtolower($consType) . " Anda telah berhasil kami catat dalam agenda resmi kami.\n\n" .
                "• No. Tiket: *#{$ticketNumber}*\n" .
                "• Layanan: *{$productTitle}*\n" .
                "• Waktu Pertemuan: *{$slotSummary}*\n" .
                "• Konsultan Pendamping: *{$staffName}*\n" .
                "• Media: *WhatsApp / Google Meet Link*\n\n" .
                "Konsultan kami akan menyapa dan memandu sesi Kakak tepat waktu. (Ketik *CS* kapan saja jika ingin menyesuaikan waktu pertemuan).";

            $outboundGateway->kirimPesan($lead, 'whatsapp', $bookingReply, [
                'is_reply' => true,
                'instance' => $instance,
                'target_jid' => $senderJid,
                'sender_name' => 'Razen AI Bot (Jadwal)',
            ]);

            return response()->json([
                'status' => 'consultation_scheduled',
                'ticket_number' => $ticketNumber,
                'scheduled_slot' => $slotSummary,
                'consultation_type' => $consType,
                'assigned_to' => $assignedStaff?->name,
                'reply' => $bookingReply,
            ]);
        }

        // CB-07: Pengungkapan bot di awal percakapan; opsi minta manusia
        $botInteractionsCount = ProspectInteraction::where('prospek_id', $lead->id)
            ->where('nama_kontak', 'like', '%AI Bot%')
            ->count();

        if ($botInteractionsCount === 0 && !str_contains($replyText, 'Asisten') && !str_contains($replyText, 'AI')) {
            $disclosurePrefix = "🤖 *[Asisten Virtual AI - {$brand->nama}]*\n" .
                "Halo Kak {$lead->nama}! Anda sedang terhubung dengan Asisten Otomatis AI kami. (Ketik *CS* atau *Bicara Manusia* kapan saja jika ingin berbicara langsung dengan tim staf konsultan kami).\n\n";
            $replyText = $disclosurePrefix . $replyText;
        }

        // Kirimkan balasan otomatis bot via OutboundGateway (Aturan Emas #2)
        $outboundGateway->kirimPesan($lead, 'whatsapp', $replyText, [
            'is_reply' => true,
            'instance' => $instance,
            'target_jid' => $senderJid,
            'sender_name' => 'Razen AI Bot',
        ]);

        return response()->json([
            'status' => 'replied',
            'reply' => $replyText,
        ]);
    }
}
