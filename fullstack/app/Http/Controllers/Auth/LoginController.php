<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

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

    public function __construct(
        protected ?TwoFactorAuthenticationService $twoFactorService = null
    ) {
        $this->twoFactorService = $twoFactorService ?? app(TwoFactorAuthenticationService::class);
    }

    /** Menampilkan halaman login internal sistem Smart Service beserta modal 2FA jika aktif. */
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isFullyAuthenticated()) {
                return $this->redirectBasedOnRole($user);
            }

            // Jika Super Admin mewajibkan 2FA namun belum enrollment
            if ($user->isTwoFactorRequired() && ! $user->hasTwoFactorEnabled()) {
                $setupData = $this->prepareSetupData($user, $request);
                return view('auth.login', array_merge($setupData, [
                    'activeModal' => 'setup',
                ]));
            }

            // Jika Super Admin memiliki 2FA aktif namun belum verifikasi di sesi ini
            if ($user->hasTwoFactorEnabled() && ! $request->session()->has('two_factor_verified_at')) {
                $userId = $user->id;
                Auth::logout();
                $request->session()->put('login.two_factor_user_id', $userId);
                $request->session()->put('login.two_factor_challenged_at', now()->timestamp);

                return view('auth.login', [
                    'activeModal' => 'challenge',
                    'challengeEmail' => $user->email,
                ]);
            }
        }

        // Jika pengunjung menavigasi dari luar (misal klik 'Login' di navbar landing page)
        // bersihkan sisa sesi pending 2FA agar form login tampil bersih tanpa modal
        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '' && ! str_contains($referer, '/login') && ! str_contains($referer, '/two-factor')) {
            $request->session()->forget([
                'login.two_factor_user_id',
                'login.two_factor_setup_user_id',
                'login.two_factor_remember',
                'two_factor_pending_secret',
                'two_factor_setup_required',
                'login.two_factor_challenged_at',
            ]);
        }

        $activeModal = null;
        $modalData = [];

        // Jika browser di-refresh ketika 2FA challenge belum selesai (< 10 menit)
        if ($request->session()->has('login.two_factor_user_id')) {
            $challengedAt = $request->session()->get('login.two_factor_challenged_at');
            if ($challengedAt && (now()->timestamp - $challengedAt > 600)) {
                $request->session()->forget(['login.two_factor_user_id', 'login.two_factor_remember', 'login.two_factor_challenged_at']);
            } else {
                $userId = $request->session()->get('login.two_factor_user_id');
                $user = User::find($userId);
                if ($user && $user->hasTwoFactorEnabled()) {
                    $activeModal = 'challenge';
                    $modalData = [
                        'challengeEmail' => $user->email,
                    ];
                } else {
                    $request->session()->forget(['login.two_factor_user_id', 'login.two_factor_remember', 'login.two_factor_challenged_at']);
                }
            }
        }
        // Jika browser di-refresh ketika setup 2FA belum selesai (< 10 menit)
        elseif ($request->session()->has('login.two_factor_setup_user_id')) {
            $challengedAt = $request->session()->get('login.two_factor_challenged_at');
            if ($challengedAt && (now()->timestamp - $challengedAt > 600)) {
                $request->session()->forget(['login.two_factor_setup_user_id', 'login.two_factor_remember', 'two_factor_pending_secret', 'login.two_factor_challenged_at']);
            } else {
                $userId = $request->session()->get('login.two_factor_setup_user_id');
                $user = User::find($userId);
                if ($user && ! $user->hasTwoFactorEnabled()) {
                    $activeModal = 'setup';
                    $modalData = $this->prepareSetupData($user, $request);
                } else {
                    $request->session()->forget(['login.two_factor_setup_user_id', 'login.two_factor_remember', 'two_factor_pending_secret', 'login.two_factor_challenged_at']);
                }
            }
        }

        return view('auth.login', array_merge($modalData, [
            'activeModal' => $activeModal,
        ]));
    }

    /** Memproses permintaan masuk (login) pengguna dengan proteksi 2FA (S17). */
    public function login(LoginRequest $request): Response
    {
        $user = $request->validateCredentials();

        // S17: Jika akun memiliki 2FA aktif, tahan sesi dan tampilkan modal challenge
        if ($user->hasTwoFactorEnabled()) {
            $request->session()->put('login.two_factor_user_id', $user->id);
            $request->session()->put('login.two_factor_remember', $request->boolean('remember'));
            $request->session()->put('login.two_factor_challenged_at', now()->timestamp);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'two_factor_challenge',
                    'email' => $user->email,
                    'message' => 'Verifikasi dua faktor diperlukan.',
                ]);
            }

            return redirect()->route('two_factor.challenge');
        }

        // S17: Jika role Super Admin mewajibkan 2FA namun belum diaktifkan
        if ($user->isTwoFactorRequired() && ! $user->hasTwoFactorEnabled()) {
            $request->session()->put('login.two_factor_setup_user_id', $user->id);
            $request->session()->put('login.two_factor_remember', $request->boolean('remember'));
            $request->session()->put('login.two_factor_challenged_at', now()->timestamp);
            $setupData = $this->prepareSetupData($user, $request);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'two_factor_setup',
                    'email' => $user->email,
                    'qr_code_svg' => $setupData['setupQrCodeSvg'],
                    'manual_key' => $setupData['setupSecret'],
                    'message' => 'Sebagai Super Admin, akun Anda diwajibkan mengaktifkan 2FA.',
                ]);
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            $request->session()->put('two_factor_setup_required', true);

            return redirect()->route('two_factor.setup')
                ->with('status_warning', 'Sebagai Super Admin, akun Anda diwajibkan mengaktifkan Autentikasi Dua Faktor (2FA) untuk melanjutkan.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditLog::record('auth_login_success', $user, "Pengguna {$user->email} berhasil masuk ke sistem.", null, [
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'redirect' => $this->getTargetUrlForRole($user),
            ]);
        }

        return $this->redirectBasedOnRole($user);
    }

    /** Membatalkan proses verifikasi atau setup 2FA dan membersihkan sesi sementara. */
    public function cancelTwoFactor(Request $request): Response
    {
        $request->session()->forget([
            'login.two_factor_user_id',
            'login.two_factor_setup_user_id',
            'login.two_factor_remember',
            'two_factor_pending_secret',
            'two_factor_setup_required',
            'login.two_factor_challenged_at',
        ]);

        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'cancelled',
                'redirect' => route('login'),
            ]);
        }

        return redirect()->route('login');
    }

    /** Memproses permintaan keluar (logout) pengguna melalui metode POST. */
    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('auth_logout', $user, "Pengguna {$user->email} telah keluar dari sistem.");
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }

    /** Mendapatkan URL tujuan berdasarkan role pengguna. */
    public function getTargetUrlForRole(User $user): string
    {
        $roleValue = $user->role instanceof Role ? $user->role->value : (string) $user->role;
        $targetRouteName = self::ROLE_DASHBOARD_ROUTES[$roleValue] ?? null;

        if ($targetRouteName && Route::has($targetRouteName)) {
            return route($targetRouteName);
        }

        return route('landing');
    }

    /** Menentukan pengalihan dashboard yang aman berdasarkan role terverifikasi. */
    public function redirectBasedOnRole(User $user): RedirectResponse
    {
        $targetUrl = $this->getTargetUrlForRole($user);

        if ($targetUrl === route('landing')) {
            return redirect()->route('landing')->with('status', "Autentikasi berhasil sebagai {$user->name} ({$user->role}). Dashboard role sedang dipersiapkan untuk Tahap 3.");
        }

        $intended = session()->get('url.intended');
        if ($intended && $intended !== route('landing') && $intended !== url('/') && ! str_ends_with($intended, '/login')) {
            return redirect()->intended($targetUrl);
        }

        session()->forget('url.intended');

        return redirect()->to($targetUrl);
    }

    /** Menyiapkan data SVG kode QR dan secret untuk setup 2FA lokal. */
    protected function prepareSetupData(User $user, Request $request): array
    {
        $secret = $request->session()->get('two_factor_pending_secret');
        if (! $secret) {
            $secret = $this->twoFactorService->generateSecretKey();
            $request->session()->put('two_factor_pending_secret', $secret);
        }
        $otpAuthUrl = $this->twoFactorService->getOtpAuthUrl($user, $secret);
        $qrCodeSvg = $this->twoFactorService->getQrCodeSvg($otpAuthUrl);

        return [
            'setupSecret' => $secret,
            'setupQrCodeSvg' => $qrCodeSvg,
            'setupEmail' => $user->email,
        ];
    }
}
