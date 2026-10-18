<?php

namespace App\Http\Controllers\SuperAdmin\TemplateRiset;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreResearchTemplateRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\ResearchTemplate;
use App\Models\ResearchTemplateQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TemplateRisetController extends Controller
{
    /** Menampilkan daftar template riset prospek. */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ResearchTemplate::class);

        $query = ResearchTemplate::with(['brand', 'creator'])
            ->withCount('questions', 'prospectResearches')
            ->latest();

        if ($request->filled('scope_type')) {
            $query->where('tipe_cakupan', $request->scope_type);
        }

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->brand_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $templates = $query->paginate(15)->withQueryString();
        $brands = Brand::where('apakah_aktif', true)->get();

        return view('super_admin.template_riset.index', compact('templates', 'brands'));
    }

    /** Menampilkan form pembuatan template riset baru. */
    public function create(): View
    {
        $this->authorize('create', ResearchTemplate::class);
        $brands = Brand::where('apakah_aktif', true)->get();

        return view('super_admin.template_riset.create', compact('brands'));
    }

    /** Menyimpan template riset dan daftar pertanyaan awal. */
    public function store(StoreResearchTemplateRequest $request): RedirectResponse
    {
        $template = DB::transaction(function () use ($request) {
            $tpl = ResearchTemplate::create([
                'scope_type' => $request->scope_type,
                'merek_id' => $request->scope_type === 'brand' ? $request->brand_id : null,
                'code' => strtoupper($request->code),
                'title' => $request->title,
                'description' => $request->description,
                'target_industry' => $request->target_industry,
                'version' => 1,
                'is_active' => $request->boolean('is_active', true),
                'created_by' => $request->user()->id,
            ]);

            if ($request->filled('questions')) {
                foreach ($request->questions as $idx => $q) {
                    if (empty($q['question_text'])) {
                        continue;
                    }

                    $options = null;
                    if (!empty($q['options'])) {
                        $options = array_map('trim', explode("\n", str_replace("\r", '', $q['options'])));
                    }

                    ResearchTemplateQuestion::create([
                        'template_id' => $tpl->id,
                        'section_name' => $q['section_name'] ?? 'Umum',
                        'question_text' => $q['question_text'],
                        'field_type' => $q['field_type'] ?? 'text',
                        'options' => $options,
                        'scoring_factor_key' => $q['scoring_factor_key'] ?? null,
                        'weight_contribution' => $q['weight_contribution'] ?? 0.00,
                        'is_mandatory' => isset($q['is_mandatory']) ? (bool) $q['is_mandatory'] : true,
                        'order_index' => $idx + 1,
                        'is_active' => true,
                    ]);
                }
            }

            AuditLog::record(
                action: 'create_template',
                auditable: $tpl,
                description: "Membuat template riset {$tpl->code} - {$tpl->title}.",
                newValues: ['code' => $tpl->code, 'title' => $tpl->title]
            );

            return $tpl;
        });

        return redirect()->route('super_admin.template-riset.show', $template)
            ->with('status', "Template riset {$template->title} ({$template->code}) berhasil disimpan.");
    }

    /** Menampilkan detail template dan daftar pertanyaan. */
    public function show(ResearchTemplate $templateRiset): View
    {
        $this->authorize('view', $templateRiset);
        $templateRiset->load(['brand', 'creator', 'questions']);

        return view('super_admin.template_riset.show', ['template' => $templateRiset]);
    }

    /** Menghapus template riset jika belum digunakan. */
    public function destroy(Request $request, ResearchTemplate $templateRiset): RedirectResponse
    {
        $this->authorize('delete', $templateRiset);

        if ($templateRiset->prospectResearches()->exists()) {
            return back()->withErrors(['delete' => 'Template tidak dapat dihapus karena sudah memiliki dokumen riset prospek.']);
        }

        DB::transaction(function () use ($request, $templateRiset) {
            $code = $templateRiset->code;
            $title = $templateRiset->title;

            $templateRiset->delete();

            AuditLog::record(
                action: 'delete_template',
                auditable: null,
                description: "Menghapus template riset {$code} - {$title}.",
                oldValues: ['code' => $code, 'title' => $title]
            );
        });

        return redirect()->route('super-admin.template-riset.index')
            ->with('status', 'Template riset berhasil dihapus.');
    }
}
