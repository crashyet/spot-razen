<?php

namespace App\Services\LeadDiscovery;

use App\Contracts\LeadDiscoveryProviderInterface;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadDiscoveryCandidate;
use App\Models\LeadSource;
use App\Services\LeadDiscovery\Providers\GooglePlacesProvider;
use App\Services\LeadDiscovery\Providers\SerperPlacesProvider;
use App\Support\ContactNormalizer;
use App\Support\DuplicateDetector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Manajer Penemuan Lead Multi-Penyedia (LD-01, LD-03).
 * Mengorkestrasi pencarian tempat/bisnis publik dan alur impor calon prospek ke basis data utama.
 */
class LeadDiscoveryManager
{
    /** @var array<string, LeadDiscoveryProviderInterface> */
    protected array $providers = [];

    protected string $defaultProvider;

    public function __construct()
    {
        $this->defaultProvider = config('services.lead_discovery.default', 'serper');

        // Daftarkan penyedia bawaan: Serper.dev Google Maps sebagai penyedia utama dan Google Places
        $this->registerProvider(new SerperPlacesProvider());
        $this->registerProvider(new GooglePlacesProvider());
    }

    /** Mendaftarkan penyedia penemuan data baru (LD-03). */
    public function registerProvider(LeadDiscoveryProviderInterface $provider): void
    {
        $this->providers[$provider->getIdentifier()] = $provider;
    }

    /** Mendapatkan instance penyedia berdasarkan identifier. */
    public function provider(?string $name = null): LeadDiscoveryProviderInterface
    {
        $target = $name ?: $this->defaultProvider;

        if (!isset($this->providers[$target])) {
            // Fallback ke Serper atau Google Places jika provider yang diminta tidak tersedia
            return $this->providers['serper'] ?? ($this->providers['google_places'] ?? reset($this->providers));
        }

        return $this->providers[$target];
    }

    /** Daftar seluruh penyedia yang terdaftar beserta status kuotanya. */
    public function getAvailableProviders(): array
    {
        $list = [];
        foreach ($this->providers as $key => $prov) {
            $list[$key] = [
                'identifier' => $prov->getIdentifier(),
                'display_name' => $prov->getDisplayName(),
                'quota' => $prov->getQuotaStatus(),
            ];
        }
        return $list;
    }

    /**
     * Menjalankan pencarian lead dan menyimpannya ke antrean tinjau (staging) calon prospek.
     */
    public function searchAndStage(array $criteria, int $brandId, ?int $userId = null, ?string $providerName = null): array
    {
        $activeProvider = $this->provider($providerName);
        $searchResult = $activeProvider->search($criteria);

        if (!$searchResult['success']) {
            return $searchResult;
        }

        $items = $searchResult['data'] ?? [];
        $stagedCount = 0;
        $updatedCount = 0;

        foreach ($items as $item) {
            $normPhone = !empty($item['phone']) ? ContactNormalizer::normalizePhone($item['phone']) : null;
            $extId = $item['place_id'] ?? ('gen_' . md5($item['name'] . ($item['address'] ?? '')));

            $candidate = LeadDiscoveryCandidate::updateOrCreate(
                [
                    'merek_id' => $brandId,
                    'penyedia' => $activeProvider->getIdentifier(),
                    'tempat_id_eksternal' => $extId,
                ],
                [
                    'dibuat_oleh_id' => $userId,
                    'nama_bisnis' => $item['name'],
                    'kategori' => $item['category'] ?? null,
                    'telepon' => $item['phone'] ?? null,
                    'telepon_ternormalisasi' => $normPhone,
                    'alamat' => $item['address'] ?? null,
                    'kota' => $item['city'] ?? null,
                    'provinsi' => $item['province'] ?? null,
                    'situs_web' => $item['website'] ?? null,
                    'rating' => $item['rating'] ?? null,
                    'total_ulasan' => $item['user_ratings_total'] ?? 0,
                    'koordinat' => $item['coordinates'] ?? null,
                    'status' => 'pending',
                    'kata_kunci_pencarian' => $criteria['query'] ?? null,
                    'lokasi_pencarian' => $criteria['location'] ?? null,
                ]
            );

            if ($candidate->wasRecentlyCreated) {
                $stagedCount++;
            } else {
                $updatedCount++;
            }
        }

        return [
            'success' => true,
            'provider' => $activeProvider->getIdentifier(),
            'staged_count' => $stagedCount,
            'updated_count' => $updatedCount,
            'total_found' => count($items),
            'quota_remaining' => $searchResult['quota_remaining'] ?? null,
            'error' => null,
        ];
    }

    /**
     * Mengimpor kandidat terpilih dari antrean tinjau menjadi Lead resmi di basis data (LD-01, LD-07).
     *
     * @param array<int> $candidateIds
     * @param int $brandId
     * @param int $userId
     * @return array ['imported' => int, 'failed' => int, 'skipped' => int]
     */
    public function importCandidatesToLeads(array $candidateIds, int $brandId, int $userId): array
    {
        $candidates = LeadDiscoveryCandidate::whereIn('id', $candidateIds)
            ->where('merek_id', $brandId)
            ->where('status', 'pending')
            ->get();

        $imported = 0;
        $failed = 0;

        foreach ($candidates as $candidate) {
            try {
                DB::transaction(function () use ($candidate, $brandId, $userId, &$imported) {
                    // 1. Buat atau temukan entitas perusahaan (LeadBusiness)
                    $business = LeadBusiness::firstOrCreate(
                        [
                            'merek_id' => $brandId,
                            'nama' => $candidate->nama_bisnis,
                        ],
                        [
                            'created_by' => $userId,
                            'slug' => Str::slug($candidate->nama_bisnis) . '-' . Str::random(5),
                            'industry_category' => $candidate->kategori ?: 'Umum / Bisnis',
                            'city' => $candidate->kota,
                            'address' => $candidate->alamat,
                            'website' => $candidate->situs_web,
                            'phone' => $candidate->telepon,
                        ]
                    );

                    // 2. Buat Catatan Riwayat Sumber Data (LD-07)
                    $leadSource = LeadSource::create([
                        'merek_id' => $brandId,
                        'source_type' => 'google_places',
                        'legal_basis' => 'public_business_data',
                        'reference_name' => "Pencarian {$candidate->penyedia}: {$candidate->kata_kunci_pencarian} ({$candidate->lokasi_pencarian})",
                        'detail_sumber' => [
                            'place_id' => $candidate->tempat_id_eksternal,
                            'provider' => $candidate->penyedia,
                            'rating' => $candidate->rating,
                            'website' => $candidate->situs_web,
                        ],
                        'recorded_by' => $userId,
                        'acquired_at' => now(),
                        'created_by' => $userId,
                    ]);

                    // 3. Buat Lead resmi (SG-01, LD-01)
                    $lead = Lead::create([
                        'merek_id' => $brandId,
                        'perusahaan_prospek_id' => $business->id,
                        'sumber_prospek_id' => $leadSource->id,
                        'nama' => $candidate->nama_bisnis,
                        'job_title' => 'Pengelola / Kontak Bisnis',
                        'phone' => $candidate->telepon,
                        'city' => $candidate->kota,
                        'address' => $candidate->alamat,
                        'notes' => "Rating Google: {$candidate->rating} ({$candidate->total_ulasan} ulasan). Situs: {$candidate->situs_web}",
                        'dasar_hukum' => 'public_business_data',
                        'whatsapp_consent_status' => 'unverified',
                        'email_consent_status' => 'unverified',
                        'created_by' => $userId,
                    ]);

                    $leadSource->update(['prospek_id' => $lead->id]);

                    // 4. Deteksi Duplikat Otomatis (LD-08)
                    DuplicateDetector::detectForLead($lead);

                    // 5. Perbarui status antrean calon prospek
                    $candidate->update([
                        'status' => 'imported',
                        'prospek_id' => $lead->id,
                    ]);

                    $imported++;
                });
            } catch (\Throwable $e) {
                Log::error("Gagal mengimpor calon prospek #{$candidate->id}: " . $e->getMessage());
                $failed++;
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'total_processed' => count($candidates),
        ];
    }
}
