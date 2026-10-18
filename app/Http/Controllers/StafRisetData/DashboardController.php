<?php

namespace App\Http\Controllers\StafRisetData;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadDuplicate;
use App\Models\ProspectResearch;
use App\Models\Segment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Menampilkan dashboard operasional Staf Riset dan Data dengan indikator prospek dan riset nyata. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $assignedBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->orderBy('nama')->get()
            : $user->brands()->where('merek.apakah_aktif', true)->orderBy('nama')->get();

        $brandIds = $assignedBrands->pluck('id');

        // Indikator operasional prospek dan riset
        $totalProspek = Lead::whereIn('merek_id', $brandIds)->where('apakah_digabung', false)->count();

        $prospekPerluDilengkapi = Lead::whereIn('merek_id', $brandIds)
            ->where('apakah_digabung', false)
            ->where(function ($q) {
                $q->whereNull('telepon')
                    ->orWhere('telepon', '')
                    ->orWhereNull('kota')
                    ->orWhere('kota', '')
                    ->orWhereNull('email')
                    ->orWhere('email', '');
            })
            ->count();

        $duplikatMenunggu = LeadDuplicate::whereIn('merek_id', $brandIds)
            ->where('status', 'pending')
            ->count();

        $risetDiproses = ProspectResearch::whereIn('merek_id', $brandIds)
            ->whereIn('status', ['draft', 'submitted'])
            ->count();

        $risetMenungguReview = ProspectResearch::whereIn('merek_id', $brandIds)
            ->where('status', 'submitted')
            ->count();

        $totalSegmen = Segment::whereIn('merek_id', $brandIds)->count();

        // Daftar pekerjaan yang perlu ditangani segera
        $prospekPerluTindakan = Lead::whereIn('merek_id', $brandIds)
            ->where('apakah_digabung', false)
            ->with(['business', 'brand'])
            ->where(function ($q) {
                $q->whereNull('telepon')
                    ->orWhere('telepon', '')
                    ->orWhereNull('kota')
                    ->orWhere('kota', '')
                    ->orWhere('status', 'new');
            })
            ->latest()
            ->limit(5)
            ->get();

        $duplikatPerluTinjau = LeadDuplicate::whereIn('merek_id', $brandIds)
            ->where('status', 'pending')
            ->with(['brand', 'lead.business', 'duplicateLead.business'])
            ->latest()
            ->limit(4)
            ->get();

        // Dokumen riset prospek terbaru
        $risetTerbaru = ProspectResearch::whereIn('merek_id', $brandIds)
            ->with(['lead.business', 'brand', 'template', 'analyst'])
            ->latest('tanggal_riset')
            ->limit(5)
            ->get();

        return view('staf_riset_data.dashboard.index', compact(
            'assignedBrands',
            'totalProspek',
            'prospekPerluDilengkapi',
            'duplikatMenunggu',
            'risetDiproses',
            'risetMenungguReview',
            'totalSegmen',
            'prospekPerluTindakan',
            'duplikatPerluTinjau',
            'risetTerbaru'
        ));
    }
}
