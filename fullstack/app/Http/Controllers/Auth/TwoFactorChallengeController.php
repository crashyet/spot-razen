<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorChallengeController extends Controller
{
    public function __construct(
        protected TwoFactorAuthenticationService $twoFactorService
    ) {}

    /** Menampilkan tantangan 2FA; dialihkan ke modal pada halaman Login (S17). */
    public function show(Request $request): \Illuminate\Contracts\View\View|RedirectResponse
    {
        $userId = $request->session()->get('login.two_factor_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        /** @var User|null $user */
        $user = User::find($userId);
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            $request->session()->forget(['login.two_factor_user_id', 'login.two_factor_remember']);
            return redirect()->route('login');
        }

        return view('auth.login', [
            'activeModal' => 'challenge',
            'challengeEmail' => $user->email,
        ]);
    }

    /** Memverifikasi kode TOTP atau kode pemulihan sekali pakai (S17). */
    public function verify(Request $request): Response
    {
        $userId = $request->session()->get('login.two_factor_user_id');
        if (! $userId) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi autentikasi telah berakhir. Silakan login kembali.'], 401);
            }
            return redirect()->route('login');
        }

        /** @var User|null $user */
        $user = User::find($userId);
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            $request->session()->forget(['login.two_factor_user_id', 'login.two_factor_remember']);
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Data akun tidak valid untuk tantangan 2FA.'], 401);
            }
            return redirect()->route('login');
        }

        $throttleKey = 'two-factor-challenge:' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $msg = "Terlalu banyak percobaan verifikasi. Silakan coba kembali dalam {$seconds} detik.";
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $msg,
                    'errors' => ['code' => [$msg]],
                ], 429);
            }
            throw ValidationException::withMessages(['code' => $msg]);
        }

        $request->validate([
            'code' => ['nullable', 'string'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $code = $request->input('code');
        $recoveryCode = $request->input('recovery_code');

        $isValid = false;
        $isRecovery = false;

        if (! empty($code)) {
            $isValid = $this->twoFactorService->verify($user->two_factor_secret, $code);
        } elseif (! empty($recoveryCode)) {
            $isValid = $this->twoFactorService->verifyAndConsumeRecoveryCode($user, $recoveryCode);
            $isRecovery = true;
        }

        if (! $isValid) {
            RateLimiter::hit($throttleKey, 60);
            $field = ! empty($recoveryCode) ? 'recovery_code' : 'code';
            $errorMsg = 'Kode verifikasi dua faktor atau kode pemulihan yang Anda masukkan tidak valid.';
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $errorMsg,
                    'errors' => [$field => [$errorMsg]],
                ], 422);
            }
            throw ValidationException::withMessages([
                $field => $errorMsg,
            ]);
        }

        RateLimiter::clear($throttleKey);

        $remember = (bool) $request->session()->pull('login.two_factor_remember', false);
        $request->session()->forget('login.two_factor_user_id');

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('two_factor_verified_at', now()->timestamp);

        $auditDesc = $isRecovery
            ? "Autentikasi dua faktor berhasil menggunakan kode pemulihan untuk {$user->email}."
            : "Autentikasi dua faktor berhasil menggunakan kode TOTP untuk {$user->email}.";

        AuditLog::record('two_factor_verified', $user, $auditDesc, null, [
            'method' => $isRecovery ? 'recovery_code' : 'totp',
            'user_id' => $user->id,
        ]);

        /** @var LoginController $loginController */
        $loginController = app(LoginController::class);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'redirect' => $loginController->getTargetUrlForRole($user),
            ]);
        }

        return $loginController->redirectBasedOnRole($user);
    }
}
