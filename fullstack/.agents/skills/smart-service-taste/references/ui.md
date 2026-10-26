# Standar Antarmuka Pengguna (UI) Smart Service

Dokumen ini memuat pedoman wajib untuk perancangan dan implementasi antarmuka pengguna pada proyek Smart Service. Setiap halaman, komponen, dan interaksi visual wajib mengacu pada standar di bawah ini.

---

## 1. Palet Warna Resmi

Gunakan token warna yang konsisten di seluruh antarmuka aplikasi:

| Token / Elemen | Nilai Hex | Penggunaan |
| :--- | :--- | :--- |
| **Primary** | `#1D2F8C` | Brand utama, navbar, tombol aksi utama, item navigasi aktif, status fokus |
| **Hover / Accent Dark** | `#17266F` | State hover dan active pada elemen interaktif bertema primary |
| **Soft Blue** | `#EAF0FF` | Background aksen, badge aktif, card highlight, state hover item menu |
| **Background Body** | `#F8FAFC` | Latar belakang kanvas utama aplikasi (Slate 50) |
| **Surface / Card** | `#FFFFFF` | Kontainer form, card modul, modal, drawer, sidebar |
| **Border / Divider** | `#E2E8F0` | Garis pemisah komponen, border tabel, border input form (Slate 200) |
| **Teks Utama** | `#0F172A` | Heading, teks badan utama, label form, label menu (Slate 900) |

---

## 2. Prinsip Desain dan Estetika

- **Karakter Visual**: Bersih (*clean*), padat (*compact*), profesional, dan sepenuhnya responsif pada semua ukuran viewport.
- **Dekorasi Minimal**: Hindari gradien warna yang berlebihan, bayangan (*box-shadow*) yang terlalu tebal, atau ornamen grafis yang tidak memiliki nilai fungsi.
- **Tanpa Elemen Palsu**: Dilarang membuat widget dummy, badge fiktif, angka statistik rekaan, atau komponen dekoratif tanpa integrasi data nyata.
- **Bebas Panah Dekoratif**: Jangan menambahkan panah dekoratif (`->`, `→`, chevron hiasan) pada tombol aksi, link navigasi, atau breadcrumb kecuali elemen tersebut merupakan dropdown interaktif atau pagination nyata.
- **Larangan Kode SRS**: Dilarang menampilkan kode referensi fungsional/SRS (seperti `MP-05`, `AK-01`, `REQ-12`, dsb.) pada antarmuka pengguna. Gunakan label fungsional yang ramah bagi pengguna bisnis.

---

## 3. Tata Letak dan Komponen Utama

### A. Sidebar Desktop dan Navigasi
- **Warna Latar**: Putih (`#FFFFFF`) dengan border pemisah halus `#E2E8F0`.
- **Item Menu Aktif**: Berlatar Soft Blue (`#EAF0FF`) dengan teks dan ikon Primary Navy (`#1D2F8C`), disertai indikator bar aktif vertikal.
- **Ikon Navigasi**: Gunakan ikon SVG garis tepi (*outline stroke*) yang seragam dengan ketebalan visual seimbang (24x24 px).
- **Fitur Collapse Sidebar Desktop**:
  - Saat sidebar berada dalam posisi **terbuka** (*expanded*), tombol pengecil sidebar menampilkan **dua ikon chevron ke kiri** (`<<`) tanpa border, tanpa kotak kontainer, dan tanpa background warna.
  - Saat sidebar dalam posisi **mengecil** (*collapsed*), ikon chevron tersebut **hilang**, dan area Logo/Favicon aplikasi di bagian atas sidebar bertindak sebagai tombol pembuka kembali (*expand*).

### B. Navigasi Mobile (Drawer)
- Pertahankan drawer mobile dengan transisi geser halus dari sisi kiri.
- Sediakan backdrop semitransparan gelap (`bg-slate-900/50`) yang menutup saat diklik.
- Pastikan event handler menangkap penekanan tombol keyboard `Escape` untuk menutup drawer mobile seketika.

### C. Header Aplikasi
- Menampilkan penanggalan dan waktu lokal Indonesia secara akurat (format tanggal Indonesia, zona waktu WIB/WITA/WIT).
- Berisi navigasi profil pengguna, notifikasi nyata, dan breadcrumb fungsional.

### D. Tombol Aksi dan Input Form
- **Tombol Utama (*Primary Action*)**: Background navy solid `#1D2F8C`, teks putih, hover `#17266F`, padding proporsional dan tegas. Digunakan untuk Tambah, Simpan, Konfirmasi, dan tindakan utama.
- **Tombol Sekunder (*Secondary Action*)**: Background soft blue `#EAF0FF`, teks navy `#1D2F8C`, hover biru lebih tegas (`#D5E2FF` / blue-100). Dilarang menggunakan background putih untuk tombol aksi. Digunakan untuk Batal, Detail, Ubah, Kembali, Reset, dan tindakan pendamping.
- **Tombol Destruktif**: Background merah/soft red sesuai konteks (misal `bg-red-50 text-red-700 hover:bg-red-100` atau `bg-red-600 text-white hover:bg-red-700`).
- **Larangan Warna & Dekorasi Tombol**:
  - Dilarang keras tombol aksi berlatar putih (`bg-white`).
  - Dilarang tombol hijau atau kuning sebagai dekorasi.
  - Dilarang menambahkan ikon panah dekoratif pada tombol.
  - Jangan mengubah background input, textarea, select, atau kartu putih karena aturan tombol.
- **Form Controls**: Border `#E2E8F0`, background putih, fokus border `#1D2F8C` dengan ring halus Soft Blue `#EAF0FF`.

### E. Standar Warna Global dan Larangan Dekoratif
- **Desain Utama**: Menggunakan palet biru navy (`#1D2F8C`), soft blue (`#EAF0FF`), putih (`#FFFFFF`), border `#E2E8F0`, dan teks gelap netral (`#0F172A`, `#64748B`).
- **Larangan Warna Dekoratif**: Dilarang menggunakan kartu kuning/hijau dekoratif, heading kuning/hijau dekoratif, teks kuning/hijau tanpa makna, gradien acak, atau warna ikon acak.
- **Pengecualian Status Semantik**: Warna hijau, kuning/amber, dan merah hanya boleh digunakan untuk indikator status operasional yang bermakna (success, warning, error, aktif, tidak aktif, atau persetujuan).

### F. Konsistensi Halaman Khusus
- Pertahankan secara ketat desain tampilan **Landing Page** dan **Login** yang telah disetujui sebelumnya. Jangan mengubah tipografi, layout, maupun susunan visualnya saat melakukan iterasi fitur lain.

---

## 4. Standar Modal Form Global dan Dialog Interaktif

Formulir Tambah Data, Edit Data, dan input operasional yang sesuai wajib menggunakan **modal dialog dengan backdrop blur** sebagai interaksi utama di seluruh modul dan role:

- **Komponen Bersama Reusable**: Menggunakan komponen modal bersama (`<x-modal>`) dan modal konfirmasi aksi (`<x-confirm-modal>`). Dilarang menduplikasi markup struktur modal per modul atau per role.
- **Efek Backdrop Blur**: Menggunakan latar belakang semitransparan gelap halus dengan efek glass/blur (`bg-slate-900/40 backdrop-blur-xs` atau `backdrop-blur-sm`).
- **Penguncian Scroll Latar**: Saat modal terbuka, scrolling latar belakang (`body`) wajib dikunci (`overflow: hidden`) dan kembali normal saat modal tertutup.
- **Ukuran Proporsional**:
  - **Modal Sedang (`max-w-lg` / `max-w-xl`)**: Digunakan untuk form input pendek (Brand, Pengguna, Varian Produk, konfirmasi aksi).
  - **Modal Besar (`max-w-3xl` / `max-w-4xl`)**: Digunakan untuk form panjang/kompleks (Tipe Produk dengan field dinamis, Master Produk, Kampanye).
- **Penanganan Form Panjang**:
  - Tinggi maksimum modal dibatasi hingga `max-h-[90dvh]`.
  - Header judul dan footer tombol aksi dibuat *sticky* (`sticky top-0` dan `sticky bottom-0`) sehingga tetap terlihat jelas oleh pengguna.
  - Body formulir dapat di-scroll vertikal (`overflow-y-auto`) dengan nyaman tanpa scrollbar horizontal.
- **Aksesibilitas & Keyboard**:
  - Tombol penutup X (`aria-label="Tutup modal"`), tombol Batal, dan tombol `Escape` menutup modal secara aman.
  - Fokus keyboard berpindah ke dalam modal dan dikembalikan ke elemen pemicu saat modal ditutup.
- **Validasi Server-Side**:
  - Ketika validasi gagal, modal secara otomatis terbuka kembali (`autoOpen`) dan mempertahankan nilai input sebelumnya (`old(...)`) dengan pesan kesalahan spesifik di bawah field terkait.
- **Form Pengecualian (Tetap Inline)**:
  - Form login/otentikasi, bar pencarian tabel, filter data dinamis, dan widget analitik tetap disajikan secara inline pada halaman.
- **Route Fallback**:
  - Halaman terpisah (`create.blade.php` dan `edit.blade.php`) beserta route GET yang sudah ada tetap dipertahankan sebagai fallback akses langsung atau saat JavaScript dinonaktifkan.
- **Modal Konfirmasi Tindakan**:
  - Aksi penting/destruktif (nonaktifkan, aktifkan, hapus) wajib menggunakan modal konfirmasi terintegrasi dengan penjelasan dampak tindakan, menggantikan native `window.confirm()`.

---

## 5. Standar Dropdown Kustom (`<x-custom-select>`)

- **Larangan Tampilan Bawaan OS**: Dilarang menggunakan `<select>` bawaan browser/Windows pada formulir antarmuka aplikasi.
- **Komponen Kustom Terpadu**: Gunakan komponen `<x-custom-select>` dengan trigger button berlatar putih, border `#E2E8F0`, rounded-xl, shadow lembut, dan menu mengambang (`z-50`).
- **Aksesibilitas Lengkap**: Mendukung navigasi keyboard (Arrow Up, Arrow Down, Enter, Escape, Tab), selected state yang jelas, terintegrasi otomatis dengan hidden input untuk pengiriman form Laravel dan nilai `old()`.
- **Z-Index dan Overflow**: Panel dropdown harus selalu terlihat utuh dan tidak terpotong oleh overflow kontainer modal.

---

## 6. Standar Penamaan dan Label Natural Bahasa Indonesia

- **Tanpa Kode SRS**: Dilarang menampilkan identifier SRS seperti `(MP-08)`, `(LP-02)`, `(PR-01)`, `(BC-04)`, dsb. pada UI pengguna.
- **Tanpa Karakter # pada Judul Blok**: Dilarang menamai blok dengan tanda pagar seperti `Blok #1: HERO`. Gunakan Bahasa Indonesia yang natural: "Sorotan Utama", "Manfaat Produk", "Galeri", "Testimoni", "Daftar Harga", "Tanya Jawab", "Hitung Mundur", "Tombol Ajakan".
- **Bahasa Indonesia Baku dan Ramah**: Gunakan istilah bisnis Indonesia yang konsisten dan mudah dipahami oleh staf operasional.

---

## 7. Standar Integritas Tombol dan Elemen Aksi

- **Zero Dead Buttons**: Setiap tombol, link, dan elemen aksi yang ditampilkan wajib benar-benar berfungsi atau memiliki status nonaktif (*disabled*) yang jelas disertai alasan bisnis.
- **Empty State Actions**: Tombol aksi pada empty state (misal: "Tambah Aset Pertama") wajib membuka modal popup terkait (`data-modal-open`).
- **Navigasi Kembali**: Tombol "Kembali ke Daftar", "Kembali", atau "Batal" wajib menggunakan tag `<a>` dengan URL route Laravel yang valid, bukan JavaScript tanpa tujuan.
- **Submit Form**: Tombol submit form harus memiliki `type="submit"` yang terhubung secara benar dengan elemen `<form>`.

