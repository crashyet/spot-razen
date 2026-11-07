<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Http\Requests\DesainerKonten\GenerateAiLandingDraftRequest;
use App\Http\Requests\DesainerKonten\StoreMarketingTemplateRequest;
use App\Http\Requests\DesainerKonten\UpdateMarketingTemplateRequest;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Models\Product;
use App\Services\KepatuhanKontenService;
use App\Services\LandingPageBuilderService;
use App\Support\ProductTypePresetRegistry;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplatePemasaranController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KepatuhanKontenService $kepatuhanService
    ) {}

    /** Menampilkan daftar template pemasaran berdasarkan merek terotorisasi. */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', MarketingTemplate::class);

        $user = $request->user();
        $accessibleBrandIds = $user->accessibleBrands()->pluck('merek.id')->all();

        $query = MarketingTemplate::with(['brand', 'product', 'creator'])
            ->whereIn('merek_id', $accessibleBrandIds);

        if ($request->filled('merek_id')) $query->where('merek_id', $request->integer('merek_id'));
        if ($request->filled('kategori')) $query->where('kategori', $request->input('kategori'));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('pencarian')) {
            $keyword = '%' . $request->input('pencarian') . '%';
            $query->where(fn($q) => $q->where('judul', 'like', $keyword)->orWhere('tajuk_utama', 'like', $keyword));
        }

        $templates = $query->latest()->paginate(10)->withQueryString();
        $brands = $user->accessibleBrands()->get();
        $products = Product::whereIn('merek_id', $brands->pluck('id'))->get();
        $campaigns = Campaign::whereIn('merek_id', $brands->pluck('id'))->get();
        $presets = ProductTypePresetRegistry::all();

        $targetEditTemplate = null;
        $editId = $request->input('edit_id') ?: old('_edit_id');
        if ($editId) {
            $targetEditTemplate = MarketingTemplate::with(['brand', 'product', 'creator'])
                ->whereIn('merek_id', $accessibleBrandIds)->find($editId);
        }

        return view('desainer_konten.template_pemasaran.index', compact('templates', 'brands', 'products', 'campaigns', 'presets', 'targetEditTemplate'));
    }

    /** Menampilkan form pembuatan template pemasaran baru via modal pop-up terpadu. */
    public function create(Request $request): RedirectResponse
    {
        $this->authorize('create', MarketingTemplate::class);
        return redirect()->route('desainer_konten.template_pemasaran.index', ['action' => 'create']);
    }

    /** Menyimpan template pemasaran baru dan mencatat snapshot versi 1. */
    public function store(StoreMarketingTemplateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $slug = Str::slug($validated['judul']) . '-' . Str::random(6);

        $template = DB::transaction(function () use ($validated, $user, $slug) {
            $t = MarketingTemplate::create([
                'merek_id' => $validated['merek_id'],
                'produk_id' => $validated['produk_id'] ?? null,
                'kampanye_id' => $validated['kampanye_id'] ?? null,
                'kategori' => $validated['kategori'],
                'judul' => $validated['judul'],
                'slug' => $slug,
                'tajuk_utama' => $validated['tajuk_utama'] ?? null,
                'isi_konten' => $validated['isi_konten'],
                'ajakan_bertindak' => $validated['ajakan_bertindak'] ?? null,
                'susunan_blok' => $validated['susunan_blok'] ?? null,
                'item_faq' => $validated['item_faq'] ?? null,
                'versi' => 1,
                'status' => 'draft',
                'status_kepatuhan' => 'pending',
                'dibuat_oleh_id' => $user->id,
            ]);

            // Catat versi awal (Versi 1)
            MarketingTemplateVersion::create([
                'template_pemasaran_id' => $t->id, 'nomor_versi' => 1,
                'judul' => $t->judul, 'tajuk_utama' => $t->tajuk_utama,
                'ajakan_bertindak' => $t->ajakan_bertindak, 'isi_konten' => $t->isi_konten,
                'susunan_blok' => $t->susunan_blok, 'item_faq' => $t->item_faq,
                'catatan_perubahan' => 'Pembuatan draf awal template.',
                'dibuat_oleh_id' => $user->id,
            ]);
            return $t;
        });

        $this->kepatuhanService->periksa($template);

        return redirect()->route('desainer_konten.template_pemasaran.show', $template)
            ->with('pesan_sukses', 'Template pemasaran berhasil dibuat sebagai Versi 1.');
    }

    /** Menampilkan detail template pemasaran, ringkasan blok, dan status kepatuhan. */
    public function show(MarketingTemplate $template): View
    {
        $this->authorize('view', $template);

        $template->load(['brand', 'product', 'campaign', 'creator', 'versions.creator', 'complianceReviews.reviewer']);

        return view('desainer_konten.template_pemasaran.show', compact('template'));
    }

    /** Menampilkan form penyuntingan template pemasaran via modal pop-up terpadu. */
    public function edit(MarketingTemplate $template, Request $request): RedirectResponse
    {
        $this->authorize('update', $template);

        return redirect()->route('desainer_konten.template_pemasaran.index', ['action' => 'edit', 'edit_id' => $template->id]);
    }

    /** Memperbarui template pemasaran dan menyimpan snapshot revisi versi baru. */
    public function update(UpdateMarketingTemplateRequest $request, MarketingTemplate $template): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($validated, $template, $user) {
            $nomorVersiBaru = $template->versi + 1;

            $template->update([
                'produk_id' => $validated['produk_id'] ?? null,
                'kampanye_id' => $validated['kampanye_id'] ?? null,
                'judul' => $validated['judul'],
                'tajuk_utama' => $validated['tajuk_utama'] ?? null,
                'isi_konten' => $validated['isi_konten'],
                'ajakan_bertindak' => $validated['ajakan_bertindak'] ?? null,
                'susunan_blok' => $validated['susunan_blok'] ?? null,
                'item_faq' => $validated['item_faq'] ?? null,
                'versi' => $nomorVersiBaru,
                'status' => 'draft',
                'status_kepatuhan' => 'pending',
                'catatan_kepatuhan' => "Menunggu pemindaian ulang kepatuhan untuk Versi {$nomorVersiBaru}.",
                'ditinjau_oleh_id' => null,
                'ditinjau_pada' => null,
            ]);

            // Rekam snapshot revisi baru (LP-02)
            MarketingTemplateVersion::create([
                'template_pemasaran_id' => $template->id,
                'nomor_versi' => $nomorVersiBaru,
                'judul' => $template->judul,
                'tajuk_utama' => $template->tajuk_utama,
                'ajakan_bertindak' => $template->ajakan_bertindak,
                'isi_konten' => $template->isi_konten,
                'susunan_blok' => $template->susunan_blok,
                'item_faq' => $template->item_faq,
                'catatan_perubahan' => $validated['catatan_perubahan'] ?? 'Pembaruan isi konten dan blok.',
                'dibuat_oleh_id' => $user->id,
            ]);
        });

        // Pindai ulang kepatuhan konten
        $this->kepatuhanService->periksa($template);

        return redirect()->route('desainer_konten.template_pemasaran.show', $template)
            ->with('pesan_sukses', "Template berhasil diperbarui ke Versi {$template->versi}.");
    }

    /** Menampilkan pratinjau template dengan toggle tampilan desktop dan ponsel (LP-02). */
    public function preview(MarketingTemplate $template): View
    {
        $this->authorize('view', $template);

        $template->load(['brand', 'product']);

        return view('desainer_konten.template_pemasaran.preview', compact('template'));
    }

    /** Mengajukan template pemasaran untuk peninjauan resmi (submitted). */
    public function submitForReview(MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('submit', $template);

        // Jalankan kepatuhan sebelum pengajuan
        $hasil = $this->kepatuhanService->periksa($template);

        $template->update([
            'status' => 'submitted',
        ]);

        $pesan = $hasil['apakah_lolos']
            ? 'Template berhasil diajukan untuk peninjauan (Lolos uji kepatuhan).'
            : 'Template diajukan dengan catatan peringatan kepatuhan klaim (Perlu evaluasi peninjau).';

        return back()->with('pesan_sukses', $pesan);
    }

    /** Menghapus atau mengarsipkan template pemasaran secara aman. */
    public function destroy(MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('delete', $template);

        $template->delete();

        return redirect()->route('desainer_konten.template_pemasaran.index')
            ->with('pesan_sukses', 'Template pemasaran berhasil dihapus.');
    }

    /** Menghasilkan draf landing page otomatis menggunakan AI / Fallback cerdas (LP-01). */
    public function generateAiDraft(
        GenerateAiLandingDraftRequest $request,
        LandingPageBuilderService $builderService
    ): RedirectResponse {
        $validated = $request->validated();
        $product = Product::with(['brand', 'productType', 'variants', 'knowledgeDocuments'])
            ->findOrFail($validated['produk_id']);

        $campaign = !empty($validated['kampanye_id'])
            ? Campaign::find($validated['kampanye_id'])
            : null;

        $result = $builderService->generate($product, $validated['preset_id'], $request->user(), $campaign);
        $template = $result['template'];
        $sourceLabel = $result['source'] === 'ai' ? 'Kecerdasan Buatan (AI)' : 'Mesin Deterministik (Fallback)';

        $msg = "Draf Landing Page berhasil dibuat dalam {$result['duration_seconds']} detik menggunakan {$sourceLabel}. Anda dapat langsung menyesuaikan susunan blok.";

        return redirect()->route('desainer_konten.template_pemasaran.show', $template)
            ->with('pesan_sukses', $msg)
            ->with('generator_source', $result['source'])
            ->with('generator_duration', $result['duration_seconds']);
    }
}
