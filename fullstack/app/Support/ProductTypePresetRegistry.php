<?php

namespace App\Support;

class ProductTypePresetRegistry
{
    /**
     * Mengembalikan seluruh preset template yang didukung berdasarkan tipe produk resmi.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'perjalanan-ibadah' => [
                'id' => 'perjalanan-ibadah',
                'nama' => 'Template Khusus Perjalanan Ibadah & Umroh',
                'deskripsi' => 'Struktur berorientasi kenyamanan, jadwal keberangkatan, fasilitas hotel, dan rincian paket ibadah.',
                'tipe_produk_slug' => 'perjalanan-ibadah',
                'blok_urutan' => ['hero', 'manfaat', 'galeri', 'testimoni', 'harga', 'faq', 'hitung_mundur', 'cta'],
                'tema_utama' => 'brand',
                'badge_default' => 'Paket Ibadah Resmi & Terpercaya',
            ],
            'alat-berat-konstruksi' => [
                'id' => 'alat-berat-konstruksi',
                'nama' => 'Template Sewa Alat Berat & Proyek Konstruksi',
                'deskripsi' => 'Struktur spesifikasi armada teknis, kualifikasi operator K3, cakupan area, dan tarif sewa berkala.',
                'tipe_produk_slug' => 'alat-berat-konstruksi',
                'blok_urutan' => ['hero', 'manfaat', 'galeri', 'harga', 'faq', 'cta'],
                'tema_utama' => 'dark',
                'badge_default' => 'Armada Konstruksi Siap Operasi',
            ],
            'transportasi-logistik' => [
                'id' => 'transportasi-logistik',
                'nama' => 'Template Armada Transportasi & Pengiriman',
                'deskripsi' => 'Fokus pada keandalan rute, ketepatan waktu armada, opsi muatan, dan transparansi tarif pengiriman.',
                'tipe_produk_slug' => 'transportasi-logistik',
                'blok_urutan' => ['hero', 'manfaat', 'harga', 'faq', 'testimoni', 'cta'],
                'tema_utama' => 'brand',
                'badge_default' => 'Layanan Logistik & Transportasi Teruji',
            ],
            'produk-digital' => [
                'id' => 'produk-digital',
                'nama' => 'Template Solusi Perangkat Lunak & Digital',
                'deskripsi' => 'Fokus pada otomasi fitur, integrasi sistem, kemudahan onboarding, dan lisensi pemakaian.',
                'tipe_produk_slug' => 'produk-digital',
                'blok_urutan' => ['hero', 'manfaat', 'galeri', 'testimoni', 'harga', 'faq', 'cta'],
                'tema_utama' => 'light',
                'badge_default' => 'Platform Digital Terintegrasi',
            ],
            'layanan-umum' => [
                'id' => 'layanan-umum',
                'nama' => 'Template Komersial & Layanan Standar',
                'deskripsi' => 'Struktur seimbang cocok untuk aneka kebutuhan jasa, konsultasi, dan pengadaan terpadu.',
                'tipe_produk_slug' => null,
                'blok_urutan' => ['hero', 'manfaat', 'galeri', 'testimoni', 'harga', 'faq', 'hitung_mundur', 'cta'],
                'tema_utama' => 'brand',
                'badge_default' => 'Solusi Profesional Terverifikasi',
            ],
        ];
    }

    /**
     * Menemukan preset yang paling cocok berdasarkan slug tipe produk.
     *
     * @param string|null $productTypeSlug
     * @return array<string, mixed>
     */
    public static function findByProductTypeSlug(?string $productTypeSlug): array
    {
        $all = self::all();

        if ($productTypeSlug && isset($all[$productTypeSlug])) {
            return $all[$productTypeSlug];
        }

        return $all['layanan-umum'];
    }

    /**
     * Menemukan preset berdasarkan kunci ID preset.
     *
     * @param string|null $presetId
     * @return array<string, mixed>
     */
    public static function findById(?string $presetId): array
    {
        $all = self::all();

        if ($presetId && isset($all[$presetId])) {
            return $all[$presetId];
        }

        return $all['layanan-umum'];
    }
}

