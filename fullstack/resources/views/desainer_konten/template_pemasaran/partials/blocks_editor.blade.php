{{-- Editor Susunan Blok Konten Interaktif --}}
@php
    $pilihanTipeBlok = [
        'hero' => 'Sorotan Utama',
        'manfaat' => 'Manfaat Produk',
        'galeri' => 'Galeri',
        'testimoni' => 'Testimoni',
        'harga' => 'Daftar Harga',
        'faq' => 'Tanya Jawab',
        'hitung_mundur' => 'Hitung Mundur',
        'cta' => 'Tombol Ajakan',
    ];

    $defaultBlok = [
        ['tipe' => 'hero', 'judul' => 'Sorotan Utama Solusi', 'konten' => 'Perkenalan solusi dan nilai pembeda utama.'],
        ['tipe' => 'manfaat', 'judul' => 'Keunggulan Produk', 'konten' => 'Daftar keunggulan kompetitif yang dirasakan klien.'],
        ['tipe' => 'harga', 'judul' => 'Pilihan Paket Investasi', 'konten' => 'Struktur paket dan skema pembayaran transparan.'],
        ['tipe' => 'cta', 'judul' => 'Formulir Respon Cepat', 'konten' => 'Ajakan konversi dan formulir kontak langsung.'],
    ];

    $currentBlok = old('susunan_blok', (isset($template) && is_array($template->susunan_blok) && count($template->susunan_blok) > 0) ? $template->susunan_blok : $defaultBlok);
@endphp

<div class="susunan-blok-container p-4 bg-slate-50 rounded-xl border border-[#E2E8F0] space-y-3">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2.5">
        <div>
            <h4 class="text-xs sm:text-sm font-bold text-[#0F172A]">
                Susunan Blok Landing Page Interaktif
            </h4>
            <p class="text-[11px] text-[#64748B]">
                Kelola urutan komponen, sesuaikan jenis bagian, dan tambahkan materi promosi.
            </p>
        </div>
        <button
            type="button"
            data-action="tambah-blok"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer self-start sm:self-auto shrink-0 shadow-2xs"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Bagian</span>
        </button>
    </div>

    <div class="blok-items-list space-y-3">
        @foreach($currentBlok as $index => $blok)
            @php
                $tipeAktif = $blok['tipe'] ?? 'hero';
                $labelTipe = $pilihanTipeBlok[$tipeAktif] ?? 'Bagian Konten';
            @endphp
            <div class="blok-item-card bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs space-y-2.5 transition-all">
                <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-2">
                    <span class="blok-item-label text-xs font-bold text-[#1D2F8C]">
                        Bagian {{ $index + 1 }}: {{ $labelTipe }}
                    </span>
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            data-action="pindah-blok-atas"
                            class="p-1 rounded text-[#64748B] hover:text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors cursor-pointer"
                            title="Pindah ke Atas"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-action="pindah-blok-bawah"
                            class="p-1 rounded text-[#64748B] hover:text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors cursor-pointer"
                            title="Pindah ke Bawah"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-action="hapus-blok"
                            class="p-1 rounded text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer ml-1"
                            title="Hapus Bagian Ini"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Jenis Bagian</label>
                        <x-custom-select
                            name="susunan_blok[{{ $index }}][tipe]"
                            :options="$pilihanTipeBlok"
                            :value="$tipeAktif"
                            placeholder="Pilih Jenis..."
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Judul Bagian</label>
                        <input
                            type="text"
                            name="susunan_blok[{{ $index }}][judul]"
                            value="{{ $blok['judul'] ?? '' }}"
                            placeholder="Judul bagian..."
                            class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Deskripsi Singkat</label>
                        <input
                            type="text"
                            name="susunan_blok[{{ $index }}][konten]"
                            value="{{ $blok['konten'] ?? '' }}"
                            placeholder="Ringkasan isi bagian..."
                            class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none"
                        >
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
