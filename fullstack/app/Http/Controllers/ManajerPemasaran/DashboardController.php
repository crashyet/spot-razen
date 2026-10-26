<?php

namespace App\Http\Controllers\ManajerPemasaran;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\LeadSource;
use App\Models\Product;
use App\Services\AnalitikManajerialService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Inisialisasi service analitik manajerial terpadu. */
    public function __construct(
        protected AnalitikManajerialService $analitikService
    ) {}

    /** Menampilkan dashboard eksekutif Manajer Pemasaran dengan filter dan analitik nyata. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $accessibleBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->orderBy('nama')->get()
            : $user->brands()->where('merek.apakah_aktif', true)->orderBy('nama')->get();

        $accessibleBrandIds = $accessibleBrands->pluck('id');

        $filters = [
            'merek_id' => $request->filled('merek_id') && $accessibleBrandIds->contains((int) $request->merek_id)
                ? (int) $request->merek_id
                : null,
            'produk_id' => $request->filled('produk_id') ? (int) $request->produk_id : null,
            'kampanye_id' => $request->filled('kampanye_id') ? (int) $request->kampanye_id : null,
            'sumber_prospek_id' => $request->filled('sumber_prospek_id') ? (int) $request->sumber_prospek_id : null,
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $productsQuery = Product::whereIn('merek_id', $accessibleBrandIds);
        if ($filters['merek_id']) {
            $productsQuery->where('merek_id', $filters['merek_id']);
        }
        $products = $productsQuery->orderBy('nama')->get();

        $campaignsQuery = Campaign::whereIn('merek_id', $accessibleBrandIds);
        if ($filters['merek_id']) {
            $campaignsQuery->where('merek_id', $filters['merek_id']);
        }
        $campaigns = $campaignsQuery->orderBy('nama')->get();

        $leadSources = LeadSource::whereIn('merek_id', $accessibleBrandIds)->get();

        $ringkasan = $this->analitikService->getRingkasanEksekutif($user, $filters);
        $corong = $this->analitikService->getCorongPenjualan($user, $filters);

        $activeBrandsCount = $accessibleBrands->count();
        $totalProductsCount = Product::whereIn('merek_id', $accessibleBrandIds)->count();
        $activeProductsCount = Product::whereIn('merek_id', $accessibleBrandIds)->where('status', 'active')->count();
        $runningCampaignsCount = Campaign::whereIn('merek_id', $accessibleBrandIds)->where('status', 'running')->count();
        $totalCampaignsCount = Campaign::whereIn('merek_id', $accessibleBrandIds)->count();

        $recentProducts = Product::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'productType'])
            ->latest()
            ->limit(5)
            ->get();

        $recentCampaigns = Campaign::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'product'])
            ->latest()
            ->limit(5)
            ->get();

        return view('manajer_pemasaran.dashboard.index', compact(
            'accessibleBrands',
            'products',
            'campaigns',
            'leadSources',
            'filters',
            'ringkasan',
            'corong',
            'activeBrandsCount',
            'totalProductsCount',
            'activeProductsCount',
            'runningCampaignsCount',
            'totalCampaignsCount',
            'recentProducts',
            'recentCampaigns'
        ));
    }
}
