<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BrandAsset>
 */
class BrandAssetFactory extends Factory
{
    protected $model = BrandAsset::class;

    /** Definisi state bawaan aset merek. */
    public function definition(): array
    {
        return [
            'merek_id' => Brand::factory(),
            'nama_aset' => 'Logo Resmi ' . fake()->company(),
            'tipe_aset' => 'logo',
            'jalur_berkas' => 'brand_assets/sample_logo.png',
            'kode_warna_hex' => '#1D2F8C',
            'muatan_aturan' => null,
            'apakah_aktif' => true,
            'dibuat_oleh_id' => User::factory(),
        ];
    }

    /** State khusus untuk aset palet warna. */
    public function paletWarna(): static
    {
        return $this->state(fn () => [
            'tipe_aset' => 'palet_warna',
            'jalur_berkas' => null,
            'kode_warna_hex' => fake()->hexColor(),
        ]);
    }

    /** State khusus untuk aset aturan klaim (MP-08). */
    public function aturanKlaim(): static
    {
        return $this->state(fn () => [
            'tipe_aset' => 'aturan_klaim',
            'jalur_berkas' => null,
            'kode_warna_hex' => null,
            'muatan_aturan' => [
                'klaim_terlarang' => ['pasti sembuh', 'garansi 100% untung', 'bebas risiko'],
                'teks_wajib' => ['Hasil dapat bervariasi', 'Syarat dan ketentuan berlaku'],
                'nomor_izin' => 'BPOM/KEMENKES-2026-X',
            ],
        ]);
    }
}
