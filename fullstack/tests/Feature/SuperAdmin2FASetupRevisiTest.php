<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdmin2FASetupRevisiTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private TwoFactorAuthenticationService $twoFactorService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->twoFactorService = app(TwoFactorAuthenticationService::class);

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'password' => bcrypt('AdminSuper123!'),
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'is_active' => true,
        ]);
    }

    /** 1 & 2: Halaman setup menampilkan QR SVG lokal, menyembunyikan kunci manual & tanpa raw otpauth:// */
    public function test_setup_page_renders_local_qr_svg_and_hides_manual_key_without_raw_uri(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_setup_required' => true])
            ->get(route('two_factor.setup'));

        $response->assertStatus(200);

        // Header proteksi cache
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertStringContainsString('must-revalidate', $cacheControl);
        $response->assertHeader('Pragma', 'no-cache');

        // QR Code SVG lokal ter-render
        $response->assertSee('<svg', false);

        // Kunci manual disembunyikan dalam tag details & instruksi hadir
        $response->assertSee('Tidak bisa memindai? Gunakan kunci manual');
        $response->assertSee('Kunci Rahasia Manual');

        // Dilarang mengekspos URI raw otpauth://
        $response->assertDontSee('otpauth://');

        // Logout tetap tersedia
        $response->assertSee('Keluar (Logout)');
    }

    /** 3: Pembatalan enrollment pending secret menerbitkan secret baru yang berbeda */
    public function test_reset_pending_secret_cancels_old_and_generates_new(): void
    {
        $this->actingAs($this->superAdmin)->withSession(['two_factor_setup_required' => true])
            ->get(route('two_factor.setup'));

        $firstSecret = session('two_factor_pending_secret');
        $this->assertNotEmpty($firstSecret);

        $response = $this->actingAs($this->superAdmin)->post(route('two_factor.reset_pending'));
        $response->assertRedirect(route('two_factor.setup'));
        $response->assertSessionHas('status_success');

        // Kunjungi kembali, pastikan secret lama hangus dan dibuat baru
        $this->actingAs($this->superAdmin)->get(route('two_factor.setup'));
        $secondSecret = session('two_factor_pending_secret');

        $this->assertNotEmpty($secondSecret);
        $this->assertNotEquals($firstSecret, $secondSecret);
    }

    /** 4: Kode salah ditolak dan kode benar mengaktifkan 2FA */
    public function test_confirmation_rejects_invalid_code_and_accepts_valid(): void
    {
        $this->actingAs($this->superAdmin)->withSession(['two_factor_setup_required' => true])
            ->get(route('two_factor.setup'));

        $secret = session('two_factor_pending_secret');

        // Kode salah
        $resInvalid = $this->actingAs($this->superAdmin)->post(route('two_factor.confirm'), [
            'code' => '999999',
        ]);
        $resInvalid->assertSessionHasErrors(['code']);
        $this->assertFalse($this->superAdmin->fresh()->hasTwoFactorEnabled());

        // Kode valid
        $validCode = $this->twoFactorService->generateCode($secret);
        $resValid = $this->actingAs($this->superAdmin)->post(route('two_factor.confirm'), [
            'code' => $validCode,
        ]);

        $resValid->assertRedirect(route('two_factor.setup'));
        $resValid->assertSessionHas('status_success');
        $resValid->assertSessionHas('plain_recovery_codes');

        $adminFresh = $this->superAdmin->fresh();
        $this->assertTrue($adminFresh->hasTwoFactorEnabled());
        $this->assertNotNull($adminFresh->two_factor_confirmed_at);

        // Recovery codes disimpan dalam bentuk hash SHA-256 (bukan plaintext)
        $this->assertIsArray($adminFresh->two_factor_recovery_codes);
        $this->assertCount(8, $adminFresh->two_factor_recovery_codes);
        foreach ($adminFresh->two_factor_recovery_codes as $hashedCode) {
            $this->assertEquals(64, strlen($hashedCode)); // SHA-256 length
        }
    }

    /** 5: Recovery codes ditampilkan sekali dan hanya dapat digunakan satu kali (single-use) */
    public function test_recovery_codes_shown_once_and_single_use(): void
    {
        $this->actingAs($this->superAdmin)->withSession(['two_factor_setup_required' => true])
            ->get(route('two_factor.setup'));

        $secret = session('two_factor_pending_secret');
        $validCode = $this->twoFactorService->generateCode($secret);

        $resValid = $this->actingAs($this->superAdmin)->post(route('two_factor.confirm'), [
            'code' => $validCode,
        ]);

        $plainCodes = session('plain_recovery_codes');
        $this->assertCount(8, $plainCodes);
        $testCode = $plainCodes[0];

        // Tampilan halaman lanjutan menampilkan kode pemulihan
        $follow = $this->followRedirects($resValid);
        $follow->assertStatus(200);
        $follow->assertSee('Simpan Kode Pemulihan Darurat');
        $follow->assertSee($testCode);

        // Refresh berikutnya (request baru), plain codes sudah tidak ada di sesi
        $subsequent = $this->actingAs($this->superAdmin)->get(route('two_factor.setup'));
        $subsequent->assertDontSee($testCode);

        // Uji pemakaian kode pemulihan pada challenge
        $adminFresh = $this->superAdmin->fresh();
        $consumedFirst = $this->twoFactorService->verifyAndConsumeRecoveryCode($adminFresh, $testCode);
        $this->assertTrue($consumedFirst);

        // Percobaan kedua dengan kode yang sama harus ditolak
        $consumedSecond = $this->twoFactorService->verifyAndConsumeRecoveryCode($adminFresh->fresh(), $testCode);
        $this->assertFalse($consumedSecond);
    }

    /** 6: Akses langsung ke dashboard ditolak sebelum 2FA aktif */
    public function test_direct_dashboard_access_blocked_before_2fa_confirmed(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_setup_required' => true])
            ->get('/super-admin/dashboard');

        $response->assertRedirect(route('two_factor.setup'));
    }

    /** 7: Logout tetap bekerja selama proses aktivasi 2FA */
    public function test_logout_works_during_setup(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_setup_required' => true])
            ->post(route('logout'));

        $response->assertRedirect(route('landing'));
        $this->assertGuest();
    }
}
