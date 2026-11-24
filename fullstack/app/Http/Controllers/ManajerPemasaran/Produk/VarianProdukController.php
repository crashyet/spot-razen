<?php

namespace App\Http\Controllers\ManajerPemasaran\Produk;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductVariant\StoreProductVariantRequest;
use App\Http\Requests\ProductVariant\UpdateProductVariantRequest;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VarianProdukController extends Controller
{
    /** Menampilkan daftar varian atau paket harga suatu produk. */
    public function index(Request $request, Product $product): View
    {
        $this->authorize('view', $product);

        $product->load(['brand', 'variants' => fn ($q) => $q->latest()]);

        return view('manajer_pemasaran.varian_produk.index', compact('product'));
    }

    /** Menampilkan formulir penambahan varian/paket baru (dialihkan ke modal pada indeks). */
    public function create(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        return redirect()->route('manajer_pemasaran.produk.varian.index', [$product, 'action' => 'create']);
    }

    /** Menyimpan data varian baru yang terhubung ke produk. */
    public function store(StoreProductVariantRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $validated = $request->validated();

        $variant = DB::transaction(function () use ($validated, $product, $request) {
            $variant = $product->variants()->create([
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'price' => $validated['price'],
                'valid_from' => $validated['valid_from'] ?? null,
                'valid_until' => $validated['valid_until'] ?? null,
                'quota' => $validated['quota'] !== null ? (int) $validated['quota'] : null,
                'special_conditions' => $validated['special_conditions'] ?? null,
                'tax_info' => $validated['tax_info'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            AuditLog::record(
                action: 'create_product_variant',
                auditable: $variant,
                description: "Menambahkan varian '{$variant->name}' (SKU: {$variant->sku}) pada produk {$product->name}",
                newValues: $variant->toArray()
            );

            return $variant;
        });

        return redirect()->route('manajer_pemasaran.produk.varian.index', $product)
            ->with('status', 'Varian produk berhasil ditambahkan.');
    }

    /** Menampilkan formulir edit varian produk (dialihkan ke modal pada indeks). */
    public function edit(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        if ((int) $variant->produk_id !== (int) $product->id) {
            abort(404, 'Varian tidak ditemukan untuk produk ini.');
        }

        $this->authorize('update', $variant);

        return redirect()->route('manajer_pemasaran.produk.varian.index', [$product, 'action' => 'edit', 'edit_id' => $variant->id]);
    }

    /** Memperbarui data varian/paket produk. */
    public function update(UpdateProductVariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        if ((int) $variant->produk_id !== (int) $product->id) {
            abort(404, 'Varian tidak ditemukan untuk produk ini.');
        }

        $this->authorize('update', $variant);

        $validated = $request->validated();
        $oldValues = $variant->toArray();

        DB::transaction(function () use ($validated, $variant, $request, $oldValues, $product) {
            $variant->update([
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'price' => $validated['price'],
                'valid_from' => $validated['valid_from'] ?? null,
                'valid_until' => $validated['valid_until'] ?? null,
                'quota' => $validated['quota'] !== null ? (int) $validated['quota'] : null,
                'special_conditions' => $validated['special_conditions'] ?? null,
                'tax_info' => $validated['tax_info'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            AuditLog::record(
                action: 'update_product_variant',
                auditable: $variant,
                description: "Memperbarui varian '{$variant->name}' pada produk {$product->name}",
                oldValues: $oldValues,
                newValues: $variant->fresh()->toArray()
            );
        });

        return redirect()->route('manajer_pemasaran.produk.varian.index', $product)
            ->with('status', 'Varian produk berhasil diperbarui.');
    }

    /** Menghapus varian secara aman jika belum terikat riwayat pemesanan masa depan. */
    public function destroy(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        if ((int) $variant->produk_id !== (int) $product->id) {
            abort(404, 'Varian tidak ditemukan untuk produk ini.');
        }

        $this->authorize('delete', $variant);

        $variantName = $variant->name;
        $oldValues = $variant->toArray();

        $variant->delete();

        AuditLog::record(
            action: 'delete_product_variant',
            auditable: $product,
            description: "Menghapus varian '{$variantName}' dari produk {$product->name}",
            oldValues: $oldValues
        );

        return redirect()->route('manajer_pemasaran.produk.varian.index', $product)
            ->with('status', 'Varian produk berhasil dihapus.');
    }
}
