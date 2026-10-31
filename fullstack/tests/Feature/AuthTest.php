<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** Memastikan halaman login dapat dirender dengan sukses. */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk Sistem');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
    }

    /** Memastikan pengguna reguler login langsung ke dashboard dan Super Admin diarahkan ke tantangan 2FA (S17). */
    public function test_users_can_authenticate_using_valid_credentials(): void
    {
        $manager = User::factory()->create([
            'email' => 'manager@smartservice.id',
            'password' => Hash::make('password123'),
            'role' => Role::MANAJER_PEMASARAN->value,
        ]);

        $responseManager = $this->post('/login', [
            'email' => 'manager@smartservice.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($manager);
        $responseManager->assertRedirect(route('manajer_pemasaran.dashboard'));

        $this->post('/logout');

        // Uji Super Admin: Wajib melalui 2FA challenge/setup (S17)
        $superAdmin = User::factory()->create([
            'email' => 'superadmin@smartservice.id',
            'password' => Hash::make('password123'),
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_confirmed_at' => null,
        ]);

        $responseAdmin = $this->post('/login', [
            'email' => 'superadmin@smartservice.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($superAdmin);
        // Belum enrollment 2FA -> dialihkan ke setup
        $responseAdmin->assertRedirect(route('two_factor.setup'));

        // Pengujian negatif: Super Admin dilarang bypass langsung ke dashboard
        $bypassAttempt = $this->get(route('super_admin.dashboard'));
        $bypassAttempt->assertRedirect(route('two_factor.setup'));
    }

    /** Memastikan autentikasi ditolak jika kata sandi salah. */
    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@smartservice.id',
            'password' => Hash::make('correct-password'),
            'role' => Role::STAF_CS_SALES->value,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'staff@smartservice.id',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    /** Memastikan pengguna dengan role null atau tidak valid ditolak masuk. */
    public function test_users_with_invalid_or_null_role_are_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'unauthorized@example.com',
            'password' => Hash::make('secret123'),
            'role' => null,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'unauthorized@example.com',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    /** Memastikan validasi formulir login bekerja jika email atau password kosong. */
    public function test_login_validation_rules(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
    }

    /** Memastikan pembatasan percobaan login (rate limiting) berfungsi setelah 5 kali gagal. */
    public function test_login_rate_limiting_blocks_after_multiple_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'throttle@smartservice.id',
            'password' => Hash::make('password123'),
            'role' => Role::MANAJER_PEMASARAN->value,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'throttle@smartservice.id',
                'password' => 'wrong-password',
            ]);
        }

        // Percobaan ke-6 harus terkena limit throttle
        $response = $this->post('/login', [
            'email' => 'throttle@smartservice.id',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', session('errors')->first('email'));
    }

    /** Memastikan logout mengakhiri sesi autentikasi dan merestart token. */
    public function test_users_can_logout_via_post(): void
    {
        $user = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('landing'));
        $response->assertSessionHas('status', 'Anda telah berhasil keluar dari sistem.');
    }

    /** Memastikan logout tidak dapat diakses melalui metode GET. */
    public function test_logout_rejects_get_method(): void
    {
        $user = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
        ]);

        $response = $this->actingAs($user)->get('/logout');

        $response->assertStatus(405);
    }

    /** Memastikan pengguna yang sudah terautentikasi dialihkan saat mengakses /login. */
    public function test_authenticated_user_redirected_from_login_screen(): void
    {
        $user = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
        ]);

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect(route('staf_riset_data.dashboard'));
    }
}
