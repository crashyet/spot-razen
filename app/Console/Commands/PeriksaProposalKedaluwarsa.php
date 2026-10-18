<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\SolutionProposal;
use Illuminate\Console\Command;

class PeriksaProposalKedaluwarsa extends Command
{
    /** Nama dan signature perintah konsol (PR-08). */
    protected $signature = 'proposal:cek-kedaluwarsa';

    /** Deskripsi perintah konsol. */
    protected $description = 'Memeriksa dan menandai proposal penawaran yang telah melewati batas masa berlaku sebagai kedaluwarsa.';

    /** Eksekusi perintah konsol. */
    public function handle(): int
    {
        $today = now()->toDateString();

        // Cari proposal aktif yang telah melewati tanggal berlaku_hingga
        $expiredProposals = SolutionProposal::whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'revised'])
            ->whereNotNull('berlaku_hingga')
            ->where('berlaku_hingga', '<', $today)
            ->get();

        $count = $expiredProposals->count();

        foreach ($expiredProposals as $proposal) {
            $oldStatus = $proposal->status;
            $proposal->update([
                'status' => 'expired',
            ]);

            AuditLog::record(
                action: 'expire_proposal',
                auditable: $proposal,
                description: "Proposal {$proposal->nomor_proposal} otomatis ditandai kedaluwarsa karena telah melewati masa berlaku ({$proposal->berlaku_hingga}).",
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => 'expired']
            );
        }

        $this->info("Pemeriksaan selesai. Sebanyak {$count} proposal ditandai sebagai kedaluwarsa.");

        return Command::SUCCESS;
    }
}
