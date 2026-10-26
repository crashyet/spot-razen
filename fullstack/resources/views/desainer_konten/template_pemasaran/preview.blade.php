@extends('layouts.dashboard')

@section('title', 'Pratinjau: ' . $template->judul)
@section('header-title', 'Pratinjau Layar Template')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto" x-data="{ mode: 'desktop' }">
    {{-- Header Kontrol Pratinjau --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 flex flex-wrap items-center justify-between gap-3 shadow-xs">
        <div>
            <h2 class="text-sm sm:text-base font-bold text-[#0F172A]">{{ $template->judul }}</h2>
            <p class="text-xs text-[#64748B]">Merek: {{ $template->brand->nama }} | Versi Aktif: v{{ $template->versi }}</p>
        </div>

        {{-- Toggle Mode Desktop vs Ponsel --}}
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-[#64748B]">Mode Layar:</span>
            <div class="inline-flex rounded-lg border border-[#E2E8F0] bg-slate-50 p-0.5">
                <button
                    type="button"
                    @click="mode = 'desktop'"
                    :class="mode === 'desktop' ? 'bg-white text-[#1D2F8C] shadow-xs font-bold' : 'text-[#64748B] hover:text-[#0F172A] font-medium'"
                    class="px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer"
                >
                    Desktop
                </button>
                <button
                    type="button"
                    @click="mode = 'mobile'"
                    :class="mode === 'mobile' ? 'bg-white text-[#1D2F8C] shadow-xs font-bold' : 'text-[#64748B] hover:text-[#0F172A] font-medium'"
                    class="px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer"
                >
                    Ponsel (Mobile)
                </button>
            </div>

            <a
                href="{{ route('desainer_konten.template_pemasaran.show', $template) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors ml-2"
            >
                Kembali
            </a>
        </div>
    </div>

    {{-- Kanvas Pratinjau --}}
    <div class="p-6 bg-slate-200/70 rounded-2xl border border-slate-300 flex justify-center min-h-[550px] transition-all overflow-x-auto">
        <div
            :class="mode === 'desktop' ? 'w-full max-w-4xl' : 'w-[375px] shadow-2xl rounded-3xl border-8 border-slate-800'"
            class="bg-white min-h-[500px] overflow-hidden transition-all duration-300 flex flex-col justify-between"
        >
            {{-- Navigasi Mockup --}}
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between" style="border-top: 3px solid {{ $template->brand->warna_utama ?? '#1D2F8C' }};">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $template->brand->warna_utama ?? '#1D2F8C' }};"></span>
                    <span class="text-sm font-bold text-[#0F172A]">{{ $template->brand->nama }}</span>
                </div>
                @if($template->ajakan_bertindak)
                    <span class="px-3 py-1 text-xs font-bold rounded-lg text-white" style="background-color: {{ $template->brand->warna_utama ?? '#1D2F8C' }};">
                        {{ $template->ajakan_bertindak }}
                    </span>
                @endif
            </div>

            {{-- Isi Pratinjau --}}
            <div class="p-6 sm:p-8 space-y-6 flex-1">
                @if($template->tajuk_utama)
                    <div class="text-center max-w-2xl mx-auto space-y-2">
                        <h1 class="text-xl sm:text-3xl font-extrabold text-[#0F172A] tracking-tight leading-tight">
                            {{ $template->tajuk_utama }}
                        </h1>
                        <p class="text-xs sm:text-sm text-[#64748B]">
                            {{ $template->product->nama ?? 'Penawaran Solusi Terbaik' }}
                        </p>
                    </div>
                @endif

                <div class="prose prose-sm max-w-none text-[#0F172A] whitespace-pre-line leading-relaxed text-center sm:text-left">
                    {{ $template->isi_konten }}
                </div>

                {{-- Blok-blok Terstruktur --}}
                @if(is_array($template->susunan_blok) && count($template->susunan_blok) > 0)
                    <div class="pt-6 border-t border-[#E2E8F0] space-y-4">
                        @foreach($template->susunan_blok as $blok)
                            <div class="p-4 rounded-xl bg-slate-50 border border-[#E2E8F0]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#1D2F8C] block mb-1">
                                    {{ match($blok['tipe'] ?? '') {
                                        'hero' => 'Sorotan Utama',
                                        'manfaat' => 'Manfaat Produk',
                                        'galeri' => 'Galeri',
                                        'testimoni' => 'Testimoni',
                                        'harga' => 'Daftar Harga',
                                        'faq' => 'Tanya Jawab',
                                        'hitung_mundur' => 'Hitung Mundur',
                                        'cta' => 'Tombol Ajakan',
                                        default => ucwords(str_replace('_', ' ', $blok['tipe'] ?? 'Seksi')),
                                    } }}
                                </span>
                                <h3 class="text-sm font-bold text-[#0F172A] mb-1">{{ $blok['judul'] ?? '' }}</h3>
                                <p class="text-xs text-[#64748B]">{{ $blok['konten'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Footer Mockup --}}
            <div class="px-6 py-4 bg-slate-50 border-t border-[#E2E8F0] text-center text-[11px] text-[#64748B]">
                &copy; {{ date('Y') }} {{ $template->brand->nama }}. Hak Cipta Dilindungi.
            </div>
        </div>
    </div>
</div>
@endsection
