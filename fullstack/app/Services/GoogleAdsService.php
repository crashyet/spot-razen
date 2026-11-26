<?php

namespace App\Services;

use Google\Ads\GoogleAds\Lib\OAuth2TokenBuilder;
use Google\Ads\GoogleAds\Lib\V26\GoogleAdsClient;
use Google\Ads\GoogleAds\Lib\V26\GoogleAdsClientBuilder;
use Google\Ads\GoogleAds\V26\Services\Client\CustomerServiceClient;
use Google\Ads\GoogleAds\V26\Services\Client\GoogleAdsServiceClient;
use Google\Ads\GoogleAds\V26\Services\ListAccessibleCustomersRequest;
use Google\Ads\GoogleAds\V26\Services\SearchGoogleAdsRequest;
use Google\ApiCore\ApiException;
use Illuminate\Support\Facades\Log;

class GoogleAdsService
{
    protected ?GoogleAdsClient $client = null;

    /**
     * Membangun GoogleAdsClient menggunakan konfigurasi dari config/google_ads.php.
     */
    public function getClient(): GoogleAdsClient
    {
        if ($this->client !== null) {
            return $this->client;
        }

        if (! class_exists('Google\Ads\GoogleAds\Lib\OAuth2TokenBuilder')) {
            throw new \RuntimeException('Google Ads SDK belum terpasang atau tidak tersedia.');
        }

        $oAuth2Credential = (new OAuth2TokenBuilder())
            ->withClientId(config('google_ads.client_id'))
            ->withClientSecret(config('google_ads.client_secret'))
            ->withRefreshToken(config('google_ads.refresh_token'))
            ->build();

        $builder = (new GoogleAdsClientBuilder())
            ->withDeveloperToken(config('google_ads.developer_token'))
            ->withOAuth2Credential($oAuth2Credential);

        $loginCustomerId = config('google_ads.login_customer_id');
        if (!empty($loginCustomerId)) {
            $builder->withLoginCustomerId((int) str_replace('-', '', $loginCustomerId));
        }

        $transport = config('google_ads.transport');
        if (!empty($transport)) {
            $builder->withTransport($transport);
        }

        $this->client = $builder->build();

        return $this->client;
    }

    /**
     * Mengambil CustomerServiceClient.
     */
    public function getCustomerServiceClient(): CustomerServiceClient
    {
        return $this->getClient()->getCustomerServiceClient();
    }

    /**
     * Mengambil GoogleAdsServiceClient untuk query GAQL.
     */
    public function getGoogleAdsServiceClient(): GoogleAdsServiceClient
    {
        return $this->getClient()->getGoogleAdsServiceClient();
    }

    /**
     * Mengambil daftar resource name akun yang bisa diakses oleh token ini.
     *
     * @return array<string>
     */
    public function listAccessibleCustomers(): array
    {
        $customerServiceClient = $this->getCustomerServiceClient();
        $response = $customerServiceClient->listAccessibleCustomers(new ListAccessibleCustomersRequest());

        $accessibleCustomers = [];
        foreach ($response->getResourceNames() as $resourceName) {
            $accessibleCustomers[] = $resourceName;
        }

        return $accessibleCustomers;
    }

    /**
     * Menjalankan GAQL (Google Ads Query Language) pada akun tertentu.
     *
     * @param string $customerId Customer ID tanpa tanda strip (misal: "1234567890")
     * @param string $query Query GAQL (misal: "SELECT campaign.id, campaign.name FROM campaign")
     */
    public function search(string $customerId, string $query): array
    {
        $cleanCustomerId = str_replace('-', '', $customerId);
        $googleAdsServiceClient = $this->getGoogleAdsServiceClient();

        $request = new SearchGoogleAdsRequest([
            'customer_id' => $cleanCustomerId,
            'query' => $query,
        ]);

        $stream = $googleAdsServiceClient->search($request);
        $results = [];

        foreach ($stream->iterateAllElements() as $googleAdsRow) {
            $results[] = $googleAdsRow;
        }

        return $results;
    }

    /**
     * Mengambil metrik performa & biaya iklan harian per kampanye dari Google Ads (AD-05).
     *
     * @param string $customerId Customer ID target
     * @param string $date Tanggal target format YYYY-MM-DD
     * @return array<int, array>
     */
    public function fetchDailyCampaignCosts(string $customerId, string $date): array
    {
        $gaql = "SELECT
            campaign.id,
            campaign.name,
            campaign.status,
            segments.date,
            metrics.cost_micros,
            metrics.impressions,
            metrics.clicks,
            metrics.conversions
        FROM campaign
        WHERE segments.date = '{$date}'";

        $rows = $this->search($customerId, $gaql);
        $campaignMetrics = [];

        foreach ($rows as $row) {
            $campaign = $row->getCampaign();
            $metrics = $row->getMetrics();
            $segments = $row->getSegments();

            $costMicros = $metrics ? $metrics->getCostMicros() : 0;
            $costIdr = $costMicros / 1000000;

            $campaignMetrics[] = [
                'external_campaign_id' => (string) $campaign->getId(),
                'external_campaign_name' => $campaign->getName(),
                'status' => $campaign->getStatus(),
                'tanggal' => $segments ? $segments->getDate() : $date,
                'biaya' => $costIdr,
                'cost_micros' => $costMicros,
                'impresi' => $metrics ? $metrics->getImpressions() : 0,
                'klik' => $metrics ? $metrics->getClicks() : 0,
                'konversi' => $metrics ? (int) $metrics->getConversions() : 0,
            ];
        }

        return $campaignMetrics;
    }

    /**
     * Memeriksa kelengkapan konfigurasi Google Ads.
     */
    public function isConfigured(): bool
    {
        return !empty(config('google_ads.client_id'))
            && !empty(config('google_ads.developer_token'))
            && !empty(config('google_ads.refresh_token'));
    }

    /**
     * Mengetes koneksi ke Google Ads API secara aman tanpa memicu fatal exception.
     */
    public function testConnection(): array
    {
        if (! $this->isConfigured()) {
            return [
                'status' => 'not_configured',
                'badge_status' => 'unconfigured',
                'message' => 'Koneksi Google Ads belum tersedia.',
                'description' => 'Periksa konfigurasi integrasi Google Ads sebelum menjalankan diagnostik.',
            ];
        }

        if (! class_exists('Google\Ads\GoogleAds\Lib\OAuth2TokenBuilder')) {
            return [
                'status' => 'sdk_missing',
                'badge_status' => 'unconfigured',
                'message' => 'Koneksi Google Ads belum tersedia.',
                'description' => 'Periksa konfigurasi integrasi Google Ads sebelum menjalankan diagnostik.',
            ];
        }

        try {
            $customers = $this->listAccessibleCustomers();

            return [
                'status' => 'success',
                'badge_status' => 'connected',
                'message' => 'Berhasil terhubung ke Google Ads API!',
                'description' => 'Kredensial integrasi tervalidasi dengan akun Google Ads.',
                'accessible_customers' => $customers,
                'count' => count($customers),
            ];
        } catch (ApiException $e) {
            Log::error('Google Ads API Error: ' . $e->getMessage(), [
                'status' => $e->getStatus(),
                'details' => $e->getMetadata(),
            ]);

            return [
                'status' => 'error',
                'badge_status' => 'failed',
                'message' => 'Pemeriksaan koneksi gagal.',
                'description' => 'Terjadi kendala saat memeriksa integrasi. Silakan periksa konfigurasi atau log sistem.',
                'code' => $e->getCode(),
            ];
        } catch (\Throwable $e) {
            Log::error('Google Ads General Error: ' . $e->getMessage());

            return [
                'status' => 'error',
                'badge_status' => 'failed',
                'message' => 'Pemeriksaan koneksi gagal.',
                'description' => 'Terjadi kendala saat memeriksa integrasi. Silakan periksa konfigurasi atau log sistem.',
            ];
        }
    }
}
