<?php

namespace App\Support;

use App\Models\Product;

class BlockContentParser
{
    /** Normalisasi data blok agar kompatibel dan aman dirender. */
    public static function normalize(array $blok, ?Product $product = null): array
    {
        $data = is_array($blok['data'] ?? null) ? $blok['data'] : [];
        $tipe = (string) ($blok['tipe'] ?? 'hero');
        $judul = (string) ($blok['judul'] ?? $blok['judul_blok'] ?? $data['judul'] ?? '');
        $konten = (string) ($blok['konten'] ?? $blok['isi_blok'] ?? $blok['deskripsi'] ?? $data['deskripsi'] ?? $data['konten'] ?? '');
        $gaya = is_array($blok['gaya'] ?? null) ? $blok['gaya'] : (is_array($data['gaya'] ?? null) ? $data['gaya'] : []);

        $normalized = [
            'id' => (string) ($blok['id'] ?? ('blok_' . substr(md5(json_encode($blok) . microtime()), 0, 8))),
            'tipe' => $tipe,
            'judul' => $judul,
            'konten' => $konten,
            'gaya' => [
                'warna_latar' => in_array($gaya['warna_latar'] ?? '', ['putih', 'abu', 'biru_muda', 'navy', 'gelap'], true)
                    ? $gaya['warna_latar'] : 'putih',
                'perataan' => in_array($gaya['perataan'] ?? '', ['kiri', 'tengah'], true)
                    ? $gaya['perataan'] : 'tengah',
                'spasi' => in_array($gaya['spasi'] ?? '', ['rapat', 'normal', 'longgar'], true)
                    ? $gaya['spasi'] : 'normal',
            ],
            'media_url' => self::sanitizeUrl($blok['media_url'] ?? $data['media_url'] ?? $data['gambar'] ?? null),
            'badge_teks' => (string) ($blok['badge_teks'] ?? $data['badge_teks'] ?? ''),
            'teks_tombol' => (string) ($blok['teks_tombol'] ?? $blok['tombol_teks'] ?? $data['teks_tombol'] ?? ''),
            'tautan_tombol' => self::sanitizeUrl($blok['tautan_tombol'] ?? $data['url_tombol'] ?? $data['tautan_tombol'] ?? '#'),
            'teks_tombol_sekunder' => (string) ($blok['teks_tombol_sekunder'] ?? $data['teks_tombol_sekunder'] ?? ''),
            'tautan_tombol_sekunder' => self::sanitizeUrl($blok['tautan_tombol_sekunder'] ?? $data['tautan_tombol_sekunder'] ?? '#'),
            'waktu_target' => (string) ($blok['waktu_target'] ?? $data['waktu_selesai'] ?? $data['waktu_target'] ?? ''),
            'pesan_selesai' => (string) ($blok['pesan_selesai'] ?? $data['pesan_berakhir'] ?? $data['pesan_selesai'] ?? 'Periode promo telah berakhir.'),
            'teks_sekunder' => (string) ($blok['teks_sekunder'] ?? $data['teks_sekunder'] ?? ''),
            'mode_harga' => (string) ($blok['mode_harga'] ?? $data['mode_harga'] ?? 'otomatis'),
            'items' => [],
        ];

        $normalized['items'] = self::extractItems($blok, $tipe, $product);

        return $normalized;
    }

    /** Ekstraksi item berulang untuk blok manfaat, galeri, testimoni, harga, dan FAQ. */
    private static function extractItems(array $blok, string $tipe, ?Product $product): array
    {
        $data = is_array($blok['data'] ?? null) ? $blok['data'] : [];

        if ($tipe === 'harga' && ($blok['mode_harga'] ?? $data['mode_harga'] ?? 'otomatis') === 'otomatis' && $product) {
            $product->loadMissing(['variants' => fn ($q) => $q->where('status', 'available')->orderBy('harga')]);
            if ($product->variants && $product->variants->isNotEmpty()) {
                return $product->variants->map(function ($v) {
                    return [
                        'nama' => $v->nama,
                        'harga' => 'Rp ' . number_format((float) $v->harga, 0, ',', '.'),
                        'periode' => $v->satuan ?? 'paket',
                        'fitur' => !empty($v->syarat_khusus) ? array_map('trim', explode("\n", $v->syarat_khusus)) : ['Akses Penuh Layanan', 'Dukungan Prioritas'],
                        'unggulan' => false,
                        'teks_tombol' => 'Pilih Paket',
                        'tautan_tombol' => '#pesan',
                    ];
                })->all();
            }
        }

        $rawItems = $blok['item_data'] ?? $blok['items'] ?? $blok["item_{$tipe}"] ?? $data['items'] ?? $data['paket'] ?? null;
        if (is_array($rawItems) && !empty($rawItems)) {
            return array_map(function ($item) {
                if (is_array($item)) {
                    if (isset($item['gambar']) && !isset($item['url'])) {
                        $item['url'] = $item['gambar'];
                    }
                    if (isset($item['isi']) && !isset($item['pesan'])) {
                        $item['pesan'] = $item['isi'];
                    }
                    if (isset($item['peran']) && !isset($item['jabatan'])) {
                        $item['jabatan'] = $item['peran'];
                    }
                }
                return $item;
            }, $rawItems);
        }

        if (is_string($rawItems) && trim($rawItems) !== '') {
            return self::parseStructuredLines($rawItems, $tipe);
        }

        return self::getDefaultItems($tipe);
    }

    /** Mem-parse teks baris terstruktur menjadi array item asosiatif. */
    private static function parseStructuredLines(string $rawText, string $tipe): array
    {
        $lines = array_filter(array_map('trim', explode("\n", $rawText)));
        $items = [];

        foreach ($lines as $line) {
            $parts = array_map('trim', explode('|', $line));
            if ($tipe === 'manfaat') {
                $items[] = [
                    'judul' => $parts[0] ?? 'Keunggulan Layanan',
                    'deskripsi' => $parts[1] ?? ($parts[0] ?? ''),
                    'ikon' => $parts[2] ?? 'check',
                ];
            } elseif ($tipe === 'galeri') {
                $items[] = [
                    'url' => self::sanitizeUrl($parts[0] ?? ''),
                    'keterangan' => $parts[1] ?? '',
                ];
            } elseif ($tipe === 'testimoni') {
                $items[] = [
                    'nama' => $parts[0] ?? 'Klien Terverifikasi',
                    'jabatan' => $parts[1] ?? 'Pelanggan Layanan',
                    'pesan' => $parts[2] ?? ($parts[0] ?? ''),
                    'rating' => isset($parts[3]) ? min(5, max(1, (int) $parts[3])) : 5,
                ];
            } elseif ($tipe === 'harga') {
                $rawFitur = $parts[2] ?? '';
                $items[] = [
                    'nama' => $parts[0] ?? 'Paket Pilihan',
                    'harga' => $parts[1] ?? 'Hubungi Kami',
                    'fitur' => $rawFitur ? array_map('trim', explode(',', $rawFitur)) : ['Fitur Utama Termasuk'],
                    'teks_tombol' => $parts[3] ?? 'Daftar Sekarang',
                    'tautan_tombol' => self::sanitizeUrl($parts[4] ?? '#pesan'),
                    'unggulan' => isset($parts[5]) && strtolower($parts[5]) === 'true',
                ];
            } elseif ($tipe === 'faq') {
                $items[] = [
                    'pertanyaan' => $parts[0] ?? 'Pertanyaan Layanan',
                    'jawaban' => $parts[1] ?? 'Jawaban pertanyaan umum.',
                ];
            }
        }

        return !empty($items) ? $items : self::getDefaultItems($tipe);
    }

    /** Menyediakan item cadangan natural jika data kosong. */
    private static function getDefaultItems(string $tipe): array
    {
        return match ($tipe) {
            'manfaat' => [
                ['judul' => 'Otomasi Cerdas', 'deskripsi' => 'Operasional otomatis tanpa pekerjaan manual berulang.', 'ikon' => 'check'],
                ['judul' => 'Aman & Patuh', 'deskripsi' => 'Terintegrasi sesuai standar kepatuhan dan pelindungan data.', 'ikon' => 'shield'],
                ['judul' => 'Skalabilitas Tinggi', 'deskripsi' => 'Mendukung pertumbuhan bisnis dan multi-brand tanpa hambatan.', 'ikon' => 'bolt'],
            ],
            'testimoni' => [
                ['nama' => 'Budi Santoso', 'jabatan' => 'Direktur Operasional', 'pesan' => 'Efisiensi tim kami meningkat lebih dari 200% dalam waktu singkat.', 'rating' => 5],
                ['nama' => 'Siti Rahma', 'jabatan' => 'Manajer Pemasaran', 'pesan' => 'Platform yang sangat handal untuk mengelola seluruh materi promosi.', 'rating' => 5],
            ],
            'faq' => [
                ['pertanyaan' => 'Bagaimana cara memulai layanan ini?', 'jawaban' => 'Anda dapat mendaftar langsung atau menghubungi tim kami untuk demonstrasi produk.'],
                ['pertanyaan' => 'Apakah ada panduan penggunaan?', 'jawaban' => 'Ya, dokumentasi lengkap dan dukungan teknis tersedia untuk setiap pengguna.'],
            ],
            'harga' => [
                ['nama' => 'Paket Standar', 'harga' => 'Investasi Terbaik', 'fitur' => ['Akses Seluruh Modul', 'Dukungan Pelanggan'], 'teks_tombol' => 'Pilih Solusi', 'tautan_tombol' => '#pesan', 'unggulan' => false],
            ],
            default => [],
        };
    }

    /** Sanitasi URL untuk mencegah XSS lewat javascript: atau data: protocol. */
    public static function sanitizeUrl(?string $url): string
    {
        if (empty($url)) {
            return '#';
        }
        $trimmed = trim($url);
        if (preg_match('/^(javascript|data|vbscript):/i', $trimmed)) {
            return '#';
        }
        return $trimmed;
    }
}

