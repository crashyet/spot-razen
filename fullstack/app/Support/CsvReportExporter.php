<?php

namespace App\Support;

use App\Models\AuditLog;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvReportExporter
{
    /** Ekspor berkas CSV dengan sanitasi formula injection dan audit log. */
    public static function export(string $namaBerkas, array $kolomHeader, array $barisData, string $aktivitas): StreamedResponse
    {
        AuditLog::record('ekspor_laporan', null, "Melakukan ekspor {$aktivitas} format CSV");

        $callback = function () use ($kolomHeader, $barisData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $kolomHeader, escape: "\\");
            foreach ($barisData as $baris) {
                $sanitized = array_map(function ($val) {
                    $str = (string) $val;
                    return ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) ? "'" . $str : $str;
                }, $baris);
                fputcsv($handle, $sanitized, escape: "\\");
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $namaBerkas, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
