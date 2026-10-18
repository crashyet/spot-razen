<?php

namespace App\Support;

use ZipArchive;

class SpreadsheetReader
{
    /** Membaca baris dari berkas CSV dengan deteksi otomatis delimiter dan pembersihan UTF-8 BOM. */
    public static function readCsv(string $filePath, ?int $limit = null): array
    {
        if (! file_exists($filePath) || ! is_readable($filePath)) {
            return [];
        }

        $handle = fopen($filePath, 'r');
        if (! $handle) {
            return [];
        }

        // Deteksi delimiter otomatis (koma, titik koma, atau tab)
        $firstLine = fgets($handle);
        rewind($handle);

        $delimiter = ',';
        if ($firstLine !== false) {
            $semicolonCount = substr_count($firstLine, ';');
            $commaCount = substr_count($firstLine, ',');
            $tabCount = substr_count($firstLine, "\t");

            if ($semicolonCount > $commaCount && $semicolonCount > $tabCount) {
                $delimiter = ';';
            } elseif ($tabCount > $commaCount && $tabCount > $semicolonCount) {
                $delimiter = "\t";
            }
        }

        $rows = [];
        $count = 0;

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            // Lewati baris kosong
            if (empty($data) || (count($data) === 1 && trim((string)$data[0]) === '')) {
                continue;
            }

            // Bersihkan UTF-8 BOM pada kolom pertama baris awal
            if ($count === 0 && isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$data[0]);
            }

            $rows[] = $data;
            $count++;

            if ($limit !== null && $count >= $limit) {
                break;
            }
        }

        fclose($handle);
        return $rows;
    }

    /** Membaca berkas XLSX menggunakan ZipArchive dan SimpleXML native PHP tanpa dependensi berat. */
    public static function readXlsx(string $filePath, ?int $limit = null): array
    {
        if (! file_exists($filePath) || ! is_readable($filePath)) {
            return [];
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        // 1. Baca shared strings jika tersedia
        $sharedStrings = [];
        $sharedXmlContent = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXmlContent) {
            $xml = @simplexml_load_string($sharedXmlContent);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string)($r->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Tentukan sheet XML target (sheet pertama)
        $sheetXmlContent = $zip->getFromName('xl/worksheets/sheet1.xml');
        if (! $sheetXmlContent) {
            // Cari file sheet apapun dalam xl/worksheets/
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet[0-9]+\.xml$#i', $entryName)) {
                    $sheetXmlContent = $zip->getFromIndex($i);
                    break;
                }
            }
        }

        $zip->close();

        if (! $sheetXmlContent) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXmlContent);
        if (! $sheet || ! isset($sheet->sheetData->row)) {
            return [];
        }

        $rows = [];
        $count = 0;

        foreach ($sheet->sheetData->row as $row) {
            $rowData = [];
            $currentCol = 0;

            foreach ($row->c as $cell) {
                $cellRef = (string)($cell['r'] ?? '');
                $colLetters = preg_replace('/[0-9]/', '', $cellRef);
                $colIndex = self::columnLetterToIndex($colLetters);

                // Tambahkan string kosong jika ada kolom yang dilewati/kosong
                while ($currentCol < $colIndex) {
                    $rowData[] = '';
                    $currentCol++;
                }

                $type = (string)($cell['t'] ?? '');
                $val = '';

                if ($type === 's') {
                    // Shared string reference
                    $stringIndex = (int)($cell->v ?? 0);
                    $val = $sharedStrings[$stringIndex] ?? '';
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    // Inline string
                    $val = (string)$cell->is->t;
                } elseif (isset($cell->v)) {
                    // Raw value (numeric, boolean, standard text)
                    $val = (string)$cell->v;
                }

                $rowData[] = $val;
                $currentCol++;
            }

            // Lewati baris yang seluruh kolomnya kosong
            $hasContent = false;
            foreach ($rowData as $cVal) {
                if (trim($cVal) !== '') {
                    $hasContent = true;
                    break;
                }
            }

            if ($hasContent) {
                $rows[] = $rowData;
                $count++;
            }

            if ($limit !== null && $count >= $limit) {
                break;
            }
        }

        return $rows;
    }

    /** Mengonversi huruf kolom Excel (A, B, Z, AA, AB) ke indeks integer 0-based. */
    public static function columnLetterToIndex(string $letter): int
    {
        $letter = strtoupper(trim($letter));
        if ($letter === '') {
            return 0;
        }

        $len = strlen($letter);
        $index = 0;
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letter[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    /** Menghasilkan output CSV aman dari serangan formula injection. */
    public static function sanitizeForCsv(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $firstChar = $value[0] ?? '';
        if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
