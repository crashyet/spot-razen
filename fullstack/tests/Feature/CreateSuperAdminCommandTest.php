<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    /** Memastikan perintah make:super-admin berhasil membuat akun Super Admin pertama. */
    public function test_make_super_admin_command_creates_active_super_admin(): void
    {
        $this->artisan('make:super-admin')
            ->expectsQuestion('Nama Lengkap', 'Super Admin')
            ->expectsQuestion('Alamat Email', 'admin@smart.com')
            ->expectsQuestion('Kata Sandi (minimal 8 karakter)', 'PasswordAman123!')
            ->expectsQuestion('Ulangi Kata Sandi', 'PasswordAman123!')
            ->assertExitCode(0);

        $user = User::where('email', 'admin@smart.com')->first();

        $this->assertNotNull($user);
        $this->assertEquals('Super Admin', $user->name);
        $this->assertEquals('admin@smart.com', $user->email);
        $this->assertEquals(Role::SUPER_ADMIN->value, $user->role);
        $this->assertTrue($user->isActive());
        $this->assertTrue(Hash::check('PasswordAman123!', $user->password));

        // Memastikan audit log tercatat dan password tidak bocor
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'provision_super_admin',
            'tipe_entitas' => User::class,
            'id_entitas' => $user->id,
        ]);

        $log = AuditLog::where('tindakan', 'provision_super_admin')->first();
        $this->assertNotNull($log);
        $this->assertArrayNotHasKey('password', $log->nilai_baru ?? []);
    }

    /** Memastikan validasi email unik berjalan jika akun sudah terdaftar. */
    public function test_make_super_admin_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'admin@smart.com',
        ]);

        $this->artisan('make:super-admin')
            ->expectsQuestion('Nama Lengkap', 'Super Admin')
            ->expectsQuestion('Alamat Email', 'admin@smart.com')
            ->expectsOutput('The email has already been taken.')
            ->expectsQuestion('Alamat Email', 'superadmin@smart.com')
            ->expectsQuestion('Kata Sandi (minimal 8 karakter)', 'PasswordAman123!')
            ->expectsQuestion('Ulangi Kata Sandi', 'PasswordAman123!')
            ->assertExitCode(0);

        $this->assertDatabaseCount('users', 2);
    }
}
