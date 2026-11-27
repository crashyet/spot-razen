{{-- Editor Susunan Blok Konten Visual & Interaktif --}}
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
    {{-- Header Bilah Alat Blok --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-3">
        <div>
            <h4 class="text-xs sm:text-sm font-bold text-[#0F172A]">
                Susunan Blok Visual Landing Page
            </h4>
            <p class="text-[11px] text-[#64748B] mt-0.5">
                Seret dan lepas untuk mengatur urutan, sesuaikan konfigurasi, dan atur gaya tampilan tiap bagian.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if(isset($template) && $template->id)
                <a
                    href="{{ route('desainer_konten.kepatuhan_konten.show', $template) }}"
                    target="_blank"
                    class="h-9 px-3 inline-flex items-center gap-1.5 rounded-xl text-xs font-semibold text-[#0F172A] bg-white border border-[#CBD5E1] hover:bg-slate-50 transition-colors shrink-0 shadow-2xs whitespace-nowrap"
                    title="Buka laporan pemeriksaan kebijakan iklan dan aturan klaim"
                >
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Cek Kebijakan</span>
                </a>
                <a
                    href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}"
                    target="_blank"
                    class="h-9 px-3 inline-flex items-center gap-1.5 rounded-xl text-xs font-semibold text-[#0F172A] bg-white border border-[#CBD5E1] hover:bg-slate-50 transition-colors shrink-0 shadow-2xs whitespace-nowrap"
                    title="Audit Kecepatan Mobile & LCP"
                >
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Uji Kecepatan</span>
                </a>
            @endif
            <button
                type="button"
                data-action="tambah-blok"
                class="h-9 px-3.5 inline-flex items-center gap-1.5 rounded-xl text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors cursor-pointer shrink-0 shadow-xs whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Bagian</span>
            </button>
        </div>
    </div>

    {{-- Daftar Kartu Blok Interaktif dengan Dukungan Accordion & Drag-and-Drop --}}
    <div class="blok-items-list space-y-3" data-drag-container="true">
        @foreach($currentBlok as $index => $blok)
            @include('desainer_konten.template_pemasaran.partials.block_card', [
                'blok' => $blok,
                'index' => $index,
                'pilihanTipeBlok' => $pilihanTipeBlok,
            ])
        @endforeach
    </div>
</div>
