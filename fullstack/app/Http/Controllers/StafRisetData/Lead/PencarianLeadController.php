<?php

namespace App\Http\Controllers\StafRisetData\Lead;

use App\Http\Controllers\Controller;
use App\Models\LeadDiscoveryCandidate;
use App\Services\LeadDiscovery\LeadDiscoveryManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Pencarian Bisnis dan Antrean Calon Lead (LD-01, LD-03).
 */
class PencarianLeadController extends Controller
{
    protected LeadDiscoveryManager $discoveryManager;

    public function __construct(LeadDiscoveryManager $discoveryManager)
    {
        $this->discoveryManager = $discoveryManager;
    }

    /** Menampilkan halaman pencarian tempat dan antrean calon lead. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandId = $this->resolveBrandId($user, $request);

        $query = LeadDiscoveryCandidate::where('merek_id', $brandId)
            ->where('status', 'pending');

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bisnis', 'like', "%{$search}%")
                  ->orWhere('kota', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $candidates = $query->latest()->paginate(15)->withQueryString();
        $providers = $this->discoveryManager->getAvailableProviders();
        $totalPending = LeadDiscoveryCandidate::where('merek_id', $brandId)->where('status', 'pending')->count();
        $totalImported = LeadDiscoveryCandidate::where('merek_id', $brandId)->where('status', 'imported')->count();
        $schedules = \App\Models\ScheduledLeadDiscovery::where('merek_id', $brandId)->latest()->get();

        return view('staf_riset_data.lead.pencarian.index', compact(
            'candidates',
            'providers',
            'totalPending',
            'totalImported',
            'schedules'
        ));
    }

    /** Mengeksekusi pencarian ke Google Places API atau penyedia B2B lainnya (LD-01). */
    public function search(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:100'],
            'radius_km' => ['nullable', 'integer', 'min:1', 'max:50'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
            'provider' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $brandId = $this->resolveBrandId($user, $request);

        $result = $this->discoveryManager->searchAndStage(
            [
                'query' => $validated['query'],
                'location' => $validated['location'] ?? 'Jakarta',
                'radius_km' => $validated['radius_km'] ?? 10,
                'limit' => $validated['limit'] ?? 10,
                'merek_id' => $brandId,
            ],
            $brandId,
            $user->id,
            $validated['provider'] ?? 'serper'
        );

        if (!$result['success']) {
            return back()->withInput()->with('error', 'Pencarian gagal: ' . ($result['error'] ?? 'Terjadi kesalahan sistem.'));
        }

        $msg = "Ditemukan {$result['total_found']} calon prospek ({$result['staged_count']} baru, {$result['updated_count']} diperbarui).";
        return redirect()->route('staf_riset_data.lead.pencarian.index')->with('success', $msg);
    }

    /** Mengimpor calon prospek terpilih menjadi Lead resmi (LD-01, LD-07). */
    public function importSelected(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_ids' => ['required', 'array', 'min:1'],
            'candidate_ids.*' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $brandId = $this->resolveBrandId($user, $request);

        $res = $this->discoveryManager->importCandidatesToLeads(
            $validated['candidate_ids'],
            $brandId,
            $user->id
        );

        return back()->with('success', "Berhasil mengimpor {$res['imported']} prospek resmi dari hasil pencarian.");
    }

    /** Mengabaikan/menghapus calon prospek dari antrean tinjau. */
    public function ignore(Request $request, LeadDiscoveryCandidate $candidate): RedirectResponse
    {
        $candidate->update(['status' => 'ignored']);
        return back()->with('success', "Calon prospek {$candidate->nama_bisnis} telah diabaikan.");
    }

    /** Mengambil data kontak bisnis publik dari URL dengan kepatuhan robots.txt (LD-04). */
    public function scrapeUrl(Request $request, \App\Services\LeadDiscovery\PublicWebLeadScraper $scraper): RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:255'],
        ]);

        $user = $request->user();
        $brandId = $this->resolveBrandId($user, $request);

        $result = $scraper->scrapeAndStage($validated['url'], $brandId, $user->id);

        if (!$result['success']) {
            return back()->withInput()->with('error', $result['error']);
        }

        return redirect()->route('staf_riset_data.lead.pencarian.index')
            ->with('success', $result['message']);
    }

    /** Menyimpan jadwal pencarian berkala otomatis baru dengan kuota (LD-06). */
    public function storeJadwal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kata_kunci' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:100'],
            'penyedia' => ['required', 'string', 'max:50'],
            'frekuensi' => ['required', 'in:daily,weekly,monthly'],
            'kuota_maksimal' => ['required', 'integer', 'min:5', 'max:100'],
        ]);

        $user = $request->user();
        $brandId = $this->resolveBrandId($user, $request);

        \App\Models\ScheduledLeadDiscovery::create([
            'merek_id' => $brandId,
            'dibuat_oleh_id' => $user->id,
            'kata_kunci' => $validated['kata_kunci'],
            'lokasi' => $validated['lokasi'],
            'penyedia' => $validated['penyedia'],
            'frekuensi' => $validated['frekuensi'],
            'kuota_maksimal' => $validated['kuota_maksimal'],
            'apakah_aktif' => true,
        ]);

        \App\Models\AuditLog::record(
            action: 'create_scheduled_lead_discovery',
            auditable: $user,
            description: "Membuat jadwal pencarian lead otomatis: '{$validated['kata_kunci']}' di {$validated['lokasi']} ({$validated['frekuensi']}, kuota: {$validated['kuota_maksimal']})."
        );

        return back()->with('success', "Jadwal pencarian otomatis berkala berhasil dibuat.");
    }

    /** Mengaktifkan atau menjeda jadwal pencarian berkala (LD-06). */
    public function toggleJadwal(Request $request, \App\Models\ScheduledLeadDiscovery $jadwal): RedirectResponse
    {
        $jadwal->update([
            'apakah_aktif' => !$jadwal->apakah_aktif,
        ]);

        $status = $jadwal->apakah_aktif ? 'diaktifkan' : 'dijeda';
        return back()->with('success', "Jadwal pencarian #{$jadwal->id} berhasil {$status}.");
    }

    /** Menghapus jadwal pencarian berkala (LD-06). */
    public function destroyJadwal(Request $request, \App\Models\ScheduledLeadDiscovery $jadwal): RedirectResponse
    {
        $jadwal->delete();
        return back()->with('success', "Jadwal pencarian otomatis telah dihapus.");
    }

    /** Menjalankan eksekusi instan jadwal pencarian di tempat (LD-06). */
    public function runJadwalNow(Request $request, \App\Models\ScheduledLeadDiscovery $jadwal): RedirectResponse
    {
        $result = $this->discoveryManager->searchAndStage(
            [
                'query' => $jadwal->kata_kunci,
                'location' => $jadwal->lokasi,
                'limit' => $jadwal->kuota_maksimal,
                'merek_id' => $jadwal->merek_id,
            ],
            $jadwal->merek_id,
            $request->user()->id,
            $jadwal->penyedia
        );

        if (!$result['success']) {
            return back()->with('error', "Eksekusi jadwal gagal: " . ($result['error'] ?? 'Terjadi kesalahan sistem.'));
        }

        $staged = $result['staged_count'] ?? 0;
        $jadwal->update([
            'terakhir_dijalankan_at' => now(),
            'total_ditemukan' => $jadwal->total_ditemukan + $staged,
        ]);

        return back()->with('success', "Jadwal #{$jadwal->id} berhasil dijalankan. {$result['total_found']} data ditemukan ({$staged} baru masuk antrean).");
    }

    protected function resolveBrandId($user, Request $request): int
    {
        if ($request->filled('brand_id')) {
            return (int) $request->input('brand_id');
        }

        $userBrand = $user->brands()->where('merek.apakah_aktif', true)->first();
        if ($userBrand) {
            return (int) $userBrand->id;
        }

        $firstBrand = \App\Models\Brand::where('apakah_aktif', true)->first() ?: \App\Models\Brand::first();
        return $firstBrand ? (int) $firstBrand->id : 1;
    }
}
