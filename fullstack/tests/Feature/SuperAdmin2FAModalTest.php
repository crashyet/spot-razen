<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SuperAdmin2FAModalTest extends TestCase
{
    use RefreshDatabase;

    protected TwoFactorAuthenticationService $twoFactorService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->twoFactorService = app(TwoFactorAuthenticationService::class);
    }

    /** 1. Super Admin dengan 2FA aktif menerima payload modal challenge via AJAX. */
    public function test_super_admin_with_2fa_receives_challenge_modal_via_ajax(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'Password123!',
            'two_factor_secret' => $this->twoFactorService->generateSecretKey(),
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => $admin->email,
            'password' => 'Password123!',
            'remember' => true,
        ]);

        $response->assertStatus(200)->assertJson([
            'status' => 'two_factor_challenge',
            'email' => $admin->email,
        ]);
        $this->assertGuest();
        $this->assertEquals($admin->id, session('login.two_factor_user_id'));
        $this->assertTrue(session('login.two_factor_remember'));
    }

    /** 2. Super Admin tanpa 2FA menerima payload modal setup via AJAX beserta QR lokal. */
    public function test_super_admin_without_2fa_receives_setup_modal_via_ajax(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => 'Password123!',
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'is_active' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => $admin->email,
            'password' => 'Password123!',
        ]);

        $response->assertStatus(200)->assertJson([
            'status' => 'two_factor_setup',
            'email' => $admin->email,
        ]);
        $this->assertStringContainsString('<svg', $response->json('qr_code_svg'));
        $this->assertNotEmpty($response->json('manual_key'));
        $this->assertGuest();
        $this->assertEquals($admin->id, session('login.two_factor_setup_user_id'));
    }

    /** 3. Role lain login langsung tanpa modal 2FA. */
    public function test_other_roles_login_directly_without_2fa(): void
    {
        $user = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'password' => 'Password123!',
            'is_active' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $response->assertStatus(200)->assertJson([
            'status' => 'success',
            'redirect' => route('manajer_pemasaran.dashboard'),
        ]);
        $this->assertAuthenticatedAs($user);
    }

    /** 4. Verifikasi TOTP benar via AJAX berhasil login dan mengarahkan ke dashboard. */
    public function test_valid_totp_completes_authentication_via_ajax(): void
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
            ->postJson('/two-factor-challenge', ['code' => $validCode]);

        $response->assertStatus(200)->assertJson([
            'status' => 'success',
            'redirect' => route('super_admin.dashboard'),
        ]);
        $this->assertAuthenticatedAs($admin);
        $this->assertNull(session('login.two_factor_user_id'));
        $this->assertNotNull(session('two_factor_verified_at'));
    }

    /** 5. Verifikasi TOTP salah via AJAX mengembalikan 422 tanpa sesi aktif. */
    public function test_invalid_totp_returns_422_without_granting_access(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->postJson('/two-factor-challenge', ['code' => '999999']);

        $response->assertStatus(422)->assertJsonValidationErrors(['code']);
        $this->assertGuest();
        $this->assertEquals($admin->id, session('login.two_factor_user_id'));
    }

    /** 6. Kode pemulihan darurat via AJAX berhasil dan single-use. */
    public function test_recovery_code_via_ajax_is_single_use(): void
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

        $res1 = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->postJson('/two-factor-challenge', ['recovery_code' => $plainCode]);
        $res1->assertStatus(200);
        $this->assertAuthenticatedAs($admin);

        auth()->logout();

        $res2 = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->postJson('/two-factor-challenge', ['recovery_code' => $plainCode]);
        $res2->assertStatus(422)->assertJsonValidationErrors(['recovery_code']);
        $this->assertGuest();
    }

    /** 7. Pembatalan challenge membersihkan sesi sementara dan kembali ke login. */
    public function test_cancel_challenge_cleans_temporary_session(): void
    {
        $response = $this->withSession([
            'login.two_factor_user_id' => 123,
            'login.two_factor_remember' => true,
        ])->postJson('/two-factor-challenge/cancel');

        $response->assertStatus(200)->assertJson([
            'status' => 'cancelled',
            'redirect' => route('login'),
        ]);
        $this->assertNull(session('login.two_factor_user_id'));
    }

    /** 8. Refresh halaman saat challenge tertunda menampilkan kembali modal 2FA. */
    public function test_refresh_page_keeps_challenge_modal_active(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $this->twoFactorService->generateSecretKey(),
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->get('/login');

        $response->assertStatus(200);
        $response->assertSee('data-active-modal="challenge"', false);
        $response->assertSee('Verifikasi Keamanan');
        $response->assertSee('modal-totp-code');
    }

    /** 9. Refresh halaman saat setup tertunda menampilkan kembali modal setup. */
    public function test_refresh_page_keeps_setup_modal_active(): void
    {
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'is_active' => true,
        ]);

        $response = $this->withSession([
            'login.two_factor_setup_user_id' => $admin->id,
            'two_factor_pending_secret' => 'TESTSECRETKEY1234',
        ])->get('/login');

        $response->assertStatus(200);
        $response->assertSee('data-active-modal="setup"', false);
        $response->assertSee('Aktivasi Keamanan 2FA');
        $response->assertSee('<svg', false);
    }

    /** 10. Konfirmasi aktivasi 2FA via AJAX menerbitkan 8 recovery codes. */
    public function test_setup_confirmation_via_ajax_activates_and_returns_codes(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'is_active' => true,
        ]);

        $validCode = $this->twoFactorService->generateCode($secret);

        $response = $this->withSession([
            'login.two_factor_setup_user_id' => $admin->id,
            'two_factor_pending_secret' => $secret,
        ])->postJson('/keamanan/two-factor/confirm', ['code' => $validCode]);

        $response->assertStatus(200)->assertJson([
            'status' => 'success',
            'redirect' => route('super_admin.dashboard'),
        ]);
        $this->assertCount(8, $response->json('recovery_codes'));
        $this->assertTrue($admin->fresh()->hasTwoFactorEnabled());
        $this->assertAuthenticatedAs($admin);
    }

    /** 11. Rate limiting pada percobaan kode TOTP salah berulang kali. */
    public function test_rate_limiting_triggered_on_excessive_invalid_attempts(): void
    {
        $secret = $this->twoFactorService->generateSecretKey();
        $admin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'is_active' => true,
        ]);

        RateLimiter::clear('two-factor-challenge:' . $admin->id);

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['login.two_factor_user_id' => $admin->id])
                ->postJson('/two-factor-challenge', ['code' => '000000']);
        }

        $resThrottled = $this->withSession(['login.two_factor_user_id' => $admin->id])
            ->postJson('/two-factor-challenge', ['code' => '000000']);

        $resThrottled->assertStatus(429);
        $this->assertGuest();
    }

    /** 12. Direct URL bypass ke dashboard ditolak untuk guest & sesi setengah terverifikasi. */
    public function test_direct_url_bypass_to_dashboard_blocked(): void
    {
        $this->get('/super-admin/dashboard')->assertRedirect('/login');

        $this->withSession(['login.two_factor_user_id' => 999])
            ->get('/super-admin/dashboard')->assertRedirect('/login');

        $this->withSession(['login.two_factor_setup_user_id' => 999])
            ->get('/super-admin/dashboard')->assertRedirect('/login');
    }
}
