<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Support\ContactNormalizer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    /** Menampilkan halaman beranda publik sistem RazenFlow / Smart Service. */
    public function index(): View
    {
        $products = collect();

        if (Schema::hasTable('produk')) {
            $products = Product::where('status', 'active')
                ->with([
                    'brand',
                    'productType',
                    'variants' => fn ($query) => $query->where('status', 'available')->orderBy('harga', 'asc'),
                ])
                ->latest()
                ->take(6)
                ->get();
        }

        return view('landing.index', compact('products'));
    }

    /** Menampilkan halaman katalog seluruh produk dan solusi aktif. */
    public function allProducts(Request $request): View
    {
        $productTypes = collect();
        if (Schema::hasTable('tipe_produk')) {
            $productTypes = ProductType::orderBy('nama')->get();
        }

        $query = Product::where('status', 'active')
            ->with([
                'brand',
                'productType',
                'variants' => fn ($q) => $q->where('status', 'available')->orderBy('harga', 'asc'),
            ]);

        // Filter berdasarkan kategori tipe produk yang dipilih
        if ($request->filled('tipe')) {
            $query->whereHas('productType', function ($q) use ($request) {
                $q->where('slug', $request->query('tipe'));
            });
        }

        // Pencarian nama atau deskripsi produk
        if ($request->filled('cari')) {
            $keyword = trim((string) $request->query('cari'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        $products = $query->latest()->paginate(9)->withQueryString();

        return view('landing.semua-produk', compact('products', 'productTypes'));
    }

    /** Menampilkan rincian detail produk dan spesifikasi layanan bergaya Shopee. */
    public function show(Product $product): View
    {
        if ($product->status !== 'active') {
            abort(404, 'Produk tidak ditemukan atau belum aktif.');
        }

        $product->load([
            'productType.fields',
            'brand',
            'variants' => fn ($query) => $query->where('status', 'available')->orderBy('harga', 'asc'),
        ]);

        // Produk rekomendasi terkait dari tipe produk yang sama
        $relatedProducts = Product::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->where('tipe_produk_id', $product->tipe_produk_id)
            ->with([
                'brand',
                'productType',
                'variants' => fn ($q) => $q->where('status', 'available')->orderBy('harga', 'asc'),
            ])
            ->take(3)
            ->get();

        return view('landing.detail-produk', compact('product', 'relatedProducts'));
    }

    /** Menampilkan halaman Hubungi Kami tersendiri. */
    public function contact(): View
    {
        $brand = null;
        if (Schema::hasTable('merek')) {
            $brand = Brand::where('apakah_aktif', true)->first();
        }

        return view('landing.hubungi-kami', compact('brand'));
    }

    /** Memproses formulir pesan kontak dan konsultasi pengunjung. */
    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
            'subjek' => ['nullable', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'pesan.required' => 'Pesan atau pertanyaan wajib diisi.',
        ]);

        $normalizedPhone = ContactNormalizer::normalizePhone($validated['telepon']);
        $brandId = Brand::where('apakah_aktif', true)->value('id') ?? 1;

        // Catat sebagai prospek kontak masuk (inbound lead)
        $lead = Lead::where('telepon_ternormalisasi', $normalizedPhone)->first();
        $notes = 'Pesan Formulir Kontak [' . ($validated['subjek'] ?? 'Umum') . ']: ' . $validated['pesan'];

        if (! $lead) {
            Lead::create([
                'merek_id' => $brandId,
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'telepon' => $validated['telepon'],
                'telepon_ternormalisasi' => $normalizedPhone,
                'status' => 'new',
                'catatan' => $notes,
            ]);
        } else {
            $lead->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'catatan' => $lead->catatan ? ($lead->catatan . "\n---\n" . $notes) : $notes,
            ]);
        }

        return back()->with('status_kontak', 'Terima kasih atas pesan Anda! Tim PT. Razen Smart Service telah menerima permintaan Anda dan akan segera menghubungi Anda melalui WhatsApp atau Email.');
    }
}
