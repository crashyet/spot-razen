<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mendaftarkan rute internal uji coba dengan middleware role
        Route::middleware(['web', 'auth', 'role:super_admin'])->get('/test-super-admin-only', function () {
            return response('Super Admin Access Granted');
        });

        Route::middleware(['web', 'auth', 'role:manajer_pemasaran'])->get('/test-manajer-only', function () {
            return response('Manajer Pemasaran Access Granted');
        });

        Route::middleware(['web', 'auth', 'role:staf_riset_data'])->get('/test-riset-only', function () {
            return response('Staf Riset Access Granted');
        });

        Route::middleware(['web', 'auth', 'role:staf_cs_sales'])->get('/test-cs-only', function () {
            return response('Staf CS Sales Access Granted');
        });

        Route::middleware(['web', 'auth', 'role:desainer_konten'])->get('/test-desainer-only', function () {
            return response('Desainer Konten Access Granted');
        });
    }

    /** Memastikan pengguna belum login ditolak dari halaman internal dan diarahkan ke login. */
    public function test_guest_cannot_access_internal_routes(): void
    {
        $response = $this->get('/test-super-admin-only');

        $response->assertRedirect(route('login'));
    }

    /** Memastikan pengguna dengan role yang sesuai diizinkan mengakses halaman. */
    public function test_authorized_user_can_access_their_role_route(): void
    {
        $superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
        ]);

        $response = $this->actingAs($superAdmin)->get('/test-super-admin-only');

        $response->assertStatus(200);
        $response->assertSee('Super Admin Access Granted');
    }

    /** Memastikan pengguna dengan role berbeda ditolak dengan HTTP 403 Forbidden. */
    public function test_user_cannot_access_other_role_route(): void
    {
        $csUser = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
        ]);

        // Coba akses rute Super Admin
        $response = $this->actingAs($csUser)->get('/test-super-admin-only');

        $response->assertStatus(403);

        // Coba akses rute Manajer Pemasaran
        $response2 = $this->actingAs($csUser)->get('/test-manajer-only');

        $response2->assertStatus(403);
    }

    /** Memastikan kelima role internal terdefinisi dengan tepat. */
    public function test_five_internal_roles_are_strictly_defined(): void
    {
        $expectedRoles = [
            'super_admin',
            'manajer_pemasaran',
            'staf_riset_data',
            'staf_cs_sales',
            'desainer_konten',
        ];

        $this->assertEquals($expectedRoles, Role::values());
    }

    /** Memastikan role tidak dapat dimanipulasi melalui mass assignment (keamanan model). */
    public function test_role_cannot_be_manipulated_via_mass_assignment(): void
    {
        $user = new User([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'secret123',
            'role' => 'super_admin', // Mencoba memanipulasi role melalui mass assignment
        ]);

        // Karena role tidak masuk fillable, nilainya harus null
        $this->assertNull($user->role);
    }
}
