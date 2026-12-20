<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\ContentComplianceReview;
use App\Models\MarketingTemplate;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KepatuhanKontenController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KepatuhanKontenService $kepatuhanService
    ) {}

    /** Menampilkan rekapitulasi kepatuhan konten pemasaran (MP-08). */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', MarketingTemplate::class);

        $user = $request->user();
        $accessibleBrandIds = $user->accessibleBrands()->pluck('merek.id')->all();

        $query = MarketingTemplate::with(['brand', 'creator'])
            ->whereIn('merek_id', $accessibleBrandIds);

        if ($request->filled('q')) {
            $keyword = '%' . strtolower($request->input('q')) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(judul) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(tajuk_utama) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(isi_konten) LIKE ?', [$keyword]);
            });
        }

        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->integer('merek_id'));
        }

        $statusInput = $request->input('status_kepatuhan') ?? $request->input('status');
        if (!empty($statusInput)) {
            $mapped = match($statusInput) {
                'passed', 'disetujui', 'lolos' => 'passed',
                'flagged', 'perlu_revisi', 'pelanggaran' => 'flagged',
                'exception_granted', 'pengecualian_disetujui', 'dispensasi' => 'exception_granted',
                'pending', 'perlu_peninjauan', 'belum_diperiksa' => 'pending',
                default => $statusInput,
            };
            $query->where('status_kepatuhan', $mapped);
        }

        $templates = $query->latest()->paginate(12)->withQueryString();
        $brands = $user->accessibleBrands()->get();

        $auditStatusMap = [];
        foreach ($templates as $t) {
            $auditStatusMap[$t->id] = $this->kepatuhanService->apakahAuditValid($t);
        }

        return view('desainer_konten.kepatuhan_konten.index', compact('templates', 'brands', 'auditStatusMap'));
    }

    /** Menampilkan hasil audit kepatuhan, temuan klaim, dan riwayat peninjauan. */
    public function show(Request $request, MarketingTemplate $template): View
    {
        $this->authorize('view', $template);

        $paksaUlang = $request->boolean('recheck', false);
        $hasilPemeriksaan = $this->kepatuhanService->periksa($template, $paksaUlang);
        $template->load(['brand', 'creator', 'complianceReviews.reviewer']);

        return view('desainer_konten.kepatuhan_konten.show', compact('template', 'hasilPemeriksaan'));
    }

    /** Menjalankan pemindaian ulang kepatuhan konten secara instan. */
    public function check(MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('view', $template);

        $hasil = $this->kepatuhanService->periksa($template, true);

        $pesan = $hasil['apakah_lolos']
            ? 'Pemindaian selesai: Konten dinyatakan LOLOS aturan klaim.'
            : 'Pemindaian selesai: Ditemukan klaim terlarang atau penafian yang belum lengkap.';

        return back()->with('pesan_sukses', $pesan);
    }

    /** Menjalankan audit kepatuhan teks konten secara real-time via API/AJAX untuk editor draf (MP-08, LP-08). */
    public function auditRealtime(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'content_text' => ['required', 'string', 'max:50000'],
            'channel' => ['nullable', 'string', 'in:WHATSAPP_BROADCAST,LANDING_PAGE,META_ADS,PROPOSAL'],
            'product_category' => ['nullable', 'string', 'max:100'],
            'brand_id' => ['nullable', 'integer'],
        ]);

        $result = $this->kepatuhanService->auditText(
            $validated['content_text'],
            $validated['channel'] ?? 'WHATSAPP_BROADCAST',
            $validated['product_category'] ?? null,
            $validated['brand_id'] ?? null
        );

        return response()->json([
            'status' => 'SUCCESS',
            'data' => $result,
        ]);
    }

    /** Mencatat keputusan peninjauan resmi atau dispensasi pengecualian klaim (MP-08). */
    public function recordReview(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'tindakan' => ['required', 'string', Rule::in(['request_revision', 'approve', 'grant_exception'])],
            'catatan_peninjauan' => ['required', 'string', 'max:1000'],
            'kategori_alasan_pengecualian' => [
                'nullable',
                Rule::requiredIf(fn () => $request->input('tindakan') === 'grant_exception'),
                'string',
                Rule::in(['izin_khusus_direksi', 'dokumen_hukum_tervalidasi', 'konteks_edukasi_non_komersial', 'persetujuan_pemilik_produk']),
            ],
        ], [
            'catatan_peninjauan.required' => 'Catatan peninjauan wajib dicantumkan.',
            'kategori_alasan_pengecualian.required' => 'Kategori alasan dispensasi wajib dipilih saat memberikan pengecualian.',
        ]);

        $user = $request->user();
        $tindakan = $validated['tindakan'];

        Cache::forget($this->kepatuhanService->getCacheKey($template));

        if ($tindakan === 'grant_exception') {
            $this->authorize('grantException', $template);

            $template->update([
                'status_kepatuhan' => 'exception_granted',
                'status' => 'approved',
                'ditinjau_oleh_id' => $user->id,
                'ditinjau_pada' => now(),
                'catatan_kepatuhan' => 'Dispensasi diberikan: ' . $validated['catatan_peninjauan'],
            ]);

            ContentComplianceReview::create([
                'template_pemasaran_id' => $template->id,
                'peninjau_id' => $user->id,
                'tindakan' => 'grant_exception',
                'catatan_peninjauan' => $validated['catatan_peninjauan'],
                'apakah_pengecualian' => true,
                'kategori_alasan_pengecualian' => $validated['kategori_alasan_pengecualian'],
                'hasil_checklist' => [
                    'nomor_versi' => $template->versi,
                    'hash_konten' => $template->hitungHashKonten(),
                    'produk_id' => $template->produk_id,
                ],
            ]);

            return back()->with('pesan_sukses', 'Pengecualian kepatuhan klaim berhasil diberikan dan dicatat secara resmi.');
        }

        if ($tindakan === 'approve') {
            $this->authorize('approve', $template);

            if ($template->status_kepatuhan === 'flagged') {
                return back()->with('pesan_error', 'Konten bermasalah tidak dapat disetujui tanpa perbaikan atau pengecualian sah.');
            }

            $template->update([
                'status' => 'approved',
                'ditinjau_oleh_id' => $user->id,
                'ditinjau_pada' => now(),
            ]);

            ContentComplianceReview::create([
                'template_pemasaran_id' => $template->id,
                'peninjau_id' => $user->id,
                'tindakan' => 'approve',
                'catatan_peninjauan' => $validated['catatan_peninjauan'],
                'apakah_pengecualian' => false,
            ]);

            return back()->with('pesan_sukses', 'Template berhasil disetujui dan siap dipublikasikan.');
        }

        if ($tindakan === 'request_revision') {
            $this->authorize('review', $template);

            $template->update([
                'status' => 'revision_requested',
                'ditinjau_oleh_id' => $user->id,
                'ditinjau_pada' => now(),
            ]);

            ContentComplianceReview::create([
                'template_pemasaran_id' => $template->id,
                'peninjau_id' => $user->id,
                'tindakan' => 'request_revision',
                'catatan_peninjauan' => $validated['catatan_peninjauan'],
                'apakah_pengecualian' => false,
            ]);

            return back()->with('pesan_sukses', 'Permintaan revisi berhasil dikirimkan kepada desainer.');
        }

        return back();
    }
}
