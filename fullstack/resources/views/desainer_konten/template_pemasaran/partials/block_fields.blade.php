{{-- Input Khusus Berdasarkan Tipe Blok --}}
@php
    $tipe = $blok['tipe'] ?? 'hero';
    $itemData = $blok['item_data'] ?? '';
    if (empty($itemData) && !empty($blok['items']) && is_array($blok['items'])) {
        $lines = [];
        foreach ($blok['items'] as $it) {
            if ($tipe === 'manfaat') {
                $lines[] = ($it['judul'] ?? '') . ' | ' . ($it['deskripsi'] ?? '');
            } elseif ($tipe === 'galeri') {
                $lines[] = ($it['url'] ?? '') . ' | ' . ($it['keterangan'] ?? '');
            } elseif ($tipe === 'testimoni') {
                $lines[] = ($it['nama'] ?? '') . ' | ' . ($it['jabatan'] ?? '') . ' | ' . ($it['pesan'] ?? '') . ' | ' . ($it['rating'] ?? '5');
            } elseif ($tipe === 'harga') {
                $f = is_array($it['fitur'] ?? null) ? implode(', ', $it['fitur']) : ($it['fitur'] ?? '');
                $lines[] = ($it['nama'] ?? '') . ' | ' . ($it['harga'] ?? '') . ' | ' . $f . ' | ' . ($it['teks_tombol'] ?? 'Pilih') . ' | ' . ($it['tautan_tombol'] ?? '#') . ' | ' . (!empty($it['unggulan']) ? 'true' : 'false');
            } elseif ($tipe === 'faq') {
                $lines[] = ($it['pertanyaan'] ?? '') . ' | ' . ($it['jawaban'] ?? '');
            }
        }
        $itemData = implode("\n", $lines);
    }
@endphp

<div class="block-type-fields space-y-3 mt-3 pt-3 border-t border-[#F1F5F9]" data-block-type="{{ $tipe }}">
    {{-- Input Khusus: Hero --}}
    <div class="fields-hero {{ $tipe === 'hero' ? '' : 'hidden' }} space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Teks Badge / Tagline Kecil</label>
                <input type="text" name="susunan_blok[{{ $index }}][badge_teks]" value="{{ $blok['badge_teks'] ?? '' }}" placeholder="Contoh: Solusi Terpercaya 2026" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">URL Gambar / Ilustrasi Utama</label>
                <input type="text" name="susunan_blok[{{ $index }}][media_url]" value="{{ $blok['media_url'] ?? '' }}" placeholder="https://domain.com/gambar-hero.jpg" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Teks Tombol Utama</label>
                <input type="text" name="susunan_blok[{{ $index }}][teks_tombol]" value="{{ $blok['teks_tombol'] ?? $blok['tombol_teks'] ?? '' }}" placeholder="Contoh: Mulai Konsultasi" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Tautan Tombol Utama</label>
                <input type="text" name="susunan_blok[{{ $index }}][tautan_tombol]" value="{{ $blok['tautan_tombol'] ?? '#pesan' }}" placeholder="#pesan atau https://wa.me/..." class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
        </div>
    </div>

    {{-- Input Khusus: Manfaat / Keunggulan --}}
    <div class="fields-manfaat {{ $tipe === 'manfaat' ? '' : 'hidden' }} space-y-1">
        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Daftar Poin Keunggulan (Format: Judul | Deskripsi)</label>
        <textarea name="susunan_blok[{{ $index }}][item_data]" rows="3" placeholder="Otomasi Cerdas | Seluruh proses berjalan otomatis tanpa intervensi manual&#10;Keamanan Terjamin | Standar perlindungan data terpadu dan kepatuhan penuh" class="w-full text-xs font-mono rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">{{ $tipe === 'manfaat' ? $itemData : '' }}</textarea>
    </div>

    {{-- Input Khusus: Galeri --}}
    <div class="fields-galeri {{ $tipe === 'galeri' ? '' : 'hidden' }} space-y-1">
        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Koleksi Media Galeri (Format: URL Gambar | Keterangan)</label>
        <textarea name="susunan_blok[{{ $index }}][item_data]" rows="3" placeholder="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab | Fasilitas Modern&#10;https://images.unsplash.com/photo-1497366216548-37526070297c | Ruang Kerja Kolaboratif" class="w-full text-xs font-mono rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">{{ $tipe === 'galeri' ? $itemData : '' }}</textarea>
    </div>

    {{-- Input Khusus: Testimoni --}}
    <div class="fields-testimoni {{ $tipe === 'testimoni' ? '' : 'hidden' }} space-y-1">
        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Daftar Testimoni Klien (Format: Nama | Jabatan/Perusahaan | Ulasan | Rating 1-5)</label>
        <textarea name="susunan_blok[{{ $index }}][item_data]" rows="3" placeholder="Budi Santoso | Direktur PT Maju | Pelayanan sangat luar biasa dan profesional | 5&#10;Siti Rahma | Pimpinan Usaha | Konversi meningkat 200% dalam 1 bulan | 5" class="w-full text-xs font-mono rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">{{ $tipe === 'testimoni' ? $itemData : '' }}</textarea>
    </div>

    {{-- Input Khusus: Harga --}}
    <div class="fields-harga {{ $tipe === 'harga' ? '' : 'hidden' }} space-y-2">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Sumber Data Harga</label>
                <select name="susunan_blok[{{ $index }}][mode_harga]" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] bg-white focus:border-[#1D2F8C] focus:outline-none">
                    <option value="otomatis" {{ ($blok['mode_harga'] ?? 'otomatis') === 'otomatis' ? 'selected' : '' }}>Otomatis dari Varian Produk Master</option>
                    <option value="kustom" {{ ($blok['mode_harga'] ?? '') === 'kustom' ? 'selected' : '' }}>Susunan Paket Kustom Manual</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Paket Kustom (Jika Kustom: Nama | Harga | Fitur,Fitur | Tombol | Link)</label>
                <textarea name="susunan_blok[{{ $index }}][item_data]" rows="2" placeholder="Paket Pro | Rp 2.500.000 | Akses Penuh, Dukungan 24/7 | Pesan Sekarang | #pesan" class="w-full text-xs font-mono rounded-lg border border-[#E2E8F0] px-2.5 py-1 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">{{ $tipe === 'harga' ? $itemData : '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- Input Khusus: FAQ --}}
    <div class="fields-faq {{ $tipe === 'faq' ? '' : 'hidden' }} space-y-1">
        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Daftar Tanya Jawab (Format: Pertanyaan? | Jawaban lengkap)</label>
        <textarea name="susunan_blok[{{ $index }}][item_data]" rows="3" placeholder="Bagaimana alur pemesanan produk? | Anda dapat memilih paket dan mengisi data pada formulir pemesanan.&#10;Apakah layanan ini bergaransi? | Seluruh produk dijamin dengan komitmen mutu resmi." class="w-full text-xs font-mono rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">{{ $tipe === 'faq' ? $itemData : '' }}</textarea>
    </div>

    {{-- Input Khusus: Hitung Mundur --}}
    <div class="fields-hitung_mundur {{ $tipe === 'hitung_mundur' ? '' : 'hidden' }} space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Batas Waktu Target Promo</label>
                <input type="text" name="susunan_blok[{{ $index }}][waktu_target]" value="{{ $blok['waktu_target'] ?? '' }}" placeholder="Format: YYYY-MM-DD HH:MM (contoh: {{ now()->addDays(3)->format('Y-m-d 23:59') }})" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Pesan Saat Promo Berakhir</label>
                <input type="text" name="susunan_blok[{{ $index }}][pesan_selesai]" value="{{ $blok['pesan_selesai'] ?? '' }}" placeholder="Periode penawaran khusus telah berakhir." class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
        </div>
    </div>

    {{-- Input Khusus: CTA --}}
    <div class="fields-cta {{ $tipe === 'cta' ? '' : 'hidden' }} space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Teks Tombol Aksi</label>
                <input type="text" name="susunan_blok[{{ $index }}][teks_tombol]" value="{{ $blok['teks_tombol'] ?? $blok['tombol_teks'] ?? '' }}" placeholder="Contoh: Hubungi Sales Sekarang" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Tautan Tombol Aksi</label>
                <input type="text" name="susunan_blok[{{ $index }}][tautan_tombol]" value="{{ $blok['tautan_tombol'] ?? '#pesan' }}" placeholder="#pesan atau https://wa.me/..." class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Teks Jaminan / Trust Badge</label>
                <input type="text" name="susunan_blok[{{ $index }}][teks_sekunder]" value="{{ $blok['teks_sekunder'] ?? '' }}" placeholder="Contoh: Privasi terjamin • Tanpa ikatan biaya" class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
            </div>
        </div>
    </div>
</div>

