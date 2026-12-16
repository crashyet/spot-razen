<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProdukLayananSeeder extends Seeder
{
    /** Menjalankan seeder produk dan varian layanan untuk pengujian alur pemesanan. */
    public function run(): void
    {
        // 1. Inisialisasi Brand Resmi Razen Smart Service
        $brand = Brand::updateOrCreate(
            ['slug' => 'razen-smart-service'],
            [
                'nama' => config('smartservice.company.name', 'PT. Razen Smart Service'),
                'nama_perusahaan' => config('smartservice.company.name', 'PT. Razen Smart Service'),
                'warna_utama' => '#1D2F8C',
                'nomor_whatsapp' => config('smartservice.company.whatsapp_bot_number', '085183700720'),
                'email_pengirim' => config('smartservice.company.email', 'kontak@razen.co.id'),
                'apakah_aktif' => true,
            ]
        );

        // 2. Kategori / Tipe Produk
        $tipeIbadah = ProductType::firstOrCreate(
            ['slug' => 'perjalanan-ibadah'],
            ['nama' => 'Perjalanan & Ibadah']
        );

        $tipeAlatBerat = ProductType::firstOrCreate(
            ['slug' => 'alat-berat-konstruksi'],
            ['nama' => 'Alat Berat & Konstruksi']
        );

        $tipeTransport = ProductType::firstOrCreate(
            ['slug' => 'transportasi-logistik'],
            ['nama' => 'Transportasi & Logistik']
        );

        // 3. Produk 1: Layanan Umroh & Haji
        $p1 = Product::firstOrCreate(
            ['merek_id' => $brand->id, 'slug' => 'layanan-umroh-haji'],
            [
                'tipe_produk_id' => $tipeIbadah->id,
                'nama' => 'Layanan Umroh & Haji',
                'deskripsi' => 'Dukungan pemasaran dan pengelolaan terpadu paket perjalanan ibadah Umroh dan Haji khusus dengan pilihan hotel bintang 4 hingga bintang 5 dekat pelataran masjid.',
                'target_pasar' => 'Calon jamaah keluarga, korporasi, dan kelompok komunitas muslim di seluruh Indonesia.',
                'wilayah_layanan' => 'Nasional (Keberangkatan Jakarta, Surabaya, Solo).',
                'status' => 'active',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p1->id, 'nama' => 'Paket Umroh Reguler 9 Hari'],
            [
                'harga' => 28500000,
                'status' => 'available',
                'syarat_khusus' => 'Termasuk tiket pesawat PP, visa umroh, hotel bintang 4, dan makan 3x sehari.',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p1->id, 'nama' => 'Paket Umroh VIP 12 Hari'],
            [
                'harga' => 38000000,
                'status' => 'available',
                'syarat_khusus' => 'Hotel bintang 5 pelataran masjid, kereta cepat Haramain, dan pembimbing ustadz nasional.',
            ]
        );

        // 4. Produk 2: Sewa & Rental Alat Berat
        $p2 = Product::firstOrCreate(
            ['merek_id' => $brand->id, 'slug' => 'sewa-rental-alat-berat'],
            [
                'tipe_produk_id' => $tipeAlatBerat->id,
                'nama' => 'Sewa & Rental Alat Berat',
                'deskripsi' => 'Penyediaan dan sewa armada alat berat berkualitas untuk proyek infrastruktur, pertambangan, dan konstruksi sipil dengan operator bersertifikasi.',
                'target_pasar' => 'Kontraktor BUMN, swasta, pengembang perumahan, dan pelaksana proyek jalan.',
                'wilayah_layanan' => 'Jawa Timur, Jawa Tengah, dan sekitarnya.',
                'status' => 'active',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p2->id, 'nama' => 'Sewa Excavator Komatsu PC200 (Bulanan)'],
            [
                'harga' => 45000000,
                'status' => 'available',
                'syarat_khusus' => 'Termasuk operator bersertifikat K3, belum termasuk biaya solar (BBM).',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p2->id, 'nama' => 'Sewa Bulldozer D65P (Mingguan)'],
            [
                'harga' => 18000000,
                'status' => 'available',
                'syarat_khusus' => 'Unit siap kerja, pemeliharaan berkala ditanggung penyedia.',
            ]
        );

        // 5. Produk 3: Rental & Transportasi Kendaraan
        $p3 = Product::firstOrCreate(
            ['merek_id' => $brand->id, 'slug' => 'rental-transportasi-kendaraan'],
            [
                'tipe_produk_id' => $tipeTransport->id,
                'nama' => 'Rental & Transportasi Kendaraan',
                'deskripsi' => 'Layanan sewa armada kendaraan niaga dan kendaraan dinas operasional untuk korporat, wisata, maupun logistik harian.',
                'target_pasar' => 'Perusahaan swasta, instansi pemerintahan, dan EO acara korporat.',
                'wilayah_layanan' => 'Jabodetabek dan Jawa Timur.',
                'status' => 'active',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p3->id, 'nama' => 'Rental All New Avanza (Bulanan Lepas Kunci)'],
            [
                'harga' => 6500000,
                'status' => 'available',
                'syarat_khusus' => 'Asuransi all-risk komprehensif, layanan darurat 24 jam.',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p3->id, 'nama' => 'Rental Toyota HiAce Premio 14 Seat (Harian + Sopir)'],
            [
                'harga' => 1500000,
                'status' => 'available',
                'syarat_khusus' => 'Termasuk pengemudi profesional ramah, durasi 12 jam per hari.',
            ]
        );

        // 6. Kategori Tambahan Resmi Ekosistem Razen
        $tipeTeknologi = ProductType::firstOrCreate(
            ['slug' => 'teknologi-solusi-digital'],
            [
                'nama' => 'Teknologi & Solusi Digital',
                'deskripsi' => 'Pengembangan perangkat lunak kustom, sistem pemerintahan Smart Service, website profil, dan aplikasi mobile.',
                'apakah_aktif' => true,
            ]
        );

        $tipeKreatif = ProductType::firstOrCreate(
            ['slug' => 'media-kreatif-branding'],
            [
                'nama' => 'Media Kreatif & Branding',
                'deskripsi' => 'Manajemen media sosial bisnis, identitas merek, kampanye iklan digital, dan produksi video konten kreatif.',
                'apakah_aktif' => true,
            ]
        );

        // 7. Produk 4: Pengembangan Aplikasi Kustom (Divisi Razen Teknologi)
        $p4 = Product::firstOrCreate(
            ['merek_id' => $brand->id, 'slug' => 'pengembangan-aplikasi-kustom'],
            [
                'tipe_produk_id' => $tipeTeknologi->id,
                'nama' => 'Pengembangan Aplikasi Kustom',
                'deskripsi' => 'Layanan perancangan dan rekayasa perangkat lunak kustom berbasis website dan mobile apps (Android & iOS) yang terintegrasi untuk otomatisasi alur bisnis, sistem instansi pemerintahan, dan portal usaha.',
                'target_pasar' => 'Instansi pemerintah daerah, korporasi swasta, BUMDes, startup, dan pelaku UMKM berkembang.',
                'wilayah_layanan' => 'Nasional & Internasional.',
                'status' => 'active',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p4->id, 'nama' => 'Paket Pembuatan Website Profil Bisnis & CMS'],
            [
                'harga' => 3500000,
                'status' => 'available',
                'syarat_khusus' => 'Desain responsif modern, domain & hosting 1 tahun, integrasi WhatsApp, dan panel CMS mandiri.',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p4->id, 'nama' => 'Aplikasi Kustom Web & Mobile Enterprise'],
            [
                'harga' => 15000000,
                'status' => 'available',
                'syarat_khusus' => 'Arsitektur scalable terintegrasi REST API, database terpusat, dashboard analitik, dan pemeliharaan teknis berkala.',
            ]
        );

        // 8. Produk 5: Strategi Digital Marketing (Divisi Razen Studio)
        $p5 = Product::firstOrCreate(
            ['merek_id' => $brand->id, 'slug' => 'strategi-digital-marketing'],
            [
                'tipe_produk_id' => $tipeKreatif->id,
                'nama' => 'Strategi Digital Marketing',
                'deskripsi' => 'Pengelolaan strategi pemasaran digital terpadu untuk mengakselerasi pertumbuhan brand dan konversi penjualan online melalui manajemen media sosial profesional, identitas merek, dan iklan tertarget.',
                'target_pasar' => 'Brand retail, pemilik bisnis online, UMKM, perusahaan korporat, dan penyedia jasa profesional.',
                'wilayah_layanan' => 'Nasional.',
                'status' => 'active',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p5->id, 'nama' => 'Paket Silver Manajemen Sosmed Bulanan'],
            [
                'harga' => 1000000,
                'status' => 'available',
                'syarat_khusus' => '15 konten feed & reels bulanan, riset audiens & hashtag, copywriting persuasif, serta laporan performa berkala.',
            ]
        );

        ProductVariant::firstOrCreate(
            ['produk_id' => $p5->id, 'nama' => 'Paket Gold Manajemen Sosmed & Iklan Komprehensif'],
            [
                'harga' => 2380000,
                'status' => 'available',
                'syarat_khusus' => '30 konten visual kreatif, manajemen interaksi audiens, optimasi profil, setup kampanye Meta/Google Ads, dan evaluasi bulanan.',
            ]
        );

        // 9. Template Pemasaran Demo untuk Desainer Konten & Pengujian LP
        $desainer = User::where('role', Role::DESAINER_KONTEN->value)->first();
        MarketingTemplate::firstOrCreate(
            ['slug' => 'landing-page-umroh-vip-2026'],
            [
                'id_publik' => (string) Str::uuid(),
                'merek_id' => $brand->id,
                'produk_id' => $p1->id,
                'kategori' => 'landing_page',
                'judul' => 'Landing Page Umroh & Haji VIP Razen 2026',
                'tajuk_utama' => 'Ibadah Nyaman & Khusyuk Bersama Razen Umroh VIP',
                'isi_konten' => 'Dapatkan pengalaman beribadah terbaik di Tanah Suci dengan pilihan akomodasi bintang 4 hingga 5 dan bimbingan ibadah terpercaya.',
                'ajakan_bertindak' => 'Daftar Sekarang & Amankan Kuota Anda',
                'item_faq' => [
                    ['pertanyaan' => 'Apakah sudah termasuk visa?', 'jawaban' => 'Ya, seluruh paket sudah termasuk visa umroh resmi.'],
                    ['pertanyaan' => 'Bagaimana sistem pembayarannya?', 'jawaban' => 'Pembayaran dapat melalui DP dan pelunasan bertahap via QRIS/VA Duitku.'],
                ],
                'susunan_blok' => [
                    ['tipe' => 'hero', 'judul' => 'Ibadah Nyaman & Khusyuk', 'konten' => 'Paket umroh dengan hotel dekat pelataran dan pembimbing berpengalaman.', 'teks_tombol' => 'Lihat Paket', 'tautan_tombol' => '#pesan'],
                    ['tipe' => 'manfaat', 'judul' => 'Fasilitas Utama', 'items' => [
                        ['judul' => 'Hotel Dekat Pelataran', 'deskripsi' => 'Kelas hotel mengikuti paket yang dipilih.'],
                        ['judul' => 'Kereta Cepat Haramain', 'deskripsi' => 'Perjalanan Makkah–Madinah lebih singkat.'],
                        ['judul' => 'Muthawif Berpengalaman', 'deskripsi' => 'Bimbingan ibadah sejak keberangkatan.'],
                    ]],
                    ['tipe' => 'harga', 'judul' => 'Pilihan Paket', 'mode_harga' => 'otomatis'],
                    ['tipe' => 'faq', 'judul' => 'Pertanyaan Umum', 'items' => [
                        ['pertanyaan' => 'Apakah sudah termasuk visa?', 'jawaban' => 'Ya, seluruh paket sudah termasuk visa umroh resmi.'],
                        ['pertanyaan' => 'Bagaimana sistem pembayarannya?', 'jawaban' => 'DP dan pelunasan bertahap via QRIS/VA.'],
                    ]],
                    ['tipe' => 'cta', 'judul' => 'Amankan Kuota Keberangkatan', 'teks_tombol' => 'Pesan Sekarang', 'tautan_tombol' => '#pesan'],
                ],
                'versi' => 1,
                // MP-08: Draf menunggu nomor izin PPIU sebelum boleh terbit
                'status' => 'draft',
                'status_kepatuhan' => 'pending',
                'dibuat_oleh_id' => $desainer?->id,
            ]
        );
    }
}
