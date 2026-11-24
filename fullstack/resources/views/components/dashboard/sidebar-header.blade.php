@props([
    'roleTitle' => 'Internal',
    'dashboardRoute' => '#'
])

{{-- Header Sidebar Bersama Smart Service --}}
<div class="border-b border-[#E2E8F0] shrink-0 bg-white">
    {{-- Mode Terbuka (Expanded): Logo RazenFlow Murni di Kiri, Tombol Panah Penutup di Kanan --}}
    <div class="sidebar-header-expanded h-14 sm:h-16 px-3.5 sm:px-4 flex items-center justify-between gap-2">
        <a href="{{ $dashboardRoute }}" class="sidebar-brand-link flex items-center focus:outline-none min-w-0 group" aria-label="RazenFlow {{ __('dashboard.home') }}" title="RazenFlow">
            <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                 alt="RazenFlow"
                 class="h-8 sm:h-8.5 w-auto object-contain transition-transform group-hover:scale-102">
        </a>

        {{-- Tombol Dua Panah Kiri (Chevrons-Left): Mengecilkan Sidebar di Desktop atau Menutup Drawer di Mobile --}}
        <button
            type="button"
            id="sidebar-close-btn"
            class="sidebar-close-btn inline-flex items-center justify-center text-[#1D2F8C] hover:text-[#17266F] p-1 focus:outline-none transition-colors cursor-pointer"
            aria-label="{{ __('dashboard.collapse_sidebar') }}"
            title="{{ __('dashboard.collapse_sidebar') }}"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m11 17-5-5 5-5" />
                <path d="m18 17-5-5 5-5" />
            </svg>
        </button>
    </div>

    {{-- Mode Tertutup / Dikecilkan (Collapsed): Logo RazenFlow Berada di Tengah & Berfungsi Membuka Kembali Sidebar --}}
    <div class="sidebar-header-collapsed hidden items-center justify-center h-14 sm:h-16 px-2">
        <button
            type="button"
            id="sidebar-logo-open-btn"
            class="sidebar-logo-open-btn has-tooltip flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white hover:bg-slate-50 border border-[#E2E8F0] shadow-xs focus:outline-none focus:ring-2 focus:ring-slate-300 transition-all cursor-pointer p-1.5"
            data-tooltip="{{ __('dashboard.open_sidebar') }}"
            title="{{ __('dashboard.open_sidebar') }}"
            aria-label="{{ __('dashboard.open_sidebar') }}"
        >
            <img src="{{ asset('images/branding/razenflow_simbol_transparan.png') }}"
                 alt="RazenFlow"
                 class="h-full w-full object-contain">
        </button>
    </div>
</div>
