<?php

namespace App\Http\Middleware;

use App\Models\Brand;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanAccessBrand
{
    /** Memeriksa izin akses pengguna terhadap brand pada parameter rute. */
    public function handle(Request $request, Closure $next, string $parameterName = 'brand'): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        // Pengambilan parameter brand dari route (bisa berupa model instance, slug, atau id)
        $brandParam = $request->route($parameterName);

        if (! $brandParam) {
            return $next($request);
        }

        $brand = $brandParam instanceof Brand
            ? $brandParam
            : Brand::where('slug', $brandParam)->orWhere('id', $brandParam)->first();

        if (! $brand) {
            abort(404, 'Brand tidak ditemukan.');
        }

        if (! $user->canAccessBrand($brand)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses data brand ini.');
        }

        return $next($request);
    }
}
