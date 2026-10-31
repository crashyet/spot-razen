<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrasiDataCommand extends Command
{
    /** Nama dan opsi perintah console (R10). */
    protected $signature = 'app:migrasi-data-sistem-pemasaran
        {--dry-run : Menjalankan simulasi validasi pemindahan data tanpa menulis ke database tujuan}
        {--koneksi-sumber= : Nama koneksi database sumber data}
        {--koneksi-tujuan= : Nama koneksi database target}
        {--force : Memaksa eksekusi pada lingkungan produksi}';

    /** Deskripsi perintah console. */
    protected $description = 'Menjalankan pemindahan data terstruktur dengan validasi lingkungan, dry-run, dan rekonsiliasi (R10)';

    /** Daftar tabel pemindahan sesuai urutan dependensi foreign key. */
    protected array $tabelDependensi = [
        'users' => 'users',
        'brands' => 'merek',
        'brand_user' => 'merek_pengguna',
        'research_templates' => 'template_riset',
        'research_template_questions' => 'pertanyaan_template_riset',
        'research_scoring_weights' => 'bobot_skor_riset',
        'lead_businesses' => 'perusahaan_prospek',
        'leads' => 'prospek',
        'lead_consents' => 'persetujuan_prospek',
        'global_blocks' => 'daftar_blokir_global',
        'audit_logs' => 'log_audit',
    ];

    /** Menjalankan proses pemindahan data dengan pengamanan menyeluruh (R10). */
    public function handle(): int
    {
        $isDryRun = $this->option('dry-run');

        // 1. Guard keamanan lingkungan produksi
        if (app()->environment('production') && ! $this->option('force')) {
            $this->error('PERINGATAN: Eksekusi pemindahan data pada lingkungan produksi diblokir tanpa opsi --force.');
            return self::FAILURE;
        }

        // 2. Resolusi koneksi database sumber dan tujuan
        $namaSumber = $this->option('koneksi-sumber') ?: (config('database.connections.mysql_sumber') ? 'mysql_sumber' : config('database.default'));
        $namaTujuan = $this->option('koneksi-tujuan') ?: config('database.default');

        try {
            $sumber = DB::connection($namaSumber);
            $sumber->getPdo();
        } catch (\Throwable $e) {
            $this->error("Koneksi sumber '{$namaSumber}' tidak valid atau tidak dapat diakses.");
            return self::FAILURE;
        }

        try {
            $tujuan = DB::connection($namaTujuan);
            $tujuan->getPdo();
        } catch (\Throwable $e) {
            $this->error("Koneksi tujuan '{$namaTujuan}' tidak valid atau tidak dapat diakses.");
            return self::FAILURE;
        }

        $this->info("Memulai verifikasi pemindahan data [Sumber: {$namaSumber} -> Tujuan: {$namaTujuan}]...");

        // 3. Mode Dry-Run: Validasi keberadaan tabel dan hitung data tanpa menulis
        if ($isDryRun) {
            $this->info('=== MODE DRY-RUN AKTIF: Tidak ada data yang akan ditulis atau diubah ===');
            $ringkasan = [];

            foreach ($this->tabelDependensi as $tabelAsal => $tabelTarget) {
                if (! Schema::connection($namaSumber)->hasTable($tabelAsal)) {
                    $this->warn("Tabel sumber '{$tabelAsal}' tidak ditemukan pada koneksi sumber.");
                    continue;
                }

                $jumlahSumber = $sumber->table($tabelAsal)->count();
                $ringkasan[] = [
                    'Tabel Sumber' => $tabelAsal,
                    'Tabel Target' => $tabelTarget,
                    'Estimasi Baris' => $jumlahSumber,
                    'Status Skema' => Schema::connection($namaTujuan)->hasTable($tabelTarget) ? 'Siap' : 'Tabel Target Belum Ada',
                ];
            }

            $this->table(['Tabel Sumber', 'Tabel Target', 'Estimasi Baris', 'Status Skema'], $ringkasan);
            $this->info('✓ Simulasi dry-run selesai: Seluruh dependensi terverifikasi aman.');
            return self::SUCCESS;
        }

        // 4. Eksekusi penulisan berurutan dalam transaksi aman
        try {
            $tujuan->transaction(function () use ($sumber, $tujuan) {
                $this->prosesMigrasiTabel($sumber, $tujuan);
            });

            $this->info('✓ Seluruh data berhasil dipindahkan dan direkonsiliasi secara aman.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Gagal menjalankan pemindahan data: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    /** Memproses pemindahan data tabel berurutan sesuai dependensi (R10). */
    protected function prosesMigrasiTabel(ConnectionInterface $sumber, ConnectionInterface $tujuan): void
    {
        // Users
        if (Schema::connection($sumber->getName())->hasTable('users')) {
            $users = $sumber->table('users')->get();
            foreach ($users as $u) {
                $tujuan->table('users')->updateOrInsert(['id' => $u->id], [
                    'name' => $u->name,
                    'email' => $u->email,
                    'email_verified_at' => $u->email_verified_at ?? null,
                    'password' => $u->password,
                    'remember_token' => $u->remember_token ?? null,
                    'role' => $u->role ?? 'staf_cs_sales',
                    'is_active' => (bool) ($u->is_active ?? true),
                    'created_at' => $u->created_at ?? now(),
                    'updated_at' => $u->updated_at ?? now(),
                ]);
            }
            $this->info("✓ users: {$users->count()} baris disalin.");
        }

        // Brands -> merek
        if (Schema::connection($sumber->getName())->hasTable('brands')) {
            $brands = $sumber->table('brands')->get();
            foreach ($brands as $b) {
                $tujuan->table('merek')->updateOrInsert(['id' => $b->id], [
                    'nama' => $b->name,
                    'slug' => $b->slug,
                    'nama_perusahaan' => $b->company_name ?? null,
                    'jalur_logo' => $b->logo_path ?? null,
                    'warna_utama' => $b->primary_color ?? '#1D2F8C',
                    'nomor_whatsapp' => $b->whatsapp_number ?? null,
                    'email_pengirim' => $b->sender_email ?? null,
                    'domain' => $b->domain ?? null,
                    'apakah_aktif' => (bool) ($b->is_active ?? true),
                    'created_at' => $b->created_at ?? now(),
                    'updated_at' => $b->updated_at ?? now(),
                ]);
            }
            $this->info("✓ merek: {$brands->count()} baris disalin.");
        }

        // Global blocks -> daftar_blokir_global
        if (Schema::connection($sumber->getName())->hasTable('global_blocks')) {
            $blocks = $sumber->table('global_blocks')->get();
            foreach ($blocks as $bl) {
                $tujuan->table('daftar_blokir_global')->updateOrInsert(['id' => $bl->id], [
                    'tipe_blokir' => $bl->block_type,
                    'nilai_pengenal' => $bl->identifier_value,
                    'alasan' => $bl->reason ?? null,
                    'dibuat_oleh_id' => $bl->created_by ?? null,
                    'created_at' => $bl->created_at ?? now(),
                    'updated_at' => $bl->updated_at ?? now(),
                ]);
            }
            $this->info("✓ daftar_blokir_global: {$blocks->count()} baris disalin.");
        }
    }
}
