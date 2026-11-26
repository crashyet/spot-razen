<?php

namespace App\Services\LeadDiscovery\Providers;

use App\Contracts\LeadDiscoveryProviderInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Penyedia Data Penemuan Lead via Serper.dev Google Maps Places API (LD-01).
 * Mengambil data bisnis nyata langsung dari Google Maps: nama, alamat, nomor telepon/WhatsApp,
 * rating, ulasan, koordinat, dan situs web tanpa perlu verifikasi kartu kredit.
 */
class SerperPlacesProvider implements LeadDiscoveryProviderInterface
{
    protected string $apiKey;
    protected int $dailyLimit;

    public function __construct(array $config = [])
    {
        $this->apiKey = $config['api_key'] ?? config('services.serper.api_key', env('SERPER_API_KEY', ''));
        $this->dailyLimit = (int) ($config['daily_limit'] ?? config('services.serper.daily_limit', env('SERPER_DAILY_LIMIT', 2500)));
    }

    public function getIdentifier(): string
    {
        return 'serper';
    }

    public function getDisplayName(): string
    {
        return 'Google Maps / Places (via Serper.dev)';
    }

    public function getQuotaStatus(): array
    {
        $todayKey = 'serper_places_quota_' . now()->toDateString();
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
        $limit = min(50, max(1, (int) ($criteria['limit'] ?? 20)));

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
                'error' => 'Serper API Key belum dikonfigurasi pada environment.',
            ];
        }

        $todayKey = 'serper_places_quota_' . now()->toDateString();
        $used = (int) Cache::get($todayKey, 0);

        if ($used >= $this->dailyLimit) {
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => 0,
                'error' => 'Batas kuota harian Serper API telah tercapai.',
            ];
        }

        $searchText = $query;
        if (!empty($location)) {
            $searchText .= " {$location}";
        }

        try {
            $response = Http::withOptions(['force_ip_resolve' => 'v4'])
                ->withHeaders([
                    'X-API-KEY' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->timeout(15)
                ->post('https://google.serper.dev/places', [
                    'q' => $searchText,
                    'gl' => 'id',
                    'hl' => 'id',
                    'num' => $limit,
                ]);

            if (!$response->successful()) {
                Log::error("Serper API error: " . $response->status() . " - " . $response->body());
                return [
                    'success' => false,
                    'data' => [],
                    'quota_used' => 0,
                    'quota_remaining' => max(0, $this->dailyLimit - $used),
                    'error' => 'Panggilan Serper API gagal (Status ' . $response->status() . '): ' . $response->body(),
                ];
            }

            $json = $response->json();
            $places = $json['places'] ?? [];
            $results = [];

            foreach ($places as $place) {
                $address = $place['address'] ?? null;
                $city = $this->extractCity($address, $location);
                $province = $this->extractProvince($address);
                $phone = $place['phoneNumber'] ?? null;
                $website = $this->cleanWebsiteUrl($place['website'] ?? null);

                $results[] = [
                    'place_id' => 'serper_' . ($place['cid'] ?? md5(($place['title'] ?? '') . ($address ?? ''))),
                    'name' => $place['title'] ?? 'Bisnis Tanpa Nama',
                    'category' => $place['category'] ?? 'Bisnis & Usaha',
                    'address' => $address,
                    'city' => $city,
                    'province' => $province,
                    'phone' => $phone,
                    'website' => $website,
                    'rating' => isset($place['rating']) ? (float) $place['rating'] : 4.8,
                    'user_ratings_total' => (int) ($place['ratingCount'] ?? 0),
                    'coordinates' => [
                        'lat' => isset($place['latitude']) ? (float) $place['latitude'] : null,
                        'lng' => isset($place['longitude']) ? (float) $place['longitude'] : null,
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
            Log::error("Koneksi Serper gagal: " . $e->getMessage());
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => max(0, $this->dailyLimit - $used),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Membersihkan URL website jika berupa Google Goto redirect.
     */
    protected function cleanWebsiteUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (str_contains($url, 'google.com/goto?url=')) {
            $parsed = parse_url($url);
            parse_str($parsed['query'] ?? '', $query);
            if (!empty($query['url']) && filter_var($query['url'], FILTER_VALIDATE_URL)) {
                return $query['url'];
            }
            return null;
        }

        return $url;
    }

    /**
     * Ekstrak nama kota dari string alamat lengkap Indonesia.
     */
    protected function extractCity(?string $address, string $defaultCity): string
    {
        if (!$address) {
            return $defaultCity ?: 'Indonesia';
        }

        if (preg_match('/(?:Kota|Kabupaten|Kab\.|Kota Administrasi)\s+([A-Za-z\s]+?)(?:,|\s\d{5}|$)/i', $address, $matches)) {
            return trim($matches[0]);
        }

        return $defaultCity ?: 'Indonesia';
    }

    /**
     * Ekstrak nama provinsi dari string alamat lengkap Indonesia.
     */
    protected function extractProvince(?string $address): ?string
    {
        if (!$address) {
            return null;
        }

        $provinces = [
            'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'DI Yogyakarta',
            'Banten', 'Bali', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau',
            'Jambi', 'Sumatera Selatan', 'Lampung', 'Kalimantan Timur', 'Kalimantan Barat',
            'Kalimantan Selatan', 'Sulawesi Selatan', 'Sulawesi Utara', 'Papua',
            'East Java', 'West Java', 'Central Java',
        ];

        foreach ($provinces as $prov) {
            if (stripos($address, $prov) !== false) {
                // Konversi istilah inggris ke bahasa indonesia jika perlu
                if ($prov === 'East Java') return 'Jawa Timur';
                if ($prov === 'West Java') return 'Jawa Barat';
                if ($prov === 'Central Java') return 'Jawa Tengah';
                return $prov;
            }
        }

        return null;
    }
}
