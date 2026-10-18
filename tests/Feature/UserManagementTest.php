<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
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

    /** Tamu diarahkan ke halaman login. */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('super_admin.pengguna.index'));
        $response->assertRedirect(route('login'));
    }

    /** Role selain Super Admin ditolak dengan HTTP 403 Forbidden. */
    public function test_non_super_admin_roles_are_forbidden(): void
    {
        $roles = [
            Role::MANAJER_PEMASARAN,
            Role::STAF_RISET_DATA,
            Role::STAF_CS_SALES,
            Role::DESAINER_KONTEN,
        ];

        foreach ($roles as $role) {
            $user = User::factory()->create([
                'role' => $role->value,
                'is_active' => true,
            ]);

            $response = $this->actingAs($user)->get(route('super_admin.pengguna.index'));
            $response->assertStatus(403);
        }
    }

    /** Super Admin dapat melihat daftar pengguna dan filter berfungsi. */
    public function test_super_admin_can_view_user_list_and_filter(): void
    {
        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@smartservice.test',
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Citra Dewi',
            'email' => 'citra@smartservice.test',
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => false,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('super_admin.pengguna.index'));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Citra Dewi');

        // Filter role
        $roleFilterResponse = $this->actingAs($this->superAdmin)->get(route('super_admin.pengguna.index', [
            'role' => Role::STAF_CS_SALES->value,
        ]));
        $roleFilterResponse->assertStatus(200);
        $roleFilterResponse->assertSee('Budi Santoso');
        $roleFilterResponse->assertDontSee('Citra Dewi');

        // Filter status
        $statusFilterResponse = $this->actingAs($this->superAdmin)->get(route('super_admin.pengguna.index', [
            'status' => 'inactive',
        ]));
        $statusFilterResponse->assertStatus(200);
        $statusFilterResponse->assertSee('Citra Dewi');
    }

    /** Super Admin dapat membuat akun pengguna baru dengan alokasi brand. */
    public function test_super_admin_can_create_new_user_with_brands(): void
    {
        $brand1 = Brand::factory()->create();
        $brand2 = Brand::factory()->create();

        $userData = [
            'name' => 'Ahmad Reza',
            'email' => 'reza@smartservice.test',
            'password' => 'PasswordAman123!',
            'password_confirmation' => 'PasswordAman123!',
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => '1',
            'brand_ids' => [$brand1->id, $brand2->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('super_admin.pengguna.store'), $userData);

        $response->assertRedirect(route('super_admin.pengguna.index'));
        $response->assertSessionHas('status');

        $created = User::where('email', 'reza@smartservice.test')->first();
        $this->assertNotNull($created);
        $this->assertEquals('Ahmad Reza', $created->name);
        $this->assertEquals(Role::STAF_CS_SALES->value, $created->role);
        $this->assertTrue($created->isActive());
        $this->assertTrue(Hash::check('PasswordAman123!', $created->password));
        $this->assertCount(2, $created->brands);

        // Verifikasi log audit tercatat
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'create_user',
            'tipe_entitas' => User::class,
            'id_entitas' => $created->id,
            'user_id' => $this->superAdmin->id,
        ]);
    }

    /** Validasi pembuatan pengguna: email unik, format role valid, password minimal 8 karakter. */
    public function test_create_user_validation_rules(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('super_admin.pengguna.store'), [
                'name' => '',
                'email' => 'invalid-email',
                'password' => '123',
                'password_confirmation' => 'mismatch',
                'role' => 'invalid_role_hacker',
            ]);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    /** Super Admin dapat mengubah data pengguna dan audit log tercatat. */
    public function test_super_admin_can_update_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@smartservice.test',
            'role' => Role::STAF_RISET_DATA->value,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->put(route('super_admin.pengguna.update', $user), [
                'name' => 'Nama Baru',
                'email' => 'baru@smartservice.test',
                'role' => Role::MANAJER_PEMASARAN->value,
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('super_admin.pengguna.index'));

        $user->refresh();
        $this->assertEquals('Nama Baru', $user->name);
        $this->assertEquals('baru@smartservice.test', $user->email);
        $this->assertEquals(Role::MANAJER_PEMASARAN->value, $user->role);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'update_user',
            'tipe_entitas' => User::class,
            'id_entitas' => $user->id,
            'user_id' => $this->superAdmin->id,
        ]);
    }

    /** Super Admin aktif terakhir TIDAK BISA diturunkan rolenya atau dinonaktifkan. */
    public function test_last_active_super_admin_cannot_be_demoted_or_deactivated(): void
    {
        // $this->superAdmin adalah satu-satunya super admin aktif
        $this->assertEquals(1, User::where('role', Role::SUPER_ADMIN->value)->where('is_active', true)->count());

        // Coba turunkan role
        $demoteResponse = $this->actingAs($this->superAdmin)
            ->put(route('super_admin.pengguna.update', $this->superAdmin), [
                'name' => $this->superAdmin->name,
                'email' => $this->superAdmin->email,
                'role' => Role::MANAJER_PEMASARAN->value,
                'is_active' => '1',
            ]);
        $demoteResponse->assertSessionHasErrors(['role']);

        // Coba nonaktifkan via update
        $deactivateResponse = $this->actingAs($this->superAdmin)
            ->put(route('super_admin.pengguna.update', $this->superAdmin), [
                'name' => $this->superAdmin->name,
                'email' => $this->superAdmin->email,
                'role' => Role::SUPER_ADMIN->value,
                'is_active' => '0',
            ]);
        $deactivateResponse->assertSessionHasErrors(['is_active']);

        // Coba nonaktifkan via toggle status
        $toggleResponse = $this->actingAs($this->superAdmin)
            ->patch(route('super_admin.pengguna.toggle-status', $this->superAdmin));
        $toggleResponse->assertSessionHas('error');

        $this->superAdmin->refresh();
        $this->assertEquals(Role::SUPER_ADMIN->value, $this->superAdmin->role);
        $this->assertTrue($this->superAdmin->isActive());
    }

    /** Pengguna biasa dapat diubah status aktifnya lewat toggleStatus. */
    public function test_super_admin_can_toggle_regular_user_status(): void
    {
        $regularUser = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->patch(route('super_admin.pengguna.toggle-status', $regularUser));

        $response->assertSessionHas('status');
        $regularUser->refresh();
        $this->assertFalse($regularUser->isActive());

        // Toggle kembali menjadi aktif
        $this->actingAs($this->superAdmin)
            ->patch(route('super_admin.pengguna.toggle-status', $regularUser));
        $regularUser->refresh();
        $this->assertTrue($regularUser->isActive());
    }

    /** Akun yang dinonaktifkan ditolak saat login (AK-01). */
    public function test_inactive_user_cannot_login(): void
    {
        $inactiveUser = User::factory()->create([
            'email' => 'nonaktif@smartservice.test',
            'password' => Hash::make('password123'),
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => false,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'nonaktif@smartservice.test',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /** Sesi akun yang dinonaktifkan di tengah jalan langsung diputus oleh middleware. */
    public function test_inactive_user_session_is_terminated_by_middleware(): void
    {
        $user = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);

        // Pengguna aktif bisa akses dashboard
        $response = $this->actingAs($user)->get(route('staf_cs_sales.dashboard'));
        $response->assertStatus(200);

        // Ubah status akun menjadi nonaktif
        $user->is_active = false;
        $user->save();

        // Akses berikutnya harus memutus sesi dan me-redirect ke login
        $blockedResponse = $this->actingAs($user)->get(route('staf_cs_sales.dashboard'));
        $blockedResponse->assertRedirect(route('login'));
        $blockedResponse->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
}
