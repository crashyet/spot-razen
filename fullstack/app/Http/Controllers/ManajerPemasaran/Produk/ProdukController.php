<?php

namespace App\Http\Controllers\ManajerPemasaran\Produk;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    /** Menampilkan daftar master produk dengan filter brand dan status. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $accessibleBrandIds = $user->isSuperAdmin()
            ? Brand::pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = Product::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'productType', 'owner'])
            ->withCount('variants')
            ->latest();

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->input('brand_id'));
        }

        if ($request->filled('product_type_id')) {
            $query->where('tipe_produk_id', $request->input('product_type_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('target_pasar', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12)->withQueryString();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $productTypes = ProductType::active()->with('fields')->orderBy('nama')->get();
        $types = $productTypes;
        $owners = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        return view('manajer_pemasaran.produk.index', compact('products', 'brands', 'productTypes', 'types', 'owners'));
    }

    /** Menampilkan formulir pembuatan produk baru. */
    public function create(Request $request): View
    {
        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $productTypes = ProductType::active()->with('fields')->orderBy('nama')->get();

        // Pengguna aktif yang relevan sebagai penanggung jawab produk
        $owners = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        return view('manajer_pemasaran.produk.create', compact('brands', 'productTypes', 'owners'));
    }

    /** Menyimpan data master produk baru. */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($validated, $request) {
            $slugBase = Str::slug($validated['name']);
            $slug = $slugBase;
            $counter = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = "{$slugBase}-{$counter}";
                $counter++;
            }

            // Normalisasi FAQ jika diisi
            $rawFaq = $validated['faq'] ?? $request->input('faq') ?? $request->input('faqs');
            $faq = null;
            if (! empty($rawFaq) && is_array($rawFaq)) {
                $faq = array_values(array_filter($rawFaq, fn ($item) => ! empty($item['question']) && ! empty($item['answer'])));
            }

            $brandId = (int) ($validated['merek_id'] ?? $validated['brand_id']);
            $product = Product::create([
                'merek_id' => $brandId,
                'product_type_id' => $validated['product_type_id'],
                'owner_id' => $validated['owner_id'] ?? null,
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'target_market' => $validated['target_market'] ?? null,
                'service_area' => $validated['service_area'] ?? null,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'bahasa_aktif' => $validated['bahasa_aktif'] ?? ['id'],
                'faq' => $faq,
                'custom_field_values' => $validated['custom_fields'] ?? null,
                'status' => $validated['status'],
            ]);

            AuditLog::record(
                action: 'create_product',
                auditable: $product,
                description: "Membuat master produk: {$product->name} (Brand: {$product->brand?->name}, Status: {$product->status})",
                newValues: $product->toArray()
            );

            return $product;
        });

        return redirect()->route('manajer_pemasaran.produk.show', $product)
            ->with('status', 'Master produk berhasil disimpan.');
    }

    /** Menampilkan detail lengkap produk, nilai field dinamis, dan varian. */
    public function show(Request $request, Product $produk): View
    {
        $this->authorize('view', $produk);

        $produk->load(['brand', 'productType.fields', 'owner', 'variants', 'campaigns', 'knowledgeDocuments']);
        $missingFields = $produk->missingRequiredFields();

        return view('manajer_pemasaran.produk.show', compact('produk', 'missingFields'));
    }

    /** Menampilkan formulir edit produk. */
    public function edit(Request $request, Product $produk): View
    {
        $this->authorize('update', $produk);

        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $productTypes = ProductType::with('fields')->orderBy('nama')->get();
        $owners = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        $produk->load(['productType.fields']);

        return view('manajer_pemasaran.produk.edit', compact('produk', 'brands', 'productTypes', 'owners'));
    }

    /** Memperbarui data produk dan nilai atribut dinamisnya. */
    public function update(UpdateProductRequest $request, Product $produk): RedirectResponse
    {
        $this->authorize('update', $produk);

        $validated = $request->validated();
        $oldValues = $produk->toArray();

        DB::transaction(function () use ($validated, $produk, $oldValues, $request) {
            $faq = $produk->faq;
            if ($request->has('faq') || $request->has('faqs')) {
                $rawFaq = $validated['faq'] ?? $request->input('faq') ?? $request->input('faqs');
                $faq = (! empty($rawFaq) && is_array($rawFaq))
                    ? array_values(array_filter($rawFaq, fn ($item) => ! empty($item['question']) && ! empty($item['answer'])))
                    : null;
            }

            $produk->update([
                'merek_id' => $validated['brand_id'],
                'product_type_id' => $validated['product_type_id'],
                'owner_id' => $validated['owner_id'] ?? null,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'target_market' => $validated['target_market'] ?? null,
                'service_area' => $validated['service_area'] ?? null,
                'terms_conditions' => $validated['terms_conditions'] ?? null,
                'bahasa_aktif' => $validated['bahasa_aktif'] ?? $produk->bahasa_aktif,
                'faq' => $faq,
                'custom_field_values' => $validated['custom_fields'] ?? null,
                'status' => $validated['status'],
            ]);

            AuditLog::record(
                action: 'update_product',
                auditable: $produk,
                description: "Memperbarui master produk: {$produk->name}",
                oldValues: $oldValues,
                newValues: $produk->fresh()->toArray()
            );
        });

        return redirect()->route('manajer_pemasaran.produk.show', $produk)
            ->with('status', 'Data produk berhasil diperbarui.');
    }
}
