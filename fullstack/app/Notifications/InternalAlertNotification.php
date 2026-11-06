<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InternalAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $judul,
        public string $pesan,
        public string $tipe = 'info', // lead_panas | sla_warning | system_error | info
        public ?string $tautan = null,
        public array $extraData = []
    ) {}

    /** Saluran pengiriman notifikasi internal (AK-04). */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** Format data tersimpan di tabel database notifications. */
    public function toArray(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'tipe' => $this->tipe,
            'tautan' => $this->tautan,
            'extra' => $this->extraData,
            'waktu' => now()->toIso8601String(),
        ];
    }
}
