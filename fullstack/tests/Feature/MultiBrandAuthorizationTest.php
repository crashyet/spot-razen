<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MultiBrandAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mendaftarkan rute isolasi brand untuk pengujian middleware
        Route::middleware(['web', 'auth', 'brand.access'])->get('/test-brand-isolation/{brand:slug}', function (Brand $brand) {
            return response()->json([
                'status' => 'success',
                'brand' => $brand->name,
            ]);
        });
    }

    /** Pengguna biasa tanpa alokasi brand tidak memiliki akses ke brand manapun (AK-01). */
    public function test_regular_user_has_no_automatic_brand_access(): void
    {
        $brand = Brand::factory()->create(['is_active' => true]);

        $user = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);

        $this->assertFalse($user->canAccessBrand($brand));
        $this->assertFalse($user->canAccessBrand($brand->id));
        $this->assertFalse($user->canAccessBrand($brand->slug));
        $this->assertCount(0, $user->accessibleBrands()->get());
    }

    /** Pengguna yang dialokasikan ke brand tertentu dapat mengaksesnya, namun ditolak dari brand lain (MP-07). */
    public function test_multi_brand_user_can_only_access_assigned_brands(): void
    {
        $brandA = Brand::factory()->create(['nama' => 'Brand Alpha', 'slug' => 'brand-alpha', 'is_active' => true]);
        $brandB = Brand::factory()->create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'is_active' => true]);
        $brandC = Brand::factory()->create(['nama' => 'Brand Gamma', 'slug' => 'brand-gamma', 'is_active' => true]);

        $user = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);

        // Alokasikan Brand A dan Brand B ke user
        $user->brands()->attach([$brandA->id, $brandB->id]);

        // Verifikasi izin akses model
        $this->assertTrue($user->canAccessBrand($brandA));
        $this->assertTrue($user->canAccessBrand($brandB));
        $this->assertFalse($user->canAccessBrand($brandC));

        // Verifikasi melalui middleware rute isolasi
        $this->actingAs($user)->get('/test-brand-isolation/brand-alpha')
            ->assertStatus(200)
            ->assertJson(['status' => 'success', 'brand' => 'Brand Alpha']);

        $this->actingAs($user)->get('/test-brand-isolation/brand-beta')
            ->assertStatus(200)
            ->assertJson(['status' => 'success', 'brand' => 'Brand Beta']);

        $this->actingAs($user)->get('/test-brand-isolation/brand-gamma')
            ->assertStatus(403);
    }

    /** Brand yang dinonaktifkan tidak dapat diakses oleh pengguna biasa meskipun ada relasi pivot. */
    public function test_deactivated_brand_cannot_be_accessed_by_regular_user(): void
    {
        $brand = Brand::factory()->create([
            'nama' => 'Brand Inaktif',
            'slug' => 'brand-inaktif',
            'is_active' => false,
        ]);

        $user = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $user->brands()->attach($brand->id);

        $this->assertFalse($user->canAccessBrand($brand));

        $this->actingAs($user)->get('/test-brand-isolation/brand-inaktif')
            ->assertStatus(403);
    }

    /** Super Admin memiliki kewenangan administrasi penuh ke seluruh brand (SRS). */
    public function test_super_admin_has_unrestricted_access_to_all_brands(): void
    {
        $brandActive = Brand::factory()->create(['slug' => 'brand-aktif', 'is_active' => true]);
        $brandInactive = Brand::factory()->create(['slug' => 'brand-mati', 'is_active' => false]);

        $superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        // Super Admin tidak perlu di-attach ke pivot secara manual
        $this->assertTrue($superAdmin->canAccessBrand($brandActive));
        $this->assertTrue($superAdmin->canAccessBrand($brandInactive));
        $this->assertEquals(2, $superAdmin->accessibleBrands()->count());

        // Verifikasi akses via middleware
        $this->actingAs($superAdmin)->get('/test-brand-isolation/brand-aktif')
            ->assertStatus(200);

        $this->actingAs($superAdmin)->get('/test-brand-isolation/brand-mati')
            ->assertStatus(200);
    }
}
