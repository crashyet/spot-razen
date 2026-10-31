<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorSetupController extends Controller
{
    public function __construct(
        protected TwoFactorAuthenticationService $twoFactorService
    ) {}

    /** Menampilkan antarmuka pengaturan dan aktivasi 2FA dengan proteksi cache (S17). */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $secret = null;
        $qrCodeSvg = null;

        if (! $user->hasTwoFactorEnabled()) {
            $secret = $request->session()->get('two_factor_pending_secret');
            if (! $secret) {
                $secret = $this->twoFactorService->generateSecretKey();
                $request->session()->put('two_factor_pending_secret', $secret);
            }
            $otpAuthUrl = $this->twoFactorService->getOtpAuthUrl($user, $secret);
            $qrCodeSvg = $this->twoFactorService->getQrCodeSvg($otpAuthUrl);
        }

        return response()
            ->view('auth.two-factor-setup', compact('user', 'secret', 'qrCodeSvg'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /** Membatalkan sesi enrollment yang belum selesai dan menerbitkan secret baru (S17). */
    public function resetPending(Request $request): Response
    {
        $request->session()->forget('two_factor_pending_secret');

        if ($request->expectsJson()) {
            $user = $request->user();
            if (! $user && $request->session()->has('login.two_factor_setup_user_id')) {
                $user = User::find($request->session()->get('login.two_factor_setup_user_id'));
            }

            if ($user) {
                $newSecret = $this->twoFactorService->generateSecretKey();
                $request->session()->put('two_factor_pending_secret', $newSecret);
                $otpAuthUrl = $this->twoFactorService->getOtpAuthUrl($user, $newSecret);
                $qrCodeSvg = $this->twoFactorService->getQrCodeSvg($otpAuthUrl);

                return response()->json([
                    'status' => 'success',
                    'manual_key' => $newSecret,
                    'qr_code_svg' => $qrCodeSvg,
                    'message' => 'Kunci rahasia baru berhasil dibuat.',
                ]);
            }
        }

        return redirect()->route('two_factor.setup')
            ->with('status_success', 'Kunci rahasia sebelumnya telah dibatalkan. Kunci baru berhasil dibuat.');
    }

    /** Mengonfirmasi aktivasi 2FA dengan kode uji 6-digit pertama (S17). */
    public function confirm(Request $request): Response
    {
        $user = $request->user();
        if (! $user && $request->session()->has('login.two_factor_setup_user_id')) {
            $user = User::find($request->session()->get('login.two_factor_setup_user_id'));
        }

        $secret = $request->session()->get('two_factor_pending_secret');

        if (! $user || ! $secret) {
            $err = 'Sesi aktivasi 2FA telah berakhir. Silakan ulangi.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $err, 'errors' => ['code' => [$err]]], 422);
            }
            return redirect()->route('two_factor.setup')->withErrors(['code' => $err]);
        }

        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => 'Kode autentikasi 6-digit wajib diisi.',
            'code.size' => 'Kode autentikasi harus terdiri dari tepat 6 angka.',
        ]);

        $code = (string) $request->input('code');

        if (! $this->twoFactorService->verify($secret, $code)) {
            $errMsg = 'Kode autentikasi yang Anda masukkan salah atau sudah kedaluwarsa.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $errMsg, 'errors' => ['code' => [$errMsg]]], 422);
            }
            throw ValidationException::withMessages([
                'code' => $errMsg,
            ]);
        }

        $recoveryData = $this->twoFactorService->generateRecoveryCodes();

        $user->two_factor_secret = $secret;
        $user->two_factor_recovery_codes = $recoveryData['hashed'];
        $user->two_factor_confirmed_at = now();
        $user->save();

        $remember = (bool) $request->session()->pull('login.two_factor_remember', false);
        $request->session()->forget(['two_factor_pending_secret', 'two_factor_setup_required', 'login.two_factor_setup_user_id']);

        if (! Auth::check()) {
            Auth::login($user, $remember);
            $request->session()->regenerate();
        }

        $request->session()->put('two_factor_verified_at', now()->timestamp);

        AuditLog::record('two_factor_enabled', $user, "2FA berhasil diaktifkan untuk akun {$user->email}.", null, [
            'user_id' => $user->id,
            'role' => $user->role,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'recovery_codes' => $recoveryData['plain'],
                'redirect' => route('super_admin.dashboard'),
            ]);
        }

        return redirect()->route('two_factor.setup')
            ->with('status_success', 'Autentikasi Dua Faktor berhasil diaktifkan!')
            ->with('plain_recovery_codes', $recoveryData['plain']);
    }

    /** Menghasilkan ulang kode pemulihan darurat baru (S17). */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user->hasTwoFactorEnabled()) {
            return redirect()->route('two_factor.setup');
        }

        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ]);

        $recoveryData = $this->twoFactorService->generateRecoveryCodes();
        $user->two_factor_recovery_codes = $recoveryData['hashed'];
        $user->save();

        AuditLog::record('two_factor_recovery_regenerated', $user, "Kode pemulihan 2FA diperbarui untuk akun {$user->email}.", null, [
            'user_id' => $user->id,
        ]);

        return redirect()->route('two_factor.setup')
            ->with('status_success', 'Kode pemulihan baru berhasil dibuat.')
            ->with('plain_recovery_codes', $recoveryData['plain']);
    }

    /** Menonaktifkan 2FA dengan verifikasi kata sandi (S17). */
    public function disable(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Super Admin dilarang menonaktifkan 2FA jika kebijakan role mewajibkan
        if ($user->isTwoFactorRequired()) {
            return redirect()->route('two_factor.setup')
                ->withErrors(['password' => 'Role Super Admin diwajibkan menggunakan 2FA dan tidak dapat menonaktifkannya.']);
        }

        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ]);

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        AuditLog::record('two_factor_disabled', $user, "2FA dinonaktifkan untuk akun {$user->email}.", null, [
            'user_id' => $user->id,
        ]);

        return redirect()->route('two_factor.setup')
            ->with('status_success', 'Autentikasi Dua Faktor berhasil dinonaktifkan.');
    }
}
