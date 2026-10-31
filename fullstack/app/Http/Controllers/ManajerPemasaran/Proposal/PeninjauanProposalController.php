<?php

namespace App\Http\Controllers\ManajerPemasaran\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManajerPemasaran\AssignSalesRequest;
use App\Http\Requests\ManajerPemasaran\SubmitProposalReviewRequest;
use App\Models\AuditLog;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalReview;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeninjauanProposalController extends Controller
{
    /** Menampilkan daftar proposal yang menunggu persetujuan atau telah ditinjau. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = SolutionProposal::with(['lead.business', 'brand', 'assignedSales', 'author'])
            ->latest('diajukan_pada');

        if (!$user->isSuperAdmin()) {
            $brandIds = $user->accessibleBrands()->pluck('merek.id');
            $query->whereIn('merek_id', $brandIds);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default menampilkan status yang menunggu tinjauan manajer
            $query->whereIn('status', ['submitted', 'approved', 'draft']);
        }

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->brand_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nomor_proposal', 'like', "%{$search}%")
                    ->orWhereHas('lead', fn ($lq) => $lq->where('nama', 'like', "%{$search}%"));
            });
        }

        $proposals = $query->paginate(15)->withQueryString();
        $brands = $user->accessibleBrands()->get();

        return view('manajer_pemasaran.proposal.index', compact('proposals', 'brands'));
    }

    /** Menampilkan detail proposal penawaran untuk peninjauan manajer. */
    public function show(SolutionProposal $proposal): View
    {
        $this->authorize('view', $proposal);

        $proposal->load([
            'lead.business',
            'brand',
            'research.needs',
            'items.product',
            'items.variant',
            'items.need',
            'reviews.reviewer',
            'assignedSales',
            'author',
        ]);

        $availableSales = User::where('is_active', true)
            ->whereHas('brands', fn ($q) => $q->where('merek.id', $proposal->brand_id))
            ->get();

        return view('manajer_pemasaran.proposal.show', compact('proposal', 'availableSales'));
    }

    /** Memproses keputusan tinjauan manajer terhadap proposal penawaran. */
    public function review(SubmitProposalReviewRequest $request, SolutionProposal $proposal): RedirectResponse
    {
        $this->authorize('review', $proposal);
        $action = $request->action;
        $notes = $request->review_notes;
        $user = $request->user();

        DB::transaction(function () use ($action, $notes, $user, $proposal) {
            $oldStatus = $proposal->status;
            $currentVersion = $proposal->version;

            if ($action === 'approved') {
                $proposal->load('items');
                $snapshot = [
                    'version' => $currentVersion,
                    'total_original_value' => $proposal->total_original_value,
                    'discount_amount' => $proposal->discount_amount,
                    'final_offered_value' => $proposal->final_offered_value,
                    'approved_at' => now()->toIso8601String(),
                    'reviewer_name' => $user->name,
                    'items_count' => $proposal->items->count(),
                    'items' => $proposal->items->map(fn ($item) => [
                        'product_id' => $item->product_id,
                        'variant_id' => $item->product_variant_id,
                        'need_id' => $item->need_id,
                        'solution_description' => $item->solution_description,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'discount_percentage' => $item->discount_percentage,
                        'subtotal' => $item->subtotal,
                    ])->toArray(),
                ];

                $proposal->update([
                    'status' => 'approved',
                    'approved_at' => now(),
                    'is_locked' => true,
                ]);

                SolutionProposalReview::create([
                    'proposal_id' => $proposal->id,
                    'merek_id' => $proposal->brand_id,
                    'reviewer_user_id' => $user->id,
                    'action' => 'approved',
                    'review_notes' => $notes,
                    'proposal_version' => $currentVersion,
                    'approved_snapshot' => $snapshot,
                ]);

                AuditLog::record(
                    action: 'approve_proposal',
                    auditable: $proposal,
                    description: "Menyetujui proposal {$proposal->proposal_number} (versi {$currentVersion}).",
                    oldValues: ['status' => $oldStatus],
                    newValues: ['status' => 'approved']
                );
            } elseif ($action === 'request_revision') {
                $proposal->update([
                    'status' => 'draft',
                    'version' => $currentVersion + 1,
                    'is_locked' => false,
                ]);

                SolutionProposalReview::create([
                    'proposal_id' => $proposal->id,
                    'merek_id' => $proposal->brand_id,
                    'reviewer_user_id' => $user->id,
                    'action' => 'request_revision',
                    'review_notes' => $notes,
                    'proposal_version' => $currentVersion,
                    'approved_snapshot' => null,
                ]);

                AuditLog::record(
                    action: 'request_revision_proposal',
                    auditable: $proposal,
                    description: "Meminta revisi proposal {$proposal->proposal_number}. Versi dinaikkan menjadi " . ($currentVersion + 1) . ".",
                    oldValues: ['status' => $oldStatus],
                    newValues: ['status' => 'draft', 'version' => $currentVersion + 1]
                );
            } elseif ($action === 'rejected') {
                $proposal->update([
                    'status' => 'rejected',
                    'is_locked' => true,
                ]);

                SolutionProposalReview::create([
                    'proposal_id' => $proposal->id,
                    'merek_id' => $proposal->brand_id,
                    'reviewer_user_id' => $user->id,
                    'action' => 'rejected',
                    'review_notes' => $notes,
                    'proposal_version' => $currentVersion,
                    'approved_snapshot' => null,
                ]);

                AuditLog::record(
                    action: 'reject_proposal',
                    auditable: $proposal,
                    description: "Menolak proposal penawaran {$proposal->proposal_number}.",
                    oldValues: ['status' => $oldStatus],
                    newValues: ['status' => 'rejected']
                );
            }
        });

        $message = match ($action) {
            'approved' => "Proposal {$proposal->proposal_number} berhasil disetujui dan dikunci.",
            'request_revision' => "Permintaan revisi proposal {$proposal->proposal_number} berhasil dikirim.",
            'rejected' => "Proposal {$proposal->proposal_number} telah ditolak.",
            default => 'Keputusan review berhasil disimpan.',
        };

        return redirect()->route('manajer_pemasaran.peninjauan_proposal.show', $proposal)->with('status', $message);
    }

    /** Menetapkan atau memperbarui staf sales yang ditugaskan menangani proposal. */
    public function assignSales(AssignSalesRequest $request, SolutionProposal $proposal): RedirectResponse
    {
        $salesUser = User::findOrFail($request->assigned_user_id);

        $oldSalesId = $proposal->assigned_user_id;
        $proposal->update(['assigned_user_id' => $salesUser->id]);

        AuditLog::record(
            action: 'assign_sales_proposal',
            auditable: $proposal,
            description: "Menugaskan proposal {$proposal->proposal_number} kepada sales {$salesUser->name}.",
            oldValues: ['assigned_user_id' => $oldSalesId],
            newValues: ['assigned_user_id' => $salesUser->id]
        );

        return back()->with('status', "Staf sales berhasil ditugaskan kepada {$salesUser->name}.");
    }
}
