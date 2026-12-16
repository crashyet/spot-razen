<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadConsent;

/** Pencatat bukti persetujuan PDP dari formulir publik (AK-03, SG-06). */
class PersetujuanPublikService
{
    /** Mencatat izin WhatsApp dan email yang dicentang pengunjung beserta sumbernya. */
    public function catat(Lead $lead, string $urlSumber, string $konteks): void
    {
        $kanal = ['whatsapp'];
        if (! empty($lead->email)) {
            $kanal[] = 'email';
        }

        foreach ($kanal as $k) {
            LeadConsent::create([
                'merek_id' => $lead->merek_id,
                'prospek_id' => $lead->id,
                'kanal' => $k,
                'status_persetujuan' => 'granted',
                'teks_persetujuan' => "Pengunjung mencentang persetujuan kebijakan privasi pada {$konteks}.",
                'diperoleh_pada' => now(),
                'url_sumber' => mb_substr($urlSumber, 0, 255),
            ]);
        }

        $lead->forceFill(array_filter([
            'status_persetujuan_whatsapp' => 'granted',
            'status_persetujuan_email' => ! empty($lead->email) ? 'granted' : null,
        ]))->saveQuietly();
    }
}
