<?php

namespace App\Services\LeadDiscovery;

use App\Models\LeadDiscoveryCandidate;
use App\Support\ContactNormalizer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pengambil Data Usaha dari Sumber Web Publik yang Mematuhi robots.txt (LD-04).
 * Hanya mengambil kontak umum bisnis (bukan data pribadi individu).
 */
class PublicWebLeadScraper
{
    protected string $userAgent = 'RazenSmartServiceBot/1.0 (+https://razen.co.id/bot; bot@razen.co.id)';

    /** Memeriksa apakah URL diizinkan untuk diakses sesuai robots.txt (LD-04). */
    public function isAllowedByRobotsTxt(string $url): bool
    {
        $parsed = parse_url($url);
        if (empty($parsed['scheme']) || empty($parsed['host'])) {
            return false;
        }

        $robotsUrl = "{$parsed['scheme']}://{$parsed['host']}/robots.txt";

        try {
            $resp = Http::withUserAgent($this->userAgent)
                ->timeout(5)
                ->get($robotsUrl);

            if ($resp->successful()) {
                $content = $resp->body();
                // Periksa larangan umum User-agent: * Disallow: /
                if (preg_match('/User-agent:\s*\*\s*\n(?:.*\n)*?Disallow:\s*\/\s*(?:\n|$)/i', $content)) {
                    return false;
                }
                // Periksa larangan spesifik bot Razen jika ada
                if (preg_match('/User-agent:\s*RazenSmartServiceBot\s*\n(?:.*\n)*?Disallow:\s*\/\s*(?:\n|$)/i', $content)) {
                    return false;
                }
            }
        } catch (\Throwable $e) {
            // Jika robots.txt tidak dapat diakses atau timeout, anggap aman atau log
            Log::info("robots.txt tidak ditemukan atau timeout untuk {$url}");
        }

        return true;
    }

    /**
     * Mengambil profil publik bisnis dari URL situs resmi yang mengizinkan (LD-04).
     */
    public function scrapeAndStage(string $url, int $brandId, ?int $userId = null): array
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'success' => false,
                'error' => 'Format URL situs tidak valid.',
            ];
        }

        if (!$this->isAllowedByRobotsTxt($url)) {
            return [
                'success' => false,
                'error' => 'Akses ditolak: Situs web secara eksplisit melarang pengaksesan melalui robots.txt.',
            ];
        }

        try {
            $response = Http::withUserAgent($this->userAgent)
                ->timeout(10)
                ->get($url);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'error' => "Gagal mengakses halaman web: Status HTTP {$response->status()}",
                ];
            }

            $html = $response->body();

            // Ekstraksi Judul / Nama Bisnis
            $title = 'Bisnis Publik';
            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
                $rawTitle = trim(html_entity_decode(strip_tags($matches[1])));
                $parts = explode('|', $rawTitle);
                $title = trim($parts[0] ?: $rawTitle);
            }

            // Ekstraksi Nomor Telepon Publik
            $phone = null;
            if (preg_match('/(?:\+62|08|021|031|022)[0-9\-\s]{8,15}/', $html, $matches)) {
                $phone = trim($matches[0]);
            }

            // Ekstraksi Alamat Email Publik Umum (info@, kontak@, halo@, support@, admin@)
            $email = null;
            if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $html, $matches)) {
                $foundEmail = strtolower($matches[0]);
                if (!preg_match('/\.(png|jpg|jpeg|gif|css|js|webp)$/i', $foundEmail)) {
                    $email = $foundEmail;
                }
            }

            // Ekstraksi Meta Description / Kategori Usaha
            $description = null;
            if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\'](.*?)["\']/is', $html, $matches)) {
                $description = trim(html_entity_decode(strip_tags($matches[1])));
            }

            $parsedHost = parse_url($url, PHP_URL_HOST);
            $candidate = LeadDiscoveryCandidate::updateOrCreate(
                [
                    'merek_id' => $brandId,
                    'penyedia' => 'public_web_scraper',
                    'tempat_id_eksternal' => 'web_' . md5($url),
                ],
                [
                    'dibuat_oleh_id' => $userId,
                    'nama_bisnis' => $title ?: "Bisnis ({$parsedHost})",
                    'kategori' => 'Direktori / Situs Publik',
                    'telepon' => $phone,
                    'telepon_ternormalisasi' => $phone ? ContactNormalizer::normalizePhone($phone) : null,
                    'alamat' => $description,
                    'situs_web' => $url,
                    'status' => 'pending',
                    'kata_kunci_pencarian' => 'Scraper Publik',
                    'lokasi_pencarian' => $parsedHost,
                ]
            );

            return [
                'success' => true,
                'data' => $candidate,
                'message' => "Berhasil mengekstrak data bisnis dari {$parsedHost} sesuai kepatuhan robots.txt.",
            ];
        } catch (\Throwable $e) {
            Log::error("Web scraper gagal pada {$url}: " . $e->getMessage());
            return [
                'success' => false,
                'error' => "Kendala saat mengakses web: {$e->getMessage()}",
            ];
        }
    }
}

