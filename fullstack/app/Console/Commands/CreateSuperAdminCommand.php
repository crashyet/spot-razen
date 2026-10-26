<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdminCommand extends Command
{
    /**
     * Nama dan signature perintah console.
     *
     * @var string
     */
    protected $signature = 'make:super-admin {--name= : Nama lengkap Super Admin} {--email= : Alamat email Super Admin}';

    /**
     * Deskripsi perintah console.
     *
     * @var string
     */
    protected $description = 'Membuat akun Super Admin pertama secara interaktif dan aman tanpa kredensial hardcode';

    /** Eksekusi perintah console. */
    public function handle(): int
    {
        $this->info('=== Provisioning Akun Super Admin Smart Service ===');
        $this->newLine();

        $name = $this->option('name') ?: $this->ask('Nama Lengkap');
        while (empty(trim((string) $name))) {
            $this->error('Nama tidak boleh kosong.');
            $name = $this->ask('Nama Lengkap');
        }

        $email = $this->option('email') ?: $this->ask('Alamat Email');
        $validator = Validator::make(['email' => $email], [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        while ($validator->fails()) {
            $this->error($validator->errors()->first('email'));
            $email = $this->ask('Alamat Email');
            $validator = Validator::make(['email' => $email], [
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            ]);
        }

        $password = $this->secret('Kata Sandi (minimal 8 karakter)');
        $passwordConfirmation = $this->secret('Ulangi Kata Sandi');

        while (strlen((string) $password) < 8 || $password !== $passwordConfirmation) {
            if (strlen((string) $password) < 8) {
                $this->error('Kata sandi harus minimal 8 karakter.');
            } else {
                $this->error('Konfirmasi kata sandi tidak cocok.');
            }

            $password = $this->secret('Kata Sandi (minimal 8 karakter)');
            $passwordConfirmation = $this->secret('Ulangi Kata Sandi');
        }

        $user = new User();
        $user->name = trim((string) $name);
        $user->email = trim((string) $email);
        $user->password = Hash::make($password);
        $user->role = Role::SUPER_ADMIN->value;
        $user->is_active = true;
        $user->save();

        \App\Models\AuditLog::record(
            'provision_super_admin',
            $user,
            "Pembuatan akun Super Admin pertama melalui Artisan CLI: {$user->email}",
            null,
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
            ]
        );

        $this->newLine();
        $this->info("Akun Super Admin berhasil dibuat untuk: {$user->email}");
        $this->info("Role: {$user->role}");
        $this->info("Status: Aktif");

        return self::SUCCESS;
    }
}
