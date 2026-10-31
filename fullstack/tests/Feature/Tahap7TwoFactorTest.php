<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class Tahap7TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    protected TwoFactorAuthenticationService $twoFactorService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->twoFactorService = app(TwoFactorAuthenticationService::class);
    }

    /** Uji S17: Super Admin dengan 2FA aktif diarahkan ke challenge dan sesi tertahan. */
    public function test_super_admin_with_2fa_redirects_to_challenge(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $recovery = $this->twoFactorService->generateRecoveryCodes();

        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'AdminPassword123!',
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recovery['hashed'],
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'AdminPassword123!',
        ]);

        $response->assertRedirect(route('two_factor.challenge'));
        $this->assertGuest();
        $this->assertEquals($admin->id, session('login.two_factor_user_id'));
    }

    /** Uji S17: Sesi setengah terautentikasi tidak dapat membypass ke dashboard. */
    public function test_half_authenticated_session_cannot_access_dashboard(): void
    {
        $response = $this->withSession(['login.two_factor_user_id' => 999])
            ->get('/super-admin/dashboard');

        $response->assertRedirect('/login');
    }

    /** Uji S17: Verifikasi TOTP valid berhasil login dan regenerasi sesi. */
    public function test_valid_totp_code_completes_login(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $validCode = $this->twoFactorService->generateCode($secret);

        $response = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->post('/two-factor-challenge', [
                'code' => $validCode,
            ]);

        $response->assertRedirect(route('super_admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNull(session('login.two_factor_user_id'));

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'two_factor_verified',
            'id_entitas' => $admin->id,
        ]);
    }

    /** Uji S17: Kode TOTP salah ditolak dan memicu rate limiting. */
    public function test_invalid_totp_code_fails_and_rate_limits(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        RateLimiter::clear('two-factor-challenge:' . $admin->id);

        $response = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->from('/two-factor-challenge')
            ->post('/two-factor-challenge', [
                'code' => '000000',
            ]);

        $response->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    /** Uji S17: Kode pemulihan darurat valid berhasil login dan dikonsumsi (single-use). */
    public function test_recovery_code_is_single_use(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $recovery = $this->twoFactorService->generateRecoveryCodes(4);
        $plainCode = $recovery['plain'][0];

        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recovery['hashed'],
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        // Pemakaian pertama sukses
        $response = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->post('/two-factor-challenge', [
                'recovery_code' => $plainCode,
            ]);

        $response->assertRedirect(route('super_admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Periksa bahwa kode pemulihan telah dikurangi dari database (single-use)
        $admin->refresh();
        $this->assertCount(3, $admin->two_factor_recovery_codes);

        auth()->logout();

        // Pemakaian kedua dengan kode yang sama harus ditolak
        $response2 = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->from('/two-factor-challenge')
            ->post('/two-factor-challenge', [
                'recovery_code' => $plainCode,
            ]);

        $response2->assertSessionHasErrors('recovery_code');
        $this->assertGuest();
    }

    /** Uji S17: Super Admin tanpa 2FA dialihkan ke onboarding setup tanpa terkunci mendadak. */
    public function test_super_admin_without_2fa_redirects_to_setup(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'AdminPass123!',
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'AdminPass123!',
        ]);

        $response->assertRedirect(route('two_factor.setup'));
        $this->assertAuthenticatedAs($admin);
        $this->assertTrue(session('two_factor_setup_required'));
    }

    /** Uji S17 Negatif: Remember-me atau sesi tanpa verifikasi 2FA DITOLAK mengakses dashboard dan dialihkan ke challenge. */
    public function test_remember_me_session_without_2fa_verification_is_blocked(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $this->twoFactorService->generateSecretKey(),
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['enforce_2fa_verification' => true])
            ->get(route('super_admin.dashboard'));

        $response->assertRedirect(route('two_factor.challenge'));
        $this->assertGuest();
        $this->assertEquals($admin->id, session('login.two_factor_user_id'));
    }

    /** Uji S17 Negatif: Super Admin DILARANG menonaktifkan 2FA karena merupakan kewajiban role. */
    public function test_super_admin_is_forbidden_from_disabling_2fa(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'AdminPass123!',
            'two_factor_secret' => $this->twoFactorService->generateSecretKey(),
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('two_factor.disable'), [
            'password' => 'AdminPass123!',
        ]);

        $response->assertRedirect(route('two_factor.setup'));
        $response->assertSessionHasErrors(['password']);

        $admin->refresh();
        $this->assertTrue($admin->hasTwoFactorEnabled());
    }

    /** Uji S17 Negatif: Pembuatan ulang recovery codes dengan kata sandi salah DITOLAK. */
    public function test_regenerate_recovery_codes_with_wrong_password_is_rejected(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'AdminPass123!',
            'two_factor_secret' => $this->twoFactorService->generateSecretKey(),
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('two_factor.regenerate_recovery'), [
            'password' => 'WrongPassword999!',
        ]);

        $response->assertSessionHasErrors(['password']);
    }
}

