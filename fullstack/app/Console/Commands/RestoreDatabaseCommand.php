<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class RestoreDatabaseCommand extends Command
{
    /** Nama dan signature perintah pemulihan (AK-06). */
    protected $signature = 'backup:restore {--file= : Nama berkas cadangan di storage/app/backups}';

    /** Deskripsi perintah konsol. */
    protected $description = 'Melakukan pemulihan basis data dari berkas cadangan terdaftar (AK-06)';

    /** Eksekusi pemulihan database. */
    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        $fileName = $this->option('file');

        if (!$fileName) {
            $files = collect(File::files($backupDir))
                ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql.gz'))
                ->sortByDesc(fn ($f) => $f->getMTime())
                ->values();

            if ($files->isEmpty()) {
                $this->error("Tidak ditemukan berkas cadangan di {$backupDir}.");
                return self::FAILURE;
            }

            $fileName = $files->first()->getFilename();
        }

        $gzPath = "{$backupDir}/{$fileName}";
        if (!File::exists($gzPath)) {
            $this->error("Berkas cadangan tidak ditemukan: {$gzPath}");
            return self::FAILURE;
        }

        $this->warn("Memulai pemulihan basis data dari: {$fileName}");

        try {
            $gzdata = file_get_contents($gzPath);
            $sqlContent = gzdecode($gzdata);

            if ($sqlContent === false) {
                $this->error("Gagal mendekode berkas cadangan terkompresi.");
                return self::FAILURE;
            }

            // Eksekusi SQL dump dengan penonaktifan foreign keys
            DB::unprepared($sqlContent);

            AuditLog::record(
                action: 'restore_database',
                auditable: null,
                description: "Pemulihan basis data berhasil dilakukan dari berkas: {$fileName}"
            );

            $this->info("✓ Pemulihan basis data dari berkas {$fileName} berhasil diselesaikan.");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Gagal melakukan pemulihan: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
