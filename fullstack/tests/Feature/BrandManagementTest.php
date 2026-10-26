<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandManagementTest extends TestCase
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

    /** Tamu diarahkan ke login saat mengakses manajemen brand. */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('super_admin.brand.index'));
        $response->assertRedirect(route('login'));
    }

    /** Role internal selain Super Admin tidak diizinkan (403 Forbidden). */
    public function test_non_super_admin_cannot_access_brand_management(): void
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

            $response = $this->actingAs($user)->get(route('super_admin.brand.index'));
            $response->assertStatus(403);
        }
    }

    /** Super Admin dapat melihat daftar brand dan mencarinya. */
    public function test_super_admin_can_view_brand_list_and_search(): void
    {
        Brand::factory()->create([
            'nama' => 'Brand Alpha',
            'slug' => 'brand-alpha',
        ]);

        Brand::factory()->create([
            'nama' => 'Brand Beta',
            'slug' => 'brand-beta',
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('super_admin.brand.index'));
        $response->assertStatus(200);
        $response->assertSee('Brand Alpha');
        $response->assertSee('Brand Beta');

        // Pencarian brand
        $searchResponse = $this->actingAs($this->superAdmin)->get(route('super_admin.brand.index', [
            'search' => 'Alpha',
        ]));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Brand Alpha');
        $searchResponse->assertDontSee('Brand Beta');
    }

    /** Super Admin dapat membuat brand baru dengan slug otomatis dan logo. */
    public function test_super_admin_can_create_brand_with_auto_slug_and_logo(): void
    {
        Storage::fake('public');

        $logo = UploadedFile::fake()->image('brand-logo.png', 200, 200);

        $brandData = [
            'name' => 'Nusantara Glow',
            'company_name' => 'PT Nusantara Sejahtera',
            'primary_color' => '#2563EB',
            'whatsapp_number' => '081234567890',
            'sender_email' => 'contact@nusantaraglow.id',
            'domain' => 'nusantaraglow.id',
            'is_active' => '1',
            'logo' => $logo,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('super_admin.brand.store'), $brandData);

        $response->assertRedirect(route('super_admin.brand.index'));
        $response->assertSessionHas('status');

        $brand = Brand::where('nama', 'Nusantara Glow')->first();
        $this->assertNotNull($brand);
        $this->assertEquals('nusantara-glow', $brand->slug);
        $this->assertEquals('#2563EB', $brand->primary_color);
        $this->assertTrue($brand->is_active);
        $this->assertNotNull($brand->logo_path);
        Storage::disk('public')->assertExists($brand->logo_path);

        // Verifikasi log audit tercatat
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'create_brand',
            'tipe_entitas' => Brand::class,
            'id_entitas' => $brand->id,
            'user_id' => $this->superAdmin->id,
        ]);
    }

    /** URL brand menggunakan slug publik yang aman dan ramah URL. */
    public function test_brand_url_uses_slug_instead_of_raw_id(): void
    {
        $brand = Brand::factory()->create([
            'name' => 'Solusi Cerdas',
            'slug' => 'solusi-cerdas',
        ]);

        $url = route('super_admin.brand.show', $brand);
        $this->assertStringContainsString('/super-admin/brand/solusi-cerdas', $url);
        $this->assertStringNotContainsString("/super-admin/brand/{$brand->id}", $url);

        $response = $this->actingAs($this->superAdmin)->get($url);
        $response->assertStatus(200);
        $response->assertSee('Solusi Cerdas');
    }

    /** Super Admin dapat memperbarui identitas brand dan audit log tercatat. */
    public function test_super_admin_can_update_brand(): void
    {
        $brand = Brand::factory()->create([
            'nama' => 'Brand Lawas',
            'slug' => 'brand-lawas',
            'primary_color' => '#111111',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->put(route('super_admin.brand.update', $brand), [
                'nama' => 'Brand Baru Terbarukan',
                'company_name' => 'PT Brand Baru',
                'primary_color' => '#0F766E',
                'whatsapp_number' => '089988776655',
                'sender_email' => 'halo@brandbaru.id',
                'domain' => 'brandbaru.id',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('super_admin.brand.index'));

        $brand->refresh();
        $this->assertEquals('Brand Baru Terbarukan', $brand->name);
        $this->assertEquals('brand-baru-terbarukan', $brand->slug);
        $this->assertEquals('#0F766E', $brand->primary_color);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'update_brand',
            'tipe_entitas' => Brand::class,
            'id_entitas' => $brand->id,
            'user_id' => $this->superAdmin->id,
        ]);
    }

    /** Super Admin dapat mengubah status aktif/nonaktif brand melalui toggle status. */
    public function test_super_admin_can_toggle_brand_status(): void
    {
        $brand = Brand::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->superAdmin)
            ->patch(route('super_admin.brand.toggle-status', $brand));

        $response->assertSessionHas('status');
        $brand->refresh();
        $this->assertFalse($brand->is_active);

        // Toggle kembali aktif
        $this->actingAs($this->superAdmin)
            ->patch(route('super_admin.brand.toggle-status', $brand));
        $brand->refresh();
        $this->assertTrue($brand->is_active);
    }
}
