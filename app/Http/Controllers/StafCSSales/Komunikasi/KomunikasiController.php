<?php

namespace App\Http\Controllers\StafCSSales\Komunikasi;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafCSSales\StoreProspectInteractionRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KomunikasiController extends Controller
{
    /** Menampilkan riwayat interaksi komunikasi manual prospek. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ProspectInteraction::with(['lead.business', 'brand', 'user', 'proposal'])
            ->latest('interaction_date');

        if (!$user->isSuperAdmin()) {
            $brandIds = $user->accessibleBrands()->pluck('merek.id');
            $query->whereIn('merek_id', $brandIds);
        }

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->brand_id);
        }

        if ($request->filled('interaction_type')) {
            $query->where('interaction_type', $request->interaction_type);
        }

        if ($request->filled('prospect_sentiment')) {
            $query->where('prospect_sentiment', $request->prospect_sentiment);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('summary', 'like', "%{$search}%")
                    ->orWhere('contact_person_name', 'like', "%{$search}%")
                    ->orWhereHas('lead', fn ($lq) => $lq->where('name', 'like', "%{$search}%"));
            });
        }

        $interactions = $query->paginate(15)->withQueryString();

        $brands = $user->accessibleBrands()->get();

        // Daftar prospek untuk form modal pencatatan komunikasi cepat
        $leadsQuery = Lead::where('status', '!=', 'archived');
        if (!$user->isSuperAdmin()) {
            $leadsQuery->whereIn('merek_id', $brands->pluck('id'));
        }
        $leads = $leadsQuery->orderBy('nama')->limit(100)->get();

        $balasanCepat = \App\Models\BalasanCepat::accessibleBy($user)->get();

        return view('staf_cs_sales.komunikasi.index', compact('interactions', 'brands', 'leads', 'balasanCepat'));
    }

    /** Menyimpan catatan komunikasi manual baru dengan prospek. */
    public function store(StoreProspectInteractionRequest $request): RedirectResponse
    {
        $lead = Lead::findOrFail($request->lead_id);

        $interaction = DB::transaction(function () use ($request, $lead) {
            $record = ProspectInteraction::create([
                'merek_id' => $lead->brand_id,
                'lead_id' => $lead->id,
                'proposal_id' => $request->proposal_id,
                'user_id' => $request->user()->id,
                'interaction_type' => $request->interaction_type,
                'contact_person_name' => $request->contact_person_name,
                'contact_person_role' => $request->contact_person_role,
                'interaction_date' => $request->interaction_date,
                'summary' => $request->summary,
                'prospect_sentiment' => $request->prospect_sentiment,
                'next_action' => $request->next_action,
                'next_follow_up_date' => $request->next_follow_up_date,
                'is_completed' => $request->boolean('is_completed', false),
            ]);

            AuditLog::record(
                action: 'create_interaction',
                auditable: $record,
                description: "Mencatat komunikasi manual ({$request->interaction_type}) dengan prospek {$lead->name}.",
                newValues: [
                    'lead_id' => $lead->id,
                    'interaction_type' => $request->interaction_type,
                    'sentiment' => $request->prospect_sentiment,
                ]
            );

            return $record;
        });

        // Catat waktu dan status SLA respons pertama (CS-05)
        app(\App\Services\DistribusiProspekService::class)->catatResponsPertama($lead, $request->user());

        return back()->with('status', 'Catatan komunikasi manual berhasil disimpan.');
    }

    /** Menandai rencana tindak lanjut komunikasi sebagai telah selesai. */
    public function updateStatus(Request $request, ProspectInteraction $interaction): RedirectResponse
    {
        $this->authorize('update', $interaction);

        $interaction->update([
            'is_completed' => true,
        ]);

        AuditLog::record(
            action: 'complete_follow_up',
            auditable: $interaction,
            description: "Menandai tindak lanjut komunikasi #{$interaction->id} telah selesai.",
            newValues: ['is_completed' => true]
        );

        return back()->with('status', 'Status tindak lanjut berhasil diperbarui.');
    }
}
