<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    /** Menampilkan halaman publik pengenalan sistem Smart Service. */
    public function index(): View
    {
        $products = collect();

        if (Schema::hasTable('produk')) {
            $products = Product::where('status', 'active')
                ->with([
                    'productType',
                    'variants' => fn ($query) => $query->where('status', 'available')->orderBy('harga', 'asc'),
                ])
                ->latest()
                ->take(8)
                ->get();
        }

        return view('landing.index', compact('products'));
    }

    /** Menampilkan rincian informasi publik produk aktif. */
    public function show(Product $product): View
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $product->load([
            'productType',
            'brand',
            'variants' => fn ($query) => $query->where('status', 'available')->orderBy('harga', 'asc'),
        ]);

        return view('landing.show', compact('product'));
    }
}
