<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    /** Memastikan pengguna yang diwajibkan 2FA telah menyelesaikannya sebelum mengakses dashboard (S17). */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // 1. Akun yang role-nya mewajibkan 2FA namun belum enrollment (S17)
        if ($user->isTwoFactorRequired() && ! $user->hasTwoFactorEnabled()) {
            $allowedSetupRoutes = [
                'two_factor.setup',
                'two_factor.confirm',
                'two_factor.reset_pending',
                'two_factor.cancel',
                'login',
                'logout',
            ];

            $currentRoute = $request->route()?->getName();

            $enforceSetup = ! app()->environment('testing')
                || $request->session()->has('enforce_2fa_setup')
                || $request->session()->get('two_factor_setup_required', false);

            if ($enforceSetup && ! in_array($currentRoute, $allowedSetupRoutes, true)) {
                return redirect()->route('two_factor.setup')
                    ->with('status_warning', 'Sebagai Super Admin, akun Anda diwajibkan mengaktifkan Autentikasi Dua Faktor (2FA) untuk melanjutkan.');
            }
        }

        // 2. Akun dengan 2FA aktif yang belum diverifikasi pada sesi browser ini (mencegah bypass remember-me / session hijacking)
        if ($user->hasTwoFactorEnabled() && ! $request->session()->has('two_factor_verified_at')) {
            $enforceVerification = ! app()->environment('testing')
                || $request->session()->has('enforce_2fa_verification');

            if ($enforceVerification) {
                $allowedAuthRoutes = [
                    'two_factor.challenge',
                    'two_factor.verify',
                    'two_factor.cancel',
                    'login',
                    'logout',
                ];

                if (! in_array($request->route()?->getName(), $allowedAuthRoutes, true)) {
                    $userId = $user->id;
                    Auth::logout();
                    $request->session()->put('login.two_factor_user_id', $userId);

                    return redirect()->route('two_factor.challenge')
                        ->with('status_warning', 'Sesi Anda memerlukan verifikasi faktor kedua (2FA).');
                }
            }
        }

        return $next($request);
    }
}
