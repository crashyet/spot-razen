<?php

namespace App\Http\Controllers\ManajerPemasaran\Riset;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManajerPemasaran\SubmitResearchReviewRequest;
use App\Models\AuditLog;
use App\Models\ProspectResearch;
use App\Models\ResearchReview;
use App\Services\ResearchScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeninjauanRisetController extends Controller
{
    /** Menampilkan daftar riset prospek yang menunggu peninjauan manajer. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ProspectResearch::with(['lead.business', 'brand', 'analyst'])
            ->where('status', 'submitted')
            ->latest('diajukan_pada');

        if (!$user->isSuperAdmin()) {
            $brandIds = $user->accessibleBrands()->pluck('merek.id');
            $query->whereIn('merek_id', $brandIds);
        }

        $researches = $query->paginate(15);

        return view('manajer_pemasaran.riset.index', compact('researches'));
    }

    /** Menampilkan halaman review dokumen riset. */
    public function show(ProspectResearch $riset): View
    {
        $this->authorize('view', $riset);

        $riset->load([
            'lead.business',
            'brand',
            'template.questions',
            'answers.question',
            'needs.sources',
            'sources',
            'productRecommendations.product',
            'reviews.reviewer',
            'analyst',
        ]);

        return view('manajer_pemasaran.riset.show', ['research' => $riset]);
    }

    /** Memproses keputusan review (approve, request revision, reject). */
    public function review(
        SubmitResearchReviewRequest $request,
        ProspectResearch $riset,
        ResearchScoringService $scoringService
    ): RedirectResponse {
        $action = $request->action;
        $notes = $request->review_notes;
        $user = $request->user();

        DB::transaction(function () use ($action, $notes, $user, $riset, $scoringService) {
            $snapshot = null;
            $currentVersion = $riset->version;

            if ($action === 'approved') {
                $snapshot = $scoringService->generateApprovalSnapshot($riset);

                $riset->update([
                    'status' => 'approved',
                    'is_locked' => true,
                    'approved_at' => now(),
                    'template_snapshot' => $snapshot['template'] ?? null,
                ]);

                $message = "Menyetujui dokumen riset prospek {$riset->research_number}.";
            } elseif ($action === 'request_revision') {
                $riset->update([
                    'status' => 'draft',
                    'version' => $currentVersion + 1,
                    'is_locked' => false,
                ]);

                $message = "Meminta revisi riset prospek {$riset->research_number} ke versi {$riset->version}.";
            } else {
                $riset->update([
                    'status' => 'rejected',
                    'is_locked' => false,
                ]);

                $message = "Menolak dokumen riset prospek {$riset->research_number}.";
            }

            ResearchReview::create([
                'research_id' => $riset->id,
                'reviewer_user_id' => $user->id,
                'action' => $action,
                'review_notes' => $notes,
                'fit_score_at_review' => $riset->fit_score,
                'document_version' => $currentVersion,
                'approved_snapshot' => $snapshot,
            ]);

            AuditLog::record(
                action: 'review_' . $action,
                auditable: $riset,
                description: $message,
                oldValues: ['status' => 'submitted'],
                newValues: ['status' => $riset->status, 'version' => $riset->version]
            );
        });

        $statusText = match ($action) {
            'approved' => 'disetujui secara resmi dan snapshot dokumen telah dikunci untuk penawaran solusi',
            'request_revision' => 'dikembalikan ke analis untuk revisi dengan nomor versi baru',
            'rejected' => 'ditolak',
        };

        return redirect()->route('manajer_pemasaran.peninjauan-riset.index')
            ->with('status', "Dokumen riset {$riset->research_number} telah {$statusText}.");
    }
}
