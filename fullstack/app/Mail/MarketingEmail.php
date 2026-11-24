<?php

namespace App\Mail;

use App\Models\Brand;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class MarketingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Lead $lead,
        public string $subjectLine,
        public string $contentBody,
        public ?Brand $brand = null
    ) {
        $this->brand = $brand ?? $lead->brand;
    }

    /** Mendefinisikan envelope email, pengirim terautentikasi, dan subjek (BC-04). */
    public function envelope(): Envelope
    {
        $fromEmail = $this->brand?->email_pengirim ?: config('mail.from.address', 'halo@razen.co.id');
        $fromName = $this->brand?->nama ?: config('mail.from.name', 'Razen Smart Service');

        return new Envelope(
            from: new Address($fromEmail, $fromName),
            subject: $this->subjectLine,
        );
    }

    /** Menambahkan header kepatuhan RFC 8058 & RFC 2369 List-Unsubscribe 1-klik (BC-04). */
    public function headers(): Headers
    {
        $unsubscribeUrl = $this->lead->unsubscribe_url;
        $fromEmail = $this->brand?->email_pengirim ?: config('mail.from.address', 'noreply@crashyet.tech');
        $mailto = "mailto:{$fromEmail}?subject=Unsubscribe%20" . urlencode($this->lead->email);

        return new Headers(
            text: [
                'List-Unsubscribe' => "<{$unsubscribeUrl}>, <{$mailto}>",
                'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
            ]
        );
    }

    /** Konten HTML email pemasaran terformat rapi dengan footer kepatuhan. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.marketing',
            with: [
                'lead' => $this->lead,
                'brand' => $this->brand,
                'contentBody' => $this->contentBody,
                'unsubscribeUrl' => $this->lead->unsubscribe_url,
                'subjectLine' => $this->subjectLine,
            ]
        );
    }
}
