<?php

namespace App\Http\Controllers\ManajerPemasaran\Iklan;

use App\Http\Controllers\Controller;
use App\Models\AdAccountConnection;
use App\Models\AdConversionLog;
use App\Models\AdCost;
use App\Models\Brand;
use App\Models\Lead;
use App\Services\GoogleAdsConversionService;
use App\Services\GoogleAdsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class IklanController extends Controller
{
    /**
     * Menampilkan dashboard integrasi iklan, akun terhubung, dan metrik biaya (AD-01, AD-05).
     */
    public function index(GoogleAdsService $googleAdsService): View
    {
        $defaultBrand = Brand::first();
        $brandId = $defaultBrand ? $defaultBrand->id : 1;

        $connections = AdAccountConnection::where('merek_id', $brandId)->get();
        $recentCosts = AdCost::where('merek_id', $brandId)
            ->with('campaign')
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        $totalBiaya = AdCost::where('merek_id', $brandId)->sum('biaya');
        $totalKlik = AdCost::where('merek_id', $brandId)->sum('klik');
        $totalImpresi = AdCost::where('merek_id', $brandId)->sum('impresi');

        $googleAdsConnection = $googleAdsService->testConnection();
        $googleAdsConfig = [
            'client_id' => config('google_ads.client_id'),
            'login_customer_id' => config('google_ads.login_customer_id'),
            'has_developer_token' => !empty(config('google_ads.developer_token')),
            'has_refresh_token' => !empty(config('google_ads.refresh_token')),
            'transport' => config('google_ads.transport'),
        ];

        return view('manajer_pemasaran.iklan.index', compact(
            'connections',
            'recentCosts',
            'totalBiaya',
            'totalKlik',
            'totalImpresi',
            'googleAdsConfig',
            'googleAdsConnection'
        ));
    }

    /**
     * Halaman diagnostik pelacakan, status token, dan riwayat konversi server-side (AD-06).
     */
    public function diagnostik(GoogleAdsService $service): View
    {
        $connectionTest = $service->testConnection();
        $recentLogs = AdConversionLog::with('lead')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('manajer_pemasaran.iklan.diagnostik', compact(
            'connectionTest',
            'recentLogs'
        ));
    }

    /**
     * Mengirim event konversi pengujian (test event) untuk memvalidasi diagnostik API (AD-06).
     */
    public function testConversionEvent(Request $request, GoogleAdsConversionService $conversionService): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'telepon' => ['required', 'string'],
            'gclid' => ['required', 'string'],
            'event_name' => ['required', 'in:Lead,Qualified,Purchase'],
            'nilai' => ['nullable', 'numeric', 'min:0'],
        ]);

        $defaultBrand = Brand::first();
        $brandId = $defaultBrand ? $defaultBrand->id : 1;

        // Buat lead uji coba
        $lead = Lead::create([
            'merek_id' => $brandId,
            'nama' => $validated['nama'] . ' [UJI DIAGNOSTIK]',
            'email' => $validated['email'],
            'telepon' => $validated['telepon'],
            'gclid' => $validated['gclid'],
            'status' => 'new',
            'catatan' => 'Lead simulasi uji coba diagnostik iklan.',
        ]);

        $result = $conversionService->uploadConversion(
            $lead,
            $validated['event_name'],
            (float) ($validated['nilai'] ?? 0)
        );

        if ($result['status'] === 'sent') {
            return back()->with('success', "Event uji coba [{$validated['event_name']}] berhasil diunggah ke Google Ads!");
        }

        return back()->with('warning', "Uji coba dijalankan: {$result['message']}");
    }

    /**
     * Memicu sinkronisasi manual biaya iklan harian (AD-05).
     */
    public function syncBiaya(Request $request): RedirectResponse
    {
        $date = $request->input('date');
        $params = [];
        if ($date) {
            $params['--date'] = $date;
        }

        $exitCode = Artisan::call('ads:sync-costs', $params);
        $output = Artisan::output();

        if ($exitCode === 0) {
            return back()->with('success', 'Sinkronisasi biaya iklan berhasil dijalankan: ' . trim($output));
        }

        return back()->with('error', 'Gagal menyinkronkan biaya iklan: ' . trim($output));
    }
}
