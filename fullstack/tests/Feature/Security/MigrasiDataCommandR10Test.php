<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class MigrasiDataCommandR10Test extends TestCase
{
    use RefreshDatabase;

    /** R10: Mode dry-run berjalan sukses dan tidak memodifikasi data pada target. */
    public function test_r10_dry_run_berhasil_dan_tidak_menulis_data_ke_target(): void
    {
        $koneksi = config('database.default');
        $this->artisan('app:migrasi-data-sistem-pemasaran', [
            '--dry-run' => true,
            '--koneksi-sumber' => $koneksi,
            '--koneksi-tujuan' => $koneksi,
        ])
            ->expectsOutputToContain('MODE DRY-RUN AKTIF: Tidak ada data yang akan ditulis atau diubah')
            ->expectsOutputToContain('Simulasi dry-run selesai: Seluruh dependensi terverifikasi aman.')
            ->assertExitCode(0);
    }

    /** R10: Eksekusi pada lingkungan produksi tanpa opsi --force diblokir (Exit Code 1). */
    public function test_r10_eksekusi_di_production_tanpa_force_diblokir(): void
    {
        App::detectEnvironment(fn () => 'production');
        $koneksi = config('database.default');

        $this->artisan('app:migrasi-data-sistem-pemasaran', [
            '--koneksi-sumber' => $koneksi,
            '--koneksi-tujuan' => $koneksi,
        ])
            ->expectsOutputToContain('PERINGATAN: Eksekusi pemindahan data pada lingkungan produksi diblokir tanpa opsi --force.')
            ->assertExitCode(1);
    }

    /** R10: Eksekusi pada lingkungan produksi dengan opsi --force diizinkan melanjutkan validasi. */
    public function test_r10_eksekusi_di_production_dengan_force_diizinkan_dry_run(): void
    {
        App::detectEnvironment(fn () => 'production');
        $koneksi = config('database.default');

        $this->artisan('app:migrasi-data-sistem-pemasaran', [
            '--dry-run' => true,
            '--force' => true,
            '--koneksi-sumber' => $koneksi,
            '--koneksi-tujuan' => $koneksi,
        ])
            ->expectsOutputToContain('MODE DRY-RUN AKTIF: Tidak ada data yang akan ditulis atau diubah')
            ->assertExitCode(0);
    }

    /** R10: Koneksi sumber yang tidak terkonfigurasi ditolak secara terstruktur. */
    public function test_r10_koneksi_sumber_tidak_valid_ditolak(): void
    {
        $koneksi = config('database.default');
        $this->artisan('app:migrasi-data-sistem-pemasaran', [
            '--koneksi-sumber' => 'koneksi_palsu_tidak_ada',
            '--koneksi-tujuan' => $koneksi,
        ])
            ->expectsOutputToContain("Koneksi sumber 'koneksi_palsu_tidak_ada' tidak valid atau tidak dapat diakses.")
            ->assertExitCode(1);
    }

    /** R10: Output console tidak membocorkan PII atau data kredensial. */
    public function test_r10_output_tidak_mengekspos_pii_atau_kredensial(): void
    {
        $brand = Brand::create(['nama' => 'Brand Uji', 'slug' => 'brand-uji', 'apakah_aktif' => true]);
        $user = User::factory()->create(['email' => 'superadmin.rahasia@example.com']);
        $koneksi = config('database.default');

        $this->artisan('app:migrasi-data-sistem-pemasaran', [
            '--dry-run' => true,
            '--koneksi-sumber' => $koneksi,
            '--koneksi-tujuan' => $koneksi,
        ])
            ->doesntExpectOutput('superadmin.rahasia@example.com')
            ->assertExitCode(0);
    }
}

