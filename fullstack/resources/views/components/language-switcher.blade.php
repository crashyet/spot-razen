@props([
    'variant' => 'default', // 'default' (landing page) | 'compact' (dashboard navbar)
])

@php
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'en' ? 'id' : 'en';
    $isCompact = $variant === 'compact';
@endphp

@if ($isCompact)
    {{-- Varian Ultra-Compact Khusus Dashboard Navbar (Tinggi 26-28px, Lebar 48-56px, Bendera 12-14px, Teks 10-11px) --}}
    <a href="{{ route('locale.switch', $targetLocale) }}"
       id="dashboard-language-switcher-btn"
       class="inline-flex items-center justify-center gap-1 sm:gap-1.5 h-[26px] sm:h-[28px] px-1.5 sm:px-2 rounded-lg border border-[#d4dff8] bg-white/90 text-[10px] sm:text-[11px] font-bold text-[#0e4197] hover:bg-[#f0f4fe] hover:border-[#006dff]/40 transition-all duration-200 shadow-2xs focus:outline-none cursor-pointer shrink-0 select-none min-w-[48px] max-w-[56px]"
       title="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}"
       aria-label="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}">
        @if ($currentLocale === 'en')
            <img src="{{ asset('images/flags/en.svg') }}" alt="English" class="w-[13px] h-auto shrink-0 shadow-2xs">
            <span class="h-2 w-px bg-[#d4dff8]" aria-hidden="true"></span>
            <span class="tracking-wide text-[10px] sm:text-[11px] leading-none">EN</span>
        @else
            <img src="{{ asset('images/flags/id.svg') }}" alt="Bahasa Indonesia" class="w-[13px] h-auto shrink-0 shadow-2xs">
            <span class="h-2 w-px bg-[#d4dff8]" aria-hidden="true"></span>
            <span class="tracking-wide text-[10px] sm:text-[11px] leading-none">ID</span>
        @endif
    </a>
@else
    {{-- Varian Default Standar Landing Page (Dipertahankan 100% Sesuai Ukuran Asli) --}}
    <a href="{{ route('locale.switch', $targetLocale) }}"
       id="language-switcher-btn"
       class="inline-flex items-center gap-1.5 h-[33px] px-2 sm:px-2.5 rounded-lg border border-[#d4dff8] bg-white/90 text-xs font-bold text-[#0e4197] hover:bg-[#f0f4fe] hover:border-[#006dff]/40 transition-all duration-200 shadow-2xs focus:outline-none cursor-pointer shrink-0 select-none"
       title="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}"
       aria-label="{{ $currentLocale === 'en' ? __('landing.nav.switch_to_id') : __('landing.nav.switch_to_en') }}">
        @if ($currentLocale === 'en')
            <img src="{{ asset('images/flags/en.svg') }}" alt="English" class="w-[17px] h-auto shrink-0 shadow-2xs">
            <span class="h-3 w-px bg-[#d4dff8]" aria-hidden="true"></span>
            <span class="tracking-wider">EN</span>
        @else
            <img src="{{ asset('images/flags/id.svg') }}" alt="Bahasa Indonesia" class="w-[17px] h-auto shrink-0 shadow-2xs">
            <span class="h-3 w-px bg-[#d4dff8]" aria-hidden="true"></span>
            <span class="tracking-wider">ID</span>
        @endif
    </a>
@endif
