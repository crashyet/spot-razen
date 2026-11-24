@php
    $isLanding = request()->routeIs('landing') && !request()->routeIs('landing.tentang') && !request()->routeIs('landing.produk.*');
    $isProdukPage = request()->routeIs('landing.produk.*');
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'en' ? 'id' : 'en';

    $berandaHref = $isLanding ? '#hero' : route('landing');
    $tentangHref = $isLanding ? '#tentang' : route('landing') . '#tentang';
    $katalogHref = route('landing.produk.index');
    $mitraHref = $isLanding ? '#mitra' : route('landing') . '#mitra';
    $faqHref = $isLanding ? '#faq' : route('landing') . '#faq';
    $kontakHref = $isLanding ? '#hubungi-kami' : route('landing') . '#hubungi-kami';
@endphp

<div id="header-container" class="w-full grid grid-cols-2 lg:grid-cols-[1fr_auto_1fr] items-center py-3.5 sm:py-4">
    {{-- 1. Logo Resmi RazenFlow (Kolom Kiri) --}}
    <div class="justify-self-start flex items-center">
        <a href="{{ route('landing') }}" class="flex items-center shrink-0 focus:outline-none group" aria-label="RazenFlow {{ __('landing.nav.home') }}">
            <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                 alt="RazenFlow"
                 class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
        </a>
    </div>

    {{-- 2. Menu Navigasi Desktop — Tepat di Tengah Viewport (Kolom Tengah) --}}
    <nav class="hidden lg:flex justify-self-center items-center gap-5 min-[1200px]:gap-6 min-[1440px]:gap-7" aria-label="Navigasi Utama">
        {{-- 1. Beranda --}}
        <a href="{{ $berandaHref }}"
           data-nav-target="hero"
           class="nav-link relative text-sm transition-colors duration-150 {{ $isLanding ? 'text-[#006BFF] font-semibold' : 'text-[#4e5f76] hover:text-[#006BFF] font-medium' }} focus:outline-none"
           @if($isLanding) aria-current="page" @endif>
            <span class="nav-active-dot {{ $isLanding ? '' : 'hidden' }}" aria-hidden="true"></span>
            <span>{{ __('landing.nav.home') }}</span>
        </a>

        {{-- 2. Tentang --}}
        <a href="{{ $tentangHref }}"
           data-nav-target="tentang"
           class="nav-link relative text-sm transition-colors duration-150 text-[#4e5f76] hover:text-[#006BFF] font-medium focus:outline-none">
            <span class="nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.about') }}</span>
        </a>

        {{-- 3. Katalog (Membuka Halaman Produk) --}}
        <a href="{{ $katalogHref }}"
           data-nav-target="katalog"
           class="nav-link relative text-sm transition-colors duration-150 {{ $isProdukPage ? 'text-[#006BFF] font-semibold' : 'text-[#4e5f76] hover:text-[#006BFF] font-medium' }} focus:outline-none"
           @if($isProdukPage) aria-current="page" @endif>
            <span class="nav-active-dot {{ $isProdukPage ? '' : 'hidden' }}" aria-hidden="true"></span>
            <span>{{ __('landing.nav.catalog') }}</span>
        </a>

        {{-- 4. Mitra --}}
        <a href="{{ $mitraHref }}"
           data-nav-target="mitra"
           class="nav-link relative text-sm transition-colors duration-150 text-[#4e5f76] hover:text-[#006BFF] font-medium focus:outline-none">
            <span class="nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.partners') }}</span>
        </a>

        {{-- 5. FAQ --}}
        <a href="{{ $faqHref }}"
           data-nav-target="faq"
           class="nav-link relative text-sm transition-colors duration-150 text-[#4e5f76] hover:text-[#006BFF] font-medium focus:outline-none">
            <span class="nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.faq') }}</span>
        </a>

        {{-- 6. Hubungi Kami --}}
        <a href="{{ $kontakHref }}"
           data-nav-target="hubungi-kami"
           class="nav-link relative text-sm transition-colors duration-150 text-[#4e5f76] hover:text-[#006BFF] font-medium focus:outline-none">
            <span class="nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.contact') }}</span>
        </a>
    </nav>

    {{-- 3. Aksi Masuk & Language Switcher & Mobile Menu Button (Kolom Kanan) --}}
    <div class="justify-self-end flex items-center gap-2.5 sm:gap-3">
        {{-- Language Switcher Tunggal — Berpindah Bahasa Sekali Klik --}}
        <a id="language-switcher-btn"
           href="{{ route('locale.switch', $targetLocale) }}"
           class="inline-flex items-center gap-1.5 h-[33px] px-2 sm:px-2.5 rounded-lg border border-[#d4dff8] bg-white/90 text-xs font-bold text-[#0e4197] hover:bg-[#f0f4fe] hover:border-[#006dff]/40 transition-all duration-200 shadow-2xs focus:outline-none"
           title="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}"
           aria-label="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}">
            @if($currentLocale === 'en')
                <img src="{{ asset('images/flags/en.svg') }}" alt="English" class="w-[17px] h-auto shrink-0 shadow-2xs">
                <span class="h-3 w-px bg-[#d4dff8]" aria-hidden="true"></span>
                <span class="tracking-wider">EN</span>
            @else
                <img src="{{ asset('images/flags/id.svg') }}" alt="Bahasa Indonesia" class="w-[17px] h-auto shrink-0 shadow-2xs">
                <span class="h-3 w-px bg-[#d4dff8]" aria-hidden="true"></span>
                <span class="tracking-wider">ID</span>
            @endif
        </a>

        {{-- Tombol Aksi Masuk Desktop --}}
        <div class="hidden lg:flex items-center">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-[37px] px-[18px] rounded-lg bg-[#006dff] text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#1678ff] focus:outline-none shadow-xs">
                {{ __('landing.nav.login') }}
            </a>
        </div>

        {{-- Tombol Toggle Menu Mobile & Tablet --}}
        <button type="button" id="mobile-menu-button" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex lg:hidden items-center justify-center h-[37px] w-[37px] rounded-lg border border-[#d4dff8] bg-white p-2 text-[#0e4197] transition hover:bg-[#f0f4fe] focus:outline-none cursor-pointer" aria-label="{{ __('landing.nav.menu_toggle') }}">
            <svg id="menu-icon-open" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

{{-- Backdrop Menu Mobile & Tablet --}}
<div id="mobile-menu-backdrop" class="hidden lg:hidden fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-xs transition-opacity"></div>

{{-- Dropdown Card Mobile & Tablet --}}
<div id="mobile-menu" class="hidden lg:hidden fixed inset-x-4 top-20 z-50 rounded-xl border border-[#d4dff8] bg-white p-5 shadow-xl transition-all">
    <div class="flex flex-col gap-3">
        <a href="{{ $berandaHref }}" data-nav-target="hero" class="mobile-nav-link relative flex items-center text-base font-semibold {{ $isLanding ? 'text-[#006BFF] pl-4' : 'text-[#0e4197]' }} transition hover:text-[#006BFF] py-1.5" @if($isLanding) aria-current="page" @endif>
            <span class="mobile-nav-active-dot {{ $isLanding ? '' : 'hidden' }}" aria-hidden="true"></span>
            <span>{{ __('landing.nav.home') }}</span>
        </a>
        <a href="{{ $tentangHref }}" data-nav-target="tentang" class="mobile-nav-link relative flex items-center text-base font-semibold text-[#0e4197] transition hover:text-[#006BFF] py-1.5">
            <span class="mobile-nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.about') }}</span>
        </a>
        <a href="{{ $katalogHref }}" data-nav-target="katalog" class="mobile-nav-link relative flex items-center text-base font-semibold {{ $isProdukPage ? 'text-[#006BFF] pl-4' : 'text-[#0e4197]' }} transition hover:text-[#006BFF] py-1.5" @if($isProdukPage) aria-current="page" @endif>
            <span class="mobile-nav-active-dot {{ $isProdukPage ? '' : 'hidden' }}" aria-hidden="true"></span>
            <span>{{ __('landing.nav.catalog') }}</span>
        </a>
        <a href="{{ $mitraHref }}" data-nav-target="mitra" class="mobile-nav-link relative flex items-center text-base font-semibold text-[#0e4197] transition hover:text-[#006BFF] py-1.5">
            <span class="mobile-nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.partners') }}</span>
        </a>
        <a href="{{ $faqHref }}" data-nav-target="faq" class="mobile-nav-link relative flex items-center text-base font-semibold text-[#0e4197] transition hover:text-[#006BFF] py-1.5">
            <span class="mobile-nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.faq') }}</span>
        </a>
        <a href="{{ $kontakHref }}" data-nav-target="hubungi-kami" class="mobile-nav-link relative flex items-center text-base font-semibold text-[#0e4197] transition hover:text-[#006BFF] py-1.5">
            <span class="mobile-nav-active-dot hidden" aria-hidden="true"></span>
            <span>{{ __('landing.nav.contact') }}</span>
        </a>

        <div class="pt-3 border-t border-[#d4dff8]">
            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-[#006dff] px-5 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#1678ff]">
                {{ __('landing.nav.login') }}
            </a>
        </div>
    </div>
</div>
