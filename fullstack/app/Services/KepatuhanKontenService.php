<?php

namespace App\Services;

use App\Models\BrandAsset;
use App\Models\MarketingTemplate;

class KepatuhanKontenService
{
    /** Menjalankan pemeriksaan kepatuhan konten pemasaran berdasarkan aturan MP-08. */
    public function periksa(MarketingTemplate $template): array
    {
        // 1. Ambil seluruh aset aturan klaim aktif milik merek terkait
        $aturanAset = BrandAsset::where('merek_id', $template->merek_id)
            ->where('tipe_aset', 'aturan_klaim')
            ->where('apakah_aktif', true)
            ->get();

        // 2. Gabungkan seluruh teks konten dari judul, tajuk, isi, dan susunan blok
        $seluruhTeks = $this->ekstraksiSeluruhTeksKonten($template);
        $teksLower = mb_strtolower($seluruhTeks, 'UTF-8');

        $frasaTerlarangDitemukan = [];
        $penafianHilang = [];
        $izinValid = true;

        foreach ($aturanAset as $aset) {
            $muatan = $aset->muatan_aturan ?? [];

            // Periksa frasa terlarang
            foreach ($muatan['klaim_terlarang'] ?? [] as $frasa) {
                if (trim($frasa) === '') continue;
                if (str_contains($teksLower, mb_strtolower(trim($frasa), 'UTF-8'))) {
                    $frasaTerlarangDitemukan[] = [
                        'frasa' => trim($frasa),
                        'sumber_aturan' => $aset->nama_aset,
                    ];
                }
            }

            // Periksa penafian wajib
            foreach ($muatan['teks_wajib'] ?? [] as $penafian) {
                if (trim($penafian) === '') continue;
                if (! str_contains($teksLower, mb_strtolower(trim($penafian), 'UTF-8'))) {
                    $penafianHilang[] = [
                        'penafian' => trim($penafian),
                        'sumber_aturan' => $aset->nama_aset,
                    ];
                }
            }

            // Periksa nomor izin resmi jika diwajibkan
            if (!empty($muatan['nomor_izin'])) {
                if (! str_contains($teksLower, mb_strtolower(trim($muatan['nomor_izin']), 'UTF-8'))) {
                    $izinValid = false;
                }
            }
        }

        $apakahLolos = empty($frasaTerlarangDitemukan) && empty($penafianHilang) && $izinValid;

        $hasil = [
            'apakah_lolos' => $apakahLolos,
            'frasa_terlarang_ditemukan' => $frasaTerlarangDitemukan,
            'penafian_hilang' => $penafianHilang,
            'nomor_izin_tercantum' => $izinValid,
            'total_aturan_diperiksa' => $aturanAset->count(),
            'waktu_pemeriksaan' => now()->toIso8601String(),
        ];

        // Perbarui status kepatuhan pada template kecuali jika telah diberikan dispensasi khusus
        if ($template->status_kepatuhan !== 'exception_granted') {
            $statusKepatuhan = $apakahLolos ? 'passed' : 'flagged';
            $catatanRingkas = $apakahLolos
                ? 'Lolos pemeriksaan kepatuhan konten.'
                : 'Ditemukan ' . count($frasaTerlarangDitemukan) . ' klaim terlarang dan ' . count($penafianHilang) . ' penafian wajib yang belum tercantum.';

            $template->update([
                'status_kepatuhan' => $statusKepatuhan,
                'catatan_kepatuhan' => $catatanRingkas,
            ]);
        }

        return $hasil;
    }

    /** Mengekstraksi seluruh teks yang dapat dibaca manusia dari template. */
    private function ekstraksiSeluruhTeksKonten(MarketingTemplate $template): string
    {
        $koleksi = [
            $template->judul,
            $template->tajuk_utama,
            $template->isi_konten,
            $template->ajakan_bertindak,
        ];

        if (is_array($template->susunan_blok)) {
            foreach ($template->susunan_blok as $blok) {
                if (!empty($blok['judul'])) $koleksi[] = $blok['judul'];
                if (!empty($blok['konten'])) $koleksi[] = $blok['konten'];
            }
        }

        if (is_array($template->item_faq)) {
            foreach ($template->item_faq as $faq) {
                if (!empty($faq['pertanyaan'])) $koleksi[] = $faq['pertanyaan'];
                if (!empty($faq['jawaban'])) $koleksi[] = $faq['jawaban'];
            }
        }

        return implode(' ', array_filter($koleksi));
    }
}
