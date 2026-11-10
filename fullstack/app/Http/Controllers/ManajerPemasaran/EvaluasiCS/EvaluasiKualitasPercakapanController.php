<?php

namespace App\Http\Controllers\ManajerPemasaran\EvaluasiCS;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\PenilaianKualitasPercakapan;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\EvaluasiKualitasPercakapanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EvaluasiKualitasPercakapanController extends Controller
{
    /** Menampilkan halaman daftar evaluasi kualitas percakapan dan ringkasan pembinaan staf (CS-10). */
    public function index(Request $request, EvaluasiKualitasPercakapanService $service): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $brands = Brand::whereIn('id', $brandIds)->get();
        $filters = $request->only(['merek_id', 'tipe_subjek', 'staf_id']);

        $reviewsQuery = PenilaianKualitasPercakapan::whereIn('merek_id', $brandIds)
            ->with(['brand', 'lead', 'staff', 'reviewer', 'interaction'])
            ->latest();

        if (!empty($filters['merek_id'])) {
            $reviewsQuery->where('merek_id', $filters['merek_id']);
        }
        if (!empty($filters['tipe_subjek'])) {
            $reviewsQuery->where('tipe_subjek', $filters['tipe_subjek']);
        }
        if (!empty($filters['staf_id'])) {
            $reviewsQuery->where('staf_id', $filters['staf_id']);
        }

        $penilaianList = $reviewsQuery->paginate(10)->withQueryString();
        $rekap = $service->getRekapKualitas($user, $filters);

        // Ambil sampel interaksi terbaru untuk modal penilaian baru
        $sampelInteraksi = ProspectInteraction::whereIn('merek_id', $brandIds)
            ->with(['lead', 'user'])
            ->latest('waktu_interaksi')
            ->take(15)
            ->get();

        $stafList = User::whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brandIds))
            ->where('role', 'staf_cs_sales')
            ->get();

        return view('manajer_pemasaran.evaluasi_cs.index', compact(
            'penilaianList',
            'rekap',
            'brands',
            'sampelInteraksi',
            'stafList',
            'filters'
        ));
    }

    /** Menyimpan formulir penilaian kualitas percakapan staf atau bot (CS-10). */
    public function store(Request $request, EvaluasiKualitasPercakapanService $service): RedirectResponse
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:merek,id'],
            'prospek_id' => ['required', 'exists:prospek,id'],
            'interaksi_id' => ['nullable', 'exists:interaksi_prospek,id'],
            'staf_id' => ['nullable', 'exists:users,id'],
            'tipe_subjek' => ['required', 'in:cs,bot'],
            'skor_kecepatan' => ['required', 'integer', 'min:1', 'max:100'],
            'skor_ketepatan' => ['required', 'integer', 'min:1', 'max:100'],
            'skor_nada' => ['required', 'integer', 'min:1', 'max:100'],
            'skor_kepatuhan_klaim' => ['required', 'integer', 'min:1', 'max:100'],
            'catatan_pembinaan' => ['nullable', 'string', 'max:1000'],
        ]);

        $service->simpanPenilaian($validated, $request->user());

        return redirect()->route('manajer_pemasaran.evaluasi_cs.index')
            ->with('success', 'Penilaian kualitas percakapan berhasil disimpan.');
    }
}
