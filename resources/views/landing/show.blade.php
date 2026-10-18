@extends('layouts.app')

@section('title', $product->nama . ' - Katalog Layanan Smart Service')
@section('meta_description', 'Rincian produk dan spesifikasi layanan ' . $product->nama . ' pada platform terpadu Smart Service.')

@section('content')
<x-header />

<main class="min-h-screen bg-slate-50/60 pt-24 sm:pt-28 lg:pt-32 pb-16 sm:pb-24">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        
        {{-- Navigasi Kembali ke Katalog --}}
        <div class="mb-6 flex items-center justify-between">
            <a
                href="{{ route('landing') }}#produk"
                class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Katalog Layanan</span>
            </a>

            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 border border-emerald-200">
                Layanan Aktif
            </span>
        </div>

        {{-- Kartu Detail Produk --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-10 shadow-xs">
            
            {{-- Area Visual Produk (Netral Sesuai Standar Tanpa Gambar Dummy) --}}
            <div class="h-44 sm:h-56 w-full rounded-xl bg-slate-100 border border-slate-200/80 mb-8 flex items-center justify-center">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-widest">
                    {{ $product->productType->nama ?? 'Layanan Bisnis' }}
                </span>
            </div>

            <div class="space-y-6">
                {{-- Header Produk: Kategori & Judul --}}
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1D2F8C]">
                        {{ $product->productType->nama ?? 'Layanan Bisnis' }}
                    </span>
                    <h1 class="mt-2 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-[#07194F]">
                        {{ $product->nama }}
                    </h1>
                    @if ($product->brand)
                        <p class="mt-1 text-xs sm:text-sm text-slate-500">
                            Penyedia: <span class="font-medium text-slate-700">{{ $product->brand->nama }}</span>
                        </p>
                    @endif
                </div>

                {{-- Deskripsi Produk --}}
                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                        Deskripsi Layanan
                    </h2>
                    <p class="mt-2 text-sm sm:text-base leading-relaxed text-slate-600">
                        {{ $product->deskripsi ?: 'Layanan profesional dengan pengelolaan terstruktur dan terstandarisasi untuk mendukung percepatan operasional bisnis Anda.' }}
                    </p>
                </div>

                {{-- Target Pasar dan Wilayah Layanan --}}
                @if ($product->target_pasar || $product->wilayah_layanan)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 border-t border-slate-100 pt-6">
                        @if ($product->target_pasar)
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Target Pengguna</span>
                                <p class="mt-1 text-sm text-slate-700">{{ $product->target_pasar }}</p>
                            </div>
                        @endif
                        @if ($product->wilayah_layanan)
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Cakupan Wilayah</span>
                                <p class="mt-1 text-sm text-slate-700">{{ $product->wilayah_layanan }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Paket & Penawaran Harga --}}
                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                        Pilihan Paket & Biaya
                    </h2>

                    @if ($product->variants && $product->variants->isNotEmpty())
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($product->variants as $variant)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-sm font-bold text-[#07194F]">{{ $variant->nama }}</h3>
                                        @if ($variant->status === 'available')
                                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Tersedia</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-base font-extrabold text-[#1D2F8C]">
                                        @if ((float) $variant->harga > 0)
                                            Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                                        @else
                                            Berdasarkan Penawaran
                                        @endif
                                    </p>
                                    @if ($variant->syarat_khusus)
                                        <p class="mt-2 text-xs text-slate-500">{{ $variant->syarat_khusus }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-3 rounded-xl border border-slate-200/70 bg-slate-50/70 p-4">
                            <span class="block text-xs font-medium text-slate-500">Estimasi Biaya:</span>
                            <span class="text-base font-bold text-[#1D2F8C]">Berdasarkan Penawaran & Kebutuhan Spesifik</span>
                            <p class="mt-1 text-xs text-slate-500">
                                Skema pembiayaan disesuaikan dengan volume operasional, integrasi modul, dan durasi pendampingan.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Aksi Konsultasi --}}
                <div class="border-t border-slate-100 pt-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="block text-xs text-slate-500">Tertarik dengan layanan ini?</span>
                        <span class="text-sm font-bold text-[#07194F]">Konsultasikan bersama tim spesialis kami</span>
                    </div>
                    <a
                        href="{{ route('landing') }}#kontak"
                        class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shadow-xs cursor-pointer"
                    >
                        Hubungi Tim Layanan
                    </a>
                </div>

            </div>

        </div>

    </div>
</main>

<x-footer />
@endsection
