<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /** Memastikan pengguna belum login ditolak dari kelima dashboard dan diarahkan ke login. */
    public function test_guests_cannot_access_any_dashboard(): void
    {
        $dashboardRoutes = [
            route('super_admin.dashboard'),
            route('manajer_pemasaran.dashboard'),
            route('staf_riset_data.dashboard'),
            route('staf_cs_sales.dashboard'),
            route('desainer_konten.dashboard'),
        ];

        foreach ($dashboardRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect(route('login'));
        }
    }

    /** Memastikan Super Admin dapat mengakses dashboardnya dan ditolak dari dashboard role lain. */
    public function test_super_admin_can_access_their_dashboard_and_forbidden_from_others(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Super Admin',
            'role' => Role::SUPER_ADMIN->value,
        ]);

        // Berhasil akses dashboard sendiri
        $response = $this->actingAs($user)->get(route('super_admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Super Admin');
        $response->assertSee('Budi Super Admin');

        // Ditolak dari 4 dashboard lainnya (HTTP 403)
        $this->actingAs($user)->get(route('manajer_pemasaran.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_riset_data.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_cs_sales.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('desainer_konten.dashboard'))->assertStatus(403);
    }

    /** Memastikan Manajer Pemasaran dapat mengakses dashboardnya dan ditolak dari dashboard role lain. */
    public function test_manajer_pemasaran_can_access_their_dashboard_and_forbidden_from_others(): void
    {
        $user = User::factory()->create([
            'name' => 'Siti Manajer',
            'role' => Role::MANAJER_PEMASARAN->value,
        ]);

        $response = $this->actingAs($user)->get(route('manajer_pemasaran.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Manajer Pemasaran');
        $response->assertSee('Siti Manajer');

        $this->actingAs($user)->get(route('super_admin.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_riset_data.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_cs_sales.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('desainer_konten.dashboard'))->assertStatus(403);
    }

    /** Memastikan Staf Riset dan Data dapat mengakses dashboardnya dan ditolak dari dashboard role lain. */
    public function test_staf_riset_data_can_access_their_dashboard_and_forbidden_from_others(): void
    {
        $user = User::factory()->create([
            'name' => 'Rian Riset',
            'role' => Role::STAF_RISET_DATA->value,
        ]);

        $response = $this->actingAs($user)->get(route('staf_riset_data.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Staf Riset dan Data');
        $response->assertSee('Rian Riset');

        $this->actingAs($user)->get(route('super_admin.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('manajer_pemasaran.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_cs_sales.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('desainer_konten.dashboard'))->assertStatus(403);
    }

    /** Memastikan Staf CS / Sales dapat mengakses dashboardnya dan ditolak dari dashboard role lain. */
    public function test_staf_cs_sales_can_access_their_dashboard_and_forbidden_from_others(): void
    {
        $user = User::factory()->create([
            'name' => 'Dewi Sales',
            'role' => Role::STAF_CS_SALES->value,
        ]);

        $response = $this->actingAs($user)->get(route('staf_cs_sales.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Staf CS & Sales');
        $response->assertSee('Dewi Sales');

        $this->actingAs($user)->get(route('super_admin.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('manajer_pemasaran.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_riset_data.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('desainer_konten.dashboard'))->assertStatus(403);
    }

    /** Memastikan Desainer / Konten dapat mengakses dashboardnya dan ditolak dari dashboard role lain. */
    public function test_desainer_konten_can_access_their_dashboard_and_forbidden_from_others(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Desainer',
            'role' => Role::DESAINER_KONTEN->value,
        ]);

        $response = $this->actingAs($user)->get(route('desainer_konten.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Desainer / Konten');
        $response->assertSee('Andi Desainer');

        $this->actingAs($user)->get(route('super_admin.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('manajer_pemasaran.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_riset_data.dashboard'))->assertStatus(403);
        $this->actingAs($user)->get(route('staf_cs_sales.dashboard'))->assertStatus(403);
    }

    /** Memastikan login mengarahkan kelima role ke dashboard yang tepat. */
    public function test_login_redirects_each_role_to_respective_dashboard(): void
    {
        $rolesWithDashboards = [
            Role::SUPER_ADMIN->value => route('super_admin.dashboard'),
            Role::MANAJER_PEMASARAN->value => route('manajer_pemasaran.dashboard'),
            Role::STAF_RISET_DATA->value => route('staf_riset_data.dashboard'),
            Role::STAF_CS_SALES->value => route('staf_cs_sales.dashboard'),
            Role::DESAINER_KONTEN->value => route('desainer_konten.dashboard'),
        ];

        foreach ($rolesWithDashboards as $role => $targetUrl) {
            $user = User::factory()->create([
                'email' => "user_{$role}@smartservice.id",
                'password' => Hash::make('password123'),
                'role' => $role,
            ]);

            $response = $this->post('/login', [
                'email' => "user_{$role}@smartservice.id",
                'password' => 'password123',
            ]);

            if ($role === Role::SUPER_ADMIN->value) {
                // Super Admin wajib melalui alur 2FA (S17)
                $response->assertRedirect(route('two_factor.setup'));

                // Pengujian negatif: coba akses dashboard tanpa 2FA terverifikasi
                $unverifiedDashboard = $this->get($targetUrl);
                $unverifiedDashboard->assertRedirect(route('two_factor.setup'));

                // Verifikasi dashboard hanya dapat diakses setelah enrollment & sesi 2FA terverifikasi
                $user->two_factor_secret = 'JBSWY3DPEHPK3PXP';
                $user->two_factor_confirmed_at = now();
                $user->save();

                $this->actingAs($user->fresh())
                    ->withSession([
                        'two_factor_verified_at' => now()->timestamp,
                        'two_factor_setup_required' => false,
                    ]);
                $verifiedDashboard = $this->get($targetUrl);
                $verifiedDashboard->assertStatus(200);
            } else {
                $response->assertRedirect($targetUrl);
            }

            $this->post('/logout');
        }
    }

    /** Memastikan dashboard Super Admin menampilkan ringkasan metrik nyata dan tidak memuat card roadmap. */
    public function test_super_admin_dashboard_shows_operational_metrics_and_no_roadmap_cards(): void
    {
        $superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $brand = Brand::create([
            'nama' => 'Brand Alfa',
            'slug' => 'brand-alfa',
            'is_active' => true,
        ]);

        AuditLog::record('create_brand', null, 'Membuat brand baru');

        $response = $this->actingAs($superAdmin)->get(route('super_admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang, Super Admin');
        $response->assertSee('Pantau kinerja pemasaran dan aktivitas sistem.');
        $response->assertSee('Brand Aktif');
        $response->assertSee('Pengguna Aktif');
        $response->assertSee('Produk Aktif');
        $response->assertSee('Kampanye Berjalan');
        $response->assertSee('Aktivitas Terbaru');
        $response->assertSee('Membuat brand baru');

        // Pastikan tidak ada teks roadmap
        $response->assertDontSee('Fokus Modul Tata Kelola & Otorisasi');
        $response->assertDontSee('Tahap Modul');
    }

    /** Memastikan dashboard Manajer Pemasaran menampilkan metrik operasional dan daftar aktivitas nyata. */
    public function test_manajer_pemasaran_dashboard_shows_real_metrics(): void
    {
        $manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);

        $brand = Brand::create([
            'nama' => 'Brand Beta',
            'slug' => 'brand-beta',
            'is_active' => true,
        ]);

        $manager->brands()->attach($brand->id);

        $response = $this->actingAs($manager)->get(route('manajer_pemasaran.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang, Manajer Pemasaran');
        $response->assertSee('Merek Dikelola');
        $response->assertSee('Produk Aktif');
        $response->assertSee('Kampanye Berjalan');
        $response->assertSee('Produk Terbaru');
        $response->assertSee('Kampanye Terbaru');

        // Pastikan tidak ada card roadmap
        $response->assertDontSee('Fokus Modul Pemasaran & Keuangan');
        $response->assertDontSee('Tahap Modul');
    }
}
