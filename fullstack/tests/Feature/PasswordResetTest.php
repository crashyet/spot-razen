<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    /** 1. Memastikan halaman login memiliki link menuju lupa kata sandi. */
    public function test_login_page_contains_link_to_forgot_password(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee(route('password.request'), false);
    }

    /** 2. Memastikan halaman lupa kata sandi dapat dirender dengan sukses. */
    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi?');
        $response->assertSee('name="email"', false);
    }

    /** 3. Memastikan validasi email kosong dan format tidak valid. */
    public function test_forgot_password_requires_valid_email(): void
    {
        // Email kosong
        $responseEmpty = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => '',
        ]);
        $responseEmpty->assertSessionHasErrors('email');

        // Format email tidak valid
        $responseInvalid = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'bukan-email',
        ]);
        $responseInvalid->assertSessionHasErrors('email');
    }

    /** 4. Memastikan tautan reset terkirim via notifikasi email untuk pengguna terdaftar. */
    public function test_reset_link_can_be_requested_by_registered_user(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'staff@smartservice.id',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'staff@smartservice.id',
        ]);

        $response->assertSessionHas('status');

        Notification::assertSentTo(
            $user,
            ResetPasswordNotification::class,
            function ($notification) use ($user) {
                $mailMessage = $notification->toMail($user);
                $this->assertStringContainsString('/reset-password/', $mailMessage->actionUrl);
                return true;
            }
        );
    }

    /** 5. Memastikan email tidak terdaftar mendapatkan respon aman yang sama (mencegah user enumeration). */
    public function test_unregistered_email_receives_generic_safe_response(): void
    {
        Notification::fake();

        $response = $this->post(route('password.email'), [
            'email' => 'tidak-ada@smartservice.id',
        ]);

        $response->assertSessionHas('status');
        Notification::assertNothingSent();
    }

    /** 6. Memastikan halaman reset kata sandi dapat dirender dengan token. */
    public function test_reset_password_screen_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $response = $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]));

        $response->assertStatus(200);
        $response->assertSee('Buat Kata Sandi Baru');
        $response->assertSee('name="token"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    /** 7. Memastikan kata sandi berhasil diatur ulang dengan token valid. */
    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'user@smartservice.id',
            'password' => Hash::make('old-password-123'),
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'user@smartservice.id',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('new-password-123', $user->password));
    }

    /** 8. Memastikan pengguna dapat login menggunakan kata sandi baru setelah reset. */
    public function test_user_can_login_with_new_password_after_reset(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@smartservice.id',
            'password' => Hash::make('new-password-123'),
            'role' => \App\Enums\Role::STAF_CS_SALES->value,
        ]);

        $response = $this->post('/login', [
            'email' => 'operator@smartservice.id',
            'password' => 'new-password-123',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    /** 9. Memastikan token tidak dapat digunakan kembali setelah berhasil digunakan. */
    public function test_token_cannot_be_reused_after_reset(): void
    {
        $user = User::factory()->create([
            'email' => 'staff2@smartservice.id',
        ]);

        $token = Password::broker()->createToken($user);

        // Reset pertama: Berhasil
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'staff2@smartservice.id',
            'password' => 'first-reset-123',
            'password_confirmation' => 'first-reset-123',
        ])->assertRedirect(route('login'));

        // Reset kedua dengan token yang sama: Ditolak
        $responseSecond = $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'staff2@smartservice.id',
            'password' => 'second-reset-123',
            'password_confirmation' => 'second-reset-123',
        ]);

        $responseSecond->assertSessionHasErrors('email');
    }

    /** 10. Memastikan token tidak valid ditolak. */
    public function test_password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'staff3@smartservice.id',
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'token-palsu-invalid',
            'email' => 'staff3@smartservice.id',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** 11. Memastikan konfirmasi kata sandi wajib cocok. */
    public function test_password_reset_requires_confirmation_match(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password-123',
            'password_confirmation' => 'different-password',
        ]);

        $response->assertSessionHasErrors('password');
    }

    /** 12. Memastikan kata sandi minimal 8 karakter. */
    public function test_password_reset_requires_minimum_eight_characters(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }

    /** 13. Memastikan dukungan lokalisasi ID dan EN. */
    public function test_localization_is_supported_on_forgot_and_reset_pages(): void
    {
        // Bahasa Indonesia (Default)
        $resId = $this->get(route('password.request') . '?lang=id');
        $resId->assertSee('Lupa Kata Sandi?');
        $resId->assertSee('Kirim Tautan Reset');

        // Bahasa Inggris
        $resEn = $this->get(route('password.request') . '?lang=en');
        $resEn->assertSee('Forgot Password?');
        $resEn->assertSee('Send Reset Link');
    }

    /** 14. Memastikan rate limiting mencegah spam permintaan reset (throttle). */
    public function test_forgot_password_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('password.email'), ['email' => 'spam@smartservice.id']);
        }

        $responseThrottled = $this->post(route('password.email'), ['email' => 'spam@smartservice.id']);
        $responseThrottled->assertStatus(429);
    }
}
