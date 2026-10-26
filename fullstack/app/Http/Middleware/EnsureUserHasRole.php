<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /** Memeriksa otorisasi role pengguna internal sebelum mengakses rute. */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Pastikan pengguna sudah terautentikasi
        if (! $user) {
            return redirect()->guest(route('login'));
        }

        // Pastikan status akun pengguna aktif
        if (! $user->isActive()) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Sesi diakhiri.',
            ]);
        }

        // Pastikan pengguna memiliki salah satu dari lima role internal yang valid
        if (! $user->hasValidInternalRole()) {
            abort(403, 'Akses ditolak. Akun Anda tidak memiliki role internal yang valid.');
        }

        // Jika parameter role ditentukan, verifikasi kecocokan role pengguna
        if (! empty($roles) && ! $user->hasRole($roles)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
