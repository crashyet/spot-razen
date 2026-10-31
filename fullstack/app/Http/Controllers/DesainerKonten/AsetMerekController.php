<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Http\Requests\DesainerKonten\StoreBrandAssetRequest;
use App\Http\Requests\DesainerKonten\UpdateBrandAssetRequest;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AsetMerekController extends Controller
{
    use AuthorizesRequests;

    /** Menampilkan daftar aset merek berdasarkan wewenang akses multi-brand. */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', BrandAsset::class);

        $user = $request->user();
        $accessibleBrandIds = $user->accessibleBrands()->pluck('merek.id')->all();

        $query = BrandAsset::with(['brand', 'product', 'productType'])
            ->whereIn('merek_id', $accessibleBrandIds);

        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->integer('merek_id'));
        }

        if ($request->filled('tipe_aset')) {
            $query->where('tipe_aset', $request->input('tipe_aset'));
        }

        if ($request->filled('status')) {
            $query->where('apakah_aktif', $request->input('status') === 'aktif');
        }

        if ($request->filled('pencarian')) {
            $keyword = '%' . $request->input('pencarian') . '%';
            $query->where('nama_aset', 'like', $keyword);
        }

        $assets = $query->latest()->paginate(12)->withQueryString();
        $brands = $user->accessibleBrands()->get();
        $productTypes = ProductType::where('apakah_aktif', true)->get();
        $products = Product::whereIn('merek_id', $brands->pluck('id'))->get();

        // Ambil data aset sasaran edit jika berada di luar halaman pagination aktif (U15)
        $targetEditAsset = null;
        $editId = $request->input('edit_id') ?: old('_edit_id');
        if ($editId) {
            $targetEditAsset = BrandAsset::with(['brand', 'product', 'productType'])
                ->whereIn('merek_id', $accessibleBrandIds)
                ->find($editId);
        }

        return view('desainer_konten.aset_merek.index', compact('assets', 'brands', 'productTypes', 'products', 'targetEditAsset'));
    }

    /** Menampilkan form pembuatan aset merek baru via modal pada daftar aset. */
    public function create(Request $request): RedirectResponse
    {
        $this->authorize('create', BrandAsset::class);

        return redirect()->route('desainer_konten.aset_merek.index', ['action' => 'create']);
    }

    /** Menyimpan aset merek baru ke penyimpanan dan basis data. */
    public function store(StoreBrandAssetRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $jalurBerkas = null;

        if ($request->hasFile('berkas')) {
            $jalurBerkas = $this->simpanBerkasAset($request->file('berkas'), $validated['merek_id']);
        }

        $muatanAturan = $this->prosesMuatanAturan($validated['muatan_aturan'] ?? null);

        BrandAsset::create([
            'merek_id' => $validated['merek_id'],
            'tipe_produk_id' => $validated['tipe_produk_id'] ?? null,
            'produk_id' => $validated['produk_id'] ?? null,
            'nama_aset' => $validated['nama_aset'],
            'tipe_aset' => $validated['tipe_aset'],
            'jalur_berkas' => $jalurBerkas,
            'kode_warna_hex' => $validated['kode_warna_hex'] ?? null,
            'muatan_aturan' => $muatanAturan,
            'apakah_aktif' => $request->boolean('apakah_aktif', true),
            'dibuat_oleh_id' => $request->user()->id,
        ]);

        return redirect()->route('desainer_konten.aset_merek.index')
            ->with('pesan_sukses', 'Aset merek berhasil ditambahkan.');
    }

    /** Menampilkan detail aset merek dan pratinjau. */
    public function show(BrandAsset $asset): View
    {
        $this->authorize('view', $asset);

        $asset->load(['brand', 'product', 'productType', 'creator']);

        return view('desainer_konten.aset_merek.show', compact('asset'));
    }

    /** Menampilkan form penyuntingan metadata aset merek via modal pada daftar aset. */
    public function edit(BrandAsset $asset, Request $request): RedirectResponse
    {
        $this->authorize('update', $asset);

        return redirect()->route('desainer_konten.aset_merek.index', [
            'action' => 'edit',
            'edit_id' => $asset->id,
        ]);
    }

    /** Memperbarui metadata dan berkas aset merek. */
    public function update(UpdateBrandAssetRequest $request, BrandAsset $asset): RedirectResponse
    {
        $validated = $request->validated();
        $data = [
            'nama_aset' => $validated['nama_aset'],
            'tipe_produk_id' => $validated['tipe_produk_id'] ?? null,
            'produk_id' => $validated['produk_id'] ?? null,
            'kode_warna_hex' => $validated['kode_warna_hex'] ?? $asset->kode_warna_hex,
            'apakah_aktif' => $request->boolean('apakah_aktif', $asset->apakah_aktif),
        ];

        if ($request->hasFile('berkas')) {
            if ($asset->jalur_berkas && Storage::disk('public')->exists($asset->jalur_berkas)) {
                Storage::disk('public')->delete($asset->jalur_berkas);
            }
            $data['jalur_berkas'] = $this->simpanBerkasAset($request->file('berkas'), $asset->merek_id);
        }

        if (isset($validated['muatan_aturan'])) {
            $data['muatan_aturan'] = $this->prosesMuatanAturan($validated['muatan_aturan']);
        }

        $asset->update($data);

        return redirect()->route('desainer_konten.aset_merek.show', $asset)
            ->with('pesan_sukses', 'Aset merek berhasil diperbarui.');
    }

    /** Mengunduh berkas aset secara aman dengan validasi otorisasi merek. */
    public function download(BrandAsset $asset): BinaryFileResponse|RedirectResponse
    {
        $this->authorize('view', $asset);

        if (! $asset->jalur_berkas || ! Storage::disk('public')->exists($asset->jalur_berkas)) {
            return back()->with('pesan_error', 'Berkas fisik aset tidak ditemukan di penyimpanan server.');
        }

        $path = Storage::disk('public')->path($asset->jalur_berkas);

        return response()->download($path, basename($asset->jalur_berkas), [
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'",
        ]);
    }

    /** Mengubah status aktif / arsip aset merek. */
    public function toggleStatus(BrandAsset $asset): RedirectResponse
    {
        $this->authorize('update', $asset);

        $asset->update(['apakah_aktif' => ! $asset->apakah_aktif]);

        $statusTeks = $asset->apakah_aktif ? 'diaktifkan kembali' : 'diarsipkan';

        return back()->with('pesan_sukses', "Aset merek berhasil {$statusTeks}.");
    }

    /** Menghapus aset merek jika tidak lagi digunakan. */
    public function destroy(BrandAsset $asset): RedirectResponse
    {
        $this->authorize('delete', $asset);

        if ($asset->jalur_berkas && Storage::disk('public')->exists($asset->jalur_berkas)) {
            Storage::disk('public')->delete($asset->jalur_berkas);
        }

        $asset->delete();

        return redirect()->route('desainer_konten.aset_merek.index')
            ->with('pesan_sukses', 'Aset merek berhasil dihapus.');
    }

    /** Menyimpan berkas fisik ke disk public dengan sanitasi dan verifikasi tepercaya (S03). */
    private function simpanBerkasAset(\Illuminate\Http\UploadedFile $file, int $merekId): string
    {
        return app(\App\Services\AssetSecurityService::class)->validateAndStore($file, "brand_assets/{$merekId}", 'public');
    }

    /** Menormalkan struktur muatan aturan kepatuhan klaim (MP-08). */
    private function prosesMuatanAturan(?array $input): ?array
    {
        if (! $input) {
            return null;
        }

        $klaim = is_string($input['klaim_terlarang'] ?? null)
            ? array_filter(array_map('trim', explode("\n", $input['klaim_terlarang'])))
            : ($input['klaim_terlarang'] ?? []);

        $teks = is_string($input['teks_wajib'] ?? null)
            ? array_filter(array_map('trim', explode("\n", $input['teks_wajib'])))
            : ($input['teks_wajib'] ?? []);

        return [
            'klaim_terlarang' => array_values($klaim),
            'teks_wajib' => array_values($teks),
            'nomor_izin' => $input['nomor_izin'] ?? null,
        ];
    }
}
