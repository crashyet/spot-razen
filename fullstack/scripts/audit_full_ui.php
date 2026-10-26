<?php

$viewsDir = __DIR__ . '/../resources/views';
$controllersDir = __DIR__ . '/../app/Http/Controllers';
$requestsDir = __DIR__ . '/../app/Http/Requests';

$srsFindings = [];
$scriptFindings = [];
$styleTagFindings = [];
$inlineHandlerFindings = [];
$staticStyleFindings = [];
$crudViews = [];

// 1. Scan for SRS codes in Views, Controllers, Requests
$scanDirs = [$viewsDir, $controllersDir, $requestsDir];
foreach ($scanDirs as $dir) {
    if (!is_dir($dir)) continue;
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($rii as $file) {
        if (!$file->isFile()) continue;
        $path = str_replace('\\', '/', $file->getPathname());
        $relPath = str_replace(str_replace('\\', '/', dirname(__DIR__)) . '/', '', $path);
        $content = file_get_contents($path);

        if (preg_match_all('/(?:\(|\b)([A-Z]{2,4}-\d{2}[a-z]?)(?:\)|\b)/', $content, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[1] as $idx => $match) {
                $code = $match[0];
                $fullMatched = $matches[0][$idx][0];
                if ($code === 'UTF-8') continue;
                $lines = explode("\n", substr($content, 0, $matches[0][$idx][1]));
                $lineNum = count($lines);
                $lineContent = trim(explode("\n", $content)[$lineNum - 1]);
                // Ignore technical doc comments in controllers or tests
                if (str_starts_with($lineContent, '//') || str_starts_with($lineContent, '*') || str_starts_with($lineContent, '/*')) {
                    continue;
                }
                $srsFindings[] = [
                    'file' => $relPath,
                    'line' => $lineNum,
                    'code' => $fullMatched,
                    'text' => $lineContent
                ];
            }
        }
    }
}

// 2. Scan views for scripts, styles, handlers, CRUD structure
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));
foreach ($rii as $file) {
    if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
        continue;
    }

    $path = str_replace('\\', '/', $file->getPathname());
    $relPath = str_replace(str_replace('\\', '/', dirname(__DIR__)) . '/', '', $path);
    $content = file_get_contents($path);

    // Script tags
    if (preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $content, $matches, PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as $match) {
            $lines = explode("\n", substr($content, 0, $match[1]));
            $lineNum = count($lines);
            $scriptFindings[] = [
                'file' => $relPath,
                'line' => $lineNum,
                'snippet' => substr($match[0], 0, 80)
            ];
        }
    }

    // Style tags
    if (preg_match_all('/<style\b[^>]*>(.*?)<\/style>/is', $content, $matches, PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as $match) {
            $lines = explode("\n", substr($content, 0, $match[1]));
            $lineNum = count($lines);
            $styleTagFindings[] = [
                'file' => $relPath,
                'line' => $lineNum,
                'snippet' => substr($match[0], 0, 80)
            ];
        }
    }

    // Inline handlers
    if (preg_match_all('/\b(on(?:click|change|input|submit|keydown|keyup|mouseover|mouseout|focus|blur))\s*=\s*["\'][^"\']+["\']/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as $match) {
            $lines = explode("\n", substr($content, 0, $match[1]));
            $lineNum = count($lines);
            $inlineHandlerFindings[] = [
                'file' => $relPath,
                'line' => $lineNum,
                'snippet' => $match[0]
            ];
        }
    }

    // Static inline style attributes
    if (preg_match_all('/\bstyle\s*=\s*["\']([^"\'\{]+)["\']/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as $match) {
            $lines = explode("\n", substr($content, 0, $match[1]));
            $lineNum = count($lines);
            $staticStyleFindings[] = [
                'file' => $relPath,
                'line' => $lineNum,
                'snippet' => $match[0]
            ];
        }
    }

    // CRUD structure
    if (preg_match('/resources\/views\/([^\/]+)\/([^\/]+)\/(index|create|edit)\.blade\.php$/', $relPath, $m)) {
        $moduleKey = $m[1] . '/' . $m[2];
        $crudViews[$moduleKey][$m[3]] = $relPath;
    } elseif (preg_match('/resources\/views\/([^\/]+)\/(index|create|edit)\.blade\.php$/', $relPath, $m)) {
        $moduleKey = $m[1];
        $crudViews[$moduleKey][$m[2]] = $relPath;
    }
}

echo "=== HASIL AUDIT MENYELURUH SMART SERVICE ===\n\n";

echo "1. TEMUAN KODE SRS PADA UI/BLADE/CONTROLLERS (" . count($srsFindings) . " temuan):\n";
foreach ($srsFindings as $f) {
    echo "  - {$f['file']}:{$f['line']} -> {$f['code']} | {$f['text']}\n";
}

echo "\n2. TEMUAN TAG <SCRIPT> DALAM BLADE (" . count($scriptFindings) . " temuan):\n";
foreach ($scriptFindings as $f) {
    echo "  - {$f['file']}:{$f['line']}\n";
}

echo "\n3. TEMUAN TAG <STYLE> DALAM BLADE (" . count($styleTagFindings) . " temuan):\n";
foreach ($styleTagFindings as $f) {
    echo "  - {$f['file']}:{$f['line']}\n";
}

echo "\n4. TEMUAN INLINE EVENT HANDLER (" . count($inlineHandlerFindings) . " temuan):\n";
foreach ($inlineHandlerFindings as $f) {
    echo "  - {$f['file']}:{$f['line']} -> {$f['snippet']}\n";
}

echo "\n5. TEMUAN STATIC INLINE STYLE (" . count($staticStyleFindings) . " temuan):\n";
foreach ($staticStyleFindings as $f) {
    echo "  - {$f['file']}:{$f['line']} -> {$f['snippet']}\n";
}
