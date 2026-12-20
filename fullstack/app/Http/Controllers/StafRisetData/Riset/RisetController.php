<?php

namespace App\Http\Controllers\StafRisetData\Riset;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafRisetData\StoreProspectResearchRequest;
use App\Http\Requests\StafRisetData\UpdateProspectResearchRequest;
use App\Jobs\ProcessBatchProspectResearchJob;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectResearch;
use App\Models\ResearchAnswer;
use App\Models\ResearchNeed;
use App\Models\ResearchProductRecommendation;
use App\Models\ResearchSource;
use App\Models\ResearchTemplate;
use App\Services\AIService;
use App\Services\ResearchScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RisetController extends Controller
{
    /** Menampilkan daftar dokumen riset prospek. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ProspectResearch::with(['lead.business', 'brand', 'template', 'analyst', 'answers.question', 'needs.sources', 'productRecommendations.product'])
            ->latest('tanggal_riset');

        if (!$user->isSuperAdmin()) {
            $brandIds = $user->accessibleBrands()->pluck('merek.id');
            $query->whereIn('merek_id', $brandIds);
        }

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->brand_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nomor_riset', 'like', "%{$search}%")
                    ->orWhereHas('lead', function ($lq) use ($search) {
                        $lq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $researches = $query->paginate(15)->withQueryString();
        $brands = $user->accessibleBrands()->get();
        $accessibleBrandIds = $user->isSuperAdmin() ? \App\Models\Brand::pluck('id') : $user->accessibleBrands()->pluck('merek.id');

        $templates = ResearchTemplate::active()->where(function ($q) use ($accessibleBrandIds) {
            $q->where('tipe_cakupan', 'global')->orWhereIn('merek_id', $accessibleBrandIds);
        })->get();

        $leadsQuery = Lead::with('brand')->where('apakah_digabung', false);
        if (!$user->isSuperAdmin()) {
            $leadsQuery->whereIn('merek_id', $user->accessibleBrands()->pluck('merek.id'));
        }
        $leads = $leadsQuery->latest()->limit(50)->get();

        $selectedLead = $request->filled('lead_id') ? Lead::whereIn('merek_id', $accessibleBrandIds)->with(['brand', 'business'])->find($request->lead_id) : null;
        $availableProducts = Product::whereIn('merek_id', $accessibleBrandIds)->where('status', 'active')->orderBy('nama')->get();

        $targetEditResearch = null;
        if ($request->query('action') === 'edit' && $request->filled('edit_id')) {
            $targetEditResearch = ProspectResearch::with([
                'lead.business', 'brand', 'template.questions', 'answers.question', 'needs.sources', 'sources', 'productRecommendations.product'
            ])->whereIn('merek_id', $accessibleBrandIds)->find($request->query('edit_id'));
        }

        return view('staf_riset_data.riset.index', compact('researches', 'brands', 'templates', 'leads', 'selectedLead', 'availableProducts', 'targetEditResearch'));
    }

    /** Menampilkan form inisiasi pembuatan dokumen riset (dialihkan ke modal terpadu). */
    public function create(Request $request): RedirectResponse
    {
        return redirect()->route('staf_riset_data.riset.index', array_merge($request->query(), ['action' => 'create']));
    }

    /** Menyimpan dokumen riset prospek baru. */
    public function store(StoreProspectResearchRequest $request): RedirectResponse
    {
        $lead = Lead::findOrFail($request->lead_id);
        $template = ResearchTemplate::with('questions')->findOrFail($request->template_id);

        $research = DB::transaction(function () use ($request, $lead, $template) {
            $number = 'RES-' . date('Ym') . '-' . strtoupper(Str::random(6));

            $doc = ProspectResearch::create([
                'merek_id' => $lead->brand_id,
                'lead_id' => $lead->id,
                'template_id' => $template->id,
                'research_number' => $number,
                'title' => $request->title,
                'status' => 'draft',
                'research_date' => $request->research_date,
                'analyst_user_id' => $request->user()->id,
                'version' => 1,
                'is_locked' => false,
                'executive_summary' => $request->executive_summary,
                'notes' => $request->notes,
            ]);

            // Inisialisasi baris jawaban dari pertanyaan template aktif
            foreach ($template->questions()->active()->get() as $q) {
                ResearchAnswer::create([
                    'research_id' => $doc->id,
                    'question_id' => $q->id,
                    'template_id' => $template->id,
                ]);
            }

            AuditLog::record(
                action: 'create_research',
                auditable: $doc,
                description: "Membuat draf riset prospek {$number} untuk {$lead->name}.",
                newValues: ['research_number' => $number, 'lead_id' => $lead->id]
            );

            return $doc;
        });

        return redirect()->route('staf_riset_data.riset.edit', $research)
            ->with('status', "Draf riset {$research->research_number} berhasil dibuat. Silakan lengkapi analisis kuesioner dan temuan kebutuhan.");
    }

    /** Menghasilkan draf riset prospek otomatis berbantuan AI (RS-01). */
    public function generateAi(
        Request $request,
        AIService $aiService,
        ResearchScoringService $scoringService
    ): RedirectResponse {
        $this->authorize('create', ProspectResearch::class);

        $validated = $request->validate([
            'lead_id' => ['required', 'integer', 'exists:prospek,id'],
            'template_id' => ['nullable', 'integer', 'exists:template_riset,id'],
            'additional_context' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead = Lead::with(['brand', 'business', 'product'])->findOrFail($validated['lead_id']);
        if (! $request->user()->canAccessBrand($lead->merek_id)) {
            abort(403, 'Anda tidak memiliki akses pada brand prospek ini.');
        }

        $research = ProcessBatchProspectResearchJob::generateForLead(
            lead: $lead,
            templateId: $validated['template_id'] ?? null,
            userId: $request->user()->id,
            aiService: $aiService,
            scoringService: $scoringService,
            additionalContext: $validated['additional_context'] ?? null
        );

        return redirect()->route('staf_riset_data.riset.show', $research)
            ->with('status', "Draf riset berbantuan AI ({$research->research_number}) berhasil dibuat dengan skor kecocokan {$research->fit_score}%. Silakan tinjau atau sunting sebelum diajukan.");
    }

    /** Menampilkan detail lengkap dokumen riset prospek. */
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

        return view('staf_riset_data.riset.show', ['research' => $riset]);
    }

    /** Menampilkan form editor analisis riset prospek (dialihkan ke modal terpadu). */
    public function edit(ProspectResearch $riset): RedirectResponse
    {
        $this->authorize('update', $riset);
        return redirect()->route('staf_riset_data.riset.index', ['action' => 'edit', 'edit_id' => $riset->id]);
    }

    /** Memperbarui analisis, kuesioner, fakta, sumber, dan rekomendasi riset. */
    public function update(
        UpdateProspectResearchRequest $request,
        ProspectResearch $riset,
        ResearchScoringService $scoringService
    ): RedirectResponse {
        DB::transaction(function () use ($request, $riset, $scoringService) {
            $riset->update([
                'title' => $request->title,
                'research_date' => $request->research_date,
                'executive_summary' => $request->executive_summary,
                'notes' => $request->notes,
                'apakah_disunting_manusia' => true,
            ]);

            if ($request->has('answers')) {
                $riset->syncAnswers($request->answers);
            }

            if ($request->has('needs')) {
                $riset->syncNeeds($request->needs, $request->user()->id);
            }

            if ($request->has('sources')) {
                $riset->syncSources($request->sources);
            }

            if ($request->has('recommendations')) {
                $riset->syncRecommendations($request->recommendations);
            }

            $scoringResult = $scoringService->calculate($riset);
            $riset->update([
                'fit_score' => $scoringResult['fit_score'],
                'scoring_scope_type' => $scoringResult['scope_type'],
                'scoring_scope_id' => $scoringResult['scope_id'],
                'scoring_version' => $scoringResult['version'],
                'scoring_breakdown' => $scoringResult['breakdown'],
            ]);
        });

        return redirect()->route('staf_riset_data.riset.show', $riset)
            ->with('status', "Analisis riset {$riset->research_number} berhasil diperbarui (Skor Kecocokan: {$riset->fresh()->fit_score}%).");
    }
}
