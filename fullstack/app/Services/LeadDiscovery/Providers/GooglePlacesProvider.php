<?php

namespace App\Services\LeadDiscovery\Providers;

use App\Contracts\LeadDiscoveryProviderInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Penyedia Data Penemuan Lead via Google Places API Resmi (LD-01).
 * Mengambil data bisnis publik: nama, alamat, telepon, kategori, koordinat, situs.
 */
class GooglePlacesProvider implements LeadDiscoveryProviderInterface
{
    protected string $apiKey;
    protected int $dailyLimit;

    public function __construct(array $config = [])
    {
        $this->apiKey = $config['api_key'] ?? config('services.lead_discovery.google_places.api_key', env('GOOGLE_PLACES_API_KEY', ''));
        $this->dailyLimit = (int) ($config['daily_limit'] ?? config('services.lead_discovery.google_places.daily_limit', env('GOOGLE_PLACES_DAILY_LIMIT', 500)));
    }

    public function getIdentifier(): string
    {
        return 'google_places';
    }

    public function getDisplayName(): string
    {
        return 'Google Places API (Resmi)';
    }

    public function getQuotaStatus(): array
    {
        $todayKey = 'google_places_quota_' . now()->toDateString();
        $used = (int) Cache::get($todayKey, 0);

        return [
            'provider' => $this->getIdentifier(),
            'daily_limit' => $this->dailyLimit,
            'used' => $used,
            'remaining' => max(0, $this->dailyLimit - $used),
        ];
    }

    public function search(array $criteria): array
    {
        $query = trim($criteria['query'] ?? '');
        $location = trim($criteria['location'] ?? '');
        $limit = min(60, max(1, (int) ($criteria['limit'] ?? 20)));

        if (empty($query)) {
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => null,
                'error' => 'Kata kunci pencarian bisnis wajib diisi.',
            ];
        }

        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => 0,
                'error' => 'Google Places API Key belum dikonfigurasi pada environment.',
            ];
        }

        $todayKey = 'google_places_quota_' . now()->toDateString();
        $used = (int) Cache::get($todayKey, 0);

        if ($used >= $this->dailyLimit) {
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => 0,
                'error' => 'Batas kuota harian Google Places API telah tercapai.',
            ];
        }

        $searchText = $query;
        if (!empty($location)) {
            $searchText .= " in {$location}";
        }

        try {
            $response = Http::timeout(15)->get('https://maps.googleapis.com/maps/api/place/textsearch/json', [
                'query' => $searchText,
                'key' => $this->apiKey,
                'language' => 'id',
            ]);

            if (!$response->successful()) {
                Log::error("Google Places API error: " . $response->body());
                return [
                    'success' => false,
                    'data' => [],
                    'quota_used' => 0,
                    'quota_remaining' => max(0, $this->dailyLimit - $used),
                    'error' => 'Panggilan Google Places API gagal: ' . $response->status(),
                ];
            }

            $json = $response->json();
            $status = $json['status'] ?? 'UNKNOWN_ERROR';

            if ($status !== 'OK' && $status !== 'ZERO_RESULTS') {
                return [
                    'success' => false,
                    'data' => [],
                    'quota_used' => 0,
                    'quota_remaining' => max(0, $this->dailyLimit - $used),
                    'error' => "Google Places API status: {$status} (" . ($json['error_message'] ?? '') . ")",
                ];
            }

            $rawResults = $json['results'] ?? [];
            $results = [];

            foreach (array_slice($rawResults, 0, $limit) as $item) {
                $placeId = $item['place_id'] ?? null;
                $details = $this->fetchPlaceDetails($placeId);

                $results[] = [
                    'place_id' => $placeId,
                    'name' => $item['name'] ?? 'Bisnis Tanpa Nama',
                    'category' => !empty($item['types']) ? implode(', ', array_slice($item['types'], 0, 2)) : 'Bisnis Komersial',
                    'address' => $details['formatted_address'] ?? $item['formatted_address'] ?? null,
                    'city' => $this->extractCityFromAddress($item['formatted_address'] ?? '', $location),
                    'province' => null,
                    'phone' => $details['international_phone_number'] ?? $details['formatted_phone_number'] ?? null,
                    'website' => $details['website'] ?? null,
                    'rating' => isset($item['rating']) ? (float) $item['rating'] : null,
                    'user_ratings_total' => (int) ($item['user_ratings_total'] ?? 0),
                    'coordinates' => [
                        'lat' => $item['geometry']['location']['lat'] ?? null,
                        'lng' => $item['geometry']['location']['lng'] ?? null,
                    ],
                ];
            }

            $cost = count($results) > 0 ? 1 : 0;
            Cache::put($todayKey, $used + $cost, now()->endOfDay());

            return [
                'success' => true,
                'data' => $results,
                'quota_used' => $cost,
                'quota_remaining' => max(0, $this->dailyLimit - ($used + $cost)),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi Google Places gagal: " . $e->getMessage());
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => max(0, $this->dailyLimit - $used),
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function fetchPlaceDetails(?string $placeId): array
    {
        if (!$placeId || empty($this->apiKey)) {
            return [];
        }

        try {
            $resp = Http::timeout(5)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'formatted_phone_number,international_phone_number,website,formatted_address',
                'key' => $this->apiKey,
                'language' => 'id',
            ]);

            if ($resp->successful() && ($resp->json('status') === 'OK')) {
                return $resp->json('result') ?? [];
            }
        } catch (\Throwable $e) {
            // Silently ignore detail fetch error
        }

        return [];
    }

    protected function extractCityFromAddress(string $address, string $defaultCity): string
    {
        if (preg_match('/(?:Kota|Kabupaten|Kab\.|Kota Administrasi)\s+([A-Za-z\s]+)/i', $address, $matches)) {
            return trim($matches[0]);
        }
        return $defaultCity ?: 'Indonesia';
    }
}

