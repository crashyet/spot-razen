<?php

namespace App\Http\Controllers\ManajerPemasaran\Broadcast;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\BroadcastCampaign;
use App\Models\MarketingTemplate;
use App\Models\Segment;
use App\Services\AIService;
use App\Services\BroadcastWarmupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    /** Menampilkan daftar kampanye broadcast dan dasbor kesehatan pengiriman (BC-03, BC-08). */
    public function index(Request $request): View
    {
        $user = $request->user();
        $accessibleBrandIds = $user->isSuperAdmin()
            ? Brand::pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = BroadcastCampaign::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'segment'])
            ->latest();

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->input('brand_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $campaigns = $query->paginate(10)->withQueryString();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();

        $stats = [
            'total_kampanye' => BroadcastCampaign::whereIn('merek_id', $accessibleBrandIds)->count(),
            'aktif_berjalan' => BroadcastCampaign::whereIn('merek_id', $accessibleBrandIds)->where('status', 'berjalan')->count(),
            'total_terkirim' => BroadcastCampaign::whereIn('merek_id', $accessibleBrandIds)->sum('total_terkirim'),
            'circuit_breaker' => BroadcastCampaign::whereIn('merek_id', $accessibleBrandIds)->where('status', 'dihentikan_circuit_breaker')->count(),
            'kesehatan_nomor' => app(BroadcastWarmupService::class)->getKesehatanNomor(),
        ];

        return view('manajer_pemasaran.broadcast.index', compact('campaigns', 'brands', 'stats'));
    }

    /** Menampilkan formulir pembuatan kampanye broadcast baru. */
    public function create(Request $request): View
    {
        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $segments = Segment::whereIn('merek_id', $brands->pluck('id'))->where('apakah_aktif', true)->get();
        $templates = MarketingTemplate::whereIn('merek_id', $brands->pluck('id'))
            ->where('status', 'aktif')
            ->get();

        return view('manajer_pemasaran.broadcast.create', compact('brands', 'segments', 'templates'));
    }

    /** Menyimpan kampanye broadcast baru dan menyaring penerima awal (BC-03). */
    public function store(Request $request, BroadcastWarmupService $service): RedirectResponse
    {
        $validated = $request->validate([
            'merek_id' => 'required|exists:merek,id',
            'nama' => 'required|string|max:255',
            'segmen_id' => 'nullable|exists:segmen,id',
            'template_pemasaran_id' => 'nullable|exists:template_pemasaran,id',
            'kanal' => 'required|in:whatsapp,email',
            'pesan' => 'required|string',
            'kuota_harian' => 'nullable|integer|min:1|max:5000',
            'jeda_min_detik' => 'nullable|integer|min:1|max:300',
            'jeda_maks_detik' => 'nullable|integer|min:1|max:300',
            'ambang_gagal_persen' => 'nullable|numeric|min:0.5|max:50',
            'jadwal_kirim' => 'nullable|date',
            // Parameter Uji A/B (BC-10)
            'apakah_ab_test' => 'nullable|boolean',
            'subjek_a' => 'nullable|string|max:255',
            'pesan_a' => 'nullable|string',
            'subjek_b' => 'nullable|string|max:255',
            'pesan_b' => 'nullable|string',
            'rasio_varian_a' => 'nullable|integer|min:10|max:90',
        ]);

        $isAbTest = (bool) ($validated['apakah_ab_test'] ?? false);

        $campaign = BroadcastCampaign::create([
            'merek_id' => $validated['merek_id'],
            'segmen_id' => $validated['segmen_id'] ?? null,
            'template_pemasaran_id' => $validated['template_pemasaran_id'] ?? null,
            'dibuat_oleh_id' => $request->user()->id,
            'nama' => $validated['nama'],
            'kanal' => $validated['kanal'],
            'pesan' => $validated['pesan'],
            'apakah_ab_test' => $isAbTest,
            'subjek_a' => $validated['subjek_a'] ?? null,
            'pesan_a' => $validated['pesan_a'] ?? ($isAbTest ? $validated['pesan'] : null),
            'subjek_b' => $validated['subjek_b'] ?? null,
            'pesan_b' => $validated['pesan_b'] ?? null,
            'rasio_varian_a' => $validated['rasio_varian_a'] ?? 50,
            'status' => 'draf',
            'jadwal_kirim' => $validated['jadwal_kirim'] ?? null,
            'kuota_harian' => $validated['kuota_harian'] ?? 50,
            'jeda_min_detik' => $validated['jeda_min_detik'] ?? 15,
            'jeda_maks_detik' => $validated['jeda_maks_detik'] ?? 45,
            'ambang_gagal_persen' => $validated['ambang_gagal_persen'] ?? 3.00,
        ]);

        // Audit & filter calon penerima melalui OutboundGateway (BC-03)
        $auditResult = $service->siapkanPenerima($campaign);

        AuditLog::record(
            action: 'create_broadcast_campaign',
            auditable: $campaign,
            description: "Membuat draf kampanye broadcast '{$campaign->nama}' dengan {$auditResult['lolos']} penerima lolos dan {$auditResult['ditolak']} ditolak filter."
        );

        return redirect()->route('manajer_pemasaran.broadcast.show', $campaign)
            ->with('success', "Kampanye broadcast berhasil dibuat. {$auditResult['lolos']} kontak siap dikirimi pesan, {$auditResult['ditolak']} kontak disaring keluar.");
    }

    /** Menampilkan detail kampanye, pratinjau audit filter, dan kesehatan pengiriman (BC-03, BC-08). */
    public function show(BroadcastCampaign $broadcast): View
    {
        $broadcast->load(['brand', 'segment', 'template', 'creator']);

        $recipients = $broadcast->recipients()
            ->with('lead')
            ->paginate(15);

        $abMetrics = $broadcast->apakah_ab_test ? $broadcast->hitungMetrikAb() : null;

        return view('manajer_pemasaran.broadcast.show', [
            'campaign' => $broadcast,
            'recipients' => $recipients,
            'abMetrics' => $abMetrics,
        ]);
    }

    /** Meluncurkan kampanye broadcast (mengubah dari draf menjadi terjadwal atau berjalan). */
    public function launch(BroadcastCampaign $broadcast): RedirectResponse
    {
        if ($broadcast->total_lolos_filter === 0) {
            return back()->with('error', 'Tidak ada kontak penerima yang lolos filter OutboundGateway.');
        }

        $now = now();
        $isScheduled = $broadcast->jadwal_kirim && $broadcast->jadwal_kirim->isAfter($now);

        $broadcast->update([
            'status' => $isScheduled ? 'terjadwal' : 'berjalan',
            'dimulai_pada' => $isScheduled ? null : $now,
            'alasan_jeda' => null,
        ]);

        AuditLog::record(
            action: 'launch_broadcast_campaign',
            auditable: $broadcast,
            description: "Meluncurkan kampanye broadcast '{$broadcast->nama}' (" . ($isScheduled ? 'Terjadwal' : 'Berjalan') . ")."
        );

        return redirect()->route('manajer_pemasaran.broadcast.show', $broadcast)
            ->with('success', $isScheduled
                ? "Kampanye berhasil dijadwalkan untuk meluncur pada {$broadcast->jadwal_kirim->format('d/m/Y H:i')}."
                : "Kampanye broadcast berhasil diluncurkan! Sistem akan mengirim pesan bertahap dengan pacing aman.");
    }

    /** Menjeda atau melanjutkan kampanye broadcast (BC-03). */
    public function togglePause(BroadcastCampaign $broadcast, BroadcastWarmupService $service): RedirectResponse
    {
        if ($broadcast->status === 'berjalan') {
            $service->jedaKampanye($broadcast, 'Dijeda secara manual dari panel Manajer Pemasaran.');
            return back()->with('info', "Kampanye '{$broadcast->nama}' berhasil dijeda.");
        }

        if ($broadcast->status === 'dijeda' || $broadcast->status === 'dihentikan_circuit_breaker') {
            $service->lanjutkanKampanye($broadcast);
            return back()->with('success', "Kampanye '{$broadcast->nama}' berhasil dilanjutkan kembali.");
        }

        return back()->with('error', "Status kampanye saat ini ({$broadcast->status}) tidak dapat dijeda atau dilanjutkan.");
    }

    /**
     * Menghasilkan saran variasi copy pesan broadcast menggunakan kecerdasan buatan (BC-06).
     */
    public function generateAiCopy(Request $request, AIService $aiService): JsonResponse
    {
        $validated = $request->validate([
            'merek_id' => 'required|exists:merek,id',
            'topik' => 'required|string|max:255',
            'kanal' => 'nullable|in:whatsapp,email',
            'nada' => 'nullable|string|in:persuasif,promo_terbatas,profesional,santai',
            'cta' => 'nullable|string|max:255',
        ]);

        $brand = Brand::findOrFail($validated['merek_id']);

        $payload = [
            'brand_name' => $brand->nama,
            'product_or_topic' => $validated['topik'],
            'channel' => $validated['kanal'] ?? 'whatsapp',
            'tone' => $validated['nada'] ?? 'persuasif',
            'call_to_action' => $validated['cta'] ?? null,
            'include_opt_out' => true,
        ];

        $result = $aiService->generateBroadcastCopy($payload);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memanggil asisten copywriting AI: ' . ($result['error'] ?? 'Terjadi kesalahan sistem.'),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'data' => $result['data'],
        ]);
    }
}
