<?php

namespace App\Console\Commands;

use App\Models\KebijakanRetensi;
use App\Services\RetensiDataService;
use Illuminate\Console\Command;

class JalankanRetensiData extends Command
{
    /** Nama dan tanda tangan perintah console. */
    protected $signature = 'retensi:jalankan {--kebijakan= : ID kebijakan retensi spesifik}';

    /** Deskripsi perintah console. */
    protected $description = 'Menjalankan eksekusi kebijakan retensi data prospek otomatis (AK-07)';

    /** Menjalankan perintah console. */
    public function handle(RetensiDataService $service): int
    {
        $this->info('Memulai pemrosesan kebijakan retensi data...');

        $query = KebijakanRetensi::where('apakah_aktif', true);

        if ($kebijakanId = $this->option('kebijakan')) {
            $query->where('id', $kebijakanId);
        }

        $kebijakanList = $query->get();

        if ($kebijakanList->isEmpty()) {
            $this->warn('Tidak ada kebijakan retensi aktif yang perlu diproses.');
            return self::SUCCESS;
        }

        $adaKegagalan = false;

        foreach ($kebijakanList as $kebijakan) {
            $this->line("Memproses kebijakan: {$kebijakan->nama} (Periode: {$kebijakan->periode_hari} hari, Aksi: {$kebijakan->tindakan})");

            $result = $service->eksekusiKebijakan($kebijakan);

            if (($result['status'] ?? '') === 'success') {
                $this->info("✓ Berhasil: {$result['total_berhasil']} data diproses, {$result['total_dilewati']} dilewati.");
            } elseif (($result['status'] ?? '') === 'partial') {
                $this->warn("! Selesai parsial: {$result['total_berhasil']} berhasil, {$result['total_gagal']} gagal, {$result['total_dilewati']} dilewati.");
                $adaKegagalan = true;
            } else {
                $this->error("✗ Gagal memproses kebijakan: " . ($result['pesan'] ?? 'Terjadi kendala pada seluruh kandidat.'));
                $adaKegagalan = true;
            }
        }

        $this->info('Pemrosesan kebijakan retensi data selesai.');
        return $adaKegagalan ? self::FAILURE : self::SUCCESS;
    }
}
