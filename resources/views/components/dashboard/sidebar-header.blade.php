@props([
    'roleTitle' => 'Internal',
    'dashboardRoute' => '#'
])

{{-- Header Sidebar Bersama Smart Service --}}
<div class="border-b border-[#E2E8F0] shrink-0 bg-white">
    {{-- Mode Terbuka (Expanded): Logo + Nama di Kiri, Tombol X Penutup di Kanan --}}
    <div class="sidebar-header-expanded h-14 sm:h-16 px-3.5 flex items-center justify-between gap-2">
        <a href="{{ $dashboardRoute }}" class="sidebar-brand-link flex items-center gap-2.5 focus:outline-none min-w-0" title="Smart Service - {{ $roleTitle }}">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#1D2F8C] text-white shadow-xs">
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                    <circle cx="6.5" cy="17.5" r="3.5" />
                </svg>
            </div>
            <div class="sidebar-brand-text min-w-0">
                <span class="block text-sm font-bold text-[#0F172A] leading-tight truncate">Smart Service</span>
                <span class="block text-[10px] font-semibold tracking-wider text-[#64748B] uppercase truncate">{{ $roleTitle }}</span>
            </div>
        </a>

        {{-- Tombol Dua Panah Kiri (Chevrons-Left): Mengecilkan Sidebar di Desktop atau Menutup Drawer di Mobile --}}
        <button
            type="button"
            id="sidebar-close-btn"
            class="sidebar-close-btn inline-flex items-center justify-center text-[#1D2F8C] hover:text-[#17266F] p-1 focus:outline-none transition-colors cursor-pointer"
            aria-label="Kecilkan sidebar"
            title="Kecilkan sidebar"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m11 17-5-5 5-5" />
                <path d="m18 17-5-5 5-5" />
            </svg>
        </button>
    </div>

    {{-- Mode Tertutup / Dikecilkan (Collapsed): Logo Berada di Tengah & Berfungsi Membuka Kembali Sidebar --}}
    <div class="sidebar-header-collapsed hidden items-center justify-center h-14 sm:h-16 px-2">
        <button
            type="button"
            id="sidebar-logo-open-btn"
            class="sidebar-logo-open-btn has-tooltip flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 transition-all cursor-pointer"
            data-tooltip="Buka Sidebar"
            title="Buka sidebar"
            aria-label="Buka sidebar"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                <circle cx="6.5" cy="17.5" r="3.5" />
            </svg>
        </button>
    </div>
</div>
