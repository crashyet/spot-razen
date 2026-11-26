<?php

namespace App\Services;

use App\Models\AdConversionLog;
use App\Models\Lead;
use Google\Ads\GoogleAds\V26\Common\UserIdentifier;
use Google\Ads\GoogleAds\V26\Services\ClickConversion;
use Google\Ads\GoogleAds\V26\Services\UploadClickConversionsRequest;
use Google\ApiCore\ApiException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class GoogleAdsConversionService
{
    protected GoogleAdsService $googleAdsService;

    public function __construct(GoogleAdsService $googleAdsService)
    {
        $this->googleAdsService = $googleAdsService;
    }

    /**
     * Mengunggah konversi klik (Offline / Enhanced Conversions) ke Google Ads (AD-02, AD-08).
     *
     * @param Lead $lead Data prospek bersangkutan
     * @param string $eventName Nama event: 'Lead', 'Qualified', 'Purchase'
     * @param float $value Nilai konversi finansial (nominal transaksi)
     * @param string|null $conversionActionId ID Conversion Action di Google Ads (bisa override)
     */
    public function uploadConversion(
        Lead $lead,
        string $eventName = 'Lead',
        float $value = 0.0,
        ?string $conversionActionId = null
    ): array {
        $customerId = config('google_ads.login_customer_id') ?: '8436040407';
        $cleanCustomerId = str_replace('-', '', (string) $customerId);

        // Validasi keberadaan GCLID
        $gclid = $lead->gclid;
        if (empty($gclid)) {
            Log::info("Pengiriman konversi [{$eventName}] dilewati untuk Lead #{$lead->id}: GCLID kosong.");

            return [
                'status' => 'skipped',
                'message' => 'GCLID tidak tersedia pada prospek ini (bukan dari Google Ads).',
            ];
        }

        // Tentukan Conversion Action Resource Name
        $actionId = $conversionActionId ?: config("google_ads.actions.{$eventName}", 'default');
        $conversionActionResourceName = "customers/{$cleanCustomerId}/conversionActions/{$actionId}";

        $now = Carbon::now();
        $conversionDateTime = $now->format('Y-m-d H:i:sP');

        // Buat log awal di tabel log_konversi_iklan
        $log = AdConversionLog::create([
            'prospek_id' => $lead->id,
            'merek_id' => $lead->merek_id,
            'platform' => 'google',
            'nama_event' => $eventName,
            'gclid' => $gclid,
            'nilai_konversi' => $value,
            'mata_uang' => 'IDR',
            'status_pengiriman' => 'pending',
            'jumlah_percobaan' => 1,
            'waktu_konversi' => $now,
        ]);

        if (!$this->googleAdsService->isConfigured() || !class_exists('Google\Ads\GoogleAds\V26\Common\UserIdentifier')) {
            $msg = 'Integrasi Google Ads belum dikonfigurasi pada sistem.';
            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $msg,
            ]);

            return [
                'status' => 'failed',
                'message' => $msg,
            ];
        }

        try {
            $userIdentifiers = [];

            // Identifikasi Email yang di-hash SHA-256 (AD-02)
            if (!empty($lead->email)) {
                $cleanEmail = strtolower(trim($lead->email));
                $userIdentifiers[] = new UserIdentifier([
                    'hashed_email' => hash('sha256', $cleanEmail),
                ]);
            }

            // Identifikasi Telepon E.164 yang di-hash SHA-256 (AD-02)
            $phone = $lead->telepon_ternormalisasi ?: $lead->telepon;
            if (!empty($phone)) {
                $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
                if (!str_starts_with($cleanPhone, '+')) {
                    $cleanPhone = '+' . $cleanPhone;
                }
                $userIdentifiers[] = new UserIdentifier([
                    'hashed_phone_number' => hash('sha256', $cleanPhone),
                ]);
            }

            // Buat objek ClickConversion
            $clickConversion = new ClickConversion([
                'gclid' => $gclid,
                'conversion_action' => $conversionActionResourceName,
                'conversion_date_time' => $conversionDateTime,
                'conversion_value' => (float) $value,
                'currency_code' => 'IDR',
                'user_identifiers' => $userIdentifiers,
            ]);

            $request = new UploadClickConversionsRequest([
                'customer_id' => $cleanCustomerId,
                'conversions' => [$clickConversion],
                'partial_failure' => true,
            ]);

            $conversionClient = $this->googleAdsService->getClient()->getConversionUploadServiceClient();
            $response = $conversionClient->uploadClickConversions($request);

            $results = [];
            foreach ($response->getResults() as $result) {
                $results[] = [
                    'conversion_action' => $result->getConversionAction(),
                    'gclid' => $result->getGclid(),
                    'conversion_date_time' => $result->getConversionDateTime(),
                ];
            }

            $hasPartialFailure = $response->hasPartialFailureError();
            $partialFailureMessage = $hasPartialFailure ? $response->getPartialFailureError()->getMessage() : null;

            if ($hasPartialFailure) {
                $log->update([
                    'status_pengiriman' => 'failed',
                    'pesan_kesalahan' => $partialFailureMessage,
                    'respons_api' => [
                        'partial_failure' => $partialFailureMessage,
                        'results' => $results,
                    ],
                ]);

                return [
                    'status' => 'failed',
                    'message' => $partialFailureMessage,
                ];
            }

            $log->update([
                'status_pengiriman' => 'sent',
                'respons_api' => ['results' => $results],
            ]);

            return [
                'status' => 'sent',
                'message' => "Konversi [{$eventName}] berhasil diunggah ke Google Ads.",
                'data' => $results,
            ];
        } catch (ApiException $e) {
            $errorMessage = $e->getMessage();
            Log::error("Google Ads Conversion Error: {$errorMessage}");

            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $errorMessage,
                'respons_api' => [
                    'status' => $e->getStatus(),
                    'code' => $e->getCode(),
                ],
            ]);

            return [
                'status' => 'failed',
                'message' => $errorMessage,
            ];
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            Log::error("Google Ads Conversion General Error: {$errorMessage}");

            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $errorMessage,
            ]);

            return [
                'status' => 'failed',
                'message' => $errorMessage,
            ];
        }
    }
}
