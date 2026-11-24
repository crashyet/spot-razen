<?php

namespace App\Http\Controllers\SuperAdmin\TipeProduk;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductType\StoreProductTypeRequest;
use App\Http\Requests\ProductType\UpdateProductTypeRequest;
use App\Models\AuditLog;
use App\Models\ProductType;
use App\Models\ProductTypeField;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TipeProdukController extends Controller
{
    /** Menampilkan daftar tipe produk dinamis. */
    public function index(Request $request): View
    {
        $query = ProductType::with('fields')->withCount(['fields', 'products'])->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('apakah_aktif', $request->input('status') === 'active');
        }

        $productTypes = $query->paginate(12)->withQueryString();
        $tipeProdukList = $productTypes;

        return view('super_admin.tipe_produk.index', compact('productTypes', 'tipeProdukList'));
    }

    /** Menampilkan formulir penambahan tipe produk baru (dialihkan ke modal pada indeks). */
    public function create(): RedirectResponse
    {
        return redirect()->route('super_admin.tipe_produk.index', ['action' => 'create']);
    }

    /** Menyimpan data tipe produk dan definisi field dinamis baru. */
    public function store(StoreProductTypeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $tipeProduk = DB::transaction(function () use ($validated, $request) {
            $slugBase = Str::slug($validated['name']);
            $slug = $slugBase;
            $counter = 1;
            while (ProductType::where('slug', $slug)->exists()) {
                $slug = "{$slugBase}-{$counter}";
                $counter++;
            }

            $productType = ProductType::create([
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if (! empty($validated['fields'])) {
                foreach ($validated['fields'] as $index => $fieldData) {
                    if (empty($fieldData['name']) || empty($fieldData['field_key'])) {
                        continue;
                    }

                    $options = null;
                    if (! empty($fieldData['options'])) {
                        $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $fieldData['options']))));
                    }

                    ProductTypeField::create([
                        'product_type_id' => $productType->id,
                        'name' => $fieldData['name'],
                        'field_key' => Str::slug($fieldData['field_key'], '_'),
                        'input_type' => $fieldData['input_type'],
                        'is_required' => ! empty($fieldData['is_required']),
                        'sort_order' => (int) ($fieldData['sort_order'] ?? $index),
                        'options' => $options,
                        'usage_purposes' => $fieldData['usage_purposes'] ?? ['profil_produk'],
                    ]);
                }
            }

            AuditLog::record(
                action: 'create_product_type',
                auditable: $productType,
                description: "Menambahkan tipe produk baru: {$productType->name}",
                newValues: $productType->load('fields')->toArray()
            );

            return $productType;
        });

        return redirect()->route('super_admin.tipe_produk.show', $tipeProduk)
            ->with('status', 'Tipe produk berhasil dibuat.');
    }

    /** Menampilkan detail tipe produk dan konfigurasi field khususnya. */
    public function show(ProductType $tipe_produk): View
    {
        $tipe_produk->load(['fields', 'products.brand']);

        return view('super_admin.tipe_produk.show', compact('tipe_produk'));
    }

    /** Menampilkan formulir edit tipe produk (dialihkan ke modal pada indeks). */
    public function edit(ProductType $tipe_produk): RedirectResponse
    {
        return redirect()->route('super_admin.tipe_produk.index', ['action' => 'edit', 'edit_slug' => $tipe_produk->slug]);
    }

    /** Memperbarui tipe produk dan definisi field dinamis secara non-destruktif terhadap data produk tersimpan. */
    public function update(UpdateProductTypeRequest $request, ProductType $tipe_produk): RedirectResponse
    {
        $validated = $request->validated();
        $oldValues = $tipe_produk->load('fields')->toArray();

        DB::transaction(function () use ($validated, $request, $tipe_produk, $oldValues) {
            $tipe_produk->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $submittedFieldIds = [];

            if (! empty($validated['fields'])) {
                foreach ($validated['fields'] as $index => $fieldData) {
                    if (empty($fieldData['name']) || empty($fieldData['field_key'])) {
                        continue;
                    }

                    $options = null;
                    if (! empty($fieldData['options'])) {
                        $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $fieldData['options']))));
                    }

                    $fieldKey = Str::slug($fieldData['field_key'], '_');

                    if (! empty($fieldData['id'])) {
                        $field = $tipe_produk->fields()->find($fieldData['id']);
                        if ($field) {
                            $field->update([
                                'name' => $fieldData['name'],
                                'field_key' => $fieldKey,
                                'input_type' => $fieldData['input_type'],
                                'is_required' => ! empty($fieldData['is_required']),
                                'sort_order' => (int) ($fieldData['sort_order'] ?? $index),
                                'options' => $options,
                                'usage_purposes' => $fieldData['usage_purposes'] ?? ['profil_produk'],
                            ]);
                            $submittedFieldIds[] = $field->id;
                            continue;
                        }
                    }

                    $newField = ProductTypeField::create([
                        'tipe_produk_id' => $tipe_produk->id,
                        'name' => $fieldData['name'],
                        'field_key' => $fieldKey,
                        'input_type' => $fieldData['input_type'],
                        'is_required' => ! empty($fieldData['is_required']),
                        'sort_order' => (int) ($fieldData['sort_order'] ?? $index),
                        'options' => $options,
                        'usage_purposes' => $fieldData['usage_purposes'] ?? ['profil_produk'],
                    ]);
                    $submittedFieldIds[] = $newField->id;
                }
            }

            // Hapus field yang dihilangkan dari form definisi
            $tipe_produk->fields()
                ->whereNotIn('id', $submittedFieldIds)
                ->delete();

            AuditLog::record(
                action: 'update_product_type',
                auditable: $tipe_produk,
                description: "Memperbarui konfigurasi tipe produk: {$tipe_produk->name}",
                oldValues: $oldValues,
                newValues: $tipe_produk->fresh()->load('fields')->toArray()
            );
        });

        return redirect()->route('super_admin.tipe_produk.show', $tipe_produk)
            ->with('status', 'Konfigurasi tipe produk berhasil diperbarui.');
    }

    /** Mengubah status aktif/nonaktif tipe produk. */
    public function toggleStatus(ProductType $tipe_produk): RedirectResponse
    {
        $oldStatus = $tipe_produk->is_active;
        $tipe_produk->update(['is_active' => ! $oldStatus]);

        AuditLog::record(
            action: 'toggle_product_type_status',
            auditable: $tipe_produk,
            description: "Mengubah status tipe produk {$tipe_produk->name} menjadi " . ($tipe_produk->is_active ? 'Aktif' : 'Nonaktif'),
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $tipe_produk->is_active]
        );

        return back()->with('status', 'Status tipe produk berhasil diperbarui.');
    }
}
