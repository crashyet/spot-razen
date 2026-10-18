<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    protected $model = Brand::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'nama' => $name,
            'slug' => Str::slug($name),
            'nama_perusahaan' => $name.' PT',
            'jalur_logo' => null,
            'warna_utama' => '#1D2F8C',
            'nomor_whatsapp' => '628'.fake()->numerify('##########'),
            'email_pengirim' => fake()->safeEmail(),
            'domain' => fake()->domainName(),
            'apakah_aktif' => true,
        ];
    }

    /** State untuk brand nonaktif. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'apakah_aktif' => false,
        ]);
    }
}
