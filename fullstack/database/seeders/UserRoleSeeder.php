<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat akun dengan 5 role sistem internal dan 1 akun customer.
     */
    public function run(): void
    {
        // 1. Pastikan Brand Default tersedia untuk relasi akses staf
        $brand = Brand::firstOrCreate(
            ['slug' => 'razen-smart-service'],
            [
                'nama' => config('smartservice.company.name', 'PT. Razen Smart Service'),
                'nama_perusahaan' => config('smartservice.company.name', 'PT. Razen Smart Service'),
                'warna_utama' => '#1D2F8C',
                'nomor_whatsapp' => config('smartservice.company.whatsapp_bot_number', '085183700720'),
                'email_pengirim' => config('smartservice.company.email', 'kontak@razen.co.id'),
                'apakah_aktif' => true,
            ]
        );

        $defaultPassword = Hash::make('password123');

        // 2. Daftar 5 Akun Role Internal + 1 Akun Customer
        $accounts = [
            [
                'name' => 'Super Administrator',
                'email' => 'admin@razen.com',
                'role' => Role::SUPER_ADMIN->value,
                'is_active' => true,
            ],
            [
                'name' => 'Manajer Pemasaran',
                'email' => 'pemasaran@razen.com',
                'role' => Role::MANAJER_PEMASARAN->value,
                'is_active' => true,
            ],
            [
                'name' => 'Staf Riset & Data',
                'email' => 'riset@razen.com',
                'role' => Role::STAF_RISET_DATA->value,
                'is_active' => true,
            ],
            [
                'name' => 'Staf CS & Sales',
                'email' => 'cs@razen.com',
                'role' => Role::STAF_CS_SALES->value,
                'is_active' => true,
            ],
            [
                'name' => 'Desainer Konten',
                'email' => 'desainer@razen.com',
                'role' => Role::DESAINER_KONTEN->value,
                'is_active' => true,
            ],
            [
                'name' => 'Customer / Pelanggan',
                'email' => 'customer@gmail.com',
                'role' => Role::STAF_CS_SALES->value, // fallback role internal terendah/default
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $acc) {
            $user = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => $defaultPassword,
                    'email_verified_at' => now(),
                ]
            );

            // Set role dan is_active secara eksplisit
            $user->role = $acc['role'];
            $user->is_active = $acc['is_active'];
            $user->save();

            // Hubungkan user internal ke brand default agar memiliki akses operasional
            if ($brand && $user->role !== Role::SUPER_ADMIN->value) {
                $user->brands()->syncWithoutDetaching([$brand->id]);
            }
        }
    }
}
