<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /** Tentukan apakah pengguna diizinkan membuat permintaan ini. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Dapatkan aturan validasi untuk formulir login.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Pesan kustom untuk validasi input login.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    /**
     * Memvalidasi kredensial pengguna tanpa otomatis mengautentikasi sesi penuh (S17).
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function validateCredentials(): User
    {
        $this->ensureIsNotRateLimited();

        $email = $this->string('email')->trim()->toString();
        $password = $this->string('password')->toString();

        /** @var User|null $user */
        $user = User::where('email', $email)->first();

        if (! $user || ! \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            RateLimiter::hit($this->throttleKey());

            \App\Models\AuditLog::record('auth_login_failed', $user, "Percobaan masuk gagal untuk surel {$email}.", null, [
                'email' => $email,
                'ip' => $this->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        // Validasi bahwa akun pengguna berstatus aktif
        if (! $user->isActive()) {
            RateLimiter::hit($this->throttleKey());

            \App\Models\AuditLog::record('auth_login_blocked', $user, "Percobaan login pada akun nonaktif {$email}.", null, [
                'email' => $email,
                'ip' => $this->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Akun Anda berstatus nonaktif. Silakan hubungi Super Admin.',
            ]);
        }

        // Validasi bahwa pengguna memiliki role internal yang sah
        if (! $user->hasValidInternalRole()) {
            RateLimiter::hit($this->throttleKey());

            \App\Models\AuditLog::record('auth_login_unauthorized', $user, "Percobaan login tanpa wewenang internal untuk {$email}.", null, [
                'email' => $email,
                'ip' => $this->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Akun Anda tidak memiliki hak akses internal sistem Smart Service.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        return $user;
    }

    /**
     * Autentikasi kredensial pengguna dan verifikasi hak akses internal.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $user = $this->validateCredentials();

        Auth::login($user, $this->boolean('remember'));
    }

    /**
     * Pastikan permintaan login tidak melewati batas rate limit percobaan.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan masuk. Silakan coba kembali dalam {$seconds} detik.",
        ]);
    }

    /** Kunci throttle untuk pembatasan percobaan login berdasarkan email dan IP. */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('email')).'|'.$this->ip());
    }
}
