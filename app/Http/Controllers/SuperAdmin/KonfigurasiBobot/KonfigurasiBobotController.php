<?php

namespace App\Http\Controllers\SuperAdmin\KonfigurasiBobot;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreResearchScoringWeightRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\ResearchScoringWeight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KonfigurasiBobotController extends Controller
{
    /** Menampilkan daftar konfigurasi bobot penilaian riset aktif. */
    public function index(): View
    {
        $globalWeights = ResearchScoringWeight::forScope('global', 0)
            ->active()
            ->orderBy('id')
            ->get();

        $brandWeights = ResearchScoringWeight::where('tipe_cakupan', 'brand')
            ->active()
            ->with('brand')
            ->orderBy('merek_id')
            ->orderBy('id')
            ->get()
            ->groupBy('merek_id');

        $brands = Brand::where('apakah_aktif', true)->get();

        return view('super_admin.konfigurasi_bobot.index', compact('globalWeights', 'brandWeights', 'brands'));
    }

    /** Menyimpan atau memperbarui set bobot penilaian menjadi versi baru. */
    public function store(StoreResearchScoringWeightRequest $request): RedirectResponse
    {
        $scopeType = $request->scope_type;
        $scopeId = $scopeType === 'brand' ? (int) $request->brand_id : 0;
        $brandId = $scopeType === 'brand' ? (int) $request->brand_id : null;

        DB::transaction(function () use ($request, $scopeType, $scopeId, $brandId) {
            // Dapatkan nomor versi terbaru untuk scope ini
            $latestVersion = ResearchScoringWeight::where('tipe_cakupan', $scopeType)
                ->where('id_cakupan', $scopeId)
                ->max('versi') ?? 0;

            $newVersion = $latestVersion + 1;

            // Nonaktifkan versi sebelumnya agar yang aktif hanya versi terbaru
            ResearchScoringWeight::where('tipe_cakupan', $scopeType)
                ->where('id_cakupan', $scopeId)
                ->where('apakah_aktif', true)
                ->update(['apakah_aktif' => false]);

            // Buat baris faktor untuk versi baru
            foreach ($request->factors as $factor) {
                ResearchScoringWeight::create([
                    'scope_type' => $scopeType,
                    'scope_id' => $scopeId,
                    'merek_id' => $brandId,
                    'version' => $newVersion,
                    'factor_key' => $factor['factor_key'],
                    'factor_label' => $factor['factor_label'],
                    'weight_percentage' => $factor['weight_percentage'],
                    'description' => $factor['description'] ?? null,
                    'is_active' => true,
                    'created_by' => $request->user()->id,
                ]);
            }

            AuditLog::record(
                action: 'create_scoring_weights_version',
                auditable: null,
                description: "Membuat versi {$newVersion} konfigurasi bobot skor kecocokan ({$scopeType}: {$scopeId}).",
                oldValues: ['version' => $latestVersion],
                newValues: ['version' => $newVersion]
            );
        });

        return redirect()->route('super_admin.konfigurasi-bobot.index')
            ->with('status', "Konfigurasi bobot penilaian ({$scopeType}) versi baru berhasil diterapkan.");
    }
}
