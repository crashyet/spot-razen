<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    /** Pemetaan named route dashboard untuk masing-masing role internal. */
    protected const ROLE_DASHBOARD_ROUTES = [
        Role::SUPER_ADMIN->value => 'super_admin.dashboard',
        Role::MANAJER_PEMASARAN->value => 'manajer_pemasaran.dashboard',
        Role::STAF_RISET_DATA->value => 'staf_riset_data.dashboard',
        Role::STAF_CS_SALES->value => 'staf_cs_sales.dashboard',
        Role::DESAINER_KONTEN->value => 'desainer_konten.dashboard',
    ];

    /** Menampilkan halaman login internal sistem Smart Service. */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /** Memproses permintaan masuk (login) pengguna. */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        return $this->redirectBasedOnRole($user);
    }

    /** Memproses permintaan keluar (logout) pengguna melalui metode POST. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }

    /** Menentukan pengalihan dashboard yang aman berdasarkan role terverifikasi. */
    public function redirectBasedOnRole(User $user): RedirectResponse
    {
        $roleValue = (string) $user->role;
        $targetRouteName = self::ROLE_DASHBOARD_ROUTES[$roleValue] ?? null;

        // Jika named route dashboard role tersedia, arahkan ke route tersebut
        if ($targetRouteName && Route::has($targetRouteName)) {
            return redirect()->intended(route($targetRouteName));
        }

        // Solusi transisi aman jika rute dashboard role belum dibangun (Tahap 3)
        return redirect()->route('landing')->with('status', "Autentikasi berhasil sebagai {$user->name} ({$roleValue}). Dashboard role sedang dipersiapkan untuk Tahap 3.");
    }
}
