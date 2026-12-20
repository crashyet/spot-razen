<?php

namespace App\Http\Controllers\TahapanPenjualan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pipeline\MoveStageRequest;
use App\Http\Requests\Pipeline\StoreStageRequest;
use App\Http\Requests\Pipeline\UpdateStageRequest;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Services\PipelineService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TahapanPenjualanController extends Controller
{
    public function __construct(
        protected PipelineService $pipelineService
    ) {}

    /** Menampilkan antarmuka tab tahapan penjualan prospek per produk dinamis (CS-04). */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();

        $selectedBrandId = $request->filled('brand_id')
            ? $request->integer('brand_id')
            : (int) ($brands->first()?->id ?? 0);

        $selectedBrand = $brands->firstWhere('id', $selectedBrandId);

        $products = $selectedBrandId
            ? Product::where('merek_id', $selectedBrandId)->orderBy('nama')->get()
            : collect();

        $selectedProductId = $request->filled('product_id')
            ? $request->integer('product_id')
            : (int) ($products->first()?->id ?? 0);

        $product = $selectedProductId ? $products->firstWhere('id', $selectedProductId) : null;

        $pipelineData = null;
        if ($product) {
            $this->authorize('view', $product);
            $pipelineData = $this->pipelineService->getPipelineData($product, $user);
        }

        // DB-02: Tampilkan juga daftar prospek yang belum ditautkan ke produk tertentu agar tidak hilang dari tahapan penjualan
        $unassignedProductLeads = $selectedBrandId
            ? \App\Models\Lead::where('merek_id', $selectedBrandId)
                ->whereNull('produk_id')
                ->where(fn ($q) => $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung'))
                ->with(['business', 'assignedTo'])
                ->latest()
                ->limit(50)
                ->get()
            : collect();

        $viewName = $user->role === 'staf_cs_sales'
            ? 'staf_cs_sales.tahapan_penjualan.index'
            : 'manajer_pemasaran.tahapan_penjualan.index';

        return view($viewName, compact(
            'brands',
            'selectedBrandId',
            'selectedBrand',
            'products',
            'selectedProductId',
            'product',
            'pipelineData',
            'unassignedProductLeads'
        ));
    }

    /** Memindahkan prospek ke tahap lain dengan validasi alasan kalah. */
    public function moveStage(MoveStageRequest $request, ProductPipelineItem $item): JsonResponse|RedirectResponse
    {
        $this->authorize('moveItem', $item);

        $targetStage = ProductPipelineStage::findOrFail($request->integer('tahapan_id'));

        try {
            $updatedItem = $this->pipelineService->moveStage(
                $item,
                $targetStage,
                $request->user(),
                $request->validated()
            );

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Prospek berhasil dipindahkan ke tahap ' . $targetStage->nama,
                    'item_id' => $updatedItem->id,
                    'target_stage_id' => $targetStage->id,
                ]);
            }

            return back()->with('pesan_sukses', 'Prospek berhasil dipindahkan ke tahap ' . $targetStage->nama);
        } catch (Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('pesan_error', $e->getMessage());
        }
    }

    /** Menambahkan tahapan penjualan kustom baru untuk produk tanpa coding. */
    public function storeStage(StoreStageRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('manageStages', $product);

        $this->pipelineService->createCustomStage($product, $request->validated());

        return back()->with('pesan_sukses', 'Tahapan penjualan baru berhasil ditambahkan.');
    }

    /** Memperbarui nama atau aturan tahapan penjualan. */
    public function updateStage(UpdateStageRequest $request, ProductPipelineStage $stage): RedirectResponse
    {
        $this->authorize('manageStages', $stage->product);

        $this->pipelineService->updateStage($stage, $request->validated());

        return back()->with('pesan_sukses', 'Tahapan penjualan berhasil diperbarui.');
    }

    /** Menghapus tahapan dengan perlindungan data prospek di dalamnya. */
    public function deleteStage(Request $request, ProductPipelineStage $stage): RedirectResponse
    {
        $this->authorize('manageStages', $stage->product);

        $request->validate([
            'fallback_stage_id' => ['nullable', 'integer', 'exists:tahapan_penjualan_produk,id'],
        ]);

        $fallbackStage = $request->filled('fallback_stage_id')
            ? ProductPipelineStage::find($request->integer('fallback_stage_id'))
            : null;

        try {
            $this->pipelineService->deleteStage($stage, $fallbackStage);

            return back()->with('pesan_sukses', 'Tahapan penjualan berhasil dihapus.');
        } catch (Exception $e) {
            return back()->with('pesan_error', $e->getMessage());
        }
    }

    /** Mengatur ulang susunan urutan tahapan produk. */
    public function reorderStages(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $this->authorize('manageStages', $product);

        $request->validate([
            'stage_ids' => ['required', 'array'],
            'stage_ids.*' => ['integer', 'exists:tahapan_penjualan_produk,id'],
        ]);

        $this->pipelineService->reorderStages($product, $request->input('stage_ids'));

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Urutan tahapan berhasil diperbarui.']);
        }

        return back()->with('pesan_sukses', 'Urutan tahapan berhasil diperbarui.');
    }
}
