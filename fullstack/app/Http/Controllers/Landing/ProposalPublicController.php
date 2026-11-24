<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use App\Services\DuitkuService;
use App\Services\OutboundGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProposalPublicController extends Controller
{
    /** Menampilkan dokumen proposal penawaran resmi interaktif kepada prospek (PR-06). */
    public function show(string $token): View
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['brand', 'lead.business', 'items.product', 'items.variant', 'assignedUser'])
            ->firstOrFail();

        // Hanya proposal yang sudah diajukan/disetujui/dipresentasikan yang dapat dibuka publik
        if (in_array($proposal->status, ['draft', 'rejected'])) {
            abort(404, 'Dokumen penawaran belum tersedia atau telah ditarik.');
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

        if (in_array($proposal->status, ['draft', 'rejected', 'won'])) {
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

    /** Menampilkan format cetak / PDF dokumen proposal resmi (PR-04). */
    public function print(string $token): View
    {
        $proposal = SolutionProposal::where('id_publik', $token)
            ->with(['brand', 'lead.business', 'items.product', 'items.variant', 'assignedUser', 'author'])
            ->firstOrFail();

        return view('landing.proposal.pdf', compact('proposal'));
    }
}
