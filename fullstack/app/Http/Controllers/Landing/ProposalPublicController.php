<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use App\Notifications\InternalAlertNotification;
use App\Services\DuitkuService;
use App\Services\OutboundGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ProposalPublicController extends Controller
{
    /** Menampilkan dokumen proposal penawaran resmi interaktif kepada prospek (PR-06). */
    public function show(string $token): View
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['brand', 'lead.business', 'items.product', 'items.variant', 'assignedUser'])
            ->firstOrFail();

        // Hanya proposal yang telah disetujui manajer (atau sudah ditolak klien setelah disetujui) yang dapat dibuka publik (PR-06)
        $isClientDeclinedAfterApproval = $proposal->status === 'rejected' && !is_null($proposal->disetujui_pada);
        if (!$proposal->isApprovedForClient() && !$isClientDeclinedAfterApproval) {
            abort(404, 'Dokumen penawaran belum tersedia atau belum disetujui.');
        }

        // Catat pelacakan waktu buka pertama, terakhir, dan counter dilihat (PR-06)
        $now = now();
        $isFirstView = is_null($proposal->dibuka_pertama_kali_pada);

        $proposal->update([
            'dibuka_pertama_kali_pada' => $proposal->dibuka_pertama_kali_pada ?? $now,
            'dibuka_terakhir_pada' => $now,
            'jumlah_dilihat' => (int) $proposal->jumlah_dilihat + 1,
        ]);

        // Catat interaksi sistem jika pertama kali dibuka oleh prospek
        if ($isFirstView && $proposal->lead) {
            ProspectInteraction::create([
                'merek_id' => $proposal->merek_id,
                'prospek_id' => $proposal->prospek_id,
                'proposal_solusi_id' => $proposal->id,
                'tipe_interaksi' => 'sistem',
                'nama_kontak' => $proposal->lead->nama,
                'ringkasan' => "Prospek membuka dokumen proposal {$proposal->nomor_proposal} ({$proposal->judul}) via tautan online.",
                'waktu_interaksi' => $now,
                'apakah_selesai' => true,
            ]);
        }

        AuditLog::record(
            action: 'view_public_proposal',
            auditable: $proposal,
            description: "Proposal {$proposal->nomor_proposal} dibuka oleh klien ({$proposal->lead?->nama}). Total dilihat: {$proposal->jumlah_dilihat} kali."
        );

        return view('landing.proposal.show', compact('proposal'));
    }

    /** Menyetujui proposal dan langsung menghasilkan invoice / checkout Duitku (PR-07, OP-04). */
    public function accept(Request $request, string $token, DuitkuService $duitku, OutboundGateway $gateway): RedirectResponse
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['brand', 'lead', 'items.product', 'items.variant'])
            ->firstOrFail();

        if (!$proposal->isApprovedForClient() || in_array($proposal->status, ['accepted', 'won'], true)) {
            return back()->with('error', 'Status proposal saat ini tidak dapat disetujui.');
        }

        $validated = $request->validate([
            'tipe_tagihan' => ['required', 'in:lunas,dp'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['nullable', 'string', 'max:20'],
        ]);

        $tipeTagihan = $validated['tipe_tagihan'];
        $persentaseDp = (float) ($proposal->persentase_dp ?: 30.00);

        // Tentukan jumlah tagihan
        if ($tipeTagihan === 'dp') {
            $nominal = $proposal->hitungNominalDp();
            $keteranganTagihan = "Uang Muka (DP {$persentaseDp}%) Penawaran {$proposal->nomor_proposal}";
        } else {
            $nominal = (float) $proposal->total_harga;
            $keteranganTagihan = "Pelunasan Penuh Penawaran {$proposal->nomor_proposal}";
        }

        $firstItem = $proposal->items->first();
        $lead = $proposal->lead;

        // 1. Buat data Order / Pesanan resmi yang terhubung ke proposal
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $proposal->merek_id,
            'prospek_id' => $proposal->prospek_id,
            'proposal_solusi_id' => $proposal->id,
            'produk_id' => $firstItem ? $firstItem->product_id : \App\Models\Product::where('merek_id', $proposal->merek_id)->first()->id,
            'varian_produk_id' => $firstItem ? $firstItem->product_variant_id : null,
            'sumber' => 'proposal_b2b',
            'tipe_tagihan' => $tipeTagihan,
            'jumlah' => 1,
            'total_harga' => $nominal,
            'status' => 'menunggu_pembayaran',
            'jatuh_tempo_pada' => now()->addDays(3),
            'catatan' => $validated['catatan'] ?? "Disetujui dari penawaran online {$proposal->nomor_proposal}",
            'metadata' => [
                'proposal_number' => $proposal->nomor_proposal,
                'proposal_title' => $proposal->judul,
                'tipe_tagihan' => $tipeTagihan,
                'total_proposal' => (float) $proposal->total_harga,
                'persentase_dp' => $persentaseDp,
            ],
        ]);

        // 2. Perbarui status proposal menjadi accepted
        $proposal->update([
            'status' => 'accepted',
            'catatan_klien' => $validated['catatan'] ?? null,
            'disetujui_klien_pada' => now(),
        ]);

        // 3. Perbarui status lead menjadi negotiation / qualified
        if ($lead && in_array($lead->status, ['new', 'need_followup', 'qualified', 'proposal'])) {
            $lead->update(['status' => 'negotiation']);
        }

        // 4. Hubungi Duitku untuk membuat invoice pembayaran online
        $invoice = $duitku->createInvoice($order, [
            'nama' => $lead ? $lead->nama : 'Klien Penawaran',
            'email' => $lead ? $lead->email : config('smartservice.company.email'),
            'telepon' => $lead ? $lead->telepon : null,
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
        ]);

        if (empty($invoice['success'])) {
            return back()->with('error', $invoice['error'] ?? 'Gagal membuat tagihan pembayaran pada gateway Duitku.');
        }

        $paymentUrl = $invoice['payment_url'];

        // 5. Catat log audit dan interaksi
        AuditLog::record(
            action: 'accept_proposal',
            auditable: $proposal,
            description: "Klien menyetujui proposal {$proposal->nomor_proposal} ({$keteranganTagihan}). Order dibentuk: {$order->nomor_pesanan}.",
            newValues: ['status' => 'accepted', 'order_id' => $order->id, 'nominal' => $nominal]
        );

        // 6. Kirim notifikasi ringkasan dan tautan invoice ke WhatsApp klien via OutboundGateway
        if ($lead && $lead->telepon) {
            $nominalFormat = number_format($nominal, 0, ',', '.');
            $brandName = $proposal->brand ? $proposal->brand->nama : 'Razen Smart Service';
            $message = "Halo Kak *{$lead->nama}*,\n\n" .
                "Terima kasih telah menyetujui dokumen penawaran *{$proposal->nomor_proposal}* ({$proposal->judul}) dari *{$brandName}*.\n\n" .
                "Rincian Tagihan:\n" .
                "• Jenis: *{$keteranganTagihan}*\n" .
                "• Tagihan: *Rp {$nominalFormat}*\n" .
                "• Batas Pembayaran: *3 Hari*\n\n" .
                "Silakan selesaikan pembayaran aman Anda melalui portal resmi Duitku berikut:\n" .
                "👉 {$paymentUrl}\n\n" .
                "Tim CS kami akan segera mengonfirmasi pengerjaan setelah pembayaran terverifikasi otomatis. Terima kasih!";

            $gateway->kirimPesan($lead, 'whatsapp', $message, [
                'is_reply' => true,
                'sender_name' => 'Sistem Invoice Penawaran',
            ]);
        }

        return redirect()->away($paymentUrl);
    }

    /** Mencatat respons klien "Tertarik" pada portal proposal (PR-07). */
    public function markInterested(Request $request, string $token): RedirectResponse
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['lead', 'assignedUser', 'author'])
            ->firstOrFail();

        if (!$proposal->isApprovedForClient()) {
            abort(404, 'Dokumen penawaran belum tersedia.');
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $sections = is_array($proposal->muatan_seksi) ? $proposal->muatan_seksi : [];
        $sections['client_response'] = [
            'action' => 'interested',
            'note' => $validated['catatan'] ?? null,
            'responded_at' => now()->toIso8601String(),
        ];

        $proposal->update([
            'catatan_klien' => $validated['catatan'] ?? $proposal->catatan_klien,
            'muatan_seksi' => $sections,
        ]);

        if ($proposal->lead) {
            if (in_array($proposal->lead->status, ['new', 'need_followup', 'qualified', 'proposal'], true)) {
                $proposal->lead->update(['status' => 'negotiation']);
            }

            ProspectInteraction::create([
                'merek_id' => $proposal->merek_id,
                'prospek_id' => $proposal->prospek_id,
                'proposal_solusi_id' => $proposal->id,
                'tipe_interaksi' => 'respons_proposal',
                'nama_kontak' => $proposal->lead->nama,
                'ringkasan' => "Klien menyatakan TERTARIK pada proposal {$proposal->nomor_proposal}." . (!empty($validated['catatan']) ? " Catatan: {$validated['catatan']}" : ''),
                'sentimen_prospek' => 'positive',
                'tindak_lanjut' => 'Hubungi prospek untuk finalisasi penawaran.',
                'tanggal_tindak_lanjut' => now()->addDay()->toDateString(),
                'waktu_interaksi' => now(),
                'apakah_selesai' => false,
            ]);
        }

        $this->notifyProposalOwner(
            $proposal,
            "Klien Tertarik: {$proposal->nomor_proposal}",
            "Prospek {$proposal->lead?->nama} menyatakan tertarik pada penawaran {$proposal->judul}."
        );

        AuditLog::record(
            action: 'client_interested_proposal',
            auditable: $proposal,
            description: "Klien menyatakan tertarik pada proposal {$proposal->nomor_proposal}.",
            newValues: ['client_action' => 'interested', 'note' => $validated['catatan'] ?? null]
        );

        return back()->with('status', 'Terima kasih! Minat Anda telah kami catat. Konsultan kami akan segera menghubungi Anda.');
    }

    /** Mencatat permintaan jadwal diskusi / presentasi klien pada portal proposal (PR-07). */
    public function requestSchedule(Request $request, string $token): RedirectResponse
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['lead', 'assignedUser', 'author'])
            ->firstOrFail();

        if (!$proposal->isApprovedForClient()) {
            abort(404, 'Dokumen penawaran belum tersedia.');
        }

        $validated = $request->validate([
            'tanggal_jadwal' => ['required', 'date', 'after_or_equal:today'],
            'waktu_jadwal' => ['required', 'string', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $scheduleLabel = "{$validated['tanggal_jadwal']} pukul {$validated['waktu_jadwal']} WIB";
        $sections = is_array($proposal->muatan_seksi) ? $proposal->muatan_seksi : [];
        $sections['client_response'] = [
            'action' => 'schedule_requested',
            'tanggal_jadwal' => $validated['tanggal_jadwal'],
            'waktu_jadwal' => $validated['waktu_jadwal'],
            'note' => $validated['catatan'] ?? null,
            'responded_at' => now()->toIso8601String(),
        ];

        $proposal->update([
            'catatan_klien' => trim("Permintaan jadwal diskusi: {$scheduleLabel}. " . ($validated['catatan'] ?? '')),
            'muatan_seksi' => $sections,
        ]);

        if ($proposal->lead) {
            if (in_array($proposal->lead->status, ['new', 'need_followup', 'qualified', 'proposal'], true)) {
                $proposal->lead->update(['status' => 'negotiation']);
            }

            ProspectInteraction::create([
                'merek_id' => $proposal->merek_id,
                'prospek_id' => $proposal->prospek_id,
                'proposal_solusi_id' => $proposal->id,
                'tipe_interaksi' => 'permintaan_jadwal',
                'nama_kontak' => $proposal->lead->nama,
                'ringkasan' => "Klien meminta jadwal diskusi/presentasi untuk proposal {$proposal->nomor_proposal} pada {$scheduleLabel}." . (!empty($validated['catatan']) ? " Catatan: {$validated['catatan']}" : ''),
                'sentimen_prospek' => 'positive',
                'tindak_lanjut' => "Konfirmasi jadwal diskusi ({$scheduleLabel})",
                'tanggal_tindak_lanjut' => $validated['tanggal_jadwal'],
                'waktu_interaksi' => now(),
                'apakah_selesai' => false,
            ]);
        }

        $this->notifyProposalOwner(
            $proposal,
            "Permintaan Jadwal Diskusi: {$proposal->nomor_proposal}",
            "Prospek {$proposal->lead?->nama} meminta jadwal presentasi/diskusi pada {$scheduleLabel}."
        );

        AuditLog::record(
            action: 'client_schedule_proposal',
            auditable: $proposal,
            description: "Klien meminta jadwal diskusi untuk proposal {$proposal->nomor_proposal} pada {$scheduleLabel}.",
            newValues: $sections['client_response']
        );

        return back()->with('status', "Permintaan jadwal diskusi pada {$scheduleLabel} berhasil dikirim. Tim kami akan segera mengonfirmasi.");
    }

    /** Mencatat penolakan penawaran oleh klien pada portal proposal (PR-07). */
    public function reject(Request $request, string $token): RedirectResponse
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['lead', 'assignedUser', 'author'])
            ->firstOrFail();

        if (!$proposal->isApprovedForClient() || in_array($proposal->status, ['accepted', 'won'], true)) {
            return back()->with('error', 'Status proposal saat ini tidak dapat ditolak.');
        }

        $validated = $request->validate([
            'alasan_tolak' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $sections = is_array($proposal->muatan_seksi) ? $proposal->muatan_seksi : [];
        $sections['client_response'] = [
            'action' => 'rejected',
            'reason' => $validated['alasan_tolak'],
            'responded_at' => now()->toIso8601String(),
        ];

        $proposal->update([
            'status' => 'rejected',
            'alasan_kalah' => $validated['alasan_tolak'],
            'catatan_klien' => $validated['alasan_tolak'],
            'muatan_seksi' => $sections,
        ]);

        if ($proposal->lead) {
            ProspectInteraction::create([
                'merek_id' => $proposal->merek_id,
                'prospek_id' => $proposal->prospek_id,
                'proposal_solusi_id' => $proposal->id,
                'tipe_interaksi' => 'keputusan_proposal',
                'nama_kontak' => $proposal->lead->nama,
                'ringkasan' => "Klien menolak proposal {$proposal->nomor_proposal}. Alasan: {$validated['alasan_tolak']}",
                'sentimen_prospek' => 'negative',
                'waktu_interaksi' => now(),
                'apakah_selesai' => true,
            ]);
        }

        $this->notifyProposalOwner(
            $proposal,
            "Penawaran Ditolak Klien: {$proposal->nomor_proposal}",
            "Prospek {$proposal->lead?->nama} menolak proposal {$proposal->judul}. Alasan: {$validated['alasan_tolak']}"
        );

        AuditLog::record(
            action: 'client_reject_proposal',
            auditable: $proposal,
            description: "Klien menolak proposal {$proposal->nomor_proposal} melalui portal klien.",
            newValues: ['status' => 'rejected', 'alasan_kalah' => $validated['alasan_tolak']]
        );

        return back()->with('status', 'Keputusan penolakan Anda telah dicatat. Terima kasih atas waktu dan masukan Anda.');
    }

    /** Menampilkan format cetak / PDF dokumen proposal resmi (PR-04, PR-05). */
    public function print(string $token): View
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['brand', 'lead.business', 'items.product', 'items.variant', 'assignedUser', 'author'])
            ->firstOrFail();

        if (!$proposal->isApprovedForClient()) {
            abort(
                auth()->check() ? 403 : 404,
                'Surat penawaran resmi baru dapat dibuka dan dicetak setelah proposal disetujui Manajer Pemasaran.'
            );
        }

        return view('landing.proposal.pdf', compact('proposal'));
    }

    /** Mengirimkan notifikasi internal kepada PIC sales & penyusun proposal. */
    private function notifyProposalOwner(SolutionProposal $proposal, string $judul, string $pesan): void
    {
        $recipients = collect([$proposal->assignedUser, $proposal->author])
            ->filter()
            ->unique('id');

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new InternalAlertNotification(
                judul: $judul,
                pesan: $pesan,
                tipe: 'respons_proposal',
                tautan: route('staf_cs_sales.proposal.show', $proposal),
                extraData: ['proposal_id' => $proposal->id]
            ));
        }
    }
}
