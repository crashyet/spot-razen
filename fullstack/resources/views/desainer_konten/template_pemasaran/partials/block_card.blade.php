{{-- Kartu Komponen Blok Dalam Editor Visual --}}
@php
    $tipeAktif = $blok['tipe'] ?? 'hero';
    $labelTipe = $pilihanTipeBlok[$tipeAktif] ?? 'Bagian Konten';
    $blockId = $blok['id'] ?? ('blok_' . $index . '_' . substr(md5($index . microtime()), 0, 4));
@endphp

<div
    class="blok-item-card bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs space-y-2.5 transition-all"
    draggable="true"
    data-block-id="{{ $blockId }}"
>
    <input type="hidden" name="susunan_blok[{{ $index }}][id]" value="{{ $blockId }}" class="block-id-input">

    {{-- Bilah Header Kartu Blok dengan Drag Handle & Aksi Cepat --}}
    <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-2">
        <div class="flex items-center gap-2">
            <span
                class="drag-handle p-1 text-[#64748B] hover:text-[#1D2F8C] cursor-grab active:cursor-grabbing rounded hover:bg-slate-100 transition-colors select-none"
                data-drag-handle="true"
                title="Seret untuk mengubah urutan"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                </svg>
            </span>
            <span class="blok-item-label text-xs font-bold text-[#1D2F8C]">
                Bagian {{ $index + 1 }}: {{ $labelTipe }}
            </span>
        </div>

        <div class="flex items-center gap-1">
            <button
                type="button"
                data-action="duplikat-blok"
                class="p-1 rounded text-[#64748B] hover:text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors cursor-pointer"
                title="Duplikat Bagian Ini"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </button>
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

    {{-- Baris Input Dasar: Tipe, Judul, dan Deskripsi --}}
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
                value="{{ $blok['judul'] ?? $blok['judul_blok'] ?? '' }}"
                placeholder="Judul bagian..."
                class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none"
            >
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Deskripsi Singkat</label>
            <input
                type="text"
                name="susunan_blok[{{ $index }}][konten]"
                value="{{ $blok['konten'] ?? $blok['isi_blok'] ?? $blok['deskripsi'] ?? '' }}"
                placeholder="Ringkasan isi bagian..."
                class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none"
            >
        </div>
    </div>

    {{-- Input Konfigurasi Spesifik Tipe Blok --}}
    @include('desainer_konten.template_pemasaran.partials.block_fields', [
        'blok' => $blok,
        'index' => $index,
    ])

    {{-- Pengaturan Gaya Visual Per Blok --}}
    @include('desainer_konten.template_pemasaran.partials.block_styles', [
        'blok' => $blok,
        'index' => $index,
    ])
</div>

