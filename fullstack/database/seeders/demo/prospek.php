<?php

// Data demo fiktif: nomor 0810 belum dialokasikan operator, email memakai domain .example (RFC 2606).
return [
    [
        'nama' => 'H. Abdul Rahman', 'jabatan' => 'Ketua KBIH Al-Hikmah', 'perusahaan' => 'KBIH Al-Hikmah Sidoarjo', 'industri' => 'Biro Perjalanan Ibadah',
        'kota' => 'Sidoarjo', 'telepon' => '081000000101', 'email' => 'abdul.rahman@alhikmah.example', 'produk' => 'layanan-umroh-haji',
        'sumber' => 'referral', 'tahap' => 4, 'status' => 'negotiation', 'nilai' => 1282500000, 'hari' => 12,
        'chat' => [
            ['in', 'Assalamualaikum, kami KBIH Al-Hikmah ingin rombongan umroh sekitar 45 jamaah untuk keberangkatan Maret. Apakah ada harga grup?'],
            ['bot', 'Waalaikumsalam Pak Abdul. Untuk Paket Umroh Reguler 9 Hari harga resmi kami Rp 28.500.000 per jamaah. Untuk harga grup, saya teruskan ke konsultan kami ya.'],
            ['cs', 'Baik Pak Abdul, untuk 45 jamaah kami siapkan penawaran khusus beserta jadwal manasik. Proposal kami kirim hari ini.'],
            ['in', 'Terima kasih. Mohon dicantumkan juga fasilitas kereta cepat Haramain.'],
        ],
    ],
    [
        'nama' => 'Siti Nurhaliza Putri', 'jabatan' => null, 'perusahaan' => null, 'industri' => null,
        'kota' => 'Surabaya', 'telepon' => '081000000102', 'email' => 'siti.nurhaliza@mail.example', 'produk' => 'layanan-umroh-haji',
        'sumber' => 'campaign_inbound', 'tahap' => 5, 'status' => 'won', 'nilai' => 38000000, 'hari' => 20,
        'pesanan' => ['varian' => 'Paket Umroh VIP 12 Hari', 'jumlah' => 1, 'lunas' => true],
        'chat' => [
            ['in', 'Halo, saya tertarik Paket Umroh VIP 12 Hari untuk keberangkatan bulan depan. Masih ada kuota?'],
            ['bot', 'Halo Kak Siti, kuota Paket Umroh VIP 12 Hari masih tersedia. Harga resminya Rp 38.000.000 termasuk hotel bintang 5 dekat pelataran dan kereta cepat Haramain.'],
            ['in', 'Baik, saya pesan satu. Pembayaran lewat QRIS bisa?'],
            ['cs', 'Bisa Kak. Tautan pembayaran sudah kami kirim, terima kasih atas kepercayaannya.'],
        ],
    ],
    [
        'nama' => 'Ir. Bambang Wicaksono', 'jabatan' => 'Manajer Proyek', 'perusahaan' => 'PT Cipta Karya Bangun Persada', 'industri' => 'Konstruksi',
        'kota' => 'Gresik', 'telepon' => '081000000103', 'email' => 'bambang.w@ciptakarya.example', 'produk' => 'sewa-rental-alat-berat',
        'sumber' => 'public_directory', 'tahap' => 3, 'status' => 'qualified', 'nilai' => 135000000, 'hari' => 9, 'riset' => 'approved',
        'chat' => [
            ['in', 'Kami butuh 1 unit excavator PC200 selama 3 bulan untuk proyek gudang di Gresik. Bisa termasuk operator?'],
            ['cs', 'Bisa Pak Bambang. Sewa Excavator Komatsu PC200 bulanan Rp 45.000.000 sudah termasuk operator dan BBM sesuai syarat. Kami siapkan proposal resminya.'],
        ],
    ],
    [
        'nama' => 'Dewi Lestari', 'jabatan' => 'Kepala Pengadaan', 'perusahaan' => 'CV Mitra Tambang Sejahtera', 'industri' => 'Pertambangan',
        'kota' => 'Pasuruan', 'telepon' => '081000000104', 'email' => 'dewi.lestari@mitratambang.example', 'produk' => 'sewa-rental-alat-berat',
        'sumber' => 'manual_input', 'tahap' => 2, 'status' => 'qualified', 'nilai' => 72000000, 'hari' => 6, 'riset' => 'submitted',
        'chat' => [
            ['cs', 'Selamat pagi Bu Dewi, kami dari Razen Smart Service. Apakah ada kebutuhan bulldozer untuk perataan lahan tambang bulan ini?'],
            ['in', 'Pagi. Ada rencana 4 minggu pemakaian bulldozer. Tolong kirim rincian harga mingguan.'],
        ],
    ],
    [
        'nama' => 'Rudi Hartono', 'jabatan' => 'Kepala Operasional', 'perusahaan' => 'PT Logistik Samudra Timur', 'industri' => 'Logistik',
        'kota' => 'Surabaya', 'telepon' => '081000000105', 'email' => 'rudi.hartono@samudratimur.example', 'produk' => 'rental-transportasi-kendaraan',
        'sumber' => 'campaign_inbound', 'tahap' => 2, 'status' => 'qualified', 'nilai' => 39000000, 'hari' => 4,
        'chat' => [
            ['in', 'Kami perlu 6 unit Avanza lepas kunci untuk tim sales selama 1 bulan. Bisa kontrak bulanan?'],
            ['bot', 'Bisa Pak Rudi. Harga resmi Rental All New Avanza bulanan lepas kunci Rp 6.500.000 per unit. Saya hubungkan dengan konsultan untuk kontrak 6 unit.'],
        ],
    ],
    [
        'nama' => 'Andi Prasetyo', 'jabatan' => 'Manajer HRD', 'perusahaan' => 'PT Agro Makmur Lestari', 'industri' => 'Agrobisnis',
        'kota' => 'Malang', 'telepon' => '081000000106', 'email' => 'andi.prasetyo@agromakmur.example', 'produk' => 'rental-transportasi-kendaraan',
        'sumber' => 'referral', 'tahap' => 5, 'status' => 'won', 'nilai' => 4500000, 'hari' => 15,
        'pesanan' => ['varian' => 'Rental Toyota HiAce Premio 14 Seat (Harian + Sopir)', 'jumlah' => 3, 'lunas' => true],
        'chat' => [
            ['in', 'Kami ada acara gathering karyawan 3 hari ke Batu. Butuh HiAce 14 seat dengan sopir.'],
            ['cs', 'Siap Pak Andi, HiAce Premio dengan sopir Rp 1.500.000 per hari. Untuk 3 hari total Rp 4.500.000.'],
            ['in', 'Oke, kami ambil. Sudah kami bayar via virtual account.'],
        ],
    ],
    [
        'nama' => 'Maya Anggraini', 'jabatan' => 'Pemilik', 'perusahaan' => 'Kopi Senja Nusantara', 'industri' => 'Kuliner',
        'kota' => 'Malang', 'telepon' => '081000000107', 'email' => 'maya@kopisenja.example', 'produk' => 'strategi-digital-marketing',
        'sumber' => 'campaign_inbound', 'tahap' => 5, 'status' => 'won', 'nilai' => 1000000, 'hari' => 25,
        'pesanan' => ['varian' => 'Paket Silver Manajemen Sosmed Bulanan', 'jumlah' => 1, 'lunas' => true],
        'chat' => [
            ['in', 'Halo, kedai kopi saya butuh bantuan kelola Instagram. Paket paling dasar berapa?'],
            ['bot', 'Halo Kak Maya, Paket Silver Manajemen Sosmed Bulanan harga resminya Rp 1.000.000 per bulan, termasuk 12 konten dan laporan bulanan.'],
            ['in', 'Cocok, saya ambil paket Silver.'],
        ],
    ],
    [
        'nama' => 'dr. Fajar Nugroho', 'jabatan' => 'Direktur', 'perusahaan' => 'Klinik Pratama Sehat Bersama', 'industri' => 'Kesehatan',
        'kota' => 'Sidoarjo', 'telepon' => '081000000108', 'email' => 'fajar.nugroho@sehatbersama.example', 'produk' => 'pengembangan-aplikasi-kustom',
        'sumber' => 'campaign_inbound', 'tahap' => 1, 'status' => 'need_followup', 'nilai' => 15000000, 'hari' => 1, 'terbuka' => true,
        'chat' => [
            ['in', 'Kami ingin aplikasi antrean pasien online yang terhubung WhatsApp. Bisa dibuatkan? Kira-kira berapa lama pengerjaannya?'],
            ['bot', 'Bisa Dok. Untuk Aplikasi Kustom Web & Mobile Enterprise harga mulai Rp 15.000.000. Estimasi waktu perlu dibahas dengan konsultan, percakapan ini saya teruskan.'],
        ],
    ],
    [
        'nama' => 'Linda Wijaya', 'jabatan' => 'Staf Pemasaran', 'perusahaan' => 'Toko Bangunan Sumber Rejeki', 'industri' => 'Ritel Bahan Bangunan',
        'kota' => 'Mojokerto', 'telepon' => '081000000109', 'email' => 'linda@sumberrejeki.example', 'produk' => 'pengembangan-aplikasi-kustom',
        'sumber' => 'public_directory', 'tahap' => 6, 'status' => 'lost', 'nilai' => 3500000, 'hari' => 18, 'kalah' => 'Anggaran klien belum tersedia tahun ini',
        'chat' => [
            ['cs', 'Selamat siang Bu Linda, kami menawarkan Paket Pembuatan Website Profil Bisnis & CMS Rp 3.500.000.'],
            ['in', 'Terima kasih, untuk tahun ini anggaran kami belum ada. Mungkin tahun depan.'],
        ],
    ],
    [
        'nama' => 'Yusuf Maulana', 'jabatan' => null, 'perusahaan' => null, 'industri' => null,
        'kota' => 'Gresik', 'telepon' => '081000000110', 'email' => 'yusuf.maulana@mail.example', 'produk' => 'rental-transportasi-kendaraan',
        'sumber' => 'campaign_inbound', 'tahap' => 1, 'status' => 'new', 'nilai' => 6500000, 'hari' => 0, 'terbuka' => true,
        'pesanan' => ['varian' => 'Rental All New Avanza (Bulanan Lepas Kunci)', 'jumlah' => 1, 'lunas' => false],
        'chat' => [
            ['in', 'Saya sudah pesan Avanza bulanan lewat website. Kapan mobil bisa diambil?'],
        ],
    ],
];
