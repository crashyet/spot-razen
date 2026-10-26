<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MarketingTemplate>
 */
class MarketingTemplateFactory extends Factory
{
    protected $model = MarketingTemplate::class;

    /** Definisi state bawaan template pemasaran. */
    public function definition(): array
    {
        $judul = fake()->sentence(4);

        return [
            'id_publik' => (string) Str::uuid(),
            'merek_id' => Brand::factory(),
            'kategori' => 'landing_page',
            'judul' => $judul,
            'slug' => Str::slug($judul) . '-' . fake()->unique()->numberBetween(100, 999),
            'tajuk_utama' => 'Solusi Terbaik Untuk Kebutuhan Bisnis Anda',
            'isi_konten' => fake()->paragraphs(3, true),
            'ajakan_bertindak' => 'Daftar Sekarang',
            'susunan_blok' => [
                ['tipe' => 'hero', 'judul' => 'Hero Banner', 'konten' => 'Penawaran Spesial'],
                ['tipe' => 'manfaat', 'judul' => 'Manfaat Utama', 'konten' => 'Fitur Unggulan'],
                ['tipe' => 'cta', 'judul' => 'Aksi Cepat', 'konten' => 'Hubungi Kami'],
            ],
            'item_faq' => [
                ['pertanyaan' => 'Bagaimana cara pemesanan?', 'jawaban' => 'Klik tombol CTA di atas.'],
            ],
            'versi' => 1,
            'status' => 'draft',
            'status_kepatuhan' => 'pending',
            'catatan_kepatuhan' => null,
            'dibuat_oleh_id' => User::factory(),
        ];
    }

    /** State template landing page siap ditinjau. */
    public function submitted(): static
    {
        return $this->state(fn () => [
            'status' => 'submitted',
        ]);
    }

    /** State template yang telah lolos kepatuhan. */
    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => 'approved',
            'status_kepatuhan' => 'passed',
        ]);
    }
}
