@extends('layouts.app')

@section('title', __('products.meta.title'))
@section('meta_description', __('products.meta.description'))

@section('content')
<x-header />

<main class="min-h-screen pt-28 sm:pt-32 pb-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Katalog: Judul & Deskripsi di Kiri, Pencarian & Filter Kategori di Kanan --}}
        @php
            $activeType = request('type', request('tipe'));
            $activeQuery = request('q', request('cari'));
        @endphp
        <div class="mb-8 lg:mb-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">

            {{-- Bagian Kiri: Judul dan Deskripsi --}}
            <div class="max-w-xl shrink-0">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    {{ __('products.all_products') }}
                </h1>
                <p class="mt-1 text-sm sm:text-base text-slate-600">
                    {{ __('products.catalog_subtitle') }}
                </p>
            </div>

            {{-- Bagian Kanan: Kolom Pencarian + Dropdown Kategori --}}
            <form action="{{ route('landing.produk.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">

                {{-- 1. Kolom Pencarian Produk & Layanan (Proporsional: ~300-320px pada Desktop) --}}
                <div class="relative w-full sm:w-[260px] md:w-[280px] lg:w-[320px]">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="q"
                        id="katalog-search-input"
                        value="{{ $activeQuery }}"
                        placeholder="{{ __('products.search_placeholder') }}"
                        class="w-full h-[42px] pl-9 pr-8 bg-white border border-[#d4dff8] rounded-[10px] text-[13.5px] sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#006dff]/20 focus:border-[#006dff] transition-all shadow-2xs"
                    >
                    @if(!empty($activeQuery))
                        <a href="{{ route('landing.produk.index', array_filter(['type' => $activeType])) }}"
                           class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors"
                           title="Hapus pencarian">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>

                {{-- 2. Dropdown Semua Kategori (Ringkas & Proporsional Mengikuti Teks) --}}
                <div class="relative w-full sm:w-auto shrink-0">
                    <select
                        name="type"
                        id="katalog-category-select"
                        class="w-full sm:w-auto sm:max-w-[210px] h-[42px] pl-3.5 sm:pl-4 pr-8.5 bg-white border border-[#d4dff8] rounded-[10px] text-[13.5px] sm:text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#006dff]/20 focus:border-[#006dff] appearance-none cursor-pointer transition-all shadow-2xs truncate"
                        aria-label="{{ __('products.all_categories') }}"
                    >
                        <option value="" {{ empty($activeType) ? 'selected' : '' }}>
                            {{ __('products.all_categories') }}
                        </option>
                        @foreach($productTypes as $type)
                            @php
                                $isTypeSelected = ($activeType == $type->slug || $activeType == $type->id);
                                $categoryName = $type->name ?? $type->nama;
                            @endphp
                            <option value="{{ $type->slug }}" {{ $isTypeSelected ? 'selected' : '' }}>
                                {{ $categoryName }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Ikon Chevron Bawah untuk Dropdown --}}
                    <div class="absolute inset-y-0 right-0 pr-3 sm:pr-3.5 flex items-center pointer-events-none text-[#0e4197]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

            </form>
        </div>

        {{-- Grid Katalog Produk --}}
        @if($products->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($products as $product)
                    <div class="flex flex-col justify-between h-full rounded-2xl border border-slate-200 bg-white shadow-xs hover:border-[#1D2F8C]/40 hover:shadow-md transition-all overflow-hidden group">
                        <div>
                            {{-- Area Gambar Produk --}}
                            <div class="h-48 w-full bg-slate-100 border-b border-slate-200 relative overflow-hidden flex items-center justify-center">
                                @if(!empty($product->image_url))
                                    <img
                                        src="{{ asset($product->image_url) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 p-4">
                                        <svg class="w-10 h-10 mb-2 text-[#1D2F8C]/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        <span class="text-xs font-medium text-slate-500">PT. Razen Smart Service</span>
                                    </div>
                                @endif

                                {{-- Badge Tipe / Kategori --}}
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-wide uppercase bg-white/90 text-[#1D2F8C] shadow-xs backdrop-blur-xs">
                                        {{ $product->productType?->name ?? 'Layanan Bisnis' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Konten Informasi Produk --}}
                            <div class="p-5 sm:p-6">
                                <h2 class="text-base sm:text-lg font-bold text-[#07194F] group-hover:text-[#1D2F8C] transition-colors line-clamp-1" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h2>

                                <p class="mt-2 text-xs sm:text-sm leading-relaxed text-slate-600 line-clamp-3">
                                    {{ $product->description ?? 'Solusi operasional terpercaya dari unit bisnis resmi PT. Razen Smart Service.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Bagian Bawah: Penawaran & Tombol Aksi --}}
                        <div class="px-5 pb-5 sm:px-6 sm:pb-6 pt-0 mt-auto">
                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-medium text-slate-400 uppercase tracking-wider">
                                        {{ __('products.cost_estimate') }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-[#1D2F8C]">
                                        @if(isset($product->base_price) && $product->base_price > 0)
                                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                        @else
                                            {{ __('products.partner_package') }}
                                        @endif
                                    </span>
                                </div>

                                <a
                                    href="{{ route('landing.produk.show', $product->slug) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0"
                                >
                                    {{ __('products.view_detail') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Dinamis --}}
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center max-w-lg mx-auto shadow-xs">
                <svg class="w-12 h-12 mx-auto text-slate-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-base font-semibold text-slate-900 mb-1">{{ __('products.empty_title') }}</h3>
                <p class="text-xs sm:text-sm text-slate-500 mb-5">
                    {{ __('products.empty_desc') }}
                </p>
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#17266F] transition-colors"
                >
                    {{ __('products.reset_filter') }}
                </a>
            </div>
        @endif

    </div>
</main>

<x-footer />
<x-widget-chatbot />
@endsection
