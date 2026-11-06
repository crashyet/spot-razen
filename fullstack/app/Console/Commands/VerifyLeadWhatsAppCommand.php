<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Services\OutboundGateway;
use Illuminate\Console\Command;

/**
 * Command Validasi Real-time Nomor WhatsApp Prospek (SG-02).
 */
class VerifyLeadWhatsAppCommand extends Command
{
    protected $signature = 'lead:verify-whatsapp {--limit=100 : Jumlah maksimal prospek yang diverifikasi} {--all : Periksa ulang semua nomor termasuk yang sudah valid}';

    protected $description = 'Memverifikasi status keaktifan nomor WhatsApp prospek secara real-time ke gateway WhatsApp (SG-02)';

    public function handle(OutboundGateway $gateway): int
    {
        $limit = (int) $this->option('limit');
        $checkAll = $this->option('all');

        $query = Lead::query()->whereNotNull('telepon');

        if (!$checkAll) {
            $query->whereNull('is_whatsapp_valid');
        }

        $leads = $query->limit($limit)->get();

        if ($leads->isEmpty()) {
            $this->info('Tidak ada nomor prospek yang perlu diverifikasi.');
            return Command::SUCCESS;
        }

        $this->info("Memverifikasi {$leads->count()} nomor prospek ke WhatsApp Gateway...");

        $validCount = 0;
        $invalidCount = 0;

        foreach ($leads as $lead) {
            $result = $gateway->validasiNomorWhatsApp($lead);
            $isValid = !empty($result['registered']);

            if ($isValid) {
                $validCount++;
                $this->line(" [✓] {$lead->nama} ({$lead->telepon}) -> Terdaftar di WhatsApp");
            } else {
                $invalidCount++;
                $this->warn(" [✗] {$lead->nama} ({$lead->telepon}) -> Tidak terdaftar / format salah: " . ($result['error'] ?? 'Unregistered'));
            }

            AuditLog::record(
                action: 'verify_whatsapp_realtime',
                auditable: $lead,
                description: "Verifikasi real-time nomor WhatsApp prospek {$lead->nama}: " . ($isValid ? 'VALID' : 'TIDAK VALID'),
                newValues: ['is_whatsapp_valid' => $isValid]
            );
        }

        $this->info("Verifikasi selesai. {$validCount} valid, {$invalidCount} tidak terdaftar.");
        return Command::SUCCESS;
    }
}

