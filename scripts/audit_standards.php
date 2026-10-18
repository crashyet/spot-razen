<?php

/**
 * Skrip Pemeriksaan Otomatis Standar Kode Smart Service.
 * Memvalidasi batas panjang file, pemisahan Blade/CSS/JS, dan ketiadaan inline script/style.
 */

$targetPaths = [
    'app/Http/Controllers/DesainerKonten',
    'app/Http/Requests/DesainerKonten',
    'app/Models/BrandAsset.php',
    'app/Models/MarketingTemplate.php',
    'app/Models/MarketingTemplateVersion.php',
    'app/Models/ContentComplianceReview.php',
    'app/Policies/BrandAssetPolicy.php',
    'app/Policies/MarketingTemplatePolicy.php',
    'app/Services/KepatuhanKontenService.php',
    'resources/views/desainer_konten',
    'routes/web/desainer-konten.php',
    'tests/Feature/DesainerKonten',
    'resources/views/components/tahapan_penjualan',
    'resources/views/manajer_pemasaran/tahapan_penjualan',
    'resources/views/staf_cs_sales/tahapan_penjualan',
    'resources/js/tahapan-penjualan',
    'app/Http/Controllers/TahapanPenjualan',
    'app/Services/PipelineService.php',
    'app/Services/DistribusiProspekService.php',
    'app/Services/ProposalMassalService.php',
    'app/Console/Commands/PeriksaProposalKedaluwarsa.php',
    'app/Http/Controllers/StafCSSales/BalasanCepat',
    'app/Http/Controllers/StafCSSales/Proposal/ProposalMassalController.php',
    'resources/views/staf_cs_sales/balasan_cepat',
    'resources/views/staf_cs_sales/proposal/partials/modal_massal.blade.php',
    'tests/Feature/StafCSSales/OperasionalCSSalesTest.php',
    'app/Services/AnalitikManajerialService.php',
    'app/Services/RetensiDataService.php',
    'app/Console/Commands/JalankanRetensiData.php',
    'app/Http/Controllers/ManajerPemasaran/DashboardController.php',
    'app/Http/Controllers/ManajerPemasaran/Laporan/LaporanKinerjaCSController.php',
    'app/Http/Controllers/SuperAdmin/PusatKepatuhan/PusatKepatuhanController.php',
    'resources/views/manajer_pemasaran/dashboard',
    'resources/views/manajer_pemasaran/laporan/kinerja_cs',
    'tests/Feature/ManajerPemasaran/AnalitikManajerialTest.php',
    'tests/Feature/SuperAdmin/PusatKepatuhanTest.php',
];

$baseDir = dirname(__DIR__);
$files = [];

foreach ($targetPaths as $target) {
    $fullPath = $baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $target);
    if (is_file($fullPath)) {
        $files[] = $fullPath;
    } elseif (is_dir($fullPath)) {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($fullPath));
        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $files[] = $item->getPathname();
            }
        }
    }
}

$results = [];
$totalViolations = 0;

foreach ($files as $filePath) {
    $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $filePath);
    $relativePath = str_replace('\\', '/', $relativePath);
    $content = file_get_contents($filePath);
    $lines = substr_count($content, "\n") + 1;
    $issues = [];

    // 1. Batasan baris file: ideal 200-250, wajib evaluasi > 250, dilarang > 300
    if ($lines > 300) {
        $issues[] = [
            'type' => 'BATAS_BARIS_KRITIS',
            'detail' => "Panjang file {$lines} baris (melebihi batas maksimal 300 baris)",
        ];
    } elseif ($lines > 250) {
        $issues[] = [
            'type' => 'EVALUASI_BARIS',
            'detail' => "Panjang file {$lines} baris (perlu evaluasi pemecahan > 250 baris)",
        ];
    }

    // 2. Pemeriksaan khusus file Blade
    if (str_ends_with($filePath, '.blade.php')) {
        // Tag <script>
        if (preg_match('/<script\b[^>]*>/i', $content)) {
            $issues[] = [
                'type' => 'INLINE_SCRIPT_TAG',
                'detail' => 'Ditemukan tag <script> dalam berkas Blade (wajib dipindahkan ke resources/js/)',
            ];
        }

        // Tag <style>
        if (preg_match('/<style\b[^>]*>/i', $content)) {
            $issues[] = [
                'type' => 'INLINE_STYLE_TAG',
                'detail' => 'Ditemukan tag <style> dalam berkas Blade (wajib gunakan Tailwind atau resources/css/)',
            ];
        }

        // Inline Event Handlers (onclick, onchange, dsb)
        if (preg_match_all('/\b(on(?:click|change|input|submit|mouseover|mouseout|keydown|keyup))\s*=\s*["\'][^"\']*["\']/i', $content, $matches)) {
            $uniqueHandlers = array_unique($matches[1]);
            $issues[] = [
                'type' => 'INLINE_EVENT_HANDLER',
                'detail' => 'Ditemukan atribut event inline: ' . implode(', ', $uniqueHandlers),
            ];
        }

        // Static inline styles (bukan dynamic styling variabel)
        if (preg_match_all('/\bstyle\s*=\s*["\']([^"\'\{\}]+)["\']/i', $content, $styleMatches)) {
            $issues[] = [
                'type' => 'STATIC_INLINE_STYLE',
                'detail' => 'Ditemukan style statis inline: ' . substr($styleMatches[0][0], 0, 50) . '... (ganti dengan Tailwind class)',
            ];
        }
    }

    if (!empty($issues)) {
        $results[$relativePath] = [
            'lines' => $lines,
            'issues' => $issues,
        ];
        $totalViolations += count($issues);
    }
}

echo "=== HASIL PEMERIKSAAN STANDAR KODE SMART SERVICE ===\n";
echo "Total file diperiksa: " . count($files) . "\n";
echo "File dengan temuan: " . count($results) . "\n";
echo "Total temuan pelanggaran: " . $totalViolations . "\n\n";

if (empty($results)) {
    echo "SELAMAT! Seluruh berkas mematuhi standar kode Smart Service.\n";
    exit(0);
}

foreach ($results as $file => $info) {
    echo "FILE: {$file} ({$info['lines']} baris)\n";
    foreach ($info['issues'] as $issue) {
        echo "  - [{$issue['type']}] {$issue['detail']}\n";
    }
    echo "\n";
}

exit($totalViolations > 0 ? 1 : 0);
