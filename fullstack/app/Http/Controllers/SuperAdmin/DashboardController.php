<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /** Menampilkan dashboard utama Super Admin dengan data operasional riil. */
    public function index(): View
    {
        $activeBrandsCount = Brand::where('apakah_aktif', true)->count();
        $activeUsersCount = User::where('is_active', true)->count();
        $activeProductsCount = Product::where('status', 'active')->count();
        $runningCampaignsCount = Campaign::where('status', 'running')->count();

        $recentActivities = AuditLog::with('user')
            ->latest('id')
            ->take(6)
            ->get();

        return view('super_admin.dashboard.index', compact(
            'activeBrandsCount',
            'activeUsersCount',
            'activeProductsCount',
            'runningCampaignsCount',
            'recentActivities'
        ));
    }
}
