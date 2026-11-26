@extends('layouts.app')

@section('title', __('auth.meta_title'))
@section('meta_description', __('auth.meta_description'))

@section('content')
<main class="relative min-h-screen min-h-[100dvh] w-full flex flex-col justify-between bg-[#f4f7fe] overflow-x-hidden selection:bg-[#006dff] selection:text-white">

    {{-- Background Dekoratif: Pastel Identik Kartu Produk (#f4f7fe) dengan Efek Mengilap Lembut di Kanan Bawah --}}
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        {{-- Warna Dasar Pastel Identik Kartu Produk (#f4f7fe) --}}
        <div class="absolute inset-0 bg-[#f4f7fe]"></div>

        {{-- Efek Mengilap Halus di Pojok Kanan Bawah (Radial Gradient Putih Kebiruan Opacity Rendah) --}}
        <div class="absolute bottom-0 right-0 w-[55vw] h-[55vh] max-w-[700px] max-h-[600px] bg-[radial-gradient(ellipse_at_bottom_right,rgba(255,255,255,0.85)_0%,rgba(212,223,248,0.45)_35%,transparent_70%)]"></div>

        {{-- Pola Grid Kotak Samar Minimalis --}}
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(14,65,151,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(14,65,151,0.03)_1px,transparent_1px)] bg-[size:85px_85px] sm:bg-[size:105px_105px]"></div>
    </div>

    {{-- Header Minimalis: Logo RazenFlow di Kiri & Language Switcher di Kanan --}}
    @php
        $currentLocale = app()->getLocale();
        $targetLocale = $currentLocale === 'en' ? 'id' : 'en';
    @endphp
    <header class="relative z-20 w-full px-5 sm:px-10 lg:px-14 py-5 sm:py-7 flex items-center justify-between">
        {{-- Kiri: Logo Resmi RazenFlow --}}
        <a href="{{ route('landing') }}" class="inline-flex items-center group focus:outline-none" aria-label="RazenFlow Beranda">
            <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                 alt="RazenFlow"
                 class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
        </a>

        {{-- Kanan: Language Switcher ID/EN --}}
        <a href="{{ route('locale.switch', $targetLocale) }}"
           id="language-switcher-btn"
           class="inline-flex items-center gap-2 h-9 px-3 sm:px-3.5 rounded-full border border-[#d4dff8] bg-white/90 hover:bg-white text-xs font-semibold text-[#0e4197] hover:text-[#006dff] hover:border-[#006dff]/40 backdrop-blur-xs transition-all duration-200 shadow-2xs focus:outline-none cursor-pointer"
           title="{{ $currentLocale === 'en' ? __('auth.switch_to_id') : __('auth.switch_to_en') }}"
           aria-label="{{ $currentLocale === 'en' ? __('auth.switch_to_id') : __('auth.switch_to_en') }}">
            @if($currentLocale === 'en')
                <img src="{{ asset('images/flags/en.svg') }}" alt="English" class="w-4 h-4 rounded-full object-cover shrink-0 shadow-2xs">
                <span class="tracking-wider font-bold">EN</span>
            @else
                <img src="{{ asset('images/flags/id.svg') }}" alt="Bahasa Indonesia" class="w-4 h-4 rounded-full object-cover shrink-0 shadow-2xs">
                <span class="tracking-wider font-bold">ID</span>
            @endif
            <svg class="h-3 w-3 text-[#4e5f76]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </a>
    </header>

    {{-- Area Formulir Login di Tengah (dinaikkan ~35px) --}}
    <div class="relative z-10 flex-1 flex items-center justify-center px-4 pt-3 sm:pt-6 pb-16 sm:pb-24">
        @include('auth.partials.form')
    </div>

    {{-- Footer Kosong untuk Menjaga Keseimbangan Spasi Vertikal --}}
    <div class="relative z-10 py-2 sm:py-3" aria-hidden="true"></div>

    {{-- Modal Autentikasi 2FA Super Admin (S17) --}}
    @include('auth.partials.two-factor-modal')

</main>
@endsection
