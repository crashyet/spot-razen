<?php

namespace App\Console\Commands;

use App\Services\DripService;
use Illuminate\Console\Command;

class ProcessDripCampaignsCommand extends Command
{
    /** Nama dan signature perintah konsol (BC-05). */
    protected $signature = 'drip:process';

    /** Deskripsi perintah konsol. */
    protected $description = 'Memproses dan mengeksekusi pengiriman urutan langkah pesan otomatis (Drip Campaign) yang telah terjadwal.';

    /** Eksekusi perintah konsol. */
    public function handle(DripService $dripService): int
    {
        $this->info('Memulai pemrosesan alur pesan otomatis (Drip Sequences)...');

        $result = $dripService->prosesLangkahTerjadwal();

        $this->info("Pemrosesan selesai:");
        $this->line("- Diproses  : {$result['diproses']} peserta");
        $this->line("- Terkirim  : {$result['terkirim']} pesan");
        $this->line("- Dihentikan: {$result['dihentikan']} peserta (auto-stop)");
        $this->line("- Gagal     : {$result['gagal']} pesan");

        return Command::SUCCESS;
    }
}
