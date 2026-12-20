<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupDatabaseCommand extends Command
{
    /** Nama dan signature perintah konsol (AK-06: Retensi 30 hari sesuai SRS). */
    protected $signature = 'backup:database {--keep=30 : Jumlah hari retensi penyimpanan cadangan (SRS: 30 hari)}';

    /** Deskripsi perintah konsol. */
    protected $description = 'Melakukan pencadangan data basis data otomatis ke berkas terkompresi (AK-06)';

    /** Eksekusi pencadangan database. */
    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = now()->format('Y-m-d_His');
        $dbName = config('database.connections.mysql.database', 'razen_db');
        $filename = "backup_{$dbName}_{$timestamp}.sql";
        $filepath = "{$backupDir}/{$filename}";
        $gzPath = "{$filepath}.gz";

        $this->info("Memulai pencadangan basis data [{$dbName}]...");

        $tables = DB::connection()->select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $dbName;

        $handle = fopen($filepath, 'w');
        if (!$handle) {
            $this->error("Gagal membuka berkas tujuan cadangan.");
            return self::FAILURE;
        }

        // Tulis header SQL
        fwrite($handle, "-- PENCADANGAN BASIS DATA OTOMATIS SPOT RAZEN (AK-06)\n");
        fwrite($handle, "-- Waktu Dibuat: " . now()->toIso8601String() . "\n");
        fwrite($handle, "-- Basis Data: {$dbName}\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
        fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

        foreach ($tables as $tableObj) {
            $prop = (array) $tableObj;
            $table = reset($prop);

            $this->line("• Mencadangkan tabel: {$table}");

            // Dapatkan DDL CREATE TABLE
            $createTableRes = DB::connection()->select("SHOW CREATE TABLE `{$table}`");
            if (!empty($createTableRes)) {
                $createArr = (array) $createTableRes[0];
                $createSql = $createArr['Create Table'] ?? reset($createArr);
                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
                fwrite($handle, $createSql . ";\n\n");
            }

            // Dapatkan Data Baris
            $rows = DB::table($table)->get();
            if ($rows->isNotEmpty()) {
                foreach ($rows->chunk(50) as $chunk) {
                    $insertValues = [];
                    foreach ($chunk as $row) {
                        $values = array_map(function ($val) {
                            if (is_null($val)) return "NULL";
                            return "'" . addslashes((string) $val) . "'";
                        }, (array) $row);
                        $insertValues[] = "(" . implode(", ", $values) . ")";
                    }
                    if (!empty($insertValues)) {
                        fwrite($handle, "INSERT INTO `{$table}` VALUES " . implode(", ", $insertValues) . ";\n");
                    }
                }
                fwrite($handle, "\n");
            }
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);

        // Kompresi berkas SQL menjadi gzip
        $data = file_get_contents($filepath);
        $gzdata = gzencode($data, 9);
        file_put_contents($gzPath, $gzdata);
        unlink($filepath); // hapus berkas raw .sql

        $sizeKb = round(filesize($gzPath) / 1024, 2);
        $this->info("✓ Pencadangan selesai: {$filename}.gz ({$sizeKb} KB)");

        // Rotasi pembersihan cadangan lama berbasis umur hari sesuai SRS AK-06 (30 hari)
        $keepDays = max(1, (int) $this->option('keep') ?: 30);
        $cutoffTimestamp = now()->subDays($keepDays)->timestamp;
        $allBackups = collect(File::files($backupDir))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql.gz'))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values();

        foreach ($allBackups as $oldFile) {
            if ($oldFile->getMTime() < $cutoffTimestamp) {
                File::delete($oldFile->getPathname());
                $this->line("Rotasi ({$keepDays} hari): menghapus cadangan lama {$oldFile->getFilename()}");
            }
        }

        AuditLog::record(
            action: 'backup_database',
            auditable: null,
            description: "Pencadangan basis data otomatis berhasil: {$filename}.gz ({$sizeKb} KB)"
        );

        return self::SUCCESS;
    }
}
