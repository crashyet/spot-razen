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
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] transition-colors"
                aria-label="Buka menu navigasi"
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
            <a href="{{ $dashboardRoute }}" class="lg:hidden flex items-center shrink-0 focus:outline-none group" aria-label="RazenFlow Beranda">
                <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                     alt="RazenFlow"
                     class="h-7 w-auto object-contain transition-transform group-hover:scale-102">
            </a>

            {{-- Teks Hari & Tanggal Realtime (Tanpa Ikon Kalender) --}}
            <span
                id="realtime-header-date"
                class="hidden sm:inline-block text-xs sm:text-sm font-semibold text-[#0F172A] tracking-tight truncate"
            >
                {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}
            </span>
        </div>

        {{-- Sisi Kanan: Ikon Notifikasi & Ikon Profil dengan Popover --}}
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            {{-- Ikon Notifikasi Interaktif Terpadu (AK-04) --}}
            @php
                $headerUnreadCount = auth()->user()?->unreadNotifications()->count() ?? 0;
            @endphp
            <div class="relative">
                <a
                    href="{{ route('notifikasi.index') }}"
                    class="p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] relative inline-flex items-center justify-center"
                    title="Pusat Notifikasi Internal ({{ $headerUnreadCount }} belum dibaca)"
                    aria-label="Notifikasi sistem"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if($headerUnreadCount > 0)
                        <span class="absolute top-1 right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow-xs">
                            {{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}
                        </span>
                    @endif
                </a>
            </div>

            {{-- Ikon Profil Pengguna dengan Popover Sederhana --}}
            <div class="relative" id="header-profile-container">
                <button
                    type="button"
                    id="header-profile-btn"
                    class="p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] transition-colors flex items-center justify-center"
                    aria-label="Ringkasan profil pengguna"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </button>

                {{-- Popover Ringkas Info Pengguna & Role --}}
                <div
                    id="header-profile-popover"
                    class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-white border border-[#E2E8F0] shadow-lg p-3.5 z-50 text-left"
                    role="dialog"
                    aria-label="Informasi Pengguna"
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
                        <span class="block text-[11px] font-medium text-[#94A3B8]">Email Terdaftar</span>
                        <span class="block font-medium text-[#0F172A] truncate mt-0.5" title="{{ auth()->user()?->email }}">
                            {{ auth()->user()?->email }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>
