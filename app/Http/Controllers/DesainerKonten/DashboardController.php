<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Menampilkan dashboard utama Desainer / Konten dengan status alokasi brand dan ringkasan kerja. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $assignedBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->get()
            : $user->brands()->where('merek.apakah_aktif', true)->get();

        $brandIds = $assignedBrands->pluck('id')->all();

        $totalAset = BrandAsset::whereIn('merek_id', $brandIds)->count();
        $totalTemplate = MarketingTemplate::whereIn('merek_id', $brandIds)->count();
        $perluPeninjauan = MarketingTemplate::whereIn('merek_id', $brandIds)->where('status', 'diajukan')->count();
        $recentTemplates = MarketingTemplate::with(['brand'])
            ->whereIn('merek_id', $brandIds)
            ->latest()
            ->take(5)
            ->get();

        return view('desainer_konten.dashboard.index', compact(
            'assignedBrands',
            'totalAset',
            'totalTemplate',
            'perluPeninjauan',
            'recentTemplates'
        ));
    }
}
