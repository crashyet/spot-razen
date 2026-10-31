<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\ProductType;
use App\Models\ProductTypeField;
use App\Models\User;
use Database\Seeders\UserRoleSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederDemoDanAtributDinamisS04NS01Test extends TestCase
{
    use RefreshDatabase;

    /** Helper membuat brand aktif. */
    protected function createBrand(): Brand
    {
        return Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
    }

    /** Helper membuat tipe produk dengan definisi field khusus. */
    protected function createProductTypeWithFields(Brand $brand): ProductType
    {
        $type = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Paket Konsultasi',
            'slug' => 'paket-konsultasi',
            'apakah_aktif' => true,
        ]);

        ProductTypeField::create([
            'product_type_id' => $type->id,
            'name' => 'Durasi Sesi',
            'field_key' => 'durasi_sesi',
            'input_type' => 'select',
            'options' => ['30 Menit', '60 Menit', '90 Menit'],
            'is_required' => true,
        ]);

        return $type;
    }

    /** S04: Seeder demo berhasil dijalankan pada lingkungan testing/local. */
    public function test_s04_seeder_demo_berhasil_di_lingkungan_testing(): void
    {
        $this->seed(UserRoleSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@razen.com', 'role' => Role::SUPER_ADMIN->value]);
        $this->assertDatabaseHas('users', ['email' => 'pemasaran@razen.com', 'role' => Role::MANAJER_PEMASARAN->value]);
    }

    /** S04: Seeder demo melempar DomainException jika dijalankan pada lingkungan produksi. */
    public function test_s04_seeder_demo_ditolak_di_lingkungan_production(): void
    {
        App::detectEnvironment(fn () => 'production');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Seeder demo akun tidak diizinkan dijalankan pada lingkungan produksi.');

        $seeder = new UserRoleSeeder();
        $seeder->run();
    }

    /** S04: Seeder demo tidak menimpa password pengguna existing. */
    public function test_s04_seeder_tidak_menimpa_password_user_existing(): void
    {
        $existingHash = Hash::make('PasswordRahasiaAsli123!');
        $user = User::factory()->create([
            'email' => 'admin@razen.com',
            'password' => $existingHash,
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $this->seed(UserRoleSeeder::class);

        $user->refresh();
        $this->assertTrue(Hash::check('PasswordRahasiaAsli123!', $user->password));
        $this->assertFalse(Hash::check('password123', $user->password));
    }

    /** NS01: Backend menolak custom_fields yang tidak terdaftar pada tipe produk (422). */
    public function test_ns01_backend_menolak_field_dinamis_tidak_terdaftar(): void
    {
        $brand = $this->createBrand();
        $manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $manager->brands()->attach($brand->id);

        $type = $this->createProductTypeWithFields($brand);

        $response = $this->actingAs($manager)->postJson(route('manajer_pemasaran.produk.store'), [
            'merek_id' => $brand->id,
            'product_type_id' => $type->id,
            'name' => 'Layanan Baru',
            'description' => 'Deskripsi layanan lengkap.',
            'status' => 'active',
            'custom_fields' => [
                'field_liar_ilegal' => 'Payload Injection',
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['custom_fields.field_liar_ilegal']);
    }

    /** NS01: Backend menolak nilai opsi select yang tidak terdaftar dalam definisi. */
    public function test_ns01_backend_menolak_opsi_select_tidak_valid(): void
    {
        $brand = $this->createBrand();
        $manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $manager->brands()->attach($brand->id);

        $type = $this->createProductTypeWithFields($brand);

        $response = $this->actingAs($manager)->postJson(route('manajer_pemasaran.produk.store'), [
            'merek_id' => $brand->id,
            'product_type_id' => $type->id,
            'name' => 'Layanan Baru',
            'description' => 'Deskripsi layanan lengkap.',
            'status' => 'active',
            'custom_fields' => [
                'durasi_sesi' => '120 Menit Ilegal',
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['custom_fields.durasi_sesi']);
    }

    /** NS01: Backend menerima nilai atribut dinamis yang sah sesuai definisi tipe produk. */
    public function test_ns01_backend_menerima_field_dinamis_sah(): void
    {
        $brand = $this->createBrand();
        $manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $manager->brands()->attach($brand->id);

        $type = $this->createProductTypeWithFields($brand);

        $response = $this->actingAs($manager)->post(route('manajer_pemasaran.produk.store'), [
            'merek_id' => $brand->id,
            'product_type_id' => $type->id,
            'name' => 'Layanan Baru Sah',
            'description' => 'Deskripsi layanan lengkap dan terverifikasi.',
            'status' => 'active',
            'custom_fields' => [
                'durasi_sesi' => '60 Menit',
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('produk', ['nama' => 'Layanan Baru Sah']);
    }
}

