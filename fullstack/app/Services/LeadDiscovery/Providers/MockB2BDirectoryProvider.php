<?php

namespace App\Services\LeadDiscovery\Providers;

use App\Contracts\LeadDiscoveryProviderInterface;
use App\Support\ContactNormalizer;
use Illuminate\Support\Facades\Cache;

/**
 * Penyedia Mock Direktori Bisnis B2B Indonesia (LD-03).
 * Digunakan untuk pengujian lokal, sandbox, dan simulasi penemuan lead tanpa biaya API eksternal.
 */
class MockB2BDirectoryProvider implements LeadDiscoveryProviderInterface
{
    protected int $dailyLimit = 1000;

    public function getIdentifier(): string
    {
        return 'mock_directory';
    }

    public function getDisplayName(): string
    {
        return 'Direktori Bisnis B2B Indonesia (Mock)';
    }

    public function getQuotaStatus(): array
    {
        $todayKey = 'mock_directory_quota_' . now()->toDateString();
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
        $query = trim(strtolower($criteria['query'] ?? ''));
        $location = trim($criteria['location'] ?? 'Jakarta');
        $limit = min(50, max(1, (int) ($criteria['limit'] ?? 10)));

        $todayKey = 'mock_directory_quota_' . now()->toDateString();
        $used = (int) Cache::get($todayKey, 0);

        if ($used + $limit > $this->dailyLimit) {
            return [
                'success' => false,
                'data' => [],
                'quota_used' => 0,
                'quota_remaining' => max(0, $this->dailyLimit - $used),
                'error' => 'Batas kuota harian penyedia telah tercapai.',
            ];
        }

        // Mock database data usaha publik
        $mockCatalog = [
            [
                'name' => 'PT Mandiri Perkasa Konstruksi',
                'category' => 'Kontraktor & Konstruksi',
                'phone' => '0215566778',
                'wa' => '081298765431',
                'address' => 'Jl. TB Simatupang No. 45',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'website' => 'https://mandirikonstruksi.co.id',
                'rating' => 4.6,
                'reviews' => 42,
                'lat' => -6.2951,
                'lng' => 106.8223,
            ],
            [
                'name' => 'CV Sumber Makmur Baja',
                'category' => 'Supplier Material & Baja',
                'phone' => '0218899112',
                'wa' => '081388776655',
                'address' => 'Kawasan Industri Pulogadung Blok B',
                'city' => 'Jakarta Timur',
                'province' => 'DKI Jakarta',
                'website' => 'https://sumbermakmurbaja.com',
                'rating' => 4.3,
                'reviews' => 18,
                'lat' => -6.1983,
                'lng' => 106.9142,
            ],
            [
                'name' => 'PT Razen Mitra Cemerlang',
                'category' => 'Jasa Konsultan Teknologi',
                'phone' => '0217788990',
                'wa' => '081122334455',
                'address' => 'Wisma Asri Tower Lt. 8, Rasuna Said',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'website' => 'https://razenmitra.id',
                'rating' => 4.9,
                'reviews' => 56,
                'lat' => -6.2198,
                'lng' => 106.8312,
            ],
            [
                'name' => 'PT Barokah Umroh Mandiri',
                'category' => 'Biro Perjalanan Haji & Umroh',
                'phone' => '0315544332',
                'wa' => '081234567801',
                'address' => 'Jl. Manyar Kertoarjo No. 12',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'website' => 'https://barokahumroh.com',
                'rating' => 4.8,
                'reviews' => 110,
                'lat' => -7.2798,
                'lng' => 112.7601,
            ],
            [
                'name' => 'CV Karya Gemilang Sejahtera',
                'category' => 'Kontraktor & Renovasi',
                'phone' => '0318877665',
                'wa' => '081334455667',
                'address' => 'Jl. Raya Rungkut Industri No. 8',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'website' => 'https://karyagemilang.co.id',
                'rating' => 4.4,
                'reviews' => 24,
                'lat' => -7.3211,
                'lng' => 112.7599,
            ],
            [
                'name' => 'Klinik Pratama Sehat Bersama',
                'category' => 'Kesehatan & Klinik',
                'phone' => '0227766554',
                'wa' => '081223344556',
                'address' => 'Jl. Ir. H. Juanda No. 102',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'website' => 'https://kliniksehatbersama.com',
                'rating' => 4.7,
                'reviews' => 85,
                'lat' => -6.8912,
                'lng' => 107.6145,
            ],
            [
                'name' => 'PT Bandung Sukses Logistik',
                'category' => 'Logistik & Pengiriman',
                'phone' => '0226655443',
                'wa' => '081556677889',
                'address' => 'Jl. Soekarno Hatta No. 412',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'website' => 'https://bslogistik.co.id',
                'rating' => 4.2,
                'reviews' => 31,
                'lat' => -6.9421,
                'lng' => 107.6321,
            ],
        ];

        // Saring berdasarkan kata kunci atau lokasi jika ada
        $results = [];
        foreach ($mockCatalog as $idx => $item) {
            $matchQuery = empty($query) || 
                          str_contains(strtolower($item['name']), $query) || 
                          str_contains(strtolower($item['category']), $query);
            $matchLocation = empty($location) || 
                             str_contains(strtolower($item['city']), strtolower($location)) || 
                             str_contains(strtolower($item['province']), strtolower($location));

            if ($matchQuery || $matchLocation) {
                $uniqueHash = substr(md5($item['name'] . $item['city']), 0, 12);
                $results[] = [
                    'place_id' => 'mock_place_' . $uniqueHash,
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'address' => $item['address'],
                    'city' => $item['city'],
                    'province' => $item['province'],
                    'phone' => $item['wa'] ?: $item['phone'],
                    'website' => $item['website'],
                    'rating' => $item['rating'],
                    'user_ratings_total' => $item['reviews'],
                    'coordinates' => ['lat' => $item['lat'], 'lng' => $item['lng']],
                ];
            }

            if (count($results) >= $limit) {
                break;
            }
        }

        // Jika pencarian spesifik tapi kosong, buat 1 kandidat dinamis realistis
        if (empty($results) && !empty($query)) {
            $capQuery = ucwords($query);
            $capLocation = ucwords($location);
            $uniqueHash = substr(md5($query . $location), 0, 10);
            $results[] = [
                'place_id' => 'mock_place_' . $uniqueHash,
                'name' => "PT {$capQuery} Nusantara",
                'category' => "Spesialis {$capQuery}",
                'address' => "Jl. Raya Utama Bisnis No. {$limit}, {$capLocation}",
                'city' => $capLocation,
                'province' => 'Indonesia',
                'phone' => '0812' . rand(10000000, 99999999),
                'website' => "https://" . strtolower(str_replace(' ', '', $query)) . ".co.id",
                'rating' => 4.5,
                'user_ratings_total' => rand(15, 60),
                'coordinates' => ['lat' => -6.2000, 'lng' => 106.8166],
            ];
        }

        Cache::put($todayKey, $used + count($results), now()->endOfDay());

        return [
            'success' => true,
            'data' => $results,
            'quota_used' => count($results),
            'quota_remaining' => max(0, $this->dailyLimit - ($used + count($results))),
            'error' => null,
        ];
    }
}

