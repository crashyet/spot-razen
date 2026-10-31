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
