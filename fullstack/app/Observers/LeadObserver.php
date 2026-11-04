<?php

namespace App\Observers;

use App\Jobs\KirimKonversiIklanJob;
use App\Models\Lead;

class LeadObserver
{
    /**
     * Menangani event setelah Lead dibuat.
     * Mengirim event konversi 'Lead' jika prospek berasal dari klik iklan (AD-02).
     */
    public function created(Lead $lead): void
    {
        if (!empty($lead->gclid)) {
            KirimKonversiIklanJob::dispatch($lead, 'Lead', 0.0);
        }
    }

    /**
     * Menangani event setelah Lead diperbarui.
     * Mengirim event feedback loop ke Google Ads jika status kualifikasi berubah (AD-08).
     */
    public function updated(Lead $lead): void
    {
        if ($lead->wasChanged('status') && !empty($lead->gclid)) {
            $newStatus = strtolower($lead->status);

            if ($newStatus === 'qualified') {
                KirimKonversiIklanJob::dispatch($lead, 'Qualified', 0.0);
            } elseif ($newStatus === 'won') {
                $orderValue = (float) ($lead->orders()->where('status_pembayaran', 'paid')->sum('total_harga') ?: 0.0);
                KirimKonversiIklanJob::dispatch($lead, 'Purchase', $orderValue);
            }
        }
    }
}
