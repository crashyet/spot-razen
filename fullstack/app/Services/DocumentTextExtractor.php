<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

/**
 * Layanan Ekstraksi Teks Dokumen Pengetahuan (PDF, DOCX, TXT, MD) (MP-04).
 * Mengekstrak teks murni dari berkas agar dapat dipecah menjadi chunk dan diindeks ke Vector DB.
 */
class DocumentTextExtractor
{
    /**
     * Mengekstrak teks dari berkas yang diunggah atau path berkas lokal.
     */
    public function extract(UploadedFile|string $file): string
    {
        $path = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $extension = strtolower(pathinfo($file instanceof UploadedFile ? $file->getClientOriginalName() : $file, PATHINFO_EXTENSION));

        if (!file_exists($path)) {
            return '';
        }

        $text = match ($extension) {
            'txt', 'md', 'json', 'csv' => file_get_contents($path) ?: '',
            'pdf' => $this->extractPdf($path),
            'docx' => $this->extractDocx($path),
            default => file_get_contents($path) ?: '',
        };

        return $this->cleanText($text);
    }

    /**
     * Mengekstrak teks dari berkas PDF menggunakan utilitas pdftotext sistem dengan fallback parser.
     */
    protected function extractPdf(string $path): string
    {
        // 1. Coba gunakan pdftotext jika terpasang di OS linux
        $escapedPath = escapeshellarg($path);
        $output = [];
        $returnVar = 1;

        @exec("pdftotext -layout {$escapedPath} - 2>/dev/null", $output, $returnVar);

        if ($returnVar === 0 && !empty($output)) {
            $extracted = implode("\n", $output);
            if (trim($extracted) !== '') {
                return $extracted;
            }
        }

        // 2. Fallback: Ekstraksi stream PDF mentah berbasis PHP
        try {
            $content = file_get_contents($path);
            if ($content === false) {
                return '';
            }

            // Ambil seluruh stream teks dalam PDF
            preg_match_all('/stream[\r\n\t ]+(.*?)[\r\n\t ]+endstream/s', $content, $matches);
            $extracted = '';

            foreach ($matches[1] as $stream) {
                // Coba decompress zlib (FlateDecode)
                $decompressed = @gzuncompress($stream);
                if ($decompressed === false) {
                    $decompressed = @gzinflate($stream);
                }
                $streamContent = ($decompressed !== false) ? $decompressed : $stream;

                // Ambil string dalam operator teks BT ... ET atau (teks) Tj
                if (preg_match_all('/\((.*?)\)[\r\n\t ]*T[jJ]/s', $streamContent, $textMatches)) {
                    $extracted .= implode(' ', $textMatches[1]) . "\n";
                }
            }

            return $extracted;
        } catch (\Throwable $e) {
            Log::warning("Gagal ekstraksi fallback PDF: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Mengekstrak teks dari berkas Microsoft Word (.docx) berbasis ZipArchive murni PHP.
     */
    protected function extractDocx(string $path): string
    {
        if (!class_exists('ZipArchive')) {
            return '';
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return '';
        }

        $xmlIndex = $zip->locateName('word/document.xml');
        if ($xmlIndex === false) {
            $zip->close();
            return '';
        }

        $xmlData = $zip->getFromIndex($xmlIndex);
        $zip->close();

        if (empty($xmlData)) {
            return '';
        }

        // Ganti penutup paragraf </w:p> dengan baris baru agar struktur teks terjaga
        $xmlData = str_replace('</w:p>', "\n", $xmlData);
        $clean = strip_tags($xmlData);

        return html_entity_decode($clean, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Membersihkan spasi berlebih dan karakter tak tampak.
     */
    protected function cleanText(string $text): string
    {
        // Hilangkan null bytes
        $text = str_replace("\0", '', $text);

        // Ubah CRLF menjadi LF
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\r", "\n", $text);

        // Batasi rentetan baris kosong maksimal 2 baris
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim((string) $text);
    }
}

