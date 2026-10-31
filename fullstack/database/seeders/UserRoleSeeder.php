<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\User;
use DomainException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /** Jalankan seeder akun demo sintetis dengan pengamanan lingkungan dan kata sandi (S04). */
    public function run(): void
    {
        // 1. Blokir eksekusi seeder demo pada lingkungan produksi (S04)
        if (app()->environment('production')) {
            throw new DomainException('Seeder demo akun tidak diizinkan dijalankan pada lingkungan produksi.');
        }

        // 2. Pastikan Brand Default tersedia untuk relasi akses staf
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

        // 3. Daftar 5 Akun Role Internal Resmi (Pemisahan hak akses sah)
        $accounts = [
            [
                'name' => 'Super Administrator Demo',
                'email' => 'admin@razen.com',
                'role' => Role::SUPER_ADMIN->value,
                'is_active' => true,
            ],
            [
                'name' => 'Manajer Pemasaran Demo',
                'email' => 'pemasaran@razen.com',
                'role' => Role::MANAJER_PEMASARAN->value,
                'is_active' => true,
            ],
            [
                'name' => 'Staf Riset & Data Demo',
                'email' => 'riset@razen.com',
                'role' => Role::STAF_RISET_DATA->value,
                'is_active' => true,
            ],
            [
                'name' => 'Staf CS & Sales Demo',
                'email' => 'cs@razen.com',
                'role' => Role::STAF_CS_SALES->value,
                'is_active' => true,
            ],
            [
                'name' => 'Desainer Konten Demo',
                'email' => 'desainer@razen.com',
                'role' => Role::DESAINER_KONTEN->value,
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $acc) {
            $user = User::where('email', $acc['email'])->first();

            if (! $user) {
                // Pembuatan akun baru dengan kredensial sintetis
                $user = User::create([
                    'name' => $acc['name'],
                    'email' => $acc['email'],
                    'password' => $defaultPassword,
                    'email_verified_at' => now(),
                    'role' => $acc['role'],
                    'is_active' => $acc['is_active'],
                ]);
            } else {
                // Jangan menimpa kata sandi pengguna existing (S04)
                $user->role = $acc['role'];
                $user->is_active = $acc['is_active'];
                $user->save();
            }

            // Hubungkan user internal ke brand default agar memiliki akses operasional
            if ($brand && $user->role !== Role::SUPER_ADMIN->value) {
                $user->brands()->syncWithoutDetaching([$brand->id]);
            }
        }
    }
}
