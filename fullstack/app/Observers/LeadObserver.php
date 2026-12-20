<?php

namespace App\Observers;

use App\Jobs\KirimKonversiIklanJob;
use App\Models\Lead;
use App\Services\PipelineService;

class LeadObserver
{
    /**
     * Menangani event setelah Lead dibuat.
     * Mengirim event konversi 'Lead' jika prospek berasal dari klik iklan (AD-02).
     */
    public function created(Lead $lead): void
    {
        // Validasi awal nomor WhatsApp saat prospek dibuat (SG-02)
        if (!empty($lead->telepon_ternormalisasi) || !empty($lead->telepon)) {
            $phone = $lead->telepon_ternormalisasi ?: $lead->telepon;
            $isValidPattern = \App\Support\ContactNormalizer::validateIndonesianPhone($phone);
            if (!$isValidPattern) {
                $lead->is_whatsapp_valid = false;
                $lead->saveQuietly();
            }
        }

        if (!empty($lead->gclid)) {
            KirimKonversiIklanJob::dispatch($lead, 'Lead', 0.0);
        }

        app(PipelineService::class)->pastikanKartuProspek($lead); // Kartu pipeline dibuat saat prospek tertaut produk
    }

    /**
     * Menangani event setelah Lead diperbarui.
     * Mengirim event feedback loop ke Google Ads jika status kualifikasi berubah (AD-08).
     */
    public function updated(Lead $lead): void
    {
        if ($lead->wasChanged(['telepon', 'telepon_ternormalisasi'])) {
            $phone = $lead->telepon_ternormalisasi ?: $lead->telepon;
            $lead->is_whatsapp_valid = !empty($phone)
                ? \App\Support\ContactNormalizer::validateIndonesianPhone($phone)
                : null;
            $lead->saveQuietly();
        }

        if ($lead->wasChanged('produk_id')) {
            app(PipelineService::class)->pastikanKartuProspek($lead);
        }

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
