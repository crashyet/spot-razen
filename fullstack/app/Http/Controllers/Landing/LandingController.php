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
        // Bersihkan sisa sesi pending 2FA jika pengunjung adalah guest
        if (! \Illuminate\Support\Facades\Auth::check()) {
            session()->forget([
                'login.two_factor_user_id',
                'login.two_factor_setup_user_id',
                'login.two_factor_remember',
                'two_factor_pending_secret',
                'two_factor_setup_required',
                'login.two_factor_challenged_at',
            ]);
        }

        $products = collect();
        $productTypes = collect();
        $featuredProducts = collect();

        if (Schema::hasTable('produk')) {
            $products = Product::where('status', 'active')
                ->with([
                    'brand',
                    'productType',
                    'variants' => fn ($query) => $query->where('status', 'available')->orderBy('harga', 'asc'),
                ])
                ->orderBy('id', 'asc')
                ->take(5)
                ->get();

            $featuredProducts = $products->take(6);
        }

        if (Schema::hasTable('tipe_produk')) {
            $productTypes = ProductType::query()
                ->where('apakah_aktif', true)
                ->whereHas('products', fn ($q) => $q->where('status', 'active'))
                ->orderBy('nama')
                ->get();
        }

        return view('landing.index', compact('products', 'productTypes', 'featuredProducts'));
    }

    /** Menampilkan halaman Tentang Kami tersendiri. */
    public function about(): View
    {
        return view('landing.tentang-kami');
    }

    /** Menampilkan halaman katalog seluruh produk dan solusi aktif. */
    public function allProducts(Request $request): View
    {
        $productTypes = collect();
        if (Schema::hasTable('tipe_produk')) {
            $productTypes = ProductType::query()
                ->where('apakah_aktif', true)
                ->whereHas('products', fn ($q) => $q->where('status', 'active'))
                ->orderBy('nama')
                ->get();
        }

        $query = Product::where('status', 'active')
            ->with([
                'brand',
                'productType',
                'variants' => fn ($q) => $q->where('status', 'available')->orderBy('harga', 'asc'),
            ]);

        // Filter berdasarkan kategori tipe produk yang dipilih (konsistensi parameter D01)
        $tipeInput = $request->query('tipe', $request->query('type'));
        if (!empty($tipeInput)) {
            $query->where(function ($q) use ($tipeInput) {
                if (is_numeric($tipeInput)) {
                    $q->where('tipe_produk_id', (int) $tipeInput);
                } else {
                    $q->whereHas('productType', fn ($sub) => $sub->where('slug', $tipeInput));
                }
            });
        }

        // Pencarian nama atau deskripsi produk (konsistensi parameter D01)
        $keywordInput = $request->query('cari', $request->query('q'));
        if (!empty($keywordInput)) {
            $keyword = trim((string) $keywordInput);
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
            'variants' => fn ($query) => $query->orderBy('harga', 'asc'),
            'knowledgeDocuments',
        ]);

        // Rekomendasi solusi terkait relevan: prioritaskan kategori/tipe produk yang sama
        $relatedProducts = collect();
        if ($product->tipe_produk_id) {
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
        }

        // Jika belum ada dalam kategori sama, gunakan keterkaitan fungsional domain yang terbukti
        if ($relatedProducts->isEmpty()) {
            $functionalClusters = [
                'digital' => ['strategi-digital-marketing', 'pengembangan-aplikasi-kustom'],
                'armada_logistik' => ['sewa-rental-alat-berat', 'rental-transportasi-kendaraan'],
            ];

            $matchedSlugs = [];
            foreach ($functionalClusters as $cluster) {
                if (in_array($product->slug, $cluster, true)) {
                    $matchedSlugs = array_values(array_diff($cluster, [$product->slug]));
                    break;
                }
            }

            if (!empty($matchedSlugs)) {
                $relatedProducts = Product::where('status', 'active')
                    ->whereIn('slug', $matchedSlugs)
                    ->with([
                        'brand',
                        'productType',
                        'variants' => fn ($q) => $q->where('status', 'available')->orderBy('harga', 'asc'),
                    ])
                    ->take(3)
                    ->get();
            }
        }

        // Ambil FAQ resmi produk (MP-04)
        $faqList = $product->faq_list;

        // Ambil berkas dokumen brosur PDF resmi jika tersedia (MP-04)
        $publicBrochure = $product->knowledgeDocuments
            ?->filter(fn ($doc) => strtolower((string) $doc->tipe_dokumen) === 'pdf' || str_contains((string) $doc->tipe_mime, 'pdf'))
            ?->first();

        return view('landing.detail-produk', compact('product', 'relatedProducts', 'faqList', 'publicBrochure'));
    }

    /** Mengalihkan URL lama kontak ke section Hubungi Kami di Landing Page (301 Permanent Redirect). */
    public function contact(): RedirectResponse
    {
        return redirect()->to(route('landing') . '#hubungi-kami', 301);
    }

    /** Memproses formulir pesan kontak dan konsultasi pengunjung. */
    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:25'],
            'subjek' => ['nullable', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'pesan.required' => 'Pesan atau pertanyaan wajib diisi.',
        ]);

        $normalizedPhone = !empty($validated['telepon']) ? ContactNormalizer::normalizePhone($validated['telepon']) : null;
        $normalizedEmail = ContactNormalizer::normalizeEmail($validated['email']);
        $brandId = Brand::where('apakah_aktif', true)->value('id') ?? 1;

        $notes = 'Pesan Formulir Kontak [' . ($validated['subjek'] ?? 'Umum') . ']: ' . $validated['pesan'];

        // R04: Isolasi brand & cegah penimpaan profil existing berdasarkan input anonim
        $lead = Lead::where('merek_id', $brandId)
            ->where(function ($q) use ($normalizedPhone, $normalizedEmail) {
                if ($normalizedPhone) {
                    $q->where('telepon_ternormalisasi', $normalizedPhone);
                }
                if ($normalizedEmail) {
                    $q->orWhere('email', $normalizedEmail);
                }
            })
            ->first();

        if (! $lead) {
            $lead = Lead::create([
                'merek_id' => $brandId,
                'nama' => $validated['nama'],
                'email' => $normalizedEmail,
                'telepon' => $validated['telepon'] ?? null,
                'telepon_ternormalisasi' => $normalizedPhone,
                'status' => 'new',
                'catatan' => $notes,
                'whatsapp_consent_status' => 'unverified',
                'email_consent_status' => 'unverified',
            ]);
        } else {
            // Jangan menimpa identitas profil lama, cukup tambahkan riwayat pesan kontak
            $lead->catatan = $lead->catatan ? ($lead->catatan . "\n---\n" . $notes) : $notes;
            $lead->save();
        }

        // Catat asal data secara resmi (LeadSource)
        \App\Models\LeadSource::create([
            'merek_id' => $brandId,
            'lead_id' => $lead->id,
            'source_type' => 'contact_form',
            'reference_name' => 'Formulir Kontak Publik',
            'notes' => 'Pesan masuk: ' . ($validated['subjek'] ?? 'Konsultasi Layanan'),
            'acquired_at' => now(),
        ]);

        $pesanSukses = 'Terima kasih atas pesan Anda! Tim operasional kami telah menerima permintaan Anda dan akan segera menghubungi Anda.';

        // D02: Sediakan flash message dengan kunci 'success' dan 'status_kontak' untuk kompatibilitas tampilan
        return redirect()->to(route('landing') . '#hubungi-kami')
            ->with('success', $pesanSukses)
            ->with('status_kontak', $pesanSukses);
    }
}
