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
        $in3Days = now()->addDays(3)->toDateString();
        $gateway = app(\App\Services\OutboundGateway::class);

        // 1. Kirim pengingat otomatis untuk proposal yang mendekati batas kedaluwarsa (H-3 dan H-1) (PR-08)
        $expiringSoon = SolutionProposal::whereIn('status', ['approved', 'presented'])
            ->whereNotNull('berlaku_hingga')
            ->whereBetween('berlaku_hingga', [$today, $in3Days])
            ->with(['lead', 'brand'])
            ->get();

        $reminderCount = 0;
        foreach ($expiringSoon as $proposal) {
            $lead = $proposal->lead;
            if (!$lead || empty($lead->telepon)) {
                continue;
            }

            // Hindari pengingat berulang di hari yang sama
            $alreadyReminded = \App\Models\ProspectInteraction::where('prospek_id', $lead->id)
                ->where('ringkasan', 'like', "%Pengingat Masa Berlaku Proposal {$proposal->nomor_proposal}%")
                ->whereDate('waktu_interaksi', $today)
                ->exists();

            if (!$alreadyReminded) {
                $publicUrl = route('landing.proposal.public', $proposal->token_akses);
                $msg = "Halo Kak {$lead->nama}, kami ingin menginfokan bahwa penawaran solusi kami (*{$proposal->nomor_proposal}*) akan berakhir masa berlakunya pada {$proposal->berlaku_hingga->format('d M Y')}.\n\nKakak dapat meninjau kembali rincian penawaran pada tautan berikut:\n{$publicUrl}\n\nSilakan hubungi kami jika ada pertanyaan atau penyesuaian ya Kak. Terima kasih!";

                $res = $gateway->kirimPesan($lead, 'whatsapp', $msg, [
                    'is_reply' => false,
                    'is_template' => false,
                    'sender_name' => 'Sistem Notifikasi Proposal',
                ]);

                if (!empty($res['success'])) {
                    $reminderCount++;
                    \App\Models\ProspectInteraction::create([
                        'merek_id' => $proposal->merek_id,
                        'prospek_id' => $lead->id,
                        'tipe_interaksi' => 'whatsapp',
                        'nama_kontak' => 'Pengingat Proposal Otomatis',
                        'waktu_interaksi' => now(),
                        'ringkasan' => "Pengingat Masa Berlaku Proposal {$proposal->nomor_proposal} (Berlaku hingga {$proposal->berlaku_hingga->format('d M Y')}).",
                        'sentimen_prospek' => 'neutral',
                        'apakah_selesai' => true,
                    ]);
                }
            }
        }

        // 2. Cari proposal aktif yang telah melewati tanggal berlaku_hingga dan tandai expired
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

        $this->info("Pemeriksaan selesai: {$reminderCount} pengingat dikirim, {$count} proposal ditandai sebagai kedaluwarsa.");

        return Command::SUCCESS;
    }
}
