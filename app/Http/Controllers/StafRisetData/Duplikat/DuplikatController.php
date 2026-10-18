<?php

namespace App\Http\Controllers\StafRisetData\Duplikat;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\LeadDuplicate;
use App\Support\DuplicateDetector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DuplikatController extends Controller
{
    /** Menampilkan daftar kandidat prospek duplikat untuk ditinjau (LD-08). */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $status = $request->input('status', 'pending');

        $query = LeadDuplicate::with(['brand', 'lead.business', 'duplicateLead.business', 'reviewer'])
            ->whereIn('merek_id', $brandIds);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $duplicates = $query->latest()->paginate(10)->withQueryString();

        return view('staf_riset_data.duplikat.index', compact('duplicates', 'status'));
    }

    /** Menyetujui penggabungan dua prospek dengan memilih lead utama (LD-08). */
    public function merge(Request $request, LeadDuplicate $duplicate): RedirectResponse
    {
        $user = $request->user();
        $brandId = $duplicate->merek_id ?? $duplicate->brand_id;
        if (! $user->canAccessBrand($brandId)) {
            abort(403);
        }

        $lead1 = $duplicate->prospek_utama_id ?? $duplicate->lead_id;
        $lead2 = $duplicate->prospek_duplikat_id ?? $duplicate->duplicate_lead_id;

        $request->validate([
            'primary_lead_id' => ['required', 'in:' . $lead1 . ',' . $lead2],
        ]);

        DuplicateDetector::merge($duplicate, (int) $request->primary_lead_id, $user);

        return back()->with('status', 'Kandidat duplikat berhasil digabungkan secara aman.');
    }

    /** Membatalkan penggabungan prospek duplikat (unmerge) dalam 30 hari (LD-08). */
    public function unmerge(Request $request, LeadDuplicate $duplicate): RedirectResponse
    {
        $user = $request->user();
        $brandId = $duplicate->merek_id ?? $duplicate->brand_id;
        if (! $user->canAccessBrand($brandId)) {
            abort(403);
        }

        try {
            DuplicateDetector::unmerge($duplicate, $user);
            return back()->with('status', 'Penggabungan prospek berhasil dibatalkan dan data dipulihkan.');
        } catch (\DomainException $e) {
            return back()->withErrors(['unmerge' => $e->getMessage()]);
        }
    }

    /** Mengabaikan kandidat duplikat jika dinilai bukan kontak yang sama. */
    public function ignore(Request $request, LeadDuplicate $duplicate): RedirectResponse
    {
        $user = $request->user();
        $brandId = $duplicate->merek_id ?? $duplicate->brand_id;
        if (! $user->canAccessBrand($brandId)) {
            abort(403);
        }

        $duplicate->update([
            'status' => 'ignored',
            'ditinjau_oleh_id' => $user->id,
            'catatan' => $request->input('notes', 'Ditandai bukan duplikat oleh peninjau.'),
        ]);

        return back()->with('status', 'Kandidat duplikat ditandai sebagai entitas berbeda.');
    }
}
