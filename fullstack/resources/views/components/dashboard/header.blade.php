{{-- Header Dashboard Bersama Smart Service --}}
@php
    $currentUserRole = auth()->user()?->role;
    $roleVal = is_object($currentUserRole) ? ($currentUserRole->value ?? (string) $currentUserRole) : (string) $currentUserRole;
    $dashboardRoute = match($roleVal) {
        'super_admin' => route('super_admin.dashboard'),
        'manajer_pemasaran' => route('manajer_pemasaran.dashboard'),
        'staf_riset_data' => route('staf_riset_data.dashboard'),
        'staf_cs_sales' => route('staf_cs_sales.dashboard'),
        'desainer_konten' => route('desainer_konten.dashboard'),
        default => url('/'),
    };
@endphp
<header class="bg-white border-b border-[#E2E8F0] sticky top-0 z-20">
    <div class="h-14 sm:h-16 px-4 sm:px-6 flex items-center justify-between gap-4">

        {{-- Sisi Kiri: Tombol Drawer Mobile, Logo RazenFlow (Mobile), & Tanggal Realtime --}}
        <div class="flex items-center gap-3 min-w-0">
            {{-- Tombol Buka Drawer Khusus Mobile (Tersembunyi di Desktop) --}}
            <button
                type="button"
                id="mobile-sidebar-open"
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors"
                aria-label="{{ __('dashboard.open_nav') }}"
                aria-expanded="false"
                aria-controls="dashboard-sidebar"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>

            {{-- Logo RazenFlow di Navbar Header Dashboard Mobile --}}
            <a href="{{ $dashboardRoute }}" class="lg:hidden flex items-center shrink-0 focus:outline-none group" aria-label="RazenFlow {{ __('dashboard.home') }}">
                <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                     alt="RazenFlow"
                     class="h-7 w-auto object-contain transition-transform group-hover:scale-102">
            </a>

            {{-- Teks Hari & Tanggal Realtime (Tanpa Ikon Kalender) --}}
            <span
                id="realtime-header-date"
                class="hidden sm:inline-block text-xs sm:text-sm font-semibold text-[#0F172A] tracking-tight truncate"
            >
                {{ \Carbon\Carbon::now('Asia/Jakarta')->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
            </span>
        </div>

        {{-- Sisi Kanan: Language Switcher, Ikon Notifikasi & Ikon Profil dengan Popover --}}
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            {{-- Language Switcher Compact ID/EN --}}
            <x-language-switcher variant="compact" />

            {{-- Dropdown Notifikasi Interaktif Terpadu --}}
            @include('components.dashboard.notification-dropdown')

            {{-- Ikon Profil Pengguna dengan Popover Sederhana --}}
            <div class="relative" id="header-profile-container">
                <button
                    type="button"
                    id="header-profile-btn"
                    class="p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-300 transition-colors flex items-center justify-center cursor-pointer"
                    aria-label="{{ __('dashboard.profile_summary') }}"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    <svg class="h-5 w-5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </button>

                {{-- Popover Ringkas Info Pengguna & Role --}}
                <div
                    id="header-profile-popover"
                    class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-white border border-[#E2E8F0] shadow-lg p-3.5 z-50 text-left"
                    role="dialog"
                    aria-label="{{ __('dashboard.user_info') }}"
                >
                    <div class="flex items-center gap-3 pb-3 border-b border-[#E2E8F0]">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF0FF] text-[#1D2F8C] font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#0F172A] truncate" title="{{ auth()->user()?->name }}">
                                {{ auth()->user()?->name }}
                            </p>
                            <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                {{ auth()->user()?->roleEnum()?->label() ?? auth()->user()?->role }}
                            </span>
                        </div>
                    </div>
                    <div class="pt-2.5 text-xs text-[#64748B]">
                        <span class="block text-[11px] font-medium text-[#94A3B8]">{{ __('dashboard.registered_email') }}</span>
                        <span class="block font-medium text-[#0F172A] truncate mt-0.5" title="{{ auth()->user()?->email }}">
                            {{ auth()->user()?->email }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>
