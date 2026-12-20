<?php

namespace App\Http\Controllers\StafCSSales\Proposal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatusProposalController extends Controller
{
    /** Mengajukan draf proposal untuk ditinjau oleh manajer pemasaran. */
    public function submit(Request $request, SolutionProposal $proposal): RedirectResponse
    {
        $this->authorize('submit', $proposal);

        if ($proposal->items()->count() === 0) {
            return back()->withErrors(['submit' => 'Proposal wajib memiliki minimal satu item produk penawaran.']);
        }

        DB::transaction(function () use ($proposal) {
            $proposal->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            AuditLog::record(
                action: 'submit_proposal',
                auditable: $proposal,
                description: "Mengajukan proposal {$proposal->proposal_number} untuk peninjauan manajer.",
                oldValues: ['status' => 'draft'],
                newValues: ['status' => 'submitted']
            );
        });

        return redirect()->route('staf_cs_sales.proposal.show', $proposal)
            ->with('status', "Proposal {$proposal->proposal_number} berhasil diajukan untuk peninjauan.");
    }

    /** Mencatat proposal telah dipresentasikan atau dikirimkan kepada prospek. */
    public function present(Request $request, SolutionProposal $proposal): RedirectResponse
    {
        $this->authorize('present', $proposal);

        DB::transaction(function () use ($proposal) {
            $proposal->update([
                'status' => 'presented',
                'presented_at' => now(),
            ]);

            AuditLog::record(
                action: 'present_proposal',
                auditable: $proposal,
                description: "Mencatat proposal {$proposal->proposal_number} telah dipresentasikan ke prospek.",
                oldValues: ['status' => 'approved'],
                newValues: ['status' => 'presented']
            );
        });

        return redirect()->route('staf_cs_sales.proposal.show', $proposal)
            ->with('status', "Status proposal {$proposal->proposal_number} telah diperbarui menjadi telah dipresentasikan.");
    }

    /** Mengirimkan tautan proposal interaktif langsung ke WhatsApp prospek melalui OutboundGateway (PR-06, BC-01). */
    public function sendWhatsApp(Request $request, SolutionProposal $proposal, \App\Services\OutboundGateway $gateway): RedirectResponse
    {
        $this->authorize('view', $proposal);

        if (!$proposal->isApprovedForClient()) {
            return back()->with('error', 'Proposal hanya dapat dikirim ke WhatsApp prospek setelah disetujui oleh Manajer Pemasaran.');
        }

        $proposal->load(['brand', 'lead']);
        $lead = $proposal->lead;

        if (!$lead || empty($lead->telepon)) {
            return back()->with('error', 'Prospek tidak memiliki nomor telepon valid untuk dikirimkan WhatsApp.');
        }

        $brandName = $proposal->brand ? $proposal->brand->nama : 'Razen Solusi';
        $publicUrl = $proposal->getPublicUrl();
        $totalFormatted = number_format($proposal->total_harga, 0, ',', '.');
        $dpFormatted = number_format($proposal->hitungNominalDp(), 0, ',', '.');
        $user = $request->user();

        $message = "Halo Kak *{$lead->nama}*,\n\n" .
            "Berikut kami lampirkan dokumen penawaran resmi dari *{$brandName}*:\n\n" .
            "📄 *{$proposal->judul}*\n" .
            "• Nomor Penawaran: *{$proposal->nomor_proposal}*\n" .
            "• Total Nilai Solusi: *Rp {$totalFormatted}*\n" .
            "• Opsi Uang Muka (DP): *Rp {$dpFormatted}*\n\n" .
            "Bapak/Ibu dapat meninjau rincian solusi dan menyetujui penawaran secara langsung melalui tautan resmi berikut:\n" .
            "👉 {$publicUrl}\n\n" .
            "Jika ada bagian yang ingin disesuaikan, silakan balas pesan ini. Terima kasih!";

        $result = $gateway->kirimPesan($lead, 'whatsapp', $message, [
            'is_reply' => true,
            'sender_name' => "CS: {$user->name}",
        ]);

        if (!$result['success']) {
            return back()->with('error', "Gagal mengirimkan proposal ke WhatsApp: {$result['message']}");
        }

        // Otomatis ubah status proposal ke presented jika sebelumnya masih approved
        if ($proposal->status === 'approved') {
            $proposal->update([
                'status' => 'presented',
                'dipresentasikan_pada' => now(),
            ]);
        }

        // Daftarkan prospek ke urutan pesan drip tindak lanjut otomatis (BC-05)
        if (class_exists(\App\Services\DripService::class)) {
            app(\App\Services\DripService::class)->daftarkanProspek($lead, 'proposal_sent', $proposal);
        }

        AuditLog::record(
            action: 'send_proposal_whatsapp',
            auditable: $proposal,
            description: "Staf CS {$user->name} mengirimkan tautan proposal {$proposal->nomor_proposal} ke WhatsApp prospek {$lead->nama}."
        );

        return back()->with('status', "Tautan penawaran resmi berhasil dikirim ke WhatsApp prospek ({$lead->telepon}).");
    }

    /** Mencatat keputusan penawaran prospek dan mensinkronisasi tahapan pipeline serta histori (C10). */
    public function markResult(Request $request, SolutionProposal $proposal): RedirectResponse
    {
        $this->authorize('markResult', $proposal);
        $request->validate(['result' => ['required', 'string', 'in:accepted,rejected']]);

        $result = $request->result;
        $statusText = $result === 'accepted' ? 'diterima (Deal Won)' : 'ditolak (Deal Lost)';

        DB::transaction(function () use ($proposal, $result, $statusText, $request) {
            $proposal->update(['status' => $result]);

            $lead = $proposal->lead;
            if ($lead) {
                $productIds = $proposal->items()->pluck('produk_id')->filter()->unique();

                // Hanya memindahkan kartu pipeline produk yang terkait dengan proposal ini (C10)
                foreach ($productIds as $pId) {
                    $targetStageType = ($result === 'accepted') ? 'menang' : 'kalah';
                    $targetStage = ProductPipelineStage::where('produk_id', $pId)
                        ->where('jenis_tahap', $targetStageType)
                        ->first();

                    if ($targetStage) {
                        ProductPipelineItem::where('prospek_id', $lead->id)
                            ->where('produk_id', $pId)
                            ->update([
                                'tahapan_id' => $targetStage->id,
                                'waktu_pindah_tahap' => now(),
                                'diperbarui_oleh_id' => $request->user()->id,
                            ]);
                    }
                }

                // Sinkronisasi status ringkas lead secara adil tanpa merusak peluang produk lain (C10)
                if ($result === 'accepted') {
                    $lead->update(['status' => 'won']);
                } else {
                    $otherItems = ProductPipelineItem::with('stage')
                        ->where('prospek_id', $lead->id)
                        ->whereNotIn('produk_id', $productIds)
                        ->get();

                    $hasWonOther = $otherItems->contains(fn ($it) => $it->stage?->isWon());
                    $hasActiveOther = $otherItems->contains(fn ($it) => ! $it->stage?->isLost() && ! $it->stage?->isWon());

                    if (! $hasWonOther && ! $hasActiveOther) {
                        $lead->update(['status' => 'lost']);
                    }
                }

                // Catat histori interaksi atas keputusan proposal dan pemindahan tahapan (CS-08)
                ProspectInteraction::create([
                    'prospek_id' => $lead->id,
                    'merek_id' => $proposal->brand_id,
                    'user_id' => $request->user()->id,
                    'proposal_id' => $proposal->id,
                    'tipe_interaksi' => 'keputusan_proposal',
                    'ringkasan' => "Proposal {$proposal->proposal_number} dicatat {$statusText}",
                    'catatan' => "Sinkronisasi tahapan pipeline produk: " . ($productIds->isNotEmpty() ? $productIds->implode(', ') : '-'),
                    'waktu_interaksi' => now(),
                    'apakah_selesai' => true,
                ]);
            }

            AuditLog::record(
                action: 'proposal_result_' . $result,
                auditable: $proposal,
                description: "Mencatat proposal {$proposal->proposal_number} {$statusText}.",
                newValues: ['status' => $result]
            );
        });

        return redirect()->route('staf_cs_sales.proposal.show', $proposal)
            ->with('status', "Keputusan proposal dicatat: {$statusText}.");
    }
}
