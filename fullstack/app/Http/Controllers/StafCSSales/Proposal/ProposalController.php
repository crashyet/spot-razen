<?php

namespace App\Http\Controllers\StafCSSales\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafCSSales\StoreSolutionProposalRequest;
use App\Http\Requests\StafCSSales\UpdateSolutionProposalRequest;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProposalController extends Controller
{
    /** Menampilkan daftar proposal penawaran solusi produk. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = SolutionProposal::with(['lead.business', 'brand', 'assignedUser', 'author'])
            ->latest('tanggal_proposal');

        if (!$user->isSuperAdmin()) {
            $brandIds = $user->accessibleBrands()->pluck('merek.id');
            $query->whereIn('merek_id', $brandIds);

            // Filter penugasan jika role sales non-manajer
            if ($user->hasRole(\App\Enums\Role::STAF_CS_SALES) && !$request->filled('all')) {
                $query->where(function ($q) use ($user) {
                    $q->where('staf_sales_id', $user->id)
                        ->orWhere('penulis_user_id', $user->id);
                });
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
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
        $brandIds = $brands->pluck('id');
        $segments = \App\Models\Segment::whereIn('merek_id', $brandIds)->orderBy('nama')->get();

        return view('staf_cs_sales.proposal.index', compact('proposals', 'brands', 'segments'));
    }

    /** Menampilkan form inisiasi pembuatan proposal dari riset yang telah disetujui. */
    public function create(Request $request): View
    {
        $user = $request->user();
        $selectedLead = null;
        $selectedResearch = null;

        if ($request->filled('lead_id')) {
            $selectedLead = Lead::with(['brand', 'business'])->findOrFail($request->lead_id);
            abort_unless($user->canAccessBrand($selectedLead->brand_id), 403, 'Akses brand ditolak.');

            $approvedResearches = ProspectResearch::where('prospek_id', $selectedLead->id)
                ->where('status', 'approved')
                ->where('apakah_dikunci', true)
                ->with(['productRecommendations.product', 'needs'])
                ->get();
        } else {
            $accessibleBrandIds = $user->isSuperAdmin()
                ? \App\Models\Brand::pluck('id')
                : $user->accessibleBrands()->pluck('merek.id');

            $approvedResearches = ProspectResearch::whereIn('merek_id', $accessibleBrandIds)
                ->where('status', 'approved')
                ->where('apakah_dikunci', true)
                ->with(['lead', 'brand', 'productRecommendations.product', 'needs'])
                ->latest()
                ->limit(50)
                ->get();
        }

        $researchKey = $request->query('research', $request->query('research_id'));
        if ($researchKey) {
            $selectedResearch = ProspectResearch::where('research_number', $researchKey)
                ->when(is_numeric($researchKey), fn ($q) => $q->orWhere('id', $researchKey))
                ->with(['productRecommendations.product', 'needs', 'lead.business'])
                ->firstOrFail();
            abort_unless($user->canAccessBrand($selectedResearch->brand_id), 403, 'Akses brand ditolak.');
            $selectedLead = $selectedResearch->lead;
        }

        $brandId = $selectedLead?->brand_id;
        $availableProducts = $brandId
            ? Product::where('merek_id', $brandId)->whereIn('status', ['active', 'published'])->with('variants')->get()
            : collect();

        $availableSales = $brandId
            ? User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->where('merek.id', $brandId))
                ->get()
            : collect();

        $proposalTemplates = $brandId
            ? \App\Models\MarketingTemplate::where('merek_id', $brandId)
                ->whereIn('kategori', ['seksi_proposal', 'landing_page'])
                ->whereIn('status', ['approved', 'aktif'])
                ->get(['id', 'judul', 'kategori', 'isi_konten', 'tajuk_utama'])
            : collect();

        return view('staf_cs_sales.proposal.create', compact(
            'selectedLead',
            'selectedResearch',
            'approvedResearches',
            'availableProducts',
            'availableSales',
            'proposalTemplates'
        ));
    }

    /** Menyimpan draf dokumen proposal baru beserta rincian item produk. */
    public function store(StoreSolutionProposalRequest $request): RedirectResponse
    {
        $lead = Lead::findOrFail($request->lead_id);
        $research = ProspectResearch::with(['needs', 'productRecommendations'])->findOrFail($request->research_id);

        $proposal = DB::transaction(function () use ($request, $lead, $research) {
            $number = 'PROP-' . date('Ym') . '-' . strtoupper(Str::random(6));

            $doc = SolutionProposal::create([
                'merek_id' => $lead->brand_id,
                'lead_id' => $lead->id,
                'research_id' => $research->id,
                'proposal_number' => $number,
                'title' => $request->title,
                'version' => 1,
                'status' => 'draft',
                'assigned_user_id' => $request->assigned_user_id ?? $request->user()->id,
                'author_user_id' => $request->user()->id,
                'discount_amount' => $request->discount_amount ?? 0,
                'proposal_date' => $request->proposal_date,
                'valid_until' => $request->valid_until,
                'executive_summary' => $request->executive_summary,
                'terms_and_conditions' => $request->terms_and_conditions,
                'is_locked' => false,
                'research_snapshot' => [
                    'research_number' => $research->research_number,
                    'fit_score' => $research->fit_score,
                    'approved_at' => $research->approved_at?->toIso8601String(),
                ],
            ]);

            $this->saveProposalItems($doc, $request->items, $lead->brand_id);
            $doc->recalculateTotals();

            AuditLog::record(
                action: 'create_proposal',
                auditable: $doc,
                description: "Menyusun draf proposal penawaran {$number} untuk {$lead->name}.",
                newValues: ['proposal_number' => $number, 'lead_id' => $lead->id]
            );

            return $doc;
        });

        return redirect()->route('staf_cs_sales.proposal.show', $proposal)
            ->with('status', "Draf proposal {$proposal->proposal_number} berhasil disimpan.");
    }

    /** Menampilkan rincian lengkap dokumen proposal penawaran. */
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
            'interactions.user',
            'assignedSales',
            'author',
        ]);

        return view('staf_cs_sales.proposal.show', compact('proposal'));
    }

    /** Menampilkan form editor draf proposal penawaran. */
    public function edit(SolutionProposal $proposal): View
    {
        $this->authorize('update', $proposal);

        $proposal->load(['items.product', 'items.variant', 'items.need', 'research.needs']);
        $availableProducts = Product::where('merek_id', $proposal->brand_id)
            ->whereIn('status', ['active', 'published'])
            ->with('variants')
            ->get();

        $availableSales = User::where('is_active', true)
            ->whereHas('brands', fn ($q) => $q->where('merek.id', $proposal->brand_id))
            ->get();

        $proposalTemplates = \App\Models\MarketingTemplate::where('merek_id', $proposal->brand_id)
            ->whereIn('kategori', ['seksi_proposal', 'landing_page'])
            ->whereIn('status', ['approved', 'aktif'])
            ->get(['id', 'judul', 'kategori', 'isi_konten', 'tajuk_utama']);

        return view('staf_cs_sales.proposal.edit', compact('proposal', 'availableProducts', 'availableSales', 'proposalTemplates'));
    }

    /** Memperbarui draf proposal penawaran dan rincian item produk. */
    public function update(UpdateSolutionProposalRequest $request, SolutionProposal $proposal): RedirectResponse
    {
        DB::transaction(function () use ($request, $proposal) {
            $proposal->update([
                'title' => $request->title,
                'proposal_date' => $request->proposal_date,
                'valid_until' => $request->valid_until,
                'assigned_user_id' => $request->assigned_user_id ?? $proposal->assigned_user_id,
                'discount_amount' => $request->discount_amount ?? 0,
                'executive_summary' => $request->executive_summary,
                'terms_and_conditions' => $request->terms_and_conditions,
            ]);

            $proposal->items()->delete();
            $this->saveProposalItems($proposal, $request->items, $proposal->brand_id);
            $proposal->recalculateTotals();

            AuditLog::record(
                action: 'update_proposal',
                auditable: $proposal,
                description: "Memperbarui draf proposal penawaran {$proposal->proposal_number}.",
                newValues: ['final_offered_value' => $proposal->final_offered_value]
            );
        });

        return redirect()->route('staf_cs_sales.proposal.show', $proposal)
            ->with('status', "Draf proposal {$proposal->proposal_number} berhasil diperbarui.");
    }

    /** Menyimpan daftar baris item produk penawaran dengan verifikasi harga master server (C16). */
    private function saveProposalItems(SolutionProposal $proposal, array $items, int $brandId): void
    {
        foreach ($items as $idx => $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $variant = null;
            if (!empty($item['product_variant_id'])) {
                $variant = \App\Models\ProductVariant::where('produk_id', $item['product_id'])
                    ->where('id', $item['product_variant_id'])
                    ->first();
            }
            $product = \App\Models\Product::where('merek_id', $brandId)->find($item['product_id']);
            $variantPrice = ($variant && (float) $variant->harga > 0) ? (float) $variant->harga : null;
            $productPrice = ($product && (float) $product->harga > 0) ? (float) $product->harga : null;
            $masterPrice = $variantPrice ?? $productPrice ?? (float) ($item['unit_price'] ?? 0);
            $price = max(0, (float) $masterPrice);
            $disc = min(100, max(0, (float) ($item['discount_percentage'] ?? 0)));
            $subtotal = SolutionProposalItem::calculateSubtotal($qty, $price, $disc);

            SolutionProposalItem::create([
                'proposal_id' => $proposal->id,
                'merek_id' => $brandId,
                'product_id' => $item['product_id'],
                'product_variant_id' => $variant?->id,
                'need_id' => !empty($item['need_id']) ? $item['need_id'] : null,
                'solution_description' => $item['solution_description'],
                'quantity' => $qty,
                'unit_price' => $price,
                'discount_percentage' => $disc,
                'subtotal' => $subtotal,
                'order_index' => $idx + 1,
            ]);
        }
    }
}
