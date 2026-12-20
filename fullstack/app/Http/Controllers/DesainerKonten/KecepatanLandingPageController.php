<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\MarketingTemplate;
use App\Services\LandingPageSpeedService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KecepatanLandingPageController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected LandingPageSpeedService $speedService
    ) {}

    /** Menampilkan laporan analisis kecepatan dan Largest Contentful Paint (LP-10). */
    public function show(Request $request, MarketingTemplate $template): View|JsonResponse
    {
        $this->authorize('view', $template);

        $report = $template->latestSpeedReport ?: $this->speedService->ukurKecepatan($template);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'SUCCESS',
                'data' => $report,
            ]);
        }

        $allReports = $template->speedReports()->take(10)->get();

        return view('desainer_konten.template_pemasaran.kecepatan.show', [
            'template' => $template,
            'report' => $report,
            'history' => $allReports,
        ]);
    }

    /** Menjalankan uji ulang kecepatan dan performa mobile secara instan (LP-10). */
    public function measure(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('view', $template);

        $report = $this->speedService->ukurKecepatan($template);

        $pesan = match ($report->status) {
            'lolos' => "Pengukuran selesai: Skor {$report->skor_kecepatan}/100 (LCP: {$report->waktu_lcp}s - Lolos target SRS).",
            'belum_terukur' => "Pengukuran belum selesai: " . ($report->peringatan[0] ?? 'Alat ukur atau URL belum aktif.'),
            default => "Pengukuran selesai: Peringatan performa (LCP: {$report->waktu_lcp}s melampaui target SRS 2,5s).",
        };

        $flashKey = $report->status === 'belum_terukur' ? 'pesan_error' : 'pesan_sukses';

        return back()->with($flashKey, $pesan);
    }
}

