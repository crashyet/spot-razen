@extends('layouts.app')

@section('title', 'Katalog Produk & Solusi Layanan - PT. Razen Smart Service')
@section('meta_description', 'Jelajahi seluruh katalog produk dan layanan unggulan PT. Razen Smart Service. Solusi terpadu untuk kebutuhan ibadah, armada, operasional, dan teknologi bisnis.')

@section('content')
<x-header />

<main class="min-h-screen relative pt-24 sm:pt-28 pb-12 sm:pb-16 bg-white dark:bg-[linear-gradient(180deg,#071126_0%,#061024_15%,#060E20_32%,#070A16_55%,#080A11_75%,#090A0D_92%,#090A0D_100%)] transition-colors duration-200 overflow-hidden">
    {{-- Soft Blue Ambient Glow — Khusus Light Mode (Menyebar secara halus di belakang header Katalog) --}}
    <div class="absolute top-16 left-1/2 -translate-x-1/2 w-[700px] h-[320px] rounded-full bg-[radial-gradient(ellipse_at_center,rgba(59,130,246,0.10)_0%,rgba(191,219,254,0.04)_50%,transparent_75%)] pointer-events-none blur-3xl dark:hidden" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Halaman Singkat & Padat --}}
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                Semua Produk
            </h1>
            <p class="mt-1 text-sm sm:text-base text-slate-600 dark:text-slate-300">
                Katalog lengkap portofolio layanan resmi PT. Razen Smart Service.
            </p>
        </div>

        {{-- Filter & Search Bar Fungsional (D01) --}}
        @php
            $activeType = request('type', request('tipe'));
            $activeQuery = request('q', request('cari'));
        @endphp
        <div class="bg-white dark:bg-[#0E172B] p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs mb-6 sm:mb-7 transition-colors">
            <form action="{{ route('landing.produk.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
                
                {{-- Filter Tab Tipe Produk --}}
                <div class="w-full md:w-auto flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('landing.produk.index', $activeQuery ? ['q' => $activeQuery] : []) }}"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ empty($activeType) ? 'bg-[#1D2F8C] dark:bg-blue-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}"
                    >
                        Semua Tipe
                    </a>
                    @foreach($productTypes as $type)
                        @php
                            $isTypeActive = ($activeType == $type->id || $activeType === $type->slug);
                        @endphp
                        <a
                            href="{{ route('landing.produk.index', array_filter(['q' => $activeQuery, 'type' => $type->slug])) }}"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ $isTypeActive ? 'bg-[#1D2F8C] dark:bg-blue-600 text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}"
                        >
                            {{ $type->name ?? $type->nama }}
                        </a>
                    @endforeach
                </div>

                {{-- Input Pencarian Keyword --}}
                <div class="w-full md:w-72 relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ $activeQuery }}"
                        placeholder="Cari nama atau deskripsi..."
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 focus:bg-white dark:focus:bg-slate-900 transition-all"
                    >
                    <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    @if(!empty($activeType))
                        <input type="hidden" name="type" value="{{ $activeType }}">
                    @endif
                </div>

            </form>
        </div>

        {{-- Grid Katalog Produk --}}
        @if($products->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($products as $product)
                    <div class="flex flex-col justify-between h-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#0E172B] shadow-xs hover:border-[#1D2F8C]/40 dark:hover:border-blue-500/50 hover:shadow-md transition-all overflow-hidden group">
                        <div>
                            {{-- Area Gambar Produk --}}
                            <div class="h-48 w-full bg-slate-100 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 relative overflow-hidden flex items-center justify-center">
                                @if(!empty($product->image_url))
                                    <img
                                        src="{{ asset($product->image_url) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 text-slate-400 dark:text-slate-500 p-4">
                                        <svg class="w-10 h-10 mb-2 text-[#1D2F8C]/40 dark:text-blue-400/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400">PT. Razen Smart Service</span>
                                    </div>
                                @endif

                                {{-- Badge Tipe / Kategori --}}
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-wide uppercase bg-white/90 dark:bg-slate-900/90 text-[#1D2F8C] dark:text-[#60A5FA] border border-transparent dark:border-slate-700/60 shadow-xs backdrop-blur-xs">
                                        {{ $product->productType?->name ?? 'Layanan Bisnis' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Konten Informasi Produk --}}
                            <div class="p-5 sm:p-6">
                                <h2 class="text-base sm:text-lg font-bold text-[#07194F] dark:text-white group-hover:text-[#1D2F8C] dark:group-hover:text-[#60A5FA] transition-colors line-clamp-1" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h2>

                                <p class="mt-2 text-xs sm:text-sm leading-relaxed text-slate-600 dark:text-slate-300 line-clamp-3">
                                    {{ $product->description ?? 'Solusi operasional terpercaya dari unit bisnis resmi PT. Razen Smart Service.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Bagian Bawah: Penawaran & Tombol Aksi --}}
                        <div class="px-5 pb-5 sm:px-6 sm:pb-6 pt-0 mt-auto">
                            <div class="pt-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                        Penawaran
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-[#1D2F8C] dark:text-[#60A5FA]">
                                        @if(isset($product->base_price) && $product->base_price > 0)
                                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                        @else
                                            Paket Kemitraan
                                        @endif
                                    </span>
                                </div>

                                <a
                                    href="{{ route('landing.produk.show', $product->slug) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] dark:bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#17266F] dark:hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 shrink-0"
                                >
                                    Lihat Detail Produk
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Dinamis --}}
            <div class="mt-8 sm:mt-10">
                {{ $products->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#0E172B] p-12 text-center max-w-lg mx-auto shadow-xs">
                <svg class="w-12 h-12 mx-auto text-slate-400 dark:text-slate-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-base font-semibold text-slate-900 dark:text-white mb-1">Produk Tidak Ditemukan</h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mb-5">
                    Tidak ada produk aktif yang sesuai dengan kriteria filter atau pencarian Anda.
                </p>
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] dark:bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-[#17266F] dark:hover:bg-blue-700 transition-colors"
                >
                    Reset Filter
                </a>
            </div>
        @endif

    </div>
</main>

<x-footer />
<x-widget-chatbot />
@endsection
