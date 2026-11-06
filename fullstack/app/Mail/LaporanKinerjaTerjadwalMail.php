<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LaporanKinerjaTerjadwalMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $recipient,
        public string $periode,
        public array $ringkasan,
        public $kinerjaCS,
        public array $biayaLayanan,
        public array $atribusi,
        public ?string $csvContent = null,
        public ?string $csvFilename = null
    ) {}

    /** Amplop pengiriman laporan analitik terjadwal (DB-07). */
    public function envelope(): Envelope
    {
        $subject = "📊 Laporan Analitik Pemasaran & Penjualan Terjadwal (" . ucfirst($this->periode) . ") - " . config('app.name', 'SPOT Razen');

        return new Envelope(
            from: new Address(config('mail.from.address', 'laporan@razen.co.id'), 'Sistem Otomasi Pemasaran SPOT'),
            subject: $subject,
        );
    }

    /** Konten tampilan email laporan eksekutif. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.laporan_terjadwal',
            with: [
                'recipient' => $this->recipient,
                'periode' => $this->periode,
                'ringkasan' => $this->ringkasan,
                'kinerjaCS' => $this->kinerjaCS,
                'biayaLayanan' => $this->biayaLayanan,
                'atribusi' => $this->atribusi,
                'tanggalCetak' => now()->translatedFormat('d F Y, H:i') . ' WIB',
            ]
        );
    }

    /** Lampiran berkas laporan CSV jika tersedia (DB-07). */
    public function attachments(): array
    {
        $attachments = [];

        if (!empty($this->csvContent)) {
            $filename = $this->csvFilename ?: 'laporan-kinerja-' . now()->format('Ymd') . '.csv';
            $attachments[] = Attachment::fromData(fn () => $this->csvContent, $filename)
                ->withMime('text/csv');
        }

        return $attachments;
    }
}
