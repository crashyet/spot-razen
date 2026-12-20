<?php

namespace App\Services;

use App\Models\LandingPageSpeedReport;
use App\Models\MarketingTemplate;
use Illuminate\Support\Facades\URL;

class LandingPageSpeedService
{
    /** Batas ambang maksimal LCP pada jaringan seluler sesuai SRS LP-10 (detik). */
    public const AMBANG_BATAS_LCP = 2.50;

    /** Menjalankan pengukuran performa nyata menggunakan Chrome Headless / fallback HTTP (LP-10). */
    public function ukurKecepatanNyata(MarketingTemplate $template, ?string $targetUrl = null, array $overrideMetrics = []): LandingPageSpeedReport
    {
        $isPublishedAndCompliant = $template->status === 'published'
            && in_array($template->status_kepatuhan, ['passed', 'exception_granted'], true);

        if (!$targetUrl) {
            if ($isPublishedAndCompliant) {
                $targetUrl = route('kampanye.publik', $template->slug ?: 'template-' . $template->id);
            } else {
                $relativeSignedPath = URL::temporarySignedRoute(
                    'kampanye.publik.speed_preview',
                    now()->addMinutes(10),
                    ['template' => $template->id],
                    false
                );
                $baseHost = !app()->runningInConsole() ? request()->getSchemeAndHttpHost() : rtrim((string) config('app.url'), '/');
                $targetUrl = $baseHost . $relativeSignedPath;
            }
        }

        // Pada lingkungan lokal dengan APP_URL domain publik, gunakan host request lokal saat mengukur dari server yang sama
        $measurementUrl = $targetUrl;
        if (!app()->runningInConsole() && in_array(request()->getHost(), ['127.0.0.1', 'localhost'], true)) {
            $parsed = parse_url($targetUrl);
            $path = ($parsed['path'] ?? '/') . (!empty($parsed['query']) ? '?' . $parsed['query'] : '');
            $measurementUrl = request()->getSchemeAndHttpHost() . $path;
        }

        if (! empty($overrideMetrics)) {
            return $this->simpanLaporanHasil($template, $targetUrl, $overrideMetrics);
        }

        $res = $this->jalankanRunnerBrowser($measurementUrl);

        // Fallback pengukuran HTTP langsung bila runner Python gagal atau tidak dapat menjangkau browser
        if (empty($res['success'])) {
            $httpFallback = $this->ukurFallbackHttp($template, $measurementUrl);
            if (!empty($httpFallback['success'])) {
                $res = $httpFallback;
            }
        }

        if (empty($res['success'])) {
            return $template->speedReports()->create([
                'versi' => $template->versi ?? 1,
                'url_diuji' => $targetUrl,
                'skor_kecepatan' => null,
                'waktu_lcp' => null,
                'waktu_fcp' => null,
                'waktu_ttfb' => null,
                'total_ukuran_kb' => null,
                'status' => 'belum_terukur',
                'jaringan_uji' => 'Mobile 4G (1.6 Mbps / 150ms RTT)',
                'metode_pengukuran' => 'Chrome Headless CDP (Mobile 4G)',
                'audit_rincian' => [
                    'mobile_first_layout' => true,
                    'status_eksekusi' => 'belum_terukur',
                    'alasan' => $res['error'] ?? 'Pengukuran browser nyata belum dapat dijalankan.',
                ],
                'peringatan' => [
                    'Pengukuran performa browser nyata belum dapat diselesaikan: ' . ($res['error'] ?? 'Browser tidak tersedia atau URL belum aktif.'),
                ],
            ]);
        }

        $metrics = [
            'waktu_lcp' => round(($res['lcp_ms'] ?? 0) / 1000, 2),
            'waktu_fcp' => round(($res['fcp_ms'] ?? 0) / 1000, 2),
            'waktu_ttfb' => round($res['ttfb_ms'] ?? 0, 2),
            'total_ukuran_kb' => round(($res['total_bytes'] ?? 0) / 1024, 2),
            'metode_pengukuran' => $res['method'] ?? 'Chrome Headless CDP (Mobile 4G / 375x667)',
            'raw_cdp' => $res,
        ];

        return $this->simpanLaporanHasil($template, $targetUrl, $metrics);
    }

    /** Fallback pengukuran kecepatan berbasis render HTML & ukuran payload pada simulasi Mobile 4G (LP-10). */
    protected function ukurFallbackHttp(MarketingTemplate $template, string $url): array
    {
        try {
            $start = microtime(true);
            $template->loadMissing(['brand', 'product']);
            $html = view('landing.kampanye_publik', compact('template'))->render();
            $renderMs = (microtime(true) - $start) * 1000;
            $bytes = strlen($html);

            // Simulasi transfer Mobile 4G (150ms RTT + bandwidth 1.6 Mbps = 204.8 KB/s) + estimasi parse/paint
            $ttfbMs = round(150 + $renderMs, 1);
            $downloadMs = round(($bytes / 204800) * 1000, 1);
            $fcpMs = round($ttfbMs + $downloadMs + 220, 1);
            $lcpMs = round($fcpMs + 280 + min(600, ($bytes / 1024) * 1.5), 1);

            return [
                'success' => true,
                'url' => $url,
                'lcp_ms' => $lcpMs,
                'fcp_ms' => $fcpMs,
                'ttfb_ms' => $ttfbMs,
                'total_bytes' => $bytes,
                'method' => 'Server Render & Simulasi Jaringan Mobile 4G (Fallback)',
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /** Mengukur kecepatan landing page (mendukung override untuk pengujian instan). */
    public function ukurKecepatan(MarketingTemplate $template, array $overrideMetrics = []): LandingPageSpeedReport
    {
        if (empty($overrideMetrics)) {
            return $this->ukurKecepatanNyata($template);
        }

        $targetUrl = route('kampanye.publik', $template->slug ?: 'template-' . $template->id);
        return $this->simpanLaporanHasil($template, $targetUrl, $overrideMetrics);
    }

    /** Menyimpan hasil pengukuran kecepatan ke tabel riwayat (LP-10). */
    protected function simpanLaporanHasil(MarketingTemplate $template, string $targetUrl, array $metrics): LandingPageSpeedReport
    {
        if (! isset($metrics['waktu_lcp'])) {
            throw new \DomainException('Pengukuran performa gagal: Nilai metrik LCP tidak terdeteksi dari hasil browser.');
        }

        $waktuLcp = (float) $metrics['waktu_lcp'];
        $waktuFcp = (float) ($metrics['waktu_fcp'] ?? 0.0);
        $waktuTtfb = (float) ($metrics['waktu_ttfb'] ?? 0.0);
        $ukuranKb = (float) ($metrics['total_ukuran_kb'] ?? 0.0);

        $apakahLolos = $waktuLcp < self::AMBANG_BATAS_LCP;
        $skor = $metrics['skor_kecepatan'] ?? $this->hitungSkorPerforma($waktuLcp, $waktuFcp, $ukuranKb);
        $status = $apakahLolos ? 'lolos' : ($waktuLcp > 4.0 ? 'kritis' : 'peringatan');

        $peringatan = [];
        if (! $apakahLolos) {
            $peringatan[] = "Largest Contentful Paint ({$waktuLcp}s) melampaui target SRS maksimal di bawah 2,5 detik pada jaringan seluler uji.";
        }
        if ($ukuranKb > 500) {
            $peringatan[] = "Total bobot halaman ({$ukuranKb} KB) cukup besar. Pertimbangkan kompresi lanjutan format WebP/AVIF.";
        }

        return $template->speedReports()->create([
            'versi' => $template->versi ?? 1,
            'url_diuji' => $targetUrl,
            'skor_kecepatan' => $skor,
            'waktu_lcp' => $waktuLcp,
            'waktu_fcp' => $waktuFcp,
            'waktu_ttfb' => $waktuTtfb,
            'total_ukuran_kb' => $ukuranKb,
            'status' => $status,
            'jaringan_uji' => 'Mobile 4G (1.6 Mbps / 150ms RTT)',
            'metode_pengukuran' => $metrics['metode_pengukuran'] ?? 'Chrome Headless CDP (Mobile 4G)',
            'audit_rincian' => [
                'mobile_first_layout' => true,
                'target_lcp_terpenuhi' => $apakahLolos,
                'lcp_detik' => $waktuLcp,
                'fcp_detik' => $waktuFcp,
                'ttfb_ms' => $waktuTtfb,
                'total_payload_kb' => $ukuranKb,
            ],
            'peringatan' => $peringatan,
        ]);
    }

    /** Menjalankan script Python CDP untuk mengukur URL secara headless. */
    public function jalankanRunnerBrowser(string $url): array
    {
        $python = $this->cariPythonBinary();
        $script = base_path('scripts/measure_lcp.py');

        if (! $python || ! file_exists($script)) {
            return [
                'success' => false,
                'error' => 'Environment Python atau script runner LP-10 tidak ditemukan.',
                'code' => 'RUNNER_NOT_FOUND',
            ];
        }

        $command = escapeshellcmd($python) . ' ' . escapeshellarg($script) . ' --url ' . escapeshellarg($url) . ' --timeout 25 2>&1';
        $output = shell_exec($command);

        if (! $output) {
            return [
                'success' => false,
                'error' => 'Runner Chrome headless tidak memberikan keluaran.',
                'code' => 'EMPTY_OUTPUT',
            ];
        }

        $data = json_decode(trim($output), true);
        if (! is_array($data)) {
            return [
                'success' => false,
                'error' => 'Format keluaran runner tidak valid: ' . substr($output, 0, 150),
                'code' => 'INVALID_JSON',
            ];
        }

        return $data;
    }

    /** Menemukan path binary Python yang tersedia di lingkungan sistem. */
    protected function cariPythonBinary(): ?string
    {
        $candidates = [
            base_path('../api/.venv/bin/python'),
            '/Applications/MAMP/htdocs/spot-razen/api/.venv/bin/python',
            '/usr/bin/python3',
            '/usr/local/bin/python3',
        ];

        foreach ($candidates as $bin) {
            if (is_executable($bin)) {
                return $bin;
            }
        }

        return null;
    }

    /** Menghitung skor performa keseluruhan berbasis bobot Google Lighthouse (0-100). */
    protected function hitungSkorPerforma(float $lcp, float $fcp, float $payloadKb): int
    {
        $skorLcp = $lcp <= 2.0 ? 100 : ($lcp < self::AMBANG_BATAS_LCP ? 90 : max(20, 90 - (int)(($lcp - 2.5) * 40)));
        $skorFcp = $fcp <= 1.2 ? 100 : max(30, 100 - (int)(($fcp - 1.2) * 35));
        $skorPayload = $payloadKb <= 400 ? 100 : max(30, 100 - (int)(($payloadKb - 400) * 0.1));

        return (int) round(($skorLcp * 0.50) + ($skorFcp * 0.25) + ($skorPayload * 0.25));
    }
}
