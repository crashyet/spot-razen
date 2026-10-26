<?php

namespace App\Http\Controllers\SuperAdmin\PusatKepatuhan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\GlobalBlock;
use App\Models\KebijakanRetensi;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Services\RetensiDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PusatKepatuhanController extends Controller
{
    /** Menampilkan ringkasan pusat kepatuhan dan retensi data (AK-07). */
    public function index(Request $request, RetensiDataService $service): View
    {
        $kebijakanList = KebijakanRetensi::with(['brand', 'creator'])->latest()->get();
        $brands = Brand::where('apakah_aktif', true)->orderBy('nama')->get();

        $totalBlokir = GlobalBlock::count();
        $totalConsent = LeadConsent::count();
        $totalAnonim = Lead::where('nama', 'like', 'Prospek Teranonymisasi%')->count();
        $totalProspek = Lead::count();

        // Riwayat log eksekusi retensi terbaru
        $riwayatEksekusi = AuditLog::where('tindakan', 'retention_execution')
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Pratinjau untuk kebijakan aktif pertama jika ada
        $pratinjauPertama = null;
        if ($kebijakanList->where('apakah_aktif', true)->first()) {
            $pratinjauPertama = $service->pratinjauRetensi($kebijakanList->where('apakah_aktif', true)->first());
        }

        return view('super_admin.pusat_kepatuhan.index', compact(
            'kebijakanList',
            'brands',
            'totalBlokir',
            'totalConsent',
            'totalAnonim',
            'totalProspek',
            'riwayatEksekusi',
            'pratinjauPertama'
        ));
    }

    /** Menyimpan kebijakan retensi data baru. */
    public function storeKebijakan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'merek_id' => ['nullable', 'exists:merek,id'],
            'periode_hari' => ['required', 'integer', 'min:30', 'max:3650'],
            'tindakan' => ['required', 'in:anonimkan,hapus'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'apakah_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['dibuat_oleh_id'] = $request->user()->id;
        $validated['apakah_aktif'] = $request->boolean('apakah_aktif', true);

        $kebijakan = KebijakanRetensi::create($validated);

        AuditLog::record(
            action: 'create_retention_policy',
            auditable: $kebijakan,
            description: "Membuat kebijakan retensi data baru: {$kebijakan->nama}.",
            newValues: $validated
        );

        return back()->with('status', "Kebijakan retensi '{$kebijakan->nama}' berhasil disimpan.");
    }

    /** Mengaktifkan atau menonaktifkan kebijakan retensi. */
    public function toggleKebijakan(KebijakanRetensi $kebijakan): RedirectResponse
    {
        $kebijakan->update(['apakah_aktif' => !$kebijakan->apakah_aktif]);

        AuditLog::record(
            action: 'toggle_retention_policy',
            auditable: $kebijakan,
            description: "Mengubah status aktif kebijakan retensi {$kebijakan->nama}.",
            newValues: ['apakah_aktif' => $kebijakan->apakah_aktif]
        );

        return back()->with('status', "Status kebijakan '{$kebijakan->nama}' berhasil diperbarui.");
    }

    /** Menjalankan eksekusi kebijakan retensi secara manual oleh Super Admin. */
    public function eksekusi(KebijakanRetensi $kebijakan, RetensiDataService $service, Request $request): RedirectResponse
    {
        $result = $service->eksekusiKebijakan($kebijakan, $request->user());

        if (($result['status'] ?? '') === 'success') {
            return back()->with('status', "Kebijakan '{$kebijakan->nama}' selesai dieksekusi: {$result['total_diproses']} data prospek {$result['tindakan']}.");
        }

        return back()->with('error', $result['pesan'] ?? 'Gagal mengeksekusi kebijakan retensi.');
    }
}
