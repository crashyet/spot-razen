<?php

namespace App\Http\Controllers\StafCSSales\Inbox;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BalasanCepat;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Services\DistribusiProspekService;
use App\Services\OutboundGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatInboxController extends Controller
{
    /** Menampilkan antarmuka Live Chat CS Inbox Terpadu (CS-01, CS-02, CS-08). */
    public function index(Request $request, ?Lead $selectedLead = null): View
    {
        $user = $request->user();
        $tab = $request->input('tab', 'all'); // 'all', 'need_followup', 'my_leads'
        $search = $request->input('search');

        // Brand yang dapat diakses oleh user
        $brandIds = $user->isSuperAdmin()
            ? Brand::pluck('id')
            : $user->accessibleBrands()->pluck('merek.id');

        // Query daftar kontak prospek yang memiliki riwayat komunikasi
        $leadsQuery = Lead::whereIn('merek_id', $brandIds)
            ->where('status', '!=', 'archived')
            ->with(['brand', 'product', 'assignedTo'])
            ->withCount(['interactions as unread_count' => function ($q) {
                $q->where('apakah_selesai', false);
            }]);

        // Filter tab
        if ($tab === 'need_followup') {
            $leadsQuery->where(function ($q) {
                $q->where('status', 'need_followup')
                  ->orWhere('status_sla', 'terlewat')
                  ->orWhereHas('interactions', fn ($iq) => $iq->where('apakah_selesai', false));
            });
        } elseif ($tab === 'my_leads') {
            $leadsQuery->where('ditugaskan_ke_id', $user->id);
        }

        // Filter pencarian
        if (!empty($search)) {
            $leadsQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%")
                  ->orWhere('telepon_ternormalisasi', 'like', "%{$search}%");
            });
        }

        // Urutkan berdasarkan interaksi terbaru
        $leads = $leadsQuery->orderByDesc(
            ProspectInteraction::select('waktu_interaksi')
                ->whereColumn('interaksi_prospek.prospek_id', 'prospek.id')
                ->latest('waktu_interaksi')
                ->limit(1)
        )->paginate(30)->withQueryString();

        // Tentukan lead aktif yang sedang dibuka thread-nya
        $activeLead = $selectedLead;
        if (!$activeLead && $request->filled('lead_id')) {
            $activeLead = Lead::find($request->input('lead_id'));
        }
        if (!$activeLead && $leads->isNotEmpty()) {
            $activeLead = $leads->first();
        }

        // Jika ada activeLead, load detail & riwayat obrolan
        $messages = collect();
        $orders = collect();
        if ($activeLead) {
            $activeLead->load(['brand', 'product.variants', 'business', 'campaign', 'assignedTo']);

            $messages = ProspectInteraction::where('prospek_id', $activeLead->id)
                ->orderBy('waktu_interaksi', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $orders = \App\Models\Order::where('prospek_id', $activeLead->id)
                ->with('variant')
                ->latest()
                ->get();
        }

        // Pustaka balasan cepat
        $quickReplies = BalasanCepat::accessibleBy($user)->get();

        // Counter statistik inbox
        $totalNeedFollowup = Lead::whereIn('merek_id', $brandIds)
            ->where(function ($q) {
                $q->where('status', 'need_followup')
                  ->orWhereHas('interactions', fn ($iq) => $iq->where('apakah_selesai', false));
            })->count();

        $myLeadsCount = Lead::whereIn('merek_id', $brandIds)
            ->where('ditugaskan_ke_id', $user->id)
            ->count();

        return view('staf_cs_sales.inbox.index', compact(
            'leads',
            'activeLead',
            'messages',
            'orders',
            'quickReplies',
            'tab',
            'search',
            'totalNeedFollowup',
            'myLeadsCount'
        ));
    }

    /** Menampilkan thread chat untuk prospek tertentu (CS-01). */
    public function show(Request $request, Lead $lead): View
    {
        return $this->index($request, $lead);
    }

    /** Mengambil thread obrolan via JSON untuk auto-refresh / real-time polling (CS-01). */
    public function getMessages(Lead $lead): JsonResponse
    {
        $messages = ProspectInteraction::where('prospek_id', $lead->id)
            ->orderBy('waktu_interaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'tipe' => $msg->tipe_interaksi,
                    'nama_kontak' => $msg->nama_kontak,
                    'ringkasan' => $msg->ringkasan,
                    'waktu' => $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '',
                    'tanggal' => $msg->waktu_interaksi ? $msg->waktu_interaksi->translatedFormat('d M Y') : '',
                    'is_incoming' => str_starts_with(strtolower((string)$msg->ringkasan), 'pesan masuk'),
                    'is_bot' => str_contains(strtolower((string)$msg->nama_kontak), 'bot'),
                    'is_escalation' => str_contains(strtolower((string)$msg->nama_kontak), 'eskalasi'),
                ];
            });

        return response()->json([
            'success' => true,
            'lead_id' => $lead->id,
            'messages' => $messages,
        ]);
    }

    /** Mengirim balasan chat ke prospek terlindungi melalui OutboundGateway (CS-01, BC-01, AK-03). */
    public function send(Request $request, Lead $lead, OutboundGateway $gateway, DistribusiProspekService $slaService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        // Kirim via OutboundGateway (Aturan Emas #2)
        $result = $gateway->kirimPesan($lead, 'whatsapp', $validated['message'], [
            'is_reply' => true,
            'sender_name' => "CS: {$user->name}",
        ]);

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => $result['message'],
                    'code' => $result['code'],
                ], 422);
            }

            return back()->with('error', "Gagal mengirim balasan: {$result['message']}");
        }

        // Tandai interaksi belum selesai menjadi selesai
        ProspectInteraction::where('prospek_id', $lead->id)
            ->where('apakah_selesai', false)
            ->update(['apakah_selesai' => true]);

        // Catat SLA Respons Pertama jika belum pernah direspons
        $slaService->catatResponsPertama($lead, $user);

        // Jika status prospek masih need_followup, ubah menjadi qualified
        if ($lead->status === 'need_followup' || $lead->status === 'new') {
            $lead->update(['status' => 'qualified']);
        }

        AuditLog::record(
            action: 'send_cs_chat',
            auditable: $lead,
            description: "Staf CS {$user->name} mengirim balasan WhatsApp ke prospek {$lead->nama}.",
            newValues: ['pesan_snippet' => mb_substr($validated['message'], 0, 100)]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan balasan berhasil dikirim.',
            ]);
        }

        return redirect()->route('staf_cs_sales.inbox.show', $lead->id_publik)
            ->with('status', 'Pesan balasan berhasil dikirim.');
    }

    /** Memperbarui status prospek langsung dari header chat CS (CS-04). */
    public function updateStatus(Request $request, Lead $lead): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,need_followup,qualified,proposal,negotiation,won,lost'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $lead->status;
        $lead->update([
            'status' => $validated['status'],
            'catatan' => ! empty($validated['catatan']) ? trim(($lead->catatan ? $lead->catatan . "\n" : '') . $validated['catatan']) : $lead->catatan,
        ]);

        AuditLog::record(
            action: 'update_lead_status_from_inbox',
            auditable: $lead,
            description: "Mengubah status prospek {$lead->nama} dari {$oldStatus} menjadi {$validated['status']}.",
            newValues: ['status' => $validated['status']]
        );

        return back()->with('status', "Status prospek berhasil diperbarui menjadi " . strtoupper($validated['status']) . ".");
    }

    /** Mengirimkan pengingat jatuh tempo pembayaran manual via WhatsApp dari inbox CS (OP-05). */
    public function remindOrder(Request $request, Lead $lead, \App\Models\Order $order, \App\Services\PengingatTagihanService $reminderService): RedirectResponse
    {
        $result = $reminderService->kirimPengingatManual($order, $request->user());

        if (!$result['success']) {
            return back()->with('error', "Gagal mengirim pengingat: {$result['message']}");
        }

        return back()->with('status', "Pengingat pembayaran untuk pesanan {$order->nomor_pesanan} berhasil dikirim ke WhatsApp prospek.");
    }

    /**
     * Menghasilkan draf balasan yang dibantu AI untuk ditinjau dan disetujui staf CS sebelum dikirim (CB-10).
     */
    public function generateAiDraft(Request $request, Lead $lead, \App\Services\AIService $ai): JsonResponse
    {
        $lastIncoming = ProspectInteraction::where('prospek_id', $lead->id)
            ->orderByDesc('waktu_interaksi')
            ->first();

        $incomingText = $lastIncoming ? (string) $lastIncoming->ringkasan : 'Halo, saya ingin menanyakan informasi layanan Anda.';
        // Hapus prefix jika ada
        $incomingText = preg_replace('/^Pesan masuk WhatsApp:\s*/i', '', $incomingText);

        $product = $lead->product;
        $brand = $lead->brand;

        $contextText = "Identitas Brand: " . ($brand?->nama ?: 'PT. Razen Smart Service') . "\n";
        if ($product) {
            $contextText .= "Produk Diminati: {$product->nama}\nDeskripsi: {$product->deskripsi}\n";
        }

        $response = $ai->queryChat([
            'session_id' => "draft_cs_{$lead->id}",
            'product_id' => $product ? (string) $product->id : 'prod_general',
            'brand_id' => $brand ? (string) $brand->id : 'brand_default',
            'lead_profile' => [
                'name' => $lead->nama,
                'phone' => $lead->telepon,
            ],
            'latest_user_message' => $incomingText,
            'custom_context' => $contextText,
        ]);

        $replyText = $response['data']['reply_text'] ?? "Halo Kak {$lead->nama}, terima kasih sudah menghubungi kami. Terkait pertanyaan Kakak, tim kami siap memberikan solusi terbaik sesuai kebutuhan Kakak.";

        return response()->json([
            'success' => true,
            'draft_reply' => $replyText,
            'incoming_message' => $incomingText,
        ]);
    }

    /**
     * Koreksi jawaban bot oleh staf CS dan simpan otomatis ke Knowledge Base RAG untuk pembelajaran bot (CB-11).
     */
    public function correctAiAnswer(Request $request, Lead $lead, \App\Services\AIService $ai): JsonResponse
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:1000'],
            'jawaban_benar' => ['required', 'string', 'max:3000'],
            'produk_id' => ['nullable', 'exists:produk,id'],
        ]);

        $productId = !empty($validated['produk_id']) ? (int) $validated['produk_id'] : $lead->produk_id;
        $brandId = $lead->merek_id;
        $user = $request->user();

        // 1. Simpan ke Balasan Cepat dengan kolom skema aktual
        BalasanCepat::create([
            'merek_id' => $brandId,
            'dibuat_oleh_id' => $user->id,
            'judul' => mb_substr($validated['pertanyaan'], 0, 120),
            'kategori' => 'koreksi_ai',
            'isi_pesan' => $validated['jawaban_benar'],
            'apakah_aktif' => true,
        ]);

        // 2. Simpan dan perbarui ProductKnowledgeDocument jika produk diketahui
        $embedSynced = false;
        if ($productId) {
            $content = "PERTANYAAN PELANGGAN:\n{$validated['pertanyaan']}\n\nJAWABAN RESMI TERVERIFIKASI:\n{$validated['jawaban_benar']}";
            $doc = \App\Models\ProductKnowledgeDocument::create([
                'merek_id' => $brandId,
                'produk_id' => $productId,
                'diunggah_oleh' => $user->id,
                'judul' => 'Koreksi CS: ' . mb_substr($validated['pertanyaan'], 0, 140),
                'tipe_dokumen' => 'FAQ',
                'teks_konten' => $content,
                'tipe_mime' => 'text/plain',
                'ukuran_berkas' => strlen($content),
                'status_indeks' => 'menunggu',
            ]);

            // Kirim ke vector store AI RAG FastAPI sesuai kontrak EmbedDocumentRequest
            $embedRes = $ai->embedKnowledgeDocument([
                'doc_id' => 'doc_' . $doc->id,
                'product_id' => (string) $productId,
                'brand_id' => (string) $brandId,
                'doc_title' => $doc->judul,
                'content_text' => $content,
            ]);

            if (!empty($embedRes['success'])) {
                $embedSynced = true;
                $doc->update([
                    'status_indeks' => 'terindeks',
                    'vektor_chunk_count' => (int) ($embedRes['data']['chunks_created'] ?? 1),
                    'pesan_error' => null,
                    'terakhir_disinkronkan_pada' => now(),
                ]);
            } else {
                $doc->update([
                    'status_indeks' => 'gagal',
                    'pesan_error' => $embedRes['error'] ?? 'Layanan AI belum dapat dijangkau untuk pengindeksan.',
                ]);
            }
        }

        AuditLog::record(
            action: 'correct_ai_knowledge',
            auditable: $lead,
            description: "Staf CS {$user->name} mengoreksi jawaban AI dan memperbarui basis pengetahuan (RAG).",
            newValues: [
                'pertanyaan' => $validated['pertanyaan'],
                'jawaban_benar' => $validated['jawaban_benar'],
                'embed_synced' => $embedSynced,
            ]
        );

        $message = $embedSynced
            ? 'Koreksi jawaban berhasil disimpan ke Balasan Cepat dan diindeks ke basis pengetahuan AI.'
            : 'Koreksi jawaban berhasil disimpan ke Balasan Cepat & basis pengetahuan lokal (sinkronisasi vektor AI dapat diulang saat layanan AI aktif).';

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }
}
