<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);
    }

    /** Audit log bersifat append-only: tidak dapat diperbarui (AK-02). */
    public function test_audit_log_cannot_be_updated(): void
    {
        $log = AuditLog::record('test_action', null, 'Deskripsi log');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Audit logs bersifat append-only dan tidak boleh diubah.');

        $log->description = 'Percobaan modifikasi ilegal';
        $log->save();
    }

    /** Audit log bersifat append-only: tidak dapat dihapus dari aplikasi (AK-02). */
    public function test_audit_log_cannot_be_deleted(): void
    {
        $log = AuditLog::record('test_action', null, 'Deskripsi log');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Audit logs bersifat append-only dan tidak boleh dihapus.');

        $log->delete();
    }

    /** Password, token, dan data sensitif disaring otomatis dari old_values dan new_values. */
    public function test_sensitive_attributes_are_stripped_from_audit_logs(): void
    {
        $sensitiveData = [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'secret-password-123',
            'password_confirmation' => 'secret-password-123',
            'remember_token' => 'token-123456',
            'secret_api_key' => 'xyz-api-key',
        ];

        $log = AuditLog::record('test_sanitization', null, 'Uji sensor data rahasia', null, $sensitiveData);

        $newValues = $log->new_values;

        $this->assertEquals('Budi', $newValues['name']);
        $this->assertEquals('budi@example.com', $newValues['email']);
        $this->assertArrayNotHasKey('password', $newValues);
        $this->assertArrayNotHasKey('password_confirmation', $newValues);
        $this->assertArrayNotHasKey('remember_token', $newValues);
    }

    /** Hanya Super Admin yang berhak melihat log audit, role lain ditolak (403). */
    public function test_only_super_admin_can_view_audit_logs(): void
    {
        $guestResponse = $this->get(route('super_admin.audit-log.index'));
        $guestResponse->assertRedirect(route('login'));

        $regularUser = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);

        $forbiddenResponse = $this->actingAs($regularUser)->get(route('super_admin.audit-log.index'));
        $forbiddenResponse->assertStatus(403);

        $allowedResponse = $this->actingAs($this->superAdmin)->get(route('super_admin.audit-log.index'));
        $allowedResponse->assertStatus(200);
    }

    /** Filter pada daftar audit log berfungsi sebagaimana mestinya. */
    public function test_audit_log_filters(): void
    {
        AuditLog::record('create_user', null, 'Membuat pengguna baru Alfa');
        AuditLog::record('update_brand', null, 'Memperbarui brand Beta');

        $response = $this->actingAs($this->superAdmin)
            ->get(route('super_admin.audit-log.index', ['action' => 'create_user']));

        $response->assertStatus(200);
        $response->assertSee('Membuat pengguna baru Alfa');
        $response->assertDontSee('Memperbarui brand Beta');
    }

    /** Audit log menampilkan label aktivitas manusiawi dan tidak membeberkan JSON mentah di baris tabel. */
    public function test_audit_log_renders_humanized_action_labels_and_modal_diff_attributes(): void
    {
        $log = AuditLog::record(
            'update_brand',
            null,
            'Memperbarui identitas brand',
            ['nama' => 'Brand Lama', 'is_active' => false],
            ['nama' => 'Brand Baru', 'is_active' => true]
        );

        $response = $this->actingAs($this->superAdmin)
            ->get(route('super_admin.audit-log.index'));

        $response->assertStatus(200);
        // Memastikan label aksi manusiawi tampil
        $response->assertSee('Brand Diperbarui');
        // Memastikan tombol lihat detail tersedia
        $response->assertSee('Lihat Detail');
        // Memastikan modal diff terstruktur dalam tabel manusiawi tanpa dump JSON mentah
        $response->assertSee('Detail Perubahan Brand');
        $response->assertSee('Sebelum');
        $response->assertSee('Sesudah');
        $response->assertSee('Brand Baru');
        $response->assertSee('Status Aktif');
    }
}
