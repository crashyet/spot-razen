<?php

namespace App\Console\Commands;

use App\Services\PengingatTagihanService;
use Illuminate\Console\Command;

class KirimPengingatJatuhTempoCommand extends Command
{
    /** Nama dan signature perintah konsol (OP-05). */
    protected $signature = 'pesanan:ingatkan-jatuh-tempo';

    /** Deskripsi perintah konsol. */
    protected $description = 'Memeriksa dan mengirimkan notifikasi pengingat pembayaran WhatsApp otomatis untuk pesanan yang mendekati atau melewati jatuh tempo.';

    /** Eksekusi perintah konsol. */
    public function handle(PengingatTagihanService $service): int
    {
        $this->info('Memulai pemindaian pesanan yang menunggu pembayaran...');

        $result = $service->kirimPengingatJatuhTempo();

        $this->info('Proses pengingat tagihan selesai:');
        $this->line("- Diproses : {$result['diproses']} pesanan");
        $this->line("- Terkirim : {$result['terkirim']} pengingat WhatsApp");
        $this->line("- Dilewati : {$result['dilewati']} pesanan");
        $this->line("- Gagal    : {$result['gagal']} pengingat");

        return Command::SUCCESS;
    }
}
