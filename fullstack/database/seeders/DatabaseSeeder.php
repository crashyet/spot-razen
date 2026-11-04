<?php

namespace Database\Seeders;

use DomainException;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Menjalankan seeder basis data aplikasi dengan proteksi lingkungan produksi (S04). */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new DomainException('DatabaseSeeder tidak diizinkan dijalankan pada lingkungan produksi.');
        }

        $this->call([
            UserRoleSeeder::class,
            ProdukLayananSeeder::class,
            ResearchStage7Seeder::class,
        ]);
    }
}
