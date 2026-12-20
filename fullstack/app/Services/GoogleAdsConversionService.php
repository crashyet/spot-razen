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
                $friendlyError = self::formatFriendlyError((string) $partialFailureMessage);
                $log->update([
                    'status_pengiriman' => 'failed',
                    'pesan_kesalahan' => $friendlyError,
                    'respons_api' => [
                        'partial_failure' => $partialFailureMessage,
                        'results' => $results,
                    ],
                ]);

                return [
                    'status' => 'failed',
                    'message' => $friendlyError,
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
            $rawError = $e->getMessage();
            $friendlyError = self::formatFriendlyError($rawError);
            Log::error("Google Ads Conversion Error: {$rawError}");

            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $friendlyError,
                'respons_api' => [
                    'status' => $e->getStatus(),
                    'code' => $e->getCode(),
                ],
            ]);

            return [
                'status' => 'failed',
                'message' => $friendlyError,
            ];
        } catch (\Throwable $e) {
            $rawError = $e->getMessage();
            $friendlyError = self::formatFriendlyError($rawError);
            Log::error("Google Ads Conversion General Error: {$rawError}");

            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $friendlyError,
            ]);

            return [
                'status' => 'failed',
                'message' => $friendlyError,
            ];
        }
    }

    /**
     * Menjalankan simulasi uji konversi diagnostik TANPA menyisipkan data ke tabel prospek produksi (AD-06).
     */
    public function uploadTestConversion(int $brandId, array $testData): array
    {
        $eventName = $testData['event_name'] ?? 'Lead';
        $value = (float) ($testData['nilai'] ?? 0);
        $gclid = (string) ($testData['gclid'] ?? '');
        $namaUji = (string) ($testData['nama'] ?? 'Simulasi Uji Diagnostik');
        $email = (string) ($testData['email'] ?? '');
        $telepon = (string) ($testData['telepon'] ?? '');

        $now = Carbon::now();
        $log = AdConversionLog::create([
            'prospek_id' => null,
            'merek_id' => $brandId,
            'platform' => 'google',
            'apakah_uji' => true,
            'nama_uji' => $namaUji,
            'nama_event' => $eventName,
            'gclid' => $gclid,
            'nilai_konversi' => $value,
            'mata_uang' => 'IDR',
            'status_pengiriman' => 'pending',
            'jumlah_percobaan' => 1,
            'waktu_konversi' => $now,
        ]);

        if (!$this->googleAdsService->isConfigured() || !class_exists('Google\Ads\GoogleAds\V26\Common\UserIdentifier')) {
            $msg = 'Integrasi Google Ads belum dikonfigurasi. Lengkapi kredensial akun Google Ads pada menu Integrasi Iklan terlebih dahulu.';
            $log->update(['status_pengiriman' => 'failed', 'pesan_kesalahan' => $msg]);
            return ['status' => 'failed', 'message' => $msg];
        }

        $customerId = config('google_ads.login_customer_id');
        if (empty($customerId)) {
            $msg = 'Customer ID Google Ads belum diisi. Atur akun Google Ads pada menu Integrasi Iklan.';
            $log->update(['status_pengiriman' => 'failed', 'pesan_kesalahan' => $msg]);
            return ['status' => 'failed', 'message' => $msg];
        }

        $cleanCustomerId = str_replace('-', '', (string) $customerId);
        $actionId = config("google_ads.actions.{$eventName}", 'default');
        $conversionActionResourceName = "customers/{$cleanCustomerId}/conversionActions/{$actionId}";

        try {
            $userIdentifiers = [];
            if ($email !== '') {
                $userIdentifiers[] = new UserIdentifier([
                    'hashed_email' => hash('sha256', strtolower(trim($email))),
                ]);
            }
            if ($telepon !== '') {
                $cleanPhone = preg_replace('/[^0-9]/', '', $telepon);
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

            $clickConversion = new ClickConversion([
                'gclid' => $gclid,
                'conversion_action' => $conversionActionResourceName,
                'conversion_date_time' => $now->format('Y-m-d H:i:sP'),
                'conversion_value' => $value,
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

            if ($response->hasPartialFailureError()) {
                $rawMsg = (string) $response->getPartialFailureError()->getMessage();
                $friendly = self::formatFriendlyError($rawMsg);
                $log->update([
                    'status_pengiriman' => 'failed',
                    'pesan_kesalahan' => $friendly,
                    'respons_api' => ['partial_failure' => $rawMsg],
                ]);
                return ['status' => 'failed', 'message' => $friendly];
            }

            $log->update([
                'status_pengiriman' => 'sent',
                'respons_api' => ['mode' => 'diagnostic_test', 'status' => 'ok'],
            ]);

            return [
                'status' => 'sent',
                'message' => "Simulasi konversi [{$eventName}] berhasil terkirim ke Google Ads tanpa memengaruhi data prospek asli.",
            ];
        } catch (\Throwable $e) {
            $rawMsg = $e->getMessage();
            $friendly = self::formatFriendlyError($rawMsg);
            Log::warning("Google Ads Diagnostic Test Error: {$rawMsg}");
            $log->update([
                'status_pengiriman' => 'failed',
                'pesan_kesalahan' => $friendly,
            ]);
            return ['status' => 'failed', 'message' => $friendly];
        }
    }

    /** Menerjemahkan pesan error teknis Google Ads / OAuth / gRPC ke Bahasa Indonesia yang jelas bagi manajer (AD-06). */
    public static function formatFriendlyError(string $rawError): string
    {
        $lower = strtolower($rawError);

        if (str_contains($lower, 'invalid_grant') || str_contains($lower, 'expired or revoked')) {
            return 'Token akses (Refresh Token) Google Ads telah kedaluwarsa atau dicabut. Silakan sambungkan ulang akun Google Ads pada menu Integrasi Iklan.';
        }
        if (str_contains($lower, 'cloud_project_not_approved') || str_contains($lower, 'developer_token_not_approved')) {
            return 'Developer Token Google Ads masih berstatus uji coba (Test Account) dan belum disetujui untuk akun produksi. Gunakan Test Account atau ajukan Basic Access di Google Ads API Center.';
        }
        if (str_contains($lower, 'customer_not_enabled')) {
            return 'Akun Google Ads (Customer ID) belum aktif atau ditangguhkan. Periksa status akun di dashboard Google Ads.';
        }
        if (str_contains($lower, 'permission_denied') || str_contains($lower, 'unauthenticated') || str_contains($lower, 'authorization_error')) {
            return 'Akses Google Ads ditolak (izin akun tidak mencukupi). Pastikan akun Google yang terhubung memiliki hak akses ke Customer ID tersebut.';
        }
        if (str_contains($lower, 'click_not_found') || str_contains($lower, 'invalid_gclid') || str_contains($lower, 'unparseable_gclid')) {
            return 'Kode klik iklan (GCLID) tidak dikenali oleh Google Ads karena merupakan kode contoh/simulasi. Gunakan GCLID asli dari klik iklan untuk verifikasi produksi.';
        }
        if (str_contains($lower, 'conversion_action') && str_contains($lower, 'not_found')) {
            return 'ID Conversion Action Google Ads belum terdaftar pada akun tersebut. Periksa pengaturan Conversion Action ID.';
        }
        if (str_contains($lower, 'could not resolve host') || str_contains($lower, 'connection timed out') || str_contains($lower, 'curl error')) {
            return 'Server tidak dapat terhubung ke API Google Ads (kendala koneksi jaringan). Silakan coba beberapa saat lagi.';
        }

        return 'Pengiriman ke Google Ads gagal: akun iklan belum tersambung penuh atau kredensial perlu diperbarui di menu Integrasi Iklan.';
    }
}
