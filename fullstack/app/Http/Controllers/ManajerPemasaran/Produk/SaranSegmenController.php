<?php

namespace App\Http\Controllers\ManajerPemasaran\Produk;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\Product;
use App\Models\Segment;
use App\Services\AIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller Pemetaan dan Saran Segmen AI untuk Produk (SG-05).
 */
class SaranSegmenController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /** Menampilkan rekomendasi segmen pasar yang cocok untuk produk tertentu (SG-05). */
    public function index(Request $request, Product $produk): View
    {
        $user = $request->user();
        $brandId = $produk->merek_id;

        $availableCities = Lead::where('merek_id', $brandId)
            ->whereNotNull('kota')
            ->pluck('kota')
            ->unique()
            ->values()
            ->take(10)
            ->toArray();

        $availableIndustries = LeadBusiness::where('merek_id', $brandId)
            ->whereNotNull('kategori_industri')
            ->pluck('kategori_industri')
            ->unique()
            ->values()
            ->take(10)
            ->toArray();

        $priceRange = null;
        $minPrice = $produk->variants()->min('harga');
        $maxPrice = $produk->variants()->max('harga');
        if ($minPrice && $maxPrice) {
            $priceRange = "Rp " . number_format($minPrice, 0, ',', '.') . " - Rp " . number_format($maxPrice, 0, ',', '.');
        }

        $payload = [
            'product_name' => $produk->nama,
            'product_category' => $produk->productType?->nama ?? 'Umum',
            'target_market' => $produk->target_pasar ?: 'Pelaku usaha, profesional, dan masyarakat umum',
            'price_range' => $priceRange,
            'available_cities' => $availableCities,
            'available_industries' => $availableIndustries,
            'brand_id' => $brandId,
        ];

        $aiResult = $this->aiService->suggestSegmentsForProduct($payload);
        $suggestions = $aiResult['success'] ? ($aiResult['data']['suggestions'] ?? []) : [];
        $analysisSummary = $aiResult['success'] ? ($aiResult['data']['analysis_summary'] ?? '') : 'Tidak dapat memuat analisis AI saat ini.';

        return view('manajer_pemasaran.produk.saran_segmen', compact(
            'produk',
            'suggestions',
            'analysisSummary',
            'availableCities',
            'availableIndustries'
        ));
    }

    /**
     * Menerapkan rekomendasi segmen AI menjadi segmen prospek dinamis resmi (SG-05).
     * Aturan SRS: Hanya lead dengan status persetujuan sah yang masuk ke daftar kirim.
     */
    public function apply(Request $request, Product $produk): RedirectResponse
    {
        $validated = $request->validate([
            'segment_name' => ['required', 'string', 'max:150'],
            'match_reason' => ['nullable', 'string', 'max:500'],
            'filter_criteria' => ['nullable', 'array'],
        ]);

        $user = $request->user();
        $brandId = $produk->merek_id;

        $filters = $validated['filter_criteria'] ?? [];
        // Pastikan aturan SRS SG-05: Wajib menyertakan prospek yang berstatus izin kontak sah
        $filters['whatsapp_consent_status'] = 'granted';
        $filters['product_id'] = $produk->id;

        $baseSlug = Str::slug($validated['segment_name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Segment::where('merek_id', $brandId)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $segment = Segment::create([
            'merek_id' => $brandId,
            'created_by' => $user->id,
            'name' => $validated['segment_name'],
            'slug' => $slug,
            'type' => 'dynamic',
            'description' => "Segmen rekomendasi AI untuk produk '{$produk->nama}'. Alasan: " . ($validated['match_reason'] ?? '-'),
            'filters' => $filters,
            'is_active' => true,
        ]);

        $segment->recalculateCount();

        AuditLog::record(
            action: 'create_segment_from_ai_suggestion',
            auditable: $segment,
            description: "Pembuatan segmen '{$segment->name}' dari saran AI produk '{$produk->nama}' (SG-05)",
            newValues: [
                'segment_id' => $segment->id,
                'product_id' => $produk->id,
                'filters' => $filters,
            ]
        );

        return redirect()->route('manajer_pemasaran.segmen.show', $segment->slug)
            ->with('success', "Segmen '{$segment->name}' berhasil dibuat dari saran AI dengan {$segment->jumlah_anggota} anggota berizin sah.");
    }
}

