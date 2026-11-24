<?php

namespace App\Services;

use App\Models\LeadBusiness;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Layanan Pengayaan Data Profil Bisnis (SG-03).
 * Mengambil metadata kategori usaha, ukuran/karyawan, situs web, media sosial publik, dan jam operasional.
 * Aturan SRS: Menyimpan sumber dan tanggal; bidang yang diisi manual tidak boleh ditimpa.
 */
class PengayaanDataService
{
    protected string $userAgent = 'RazenSmartServiceBot/1.0 (+https://razen.co.id/bot; enrichment@razen.co.id)';

    /**
     * Memperkaya profil bisnis dari situs web dan data publik yang sah (SG-03).
     */
    public function enrichBusiness(LeadBusiness $business, bool $force = false): array
    {
        $website = $business->situs_web ?: $business->website;
        $enrichedFields = [];
        $socialMedia = [];
        $operatingHours = null;
        $estimatedSize = null;
        $branches = [];

        // 1. Jika ada situs web, lakukan pembacaan metadata dan tautan medsos
        if (!empty($website) && filter_var($website, FILTER_VALIDATE_URL)) {
            try {
                $response = Http::withUserAgent($this->userAgent)
                    ->timeout(8)
                    ->get($website);

                if ($response->successful()) {
                    $html = $response->body();

                    // Deteksi Media Sosial Publik
                    if (preg_match('/https?:\/\/(?:www\.)?linkedin\.com\/(?:company|in)\/[a-zA-Z0-9_\-\.]+/i', $html, $m)) {
                        $socialMedia['linkedin'] = $m[0];
                    }
                    if (preg_match('/https?:\/\/(?:www\.)?instagram\.com\/[a-zA-Z0-9_\-\.]+/i', $html, $m)) {
                        $socialMedia['instagram'] = $m[0];
                    }
                    if (preg_match('/https?:\/\/(?:www\.)?facebook\.com\/[a-zA-Z0-9_\-\.]+/i', $html, $m)) {
                        $socialMedia['facebook'] = $m[0];
                    }
                    if (preg_match('/https?:\/\/(?:www\.)?(?:twitter\.com|x\.com)\/[a-zA-Z0-9_\-\.]+/i', $html, $m)) {
                        $socialMedia['x'] = $m[0];
                    }

                    // Deteksi Jam Operasional
                    if (preg_match('/(?:Senin|Monday|Buka|Jam Operasional)[^<\n]{5,60}/i', $html, $m)) {
                        $operatingHours = trim(strip_tags($m[0]));
                    }

                    // Deteksi Perkiraan Ukuran / Karyawan / Cabang
                    if (preg_match('/(\d+[\d\s\-\+]*\s*(?:karyawan|staf|pegawai|employees))/i', $html, $m)) {
                        $estimatedSize = trim($m[0]);
                    } elseif (preg_match('/(\d+\s*(?:cabang|kantor perwakilan|branches))/i', $html, $m)) {
                        $estimatedSize = trim($m[0]);
                    }
                }
            } catch (\Throwable $e) {
                Log::info("Gagal fetch website untuk pengayaan [{$website}]: " . $e->getMessage());
            }
        }

        // 2. Default fallback jika ekstraksi web belum menemukan medsos/ukuran
        if (empty($socialMedia['instagram']) && !empty($business->nama)) {
            $slug = \Illuminate\Support\Str::slug($business->nama);
            $socialMedia['instagram_search'] = "https://instagram.com/" . str_replace('-', '', $slug);
        }

        // Tentukan skala usaha hanya jika terdeteksi dari hasil ekstraksi web
        $derivedScale = $business->skala;
        if (empty($derivedScale) && $estimatedSize) {
            if (str_contains(strtolower($estimatedSize), 'cabang') || preg_match('/\b[5-9]\d{2,}\b/', $estimatedSize)) {
                $derivedScale = 'besar';
            } elseif (preg_match('/\b(?:5[0-9]|[6-9]\d|1\d{2})\b/', $estimatedSize)) {
                $derivedScale = 'menengah';
            }
        }

        // 3. Lindungi bidang manual agar tidak tertimpa (Aturan SRS SG-03)
        $updates = [];

        if (!$business->isManuallyFilled('skala') && empty($business->skala) && !empty($derivedScale)) {
            $updates['skala'] = $derivedScale;
            $enrichedFields[] = 'skala';
        }

        // 4. Susun payload metadata pengayaan riil (tanpa estimasi semu)
        $enrichmentMetadata = [
            'sumber' => 'public_web_and_directory',
            'tanggal' => now()->toIso8601String(),
            'media_sosial' => $socialMedia,
            'jam_operasional' => $operatingHours ?: null,
            'perkiraan_ukuran' => $estimatedSize ?: null,
            'cabang' => $branches,
            'status' => !empty($enrichedFields) || !empty($socialMedia) ? 'diperkaya' : 'tidak_ditemukan',
        ];

        $updates['data_pengayaan'] = $enrichmentMetadata;

        $business->update($updates);

        return [
            'success' => true,
            'business' => $business,
            'enriched_fields' => $enrichedFields,
            'data_pengayaan' => $enrichmentMetadata,
        ];
    }
}

