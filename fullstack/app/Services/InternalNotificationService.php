<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\InternalAlertNotification;
use Illuminate\Support\Facades\Notification;

class InternalNotificationService
{
    /** Pintu gerbang pengiriman pesan keluar terpusat (Aturan Emas #2). */
    protected ?OutboundGateway $outboundGateway;

    public function __construct(?OutboundGateway $outboundGateway = null)
    {
        $this->outboundGateway = $outboundGateway;
    }

    /** Mengirim notifikasi internal prospek panas (hot lead) masuk (AK-04, CS-03). */
    public function notifyHotLead(Lead $lead): void
    {
        $brandId = $lead->merek_id;

        // Cari Manajer Pemasaran dan Staf CS penerima
        $recipients = User::where('is_active', true)
            ->where(function ($q) use ($brandId, $lead) {
                $q->where('role', 'super_admin')
                  ->orWhere(function ($mq) use ($brandId) {
                      $mq->where('role', 'manajer_pemasaran')
                         ->whereHas('brands', fn ($b) => $b->where('merek.id', $brandId));
                  });
                if ($lead->ditugaskan_ke_id) {
                    $q->orWhere('id', $lead->ditugaskan_ke_id);
                }
            })
            ->get();

        $productName = $lead->product ? $lead->product->nama : 'Layanan Pilihan';
        $judul = "🔥 PROSPEK PANAS: {$lead->nama} (Skor: {$lead->skor})";
        $pesan = "Prospek berminat tinggi pada {$productName} dengan skor {$lead->skor}/100. Segera hubungi prospek.";
        $tautan = route('staf_cs_sales.inbox.index', ['lead' => $lead->id]);

        Notification::send($recipients, new InternalAlertNotification(
            judul: $judul,
            pesan: $pesan,
            tipe: 'lead_panas',
            tautan: $tautan,
            extraData: ['lead_id' => $lead->id, 'skor' => $lead->skor]
        ));

        // Jika petugas CS memiliki nomor telepon tersimpan, kirim peringatan WA instan
        if ($lead->assignedTo && !empty($lead->assignedTo->phone) && $this->outboundGateway) {
            $msgWa = "🚨 *NOTIFIKASI STAF CS: PROSPEK PANAS BARU*\n\n" .
                "Halo {$lead->assignedTo->name}, Anda mendapat tugas penanganan prospek panas:\n" .
                "• Nama: *{$lead->nama}*\n" .
                "• Produk: *{$productName}*\n" .
                "• Skor Minat: *{$lead->skor}/100*\n\n" .
                "Segera buka inbox untuk respons pertama!";
            $this->outboundGateway->kirimPesanKeStaf($lead->assignedTo->phone, $msgWa);
        }
    }

    /** Mengirim notifikasi peringatan pelanggaran SLA respons CS (AK-04, CS-05). */
    public function notifySlaWarning(Lead $lead, int $sisaMenit = 5): void
    {
        $recipients = collect();
        if ($lead->assignedTo) {
            $recipients->push($lead->assignedTo);
        }

        $managers = User::where('is_active', true)
            ->where('role', 'manajer_pemasaran')
            ->whereHas('brands', fn ($b) => $b->where('merek.id', $lead->merek_id))
            ->get();
        $recipients = $recipients->merge($managers)->unique('id');

        $judul = "⚠️ PERINGATAN SLA RESPONS: {$lead->nama}";
        $pesan = "Waktu respons pertama prospek {$lead->nama} tersisa {$sisaMenit} menit sebelum melanggar batas SLA.";
        $tautan = route('staf_cs_sales.inbox.index', ['lead' => $lead->id]);

        Notification::send($recipients, new InternalAlertNotification(
            judul: $judul,
            pesan: $pesan,
            tipe: 'sla_warning',
            tautan: $tautan,
            extraData: ['lead_id' => $lead->id, 'sisa_menit' => $sisaMenit]
        ));
    }

    /** Mengirim notifikasi kegagalan sistem / antrean integrasi ke Super Admin (AK-04, AK-05). */
    public function notifySystemFailure(string $serviceName, string $errorMessage, ?array $context = null): void
    {
        $admins = User::where('is_active', true)->where('role', 'super_admin')->get();

        $judul = "🚨 KEGAGALAN INTEGRASI SISTEM: {$serviceName}";
        $pesan = "Terjadi kegagalan pada layanan {$serviceName}: {$errorMessage}";

        Notification::send($admins, new InternalAlertNotification(
            judul: $judul,
            pesan: $pesan,
            tipe: 'system_error',
            tautan: url('/super-admin/log-audit'),
            extraData: ['service' => $serviceName, 'error' => $errorMessage, 'context' => $context]
        ));

        AuditLog::record(
            action: 'kegagalan_sistem',
            auditable: null,
            description: "Kegagalan pada {$serviceName}: {$errorMessage}"
        );
    }
}
