<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class TwoFactorAuthenticationService
{
    /** Karakter valid untuk enkoding Base32 (RFC 4648). */
    protected const BASE32_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /** Menghasilkan kunci rahasia baru acak Base32 (16 bytes = 26-32 karakter Base32). */
    public function generateSecretKey(): string
    {
        $secret = '';
        $randomBytes = random_bytes(20);
        for ($i = 0; $i < 20; $i++) {
            $secret .= self::BASE32_CHARS[ord($randomBytes[$i]) & 31];
        }

        return $secret;
    }

    /** Menghasilkan kode TOTP 6-digit untuk timestamp tertentu berdasarkan RFC 6238. */
    public function generateCode(string $secret, ?int $timestamp = null): string
    {
        $timestamp = $timestamp ?? time();
        $timeSlice = floor($timestamp / 30);
        $secretKey = $this->base32Decode($secret);

        $timeBinary = pack('N*', 0) . pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $timeBinary, $secretKey, true);
        $offset = ord(substr($hash, -1)) & 0x0F;

        $unpacked = unpack('N', substr($hash, $offset, 4));
        $value = $unpacked[1] & 0x7FFFFFFF;
        $code = (string) ($value % 1000000);

        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    /** Memverifikasi keabsahan kode 6-digit dengan toleransi clock drift (+/- 1 jendela 30 detik). */
    public function verify(string $secret, string $code, int $window = 1): bool
    {
        $code = trim($code);
        if (strlen($code) !== 6 || ! ctype_digit($code)) {
            return false;
        }

        $currentTime = time();
        for ($i = -$window; $i <= $window; $i++) {
            $calcTime = $currentTime + ($i * 30);
            if (hash_equals($this->generateCode($secret, $calcTime), $code)) {
                return true;
            }
        }

        return false;
    }

    /** Menghasilkan daftar kode pemulihan darurat sekali pakai (hashed saat disimpan). */
    public function generateRecoveryCodes(int $count = 8): array
    {
        $plainCodes = [];
        $hashedCodes = [];

        for ($i = 0; $i < $count; $i++) {
            $plain = strtoupper(Str::random(5) . '-' . Str::random(5));
            $plainCodes[] = $plain;
            $hashedCodes[] = hash('sha256', $plain);
        }

        return [
            'plain' => $plainCodes,
            'hashed' => $hashedCodes,
        ];
    }

    /** Memverifikasi dan menghabiskan (consume) satu kode pemulihan. */
    public function verifyAndConsumeRecoveryCode(User $user, string $code): bool
    {
        $codeClean = strtoupper(trim($code));
        $hashedInput = hash('sha256', $codeClean);

        $codes = $user->two_factor_recovery_codes;
        if (! is_array($codes) || empty($codes)) {
            return false;
        }

        foreach ($codes as $index => $hashedCode) {
            if (hash_equals($hashedCode, $hashedInput)) {
                unset($codes[$index]);
                $user->two_factor_recovery_codes = array_values($codes);
                $user->save();

                return true;
            }
        }

        return false;
    }

    /** Menghasilkan URL format standar otpauth:// untuk pemindaian aplikasi autentikator. */
    public function getOtpAuthUrl(User $user, string $secret): string
    {
        $issuer = rawurlencode('RazenFlow');
        $label = rawurlencode("RazenFlow:{$user->email}");

        return "otpauth://totp/{$label}?secret={$secret}&issuer={$issuer}&algorithm=SHA1&digits=6&period=30";
    }

    /** Menghasilkan SVG kode QR secara lokal tanpa dependensi layanan eksternal (S17). */
    public function getQrCodeSvg(string $otpAuthUrl, int $size = 200): string
    {
        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle($size, 1),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );
        $writer = new \BaconQrCode\Writer($renderer);

        return $writer->writeString($otpAuthUrl);
    }

    /** Mendekode teks Base32 menjadi byte biner asli. */
    protected function base32Decode(string $base32): string
    {
        $base32 = strtoupper(preg_replace('/[^A-Z2-7]/', '', $base32));
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';

        for ($i = 0; $i < strlen($base32); $i++) {
            $val = strpos(self::BASE32_CHARS, $base32[$i]);
            if ($val === false) continue;

            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;

            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }

        return $output;
    }

    /**
     * Mereset konfigurasi 2FA pengguna secara resmi:
     * Mencabut TOTP secret lama, membatalkan recovery codes, mereset waktu konfirmasi,
     * membersihkan sesi aktif terkait, dan mencatatnya ke AuditLog (S17).
     */
    public function resetTwoFactor(User $user, ?string $actorName = null): bool
    {
        $hadSecret = ! empty($user->two_factor_secret);

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        // Invalidate sesi aktif pengguna dari database sessions
        if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
            \Illuminate\Support\Facades\DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();
        }

        \App\Models\AuditLog::record(
            'two_factor_reset',
            $user,
            "Konfigurasi 2FA akun {$user->email} berhasil direset" . ($actorName ? " oleh {$actorName}" : "") . ". Pendaftaran ulang 2FA diwajibkan saat login berikutnya.",
            null,
            [
                'user_id' => $user->id,
                'role' => $user->role,
                'had_previous_secret' => $hadSecret,
            ]
        );

        return true;
    }
}

