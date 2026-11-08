{{-- Tengah: Menu Navigasi Desktop Terpusat Secara Horizontal --}}
<nav class="hidden md:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 items-center gap-6 lg:gap-8" aria-label="{{ __('landing.nav.home') }}">
    <a href="{{ route('landing') }}" class="nav-link text-[16px] font-medium transition-colors duration-150 {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C] dark:text-[#60A5FA] font-semibold' : 'text-[#64748B] dark:text-slate-300 hover:text-[#1D2F8C] dark:hover:text-white' }} focus:outline-none">
        {{ __('landing.nav.home') }}
    </a>
    <a href="{{ route('landing.tentang') }}" class="nav-link text-[16px] font-medium transition-colors duration-150 {{ request()->routeIs('landing.tentang') ? 'text-[#1D2F8C] dark:text-[#60A5FA] font-semibold' : 'text-[#64748B] dark:text-slate-300 hover:text-[#1D2F8C] dark:hover:text-white' }} focus:outline-none">
        {{ __('landing.nav.about') }}
    </a>
    <a href="{{ route('landing.produk.index') }}" class="nav-link text-[16px] font-medium transition-colors duration-150 {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C] dark:text-[#60A5FA] font-semibold' : 'text-[#64748B] dark:text-slate-300 hover:text-[#1D2F8C] dark:hover:text-white' }} focus:outline-none">
        {{ __('landing.nav.products') }}
    </a>
    <a href="{{ route('landing.kontak') }}" class="nav-link text-[16px] font-medium transition-colors duration-150 {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C] dark:text-[#60A5FA] font-semibold' : 'text-[#64748B] dark:text-slate-300 hover:text-[#1D2F8C] dark:hover:text-white' }} focus:outline-none">
        {{ __('landing.nav.contact') }}
    </a>
</nav>

{{-- Kanan: Pilihan Bahasa & Tombol Login Desktop + Toggle Mobile --}}
<div class="flex items-center gap-2.5 sm:gap-3 z-10">
    {{-- 1-Click Language Switcher Desktop (Langsung beralih ID <-> EN tanpa dropdown, dilengkapi bendera) --}}
    <div class="hidden sm:flex items-center">
        <a
            href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
            id="btn-lang-toggle"
            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 px-3.5 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 shadow-2xs hover:bg-slate-50 dark:hover:bg-slate-700 transition focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer"
            aria-label="{{ app()->getLocale() === 'en' ? 'Switch to Indonesian' : 'Switch to English' }}"
            title="{{ app()->getLocale() === 'en' ? 'Switch to Indonesian' : 'Switch to English' }}"
        >
            <span class="text-sm leading-none">{{ app()->getLocale() === 'en' ? '🇬🇧' : '🇮🇩' }}</span>
            <span class="tracking-wider">{{ app()->getLocale() === 'en' ? 'EN' : 'ID' }}</span>
        </a>
    </div>

    {{-- Tombol Login Desktop --}}
    <div class="hidden md:flex items-center">
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-[#1D2F8C] px-5 py-2 text-sm font-medium text-white transition-colors duration-200 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs">
            {{ __('landing.nav.login') }}
        </a>
    </div>

    {{-- Tombol Toggle Menu Mobile --}}
    <button type="button" id="mobile-menu-button" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex md:hidden items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 p-2 text-slate-800 dark:text-slate-200 transition hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]" aria-label="Buka Navigasi">
        <svg id="menu-icon-open" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

{{-- Backdrop Menu Mobile --}}
<div id="mobile-menu-backdrop" class="hidden md:hidden fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs transition-opacity"></div>

{{-- Menu Dropdown Mobile --}}
<div id="mobile-menu" class="hidden md:hidden fixed inset-x-4 top-20 z-50 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#0E172B] p-6 shadow-xl transition-all">
    <div class="flex flex-col gap-4">
        <a href="{{ route('landing') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C] dark:text-[#60A5FA]' : 'text-slate-900 dark:text-white' }} transition hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] py-1">
            {{ __('landing.nav.home') }}
        </a>
        <a href="{{ route('landing.tentang') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing.tentang') ? 'text-[#1D2F8C] dark:text-[#60A5FA]' : 'text-slate-900 dark:text-white' }} transition hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] py-1">
            {{ __('landing.nav.about') }}
        </a>
        <a href="{{ route('landing.produk.index') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C] dark:text-[#60A5FA]' : 'text-slate-900 dark:text-white' }} transition hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] py-1">
            {{ __('landing.nav.products') }}
        </a>
        <a href="{{ route('landing.kontak') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C] dark:text-[#60A5FA]' : 'text-slate-900 dark:text-white' }} transition hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] py-1">
            {{ __('landing.nav.contact') }}
        </a>

        {{-- Pilihan Bahasa Mobile (1-Click Toggle) --}}
        <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 block mb-2">
                {{ __('landing.nav.language') }}
            </span>
            <a
                href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
                class="flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition"
            >
                <span class="tracking-wider">{{ app()->getLocale() === 'en' ? '🇬🇧 English (Klik beralih ke ID)' : '🇮🇩 Indonesia (Klik beralih ke EN)' }}</span>
            </a>
        </div>

        <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-3 text-sm font-medium text-white transition-colors duration-200 hover:bg-[#17266F]">
                {{ __('landing.nav.login') }}
            </a>
        </div>
    </div>
</div>
