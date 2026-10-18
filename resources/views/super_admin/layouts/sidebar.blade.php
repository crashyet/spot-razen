{{-- Sidebar Khusus Super Admin --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 xl:w-72 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="Sidebar Navigasi Super Admin"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header roleTitle="Super Admin" :dashboardRoute="route('super_admin.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">
                Menu Utama
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="Menu Utama Super Admin">
                {{-- Tautan Aktif: Dashboard --}}
                <a
                    href="{{ route('super_admin.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Dashboard"
                    title="Dashboard"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="sidebar-text truncate">Dashboard</span>
                </a>
            </nav>
        </div>

        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">
                Tata Kelola & Hak Akses
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
                {{-- Navigasi Brand --}}
                <a
                    href="{{ route('super_admin.brand.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.brand.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Brand"
                    title="Brand"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="sidebar-text truncate">Brand</span>
                </a>

                {{-- Navigasi Pengguna --}}
                <a
                    href="{{ route('super_admin.pengguna.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.pengguna.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Pengguna"
                    title="Pengguna"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="sidebar-text truncate">Pengguna</span>
                </a>

                {{-- Navigasi Log Audit --}}
                <a
                    href="{{ route('super_admin.audit-log.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.audit-log.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Log Audit"
                    title="Log Audit"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="sidebar-text truncate">Log Audit</span>
                </a>

                {{-- Navigasi Tipe Produk --}}
                <a
                    href="{{ route('super_admin.tipe_produk.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.tipe_produk.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Tipe Produk"
                    title="Tipe Produk"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span class="sidebar-text truncate">Tipe Produk</span>
                </a>

                {{-- Navigasi Master Produk --}}
                <a
                    href="{{ route('manajer_pemasaran.produk.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.produk.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Produk"
                    title="Produk"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="sidebar-text truncate">Master Produk</span>
                </a>

                {{-- Navigasi Kampanye --}}
                <a
                    href="{{ route('manajer_pemasaran.kampanye.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.kampanye.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Kampanye"
                    title="Kampanye"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    <span class="sidebar-text truncate">Kampanye</span>
                </a>

                {{-- Navigasi Template Riset (Tahap 7) --}}
                <a
                    href="{{ route('super_admin.template-riset.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.template-riset.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Template Riset"
                    title="Template Riset"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Template Riset</span>
                </a>

                {{-- Navigasi Konfigurasi Bobot (Tahap 7) --}}
                <a
                    href="{{ route('super_admin.konfigurasi-bobot.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.konfigurasi-bobot.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Bobot Skor Riset"
                    title="Bobot Skor Riset"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                    <span class="sidebar-text truncate">Bobot Skor Riset</span>
                </a>

                {{-- Navigasi Daftar Blokir Global --}}
                <a
                    href="{{ route('super_admin.daftar_blokir.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.daftar_blokir.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Daftar Blokir"
                    title="Daftar Blokir"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                    <span class="sidebar-text truncate">Daftar Blokir</span>
                </a>

                {{-- Navigasi Pusat Kepatuhan Data --}}
                <a
                    href="{{ route('super_admin.pusat_kepatuhan.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('super_admin.pusat_kepatuhan.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Pusat Kepatuhan"
                    title="Pusat Kepatuhan"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="sidebar-text truncate">Pusat Kepatuhan</span>
                </a>

                {{-- Navigasi Database Lead --}}
                <a
                    href="{{ route('staf_riset_data.lead.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.lead.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Database Lead"
                    title="Database Lead"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="sidebar-text truncate">Database Lead</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: Info Akun & Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
