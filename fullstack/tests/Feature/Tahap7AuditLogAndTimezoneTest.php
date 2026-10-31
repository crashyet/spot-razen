<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\User;
use App\Support\TimezoneHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap7AuditLogAndTimezoneTest extends TestCase
{
    use RefreshDatabase;

    /** Uji S12: Sanitasi rekursif menyamarkan rahasia, token, OTP, dan password pada audit log. */
    public function test_audit_log_recursive_sanitization_masks_sensitive_nested_keys(): void
    {
        $brand = Brand::factory()->create();
        $user = User::factory()->create();

        $sensitivePayload = [
            'nama' => 'Budi',
            'kata_sandi' => 'SecretPass123!',
            'token_rahasia' => 'sk-live-99238128312',
            'idempotency_key' => 'IDEMP-UUID-999-888',
            'custom_unrecognized_field' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.e30.t-IDNxd',
            'database_uri' => 'mysql://admin_user:PassDbSecret99@10.0.0.5:3306/spot_prod',
            'profil' => [
                'email' => 'budi@example.com',
                'password_confirmation' => 'SecretPass123!',
                'two_factor_secret' => 'JBSWY3DPEHPK3PXP',
                'nested' => [
                    'recovery_codes' => ['CODE1-1234', 'CODE2-5678'],
                    'auth_token' => 'bearer-xyz-123',
                    'catatan_aman' => 'Data operasional biasa',
                ],
            ],
        ];

        $log = AuditLog::record(
            'uji_keamanan_sanitasi',
            $user,
            'Pengujian sanitasi data rahasia',
            null,
            $sensitivePayload
        );

        $newValues = $log->nilai_baru;

        // Data non-rahasia tetap utuh
        $this->assertEquals('Budi', $newValues['nama']);
        $this->assertEquals('budi@example.com', $newValues['profil']['email']);
        $this->assertEquals('Data operasional biasa', $newValues['profil']['nested']['catatan_aman']);

        // Data rahasia WAJIB disamarkan menjadi [TERLINDUNGI]
        $this->assertEquals('[TERLINDUNGI]', $newValues['token_rahasia']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['idempotency_key']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['custom_unrecognized_field']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['database_uri']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['profil']['password_confirmation']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['profil']['two_factor_secret']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['profil']['nested']['recovery_codes']);
        $this->assertEquals('[TERLINDUNGI]', $newValues['profil']['nested']['auth_token']);
    }

    /** Uji R12: TimezoneHelper memetakan waktu WIB (Asia/Jakarta) dan UTC secara konsisten dan akurat. */
    public function test_timezone_helper_conversions_and_boundaries(): void
    {
        // 1. Parsing waktu WIB dan format label resmi
        $utcTime = Carbon::parse('2026-10-29 08:30:00', 'UTC');
        $wibTime = TimezoneHelper::toWib($utcTime);
        $this->assertEquals('Asia/Jakarta', $wibTime->timezoneName);
        $this->assertEquals(15, $wibTime->hour);
        $this->assertEquals(30, $wibTime->minute);

        $formatted = TimezoneHelper::formatWib($utcTime);
        $this->assertStringContainsString('WIB', $formatted);

        // 2. Rentang waktu UTC untuk satu hari kalender penuh di WIB
        // Hari kalender 2026-10-29 di WIB dimulai pada 2026-10-29 00:00:00 WIB (yakni 2026-10-28 17:00:00 UTC)
        // dan berakhir pada 2026-10-29 23:59:59 WIB (yakni 2026-10-29 16:59:59 UTC)
        [$startUtc, $endUtc] = TimezoneHelper::localDayRangeToUtc('2026-10-29');
        $this->assertEquals('2026-10-28 17:00:00', $startUtc->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-10-29 16:59:59', $endUtc->format('Y-m-d H:i:s'));

        // 3. Rentang bulan kalender penuh di WIB
        [$monthStartUtc, $monthEndUtc] = TimezoneHelper::localMonthRangeToUtc(2026, 10);
        $this->assertEquals('2026-09-30 17:00:00', $monthStartUtc->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-10-31 16:59:59', $monthEndUtc->format('Y-m-d H:i:s'));
    }
}
