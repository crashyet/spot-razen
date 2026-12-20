<?php

namespace App\Services\Compliance;

use App\Models\MarketingTemplate;
use App\Models\Product;
use Illuminate\Support\Collection;

class AdPolicyScanner
{
    /** Aturan pola pelanggaran kebijakan iklan dan regulasi (LP-08). */
    protected array $daftarAturanKebijakan = [
        [
            'kategori' => 'Janji Hasil Finansial',
            'pola' => '/(pasti\s*(kaya|sukses|cuan|untung|profit|balik\s*modal)|(dijamin|garansi|jaminan)\s*(\d{1,3}%\s*)?(pasti\s*)?(untung|profit|cuan|kaya|sukses|balik\s*modal|uang\s*kembali\s*tanpa\s*syarat|hasil\s*pasti|omzet\s*naik)|100%\s*(pasti\s*)?(untung|profit|cuan|balik\s*modal))/ui',
            'sumber' => 'Kebijakan Periklanan Meta & Google (Janji Finansial)',
            'alasan' => 'Janji hasil finansial pasti dilarang keras dalam materi periklanan.',
            'saran' => 'Gunakan studi kasus nyata disertai penafian bahwa hasil dapat bervariasi.',
        ],
        [
            'kategori' => 'Klaim Berlebihan',
            'pola' => '/(tanpa\s*risiko|bebas\s*risiko\s*total|bebas\s*rugi)/ui',
            'sumber' => 'Pedoman Perlindungan Konsumen & Etika Periklanan',
            'alasan' => 'Klaim tanpa risiko dianggap menyesatkan jika tidak disertai syarat & ketentuan jelas.',
            'saran' => 'Cantumkan klausul risiko yang objektif dan penafian Syarat & Ketentuan berlaku.',
        ],
        [
            'kategori' => 'Klaim Berlebihan',
            'pola' => '/(paling\s*(ampuh|hebat|canggih|sempurna)\s*se(dunia|alam|jagad)|nomor\s*1\s*di\s*dunia\s*tanpa\s*tandingan)/ui',
            'sumber' => 'Etika Pariwara Indonesia & Regulasi Klaim',
            'alasan' => 'Superlatif mutlak tanpa bukti audit/riset independen melanggar etika periklanan.',
            'saran' => 'Sertakan nomor riset/sertifikasi independen atau gunakan klaim yang terukur.',
        ],
        [
            'kategori' => 'Klaim Kesehatan / Medis',
            'pola' => '/(100%\s*(pasti\s*manjur|manjur\s*total|sembuh\s*seketika)|pasti\s*sembuh\s*(total|100%))/ui',
            'sumber' => 'Regulasi BPOM RI & Kebijakan Iklan Kesehatan',
            'alasan' => 'Klaim penyembuhan mutlak dan instan dilarang dalam regulasi kesehatan.',
            'saran' => 'Gunakan frasa "membantu meredakan gejala" dan sarankan konsultasi dokter.',
        ],
        [
            'kategori' => 'Kata Terlarang / Privasi',
            'pola' => '/(nik|ktp|no\s*rekening|password)\s*[:=]\s*\w+/ui',
            'sumber' => 'UU Pelindungan Data Pribadi (UU PDP No. 27/2022)',
            'alasan' => 'Paparan data pribadi sensitif melanggar hukum perlindungan privasi data.',
            'saran' => 'Sensor atau hapus informasi data pribadi sensitif dari konten materi.',
        ],
        [
            'kategori' => 'Regulasi Perizinan',
            'pola' => '/(izin\s*kemenag\s*(tidak\s*ada|belum\s*keluar|tanpa\s*izin))/ui',
            'sumber' => 'Regulasi PPIU Kemenag RI (Umroh)',
            'alasan' => 'Penyelenggaraan umroh tanpa izin resmi Kemenag melanggar regulasi PPIU.',
            'saran' => 'Cantumkan nomor SK izin operasional PPIU resmi Kemenag RI.',
        ],
    ];

    /** Memindai seluruh bagian template terhadap aturan kebijakan iklan dan aset merek (LP-08). */
    public function pindai(MarketingTemplate $template, Collection $aturanAset, ?Product $product): array
    {
        $bagianKonten = $this->ekstraksiBagianKonten($template);
        $seluruhTeks = implode(' ', array_column($bagianKonten, 'teks'));
        $teksLower = mb_strtolower($seluruhTeks, 'UTF-8');

        $frasaTerlarangDitemukan = [];
        $penafianHilang = [];
        $izinValid = true;

        // 1. Pindai aturan lokal BrandAsset (merek)
        foreach ($aturanAset as $aset) {
            $muatan = $aset->muatan_aturan ?? [];

            foreach ($muatan['klaim_terlarang'] ?? [] as $frasa) {
                if (trim($frasa) === '') continue;
                $target = mb_strtolower(trim($frasa), 'UTF-8');

                foreach ($bagianKonten as $bag) {
                    if (str_contains(mb_strtolower($bag['teks'], 'UTF-8'), $target)) {
                        $frasaTerlarangDitemukan[] = [
                            'bagian' => $bag['bagian'],
                            'blok_id' => $bag['blok_id'],
                            'blok_tipe' => $bag['blok_tipe'],
                            'frasa' => trim($frasa),
                            'kategori' => 'Aturan Klaim Merek',
                            'sumber_aturan' => $aset->nama_aset,
                            'suggested_fix' => 'Sesuaikan atau hapus klaim ini sesuai panduan aset merek.',
                        ];
                        break;
                    }
                }
            }

            foreach ($muatan['teks_wajib'] ?? [] as $penafian) {
                if (trim($penafian) === '') continue;
                if (! str_contains($teksLower, mb_strtolower(trim($penafian), 'UTF-8'))) {
                    $penafianHilang[] = [
                        'bagian' => 'Penafian / Footer Halaman',
                        'penafian' => trim($penafian),
                        'sumber_aturan' => $aset->nama_aset,
                        'suggested_fix' => 'Tambahkan teks wajib: "' . trim($penafian) . '" pada footer atau bagian penafian.',
                    ];
                }
            }

            if (!empty($muatan['nomor_izin'])) {
                if (! str_contains($teksLower, mb_strtolower(trim($muatan['nomor_izin']), 'UTF-8'))) {
                    $izinValid = false;
                    $penafianHilang[] = [
                        'bagian' => 'Legalitas / Footer Halaman',
                        'penafian' => 'Nomor Izin Resmi: ' . trim($muatan['nomor_izin']),
                        'sumber_aturan' => $aset->nama_aset,
                        'suggested_fix' => 'Cantumkan nomor izin edar/operasional resmi "' . trim($muatan['nomor_izin']) . '".',
                    ];
                }
            }
        }

        // 2. Pindai pola bawaan kebijakan iklan (LP-08)
        foreach ($this->daftarAturanKebijakan as $aturan) {
            foreach ($bagianKonten as $bag) {
                if (preg_match($aturan['pola'], $bag['teks'], $matches)) {
                    $matchedPhrase = $matches[0];
                    $sudahAda = false;
                    foreach ($frasaTerlarangDitemukan as $sdh) {
                        if (str_contains(mb_strtolower($sdh['frasa'], 'UTF-8'), mb_strtolower($matchedPhrase, 'UTF-8')) ||
                            str_contains(mb_strtolower($matchedPhrase, 'UTF-8'), mb_strtolower($sdh['frasa'], 'UTF-8'))) {
                            $sudahAda = true;
                            break;
                        }
                    }
                    if (! $sudahAda) {
                        $frasaTerlarangDitemukan[] = [
                            'bagian' => $bag['bagian'],
                            'blok_id' => $bag['blok_id'],
                            'blok_tipe' => $bag['blok_tipe'],
                            'frasa' => $matchedPhrase,
                            'kategori' => $aturan['kategori'],
                            'sumber_aturan' => $aturan['sumber'],
                            'suggested_fix' => $aturan['saran'],
                        ];
                    }
                }
            }
        }

        // 3. Pengecekan regulasi khusus kategori produk (misal: Umroh wajib SK PPIU Kemenag RI)
        $kategoriNama = ($product?->productType?->name ?? '') . ' ' . ($product?->nama ?? '');
        if (preg_match('/umroh|haji/i', $kategoriNama . ' ' . $template->judul)) {
            if (! preg_match('/(izin\s*kemenag|ppiu|no\.\s*\d+)/i', $seluruhTeks)) {
                $penafianHilang[] = [
                    'bagian' => 'Legalitas Penyelenggara Umroh (Footer)',
                    'penafian' => 'Nomor Izin PPIU Kemenag RI',
                    'sumber_aturan' => 'Regulasi Penyelenggaraan Umroh Kemenag RI',
                    'suggested_fix' => 'Cantumkan nomor SK izin operasional PPIU resmi Kemenag RI pada bagian penutup/footer.',
                ];
                $izinValid = false;
            }
        }

        return [
            'bagian_konten' => $bagianKonten,
            'seluruh_teks' => $seluruhTeks,
            'frasa_terlarang' => $frasaTerlarangDitemukan,
            'penafian_hilang' => $penafianHilang,
            'izin_valid' => $izinValid,
        ];
    }

    /** Memindai teks mentah secara instan terhadap aturan kebijakan iklan bawaan (LP-08). */
    public function pindaiTeksMentah(string $text, ?string $productCategory = null): array
    {
        $temuan = [];

        foreach ($this->daftarAturanKebijakan as $aturan) {
            if (preg_match($aturan['pola'], $text, $matches)) {
                $temuan[] = [
                    'frasa' => $matches[0],
                    'kategori' => $aturan['kategori'],
                    'sumber_aturan' => $aturan['sumber'],
                    'alasan' => $aturan['alasan'],
                    'suggested_fix' => $aturan['saran'],
                    'severity' => 'HIGH',
                ];
            }
        }

        if ($productCategory && preg_match('/umroh|haji/i', $productCategory)) {
            if (! preg_match('/(izin\s*kemenag|ppiu|no\.\s*\d+)/i', $text)) {
                $temuan[] = [
                    'frasa' => 'Nomor Izin PPIU Kemenag RI belum dicantumkan',
                    'kategori' => 'Regulasi Perizinan',
                    'sumber_aturan' => 'Regulasi Penyelenggaraan Umroh Kemenag RI',
                    'alasan' => 'Materi promosi Umroh wajib mencantumkan nomor izin operasional PPIU Kemenag RI.',
                    'suggested_fix' => 'Tambahkan nomor SK izin PPIU resmi Kemenag RI pada bagian penutup/footer.',
                    'severity' => 'MEDIUM',
                ];
            }
        }

        return $temuan;
    }

    /** Mengekstraksi bagian-bagian teks landing page dan visual blocks secara terstruktur (LP-08). */
    public function ekstraksiBagianKonten(MarketingTemplate $template): array
    {
        $bagian = [];

        if (!empty($template->tajuk_utama)) {
            $bagian[] = ['bagian' => 'Tajuk Utama (Headline)', 'blok_id' => null, 'blok_tipe' => 'headline', 'teks' => $template->tajuk_utama];
        }
        if (!empty($template->isi_konten)) {
            $bagian[] = ['bagian' => 'Isi Konten Narasi', 'blok_id' => null, 'blok_tipe' => 'body', 'teks' => $template->isi_konten];
        }
        if (!empty($template->ajakan_bertindak)) {
            $bagian[] = ['bagian' => 'Ajakan Bertindak (CTA)', 'blok_id' => null, 'blok_tipe' => 'cta', 'teks' => $template->ajakan_bertindak];
        }

        if (is_array($template->susunan_blok)) {
            foreach ($template->susunan_blok as $idx => $blok) {
                $blokId = $blok['id'] ?? ('blok_' . ($idx + 1));
                $tipe = $blok['tipe'] ?? 'umum';
                $namaBlok = 'Blok ' . ucfirst($tipe) . ' #' . ($idx + 1);
                $data = $blok['data'] ?? [];

                $teksBlok = [];
                if (!empty($blok['judul'])) $teksBlok[] = $blok['judul'];
                if (!empty($blok['konten'])) $teksBlok[] = $blok['konten'];
                if (!empty($data['judul'])) $teksBlok[] = $data['judul'];
                if (!empty($data['subjudul'])) $teksBlok[] = $data['subjudul'];
                if (!empty($data['deskripsi'])) $teksBlok[] = $data['deskripsi'];
                if (!empty($data['teks_tombol'])) $teksBlok[] = $data['teks_tombol'];
                if (!empty($data['pesan_berakhir'])) $teksBlok[] = $data['pesan_berakhir'];

                if (!empty($data['items']) && is_array($data['items'])) {
                    foreach ($data['items'] as $item) {
                        if (is_array($item)) {
                            foreach (['judul', 'deskripsi', 'pertanyaan', 'jawaban', 'nama', 'isi', 'peran'] as $k) {
                                if (!empty($item[$k])) $teksBlok[] = $item[$k];
                            }
                        }
                    }
                }

                if (!empty($data['paket']) && is_array($data['paket'])) {
                    foreach ($data['paket'] as $pkt) {
                        if (is_array($pkt)) {
                            if (!empty($pkt['nama'])) $teksBlok[] = $pkt['nama'];
                            if (!empty($pkt['harga'])) $teksBlok[] = $pkt['harga'];
                            if (!empty($pkt['fitur'])) $teksBlok[] = is_array($pkt['fitur']) ? implode(', ', $pkt['fitur']) : $pkt['fitur'];
                        }
                    }
                }

                if (!empty($teksBlok)) {
                    $bagian[] = [
                        'bagian' => $namaBlok,
                        'blok_id' => $blokId,
                        'blok_tipe' => $tipe,
                        'teks' => implode(' | ', $teksBlok),
                    ];
                }
            }
        }

        if (is_array($template->item_faq)) {
            $faqTeks = [];
            foreach ($template->item_faq as $faq) {
                if (!empty($faq['pertanyaan'])) $faqTeks[] = $faq['pertanyaan'];
                if (!empty($faq['jawaban'])) $faqTeks[] = $faq['jawaban'];
            }
            if (!empty($faqTeks)) {
                $bagian[] = ['bagian' => 'Tanya Jawab (FAQ)', 'blok_id' => null, 'blok_tipe' => 'faq', 'teks' => implode(' | ', $faqTeks)];
            }
        }

        return $bagian;
    }
}
