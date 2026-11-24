<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Console\Command;

class ResetTwoFactorCommand extends Command
{
    /**
     * Nama dan signature perintah console.
     *
     * @var string
     */
    protected $signature = '2fa:reset {email? : Alamat email akun Admin yang akan direset 2FA} {--force : Lewati konfirmasi interaktif}';

    /**
     * Deskripsi perintah console.
     *
     * @var string
     */
    protected $description = 'Mereset konfigurasi 2FA akun Admin RazenFlow secara aman dan mewajibkan pemindaian QR Code baru';

    /**
     * Eksekusi perintah console.
     */
    public function handle(TwoFactorAuthenticationService $twoFactorService): int
    {
        $this->info('=== Reset Konfigurasi 2FA Akun Admin RazenFlow (S17) ===');
        $this->newLine();

        $email = $this->argument('email');
        if (! $email) {
            $adminCount = User::where('role', 'super_admin')->count();
            if ($adminCount === 1) {
                $singleAdmin = User::where('role', 'super_admin')->first();
                if ($this->option('force') || $this->confirm("Ditemukan 1 akun Super Admin: {$singleAdmin->email}. Reset 2FA akun ini?", true)) {
                    $email = $singleAdmin->email;
                } else {
                    $this->warn('Operasi reset dibatalkan.');
                    return Command::SUCCESS;
                }
            } else {
                $email = $this->ask('Masukkan alamat email akun Admin yang akan direset 2FA');
            }
        }

        $user = User::where('email', trim((string) $email))->first();
        if (! $user) {
            $this->error("Pengguna dengan email '{$email}' tidak ditemukan dalam sistem.");
            return Command::FAILURE;
        }

        if (! $this->option('force')) {
            $confirm = $this->confirm(
                "Apakah Anda yakin ingin mereset konfigurasi 2FA akun [{$user->name} - {$user->email}]?",
                true
            );
            if (! $confirm) {
                $this->warn('Operasi reset 2FA dibatalkan oleh pengguna.');
                return Command::SUCCESS;
            }
        }

        // Jalankan reset resmi via service
        $twoFactorService->resetTwoFactor($user, 'Console Command (2fa:reset)');

        $this->newLine();
        $this->info("✅ Konfigurasi 2FA akun [{$user->email}] berhasil direset secara aman.");
        $this->line('   • Kunci rahasia (secret) TOTP lama telah dicabut.');
        $this->line('   • Seluruh kode pemulihan (recovery codes) lama telah dibatalkan.');
        $this->line('   • Sesi aktif pengguna telah dibersihkan.');
        $this->line('   • Kewajiban 2FA tetap aktif (tidak dinonaktifkan).');
        $this->line('   • Akun siap untuk alur pemindaian QR Code baru saat login berikutnya.');
        $this->newLine();

        return Command::SUCCESS;
    }
}
