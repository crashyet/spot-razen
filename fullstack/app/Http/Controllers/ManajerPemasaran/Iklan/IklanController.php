<?php

namespace App\Http\Controllers\ManajerPemasaran\Iklan;

use App\Http\Controllers\Controller;
use App\Models\AdAccountConnection;
use App\Models\AdConversionLog;
use App\Models\AdCost;
use App\Models\AuditLog;
use App\Models\Brand;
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
    public function index(Request $request, GoogleAdsService $googleAdsService): View
    {
        $brand = $this->resolveActiveBrand($request);
        $brandId = $brand ? $brand->id : 1;

        $connections = AdAccountConnection::where('merek_id', $brandId)->get();
        $platformConnections = $connections->keyBy('platform');

        $recentCosts = AdCost::where('merek_id', $brandId)
            ->with('campaign')
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        $totalBiaya = AdCost::where('merek_id', $brandId)->sum('biaya');
        $totalKlik = AdCost::where('merek_id', $brandId)->sum('klik');
        $totalImpresi = AdCost::where('merek_id', $brandId)->sum('impresi');

        $googleAdsConnection = $googleAdsService->testConnection();
        if (!empty($googleAdsConnection['message']) && ($googleAdsConnection['badge_status'] ?? '') === 'failed') {
            $googleAdsConnection['friendly_message'] = GoogleAdsConversionService::formatFriendlyError((string) $googleAdsConnection['message']);
        }

        $googleConnRecord = $platformConnections->get('google');
        $googleAdsConfig = [
            'client_id' => config('google_ads.client_id'),
            'login_customer_id' => $googleConnRecord?->account_id ?: config('google_ads.login_customer_id'),
            'has_developer_token' => !empty(config('google_ads.developer_token')),
            'has_refresh_token' => !empty(config('google_ads.refresh_token')) || !empty($googleConnRecord?->metadata['has_refresh_token']),
            'transport' => config('google_ads.transport'),
        ];

        return view('manajer_pemasaran.iklan.index', compact(
            'brand',
            'connections',
            'platformConnections',
            'recentCosts',
            'totalBiaya',
            'totalKlik',
            'totalImpresi',
            'googleAdsConfig',
            'googleAdsConnection'
        ));
    }

    /**
     * Menyimpan atau menyambungkan ulang konfigurasi akun iklan Google Ads, Meta Ads (CAPI), atau TikTok Events API (AD-01).
     */
    public function storeConnection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'in:google,meta,tiktok'],
            'account_id' => ['required', 'string', 'max:100'],
            'nama_akun' => ['required', 'string', 'max:150'],
            'pixel_id' => ['nullable', 'string', 'max:100'],
            'access_token' => ['nullable', 'string', 'max:1000'],
            'status_koneksi' => ['nullable', 'in:active,disconnected'],
        ], [
            'account_id.required' => 'ID Akun Iklan / Customer ID wajib diisi.',
            'nama_akun.required' => 'Nama akun iklan wajib diisi.',
        ]);

        $brand = $this->resolveActiveBrand($request);
        if (!$brand) {
            return back()->with('error', 'Tidak ada merek aktif yang dapat dikonfigurasi.');
        }

        $existing = AdAccountConnection::where('merek_id', $brand->id)
            ->where('platform', $validated['platform'])
            ->first();

        $metadata = is_array($existing?->metadata) ? $existing->metadata : [];
        if (!empty($validated['pixel_id'])) {
            $metadata['pixel_id'] = trim($validated['pixel_id']);
        }
        if (!empty($validated['access_token'])) {
            // Enkripsi token saat disimpan di metadata agar kredensial tidak terbuka plain-text
            $metadata['encrypted_token'] = encrypt(trim($validated['access_token']));
            $metadata['has_access_token'] = true;
            if ($validated['platform'] === 'google') {
                $metadata['has_refresh_token'] = true;
            }
        }
        $metadata['updated_by'] = $request->user()?->id;
        $metadata['updated_at'] = now()->toIso8601String();

        $status = $validated['status_koneksi'] ?? 'active';

        if ($existing) {
            $existing->update([
                'account_id' => trim($validated['account_id']),
                'nama_akun' => trim($validated['nama_akun']),
                'status_koneksi' => $status,
                'metadata' => $metadata,
            ]);
            $conn = $existing;
        } else {
            $conn = AdAccountConnection::create([
                'merek_id' => $brand->id,
                'platform' => $validated['platform'],
                'account_id' => trim($validated['account_id']),
                'nama_akun' => trim($validated['nama_akun']),
                'status_koneksi' => $status,
                'metadata' => $metadata,
            ]);
        }

        $platformLabel = match ($validated['platform']) {
            'google' => 'Google Ads',
            'meta' => 'Meta Ads (CAPI)',
            'tiktok' => 'TikTok Events API',
        };

        AuditLog::record(
            action: 'configure_ad_account',
            auditable: $conn,
            description: "Konfigurasi akun {$platformLabel} ({$conn->nama_akun} / {$conn->account_id}) diperbarui untuk merek {$brand->nama}.",
            newValues: ['platform' => $conn->platform, 'account_id' => $conn->account_id, 'status_koneksi' => $conn->status_koneksi]
        );

        return redirect()->route('manajer_pemasaran.iklan.index')
            ->with('success', "Pengaturan koneksi {$platformLabel} ({$conn->nama_akun}) berhasil disimpan.");
    }

    /**
     * Halaman diagnostik pelacakan, status token, dan riwayat konversi server-side (AD-06).
     */
    public function diagnostik(GoogleAdsService $service): View
    {
        $connectionTest = $service->testConnection();
        if (!empty($connectionTest['message']) && ($connectionTest['badge_status'] ?? '') === 'failed') {
            $connectionTest['message'] = GoogleAdsConversionService::formatFriendlyError((string) $connectionTest['message']);
        }

        $recentLogs = AdConversionLog::with('lead')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('manajer_pemasaran.iklan.diagnostik', compact(
            'connectionTest',
            'recentLogs'
        ));
    }

    /**
     * Mengirim event konversi pengujian (test event) TANPA membuat prospek di data asli (AD-06).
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

        $brand = $this->resolveActiveBrand($request);
        $brandId = $brand ? $brand->id : 1;

        $result = $conversionService->uploadTestConversion($brandId, $validated);

        if ($result['status'] === 'sent') {
            return back()->with('success', $result['message']);
        }

        return back()->with('warning', "Simulasi uji selesai (data prospek asli tidak terpengaruh): {$result['message']}");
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
        $output = trim(Artisan::output());

        if ($exitCode === 0) {
            return back()->with('success', 'Sinkronisasi biaya iklan berhasil dijalankan: ' . $output);
        }

        $friendly = GoogleAdsConversionService::formatFriendlyError($output);

        return back()->with('error', 'Sinkronisasi biaya iklan belum berhasil: ' . $friendly);
    }

    /** Menentukan merek aktif milik pengguna untuk isolasi multi-brand. */
    private function resolveActiveBrand(Request $request): ?Brand
    {
        $user = $request->user();
        if ($user) {
            return $user->accessibleBrands()->orderBy('nama')->first();
        }

        return Brand::first();
    }
}
