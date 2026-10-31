<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HttpRoleVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected array $users = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan merek aktif via factory
        $this->brand = Brand::factory()->create([
            'nama' => 'Smart Service Test Brand',
            'slug' => 'smart-service-test-brand',
            'apakah_aktif' => true,
        ]);

        // Buat user untuk kelima role
        $roleConfigs = [
            'super_admin' => [
                'email' => 'superadmin@smartservice.co.id',
                'dashboard' => '/super-admin/dashboard',
            ],
            'manajer_pemasaran' => [
                'email' => 'marketing.manager@smartservice.co.id',
                'dashboard' => '/manajer-pemasaran/dashboard',
            ],
            'staf_riset_data' => [
                'email' => 'data.researcher@smartservice.co.id',
                'dashboard' => '/staf-riset-data/dashboard',
            ],
            'staf_cs_sales' => [
                'email' => 'cs.sales@smartservice.co.id',
                'dashboard' => '/staf-cs-sales/dashboard',
            ],
            'desainer_konten' => [
                'email' => 'content.designer@smartservice.co.id',
                'dashboard' => '/desainer-konten/dashboard',
            ],
        ];

        foreach ($roleConfigs as $role => $cfg) {
            $user = User::factory()->create([
                'email' => $cfg['email'],
                'password' => Hash::make('password'),
                'role' => $role,
                'is_active' => true,
            ]);

            // Hubungkan dengan merek
            $user->brands()->attach($this->brand->id);
            $this->users[$role] = [
                'user' => $user,
                'dashboard' => $cfg['dashboard'],
            ];
        }
    }

    /** Uji login HTTP session untuk kelima role dengan kontrak keamanan 2FA Super Admin (S17). */
    public function test_lima_role_dapat_login_via_http_session(): void
    {
        foreach ($this->users as $role => $data) {
            $user = $data['user'];
            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            if ($role === 'super_admin') {
                // Super Admin wajib melalui challenge/setup 2FA (S17)
                $response->assertRedirect(route('two_factor.setup'));

                // Akses dashboard ditolak sebelum 2FA
                $denied = $this->get($data['dashboard']);
                $denied->assertRedirect(route('two_factor.setup'));

                // Verifikasi dashboard hanya dapat diakses setelah enrollment & sesi 2FA terverifikasi
                $user->two_factor_secret = 'JBSWY3DPEHPK3PXP';
                $user->two_factor_confirmed_at = now();
                $user->save();

                $this->actingAs($user->fresh())
                    ->withSession([
                        'two_factor_verified_at' => now()->timestamp,
                        'two_factor_setup_required' => false,
                    ]);
                $verified = $this->get($data['dashboard']);
                $verified->assertStatus(200);
            } else {
                $response->assertRedirect($data['dashboard']);
            }

            $this->assertAuthenticatedAs($user);

            $this->post('/logout');
            $this->assertGuest();
        }
    }

    /** Uji dashboard dan modul super admin. */
    public function test_super_admin_mengakses_modul_dan_crud(): void
    {
        $this->actingAs($this->users['super_admin']['user']);

        // Dashboard
        $response = $this->get('/super-admin/dashboard');
        $response->assertStatus(200);

        // Modul Pengguna
        $this->get('/super-admin/pengguna')->assertStatus(200);

        // Modul Brand
        $this->get('/super-admin/brand')->assertStatus(200);

        // Audit Log
        $this->get('/super-admin/audit-log')->assertStatus(200);

        // Template Riset
        $this->get('/super-admin/template-riset')->assertStatus(200);

        // Konfigurasi Bobot
        $this->get('/super-admin/konfigurasi-bobot')->assertStatus(200);
    }

    /** Uji dashboard dan modul manajer pemasaran. */
    public function test_manajer_pemasaran_mengakses_modul(): void
    {
        $this->actingAs($this->users['manajer_pemasaran']['user']);

        $this->get('/manajer-pemasaran/dashboard')->assertStatus(200);
        $this->get('/manajer-pemasaran/produk')->assertStatus(200);
        $this->get('/manajer-pemasaran/kampanye')->assertStatus(200);
        $this->get('/manajer-pemasaran/segmen')->assertStatus(200);
        $this->get('/manajer-pemasaran/peninjauan-riset')->assertStatus(200);
        $this->get('/manajer-pemasaran/peninjauan-proposal')->assertStatus(200);
    }

    /** Uji dashboard dan modul staf riset data. */
    public function test_staf_riset_data_mengakses_modul(): void
    {
        $this->actingAs($this->users['staf_riset_data']['user']);

        $this->get('/staf-riset-data/dashboard')->assertStatus(200);
        $this->get('/staf-riset-data/lead')->assertStatus(200);
        $this->get('/staf-riset-data/perusahaan')->assertStatus(200);
        $this->get('/staf-riset-data/duplikat')->assertStatus(200);
        $this->get('/staf-riset-data/segmen')->assertStatus(200);
        $this->get('/staf-riset-data/riset')->assertStatus(200);
    }

    /** Uji dashboard dan modul staf cs sales. */
    public function test_staf_cs_sales_mengakses_modul(): void
    {
        $this->actingAs($this->users['staf_cs_sales']['user']);

        $this->get('/staf-cs-sales/dashboard')->assertStatus(200);
        $this->get('/staf-cs-sales/proposal')->assertStatus(200);
        $this->get('/staf-cs-sales/komunikasi')->assertStatus(200);
    }

    /** Uji dashboard desainer konten. */
    public function test_desainer_konten_mengakses_dashboard(): void
    {
        $this->actingAs($this->users['desainer_konten']['user']);

        $this->get('/desainer-konten/dashboard')->assertStatus(200);
    }
}
