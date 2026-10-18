{{-- Sidebar Khusus Staf Riset dan Data --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 xl:w-72 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="Sidebar Navigasi Staf Riset dan Data"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header roleTitle="Staf Riset & Data" :dashboardRoute="route('staf_riset_data.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">
                Menu Utama
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="Menu Utama Staf Riset dan Data">
                {{-- Tautan Aktif: Dashboard --}}
                <a
                    href="{{ route('staf_riset_data.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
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
                Riset & Segmentasi
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
                {{-- Database Lead --}}
                <a
                    href="{{ route('staf_riset_data.lead.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.lead.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Database Lead"
                    title="Database Lead"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="sidebar-text truncate">Database Lead</span>
                </a>

                {{-- Profil Perusahaan --}}
                <a
                    href="{{ route('staf_riset_data.perusahaan.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.perusahaan.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Profil Perusahaan"
                    title="Profil Perusahaan"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="sidebar-text truncate">Profil Perusahaan</span>
                </a>

                {{-- Deteksi Duplikat --}}
                <a
                    href="{{ route('staf_riset_data.duplikat.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.duplikat.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Deteksi Duplikat"
                    title="Deteksi Duplikat"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                    </svg>
                    <span class="sidebar-text truncate">Deteksi Duplikat</span>
                </a>

                {{-- Riset Prospek (Tahap 7) --}}
                <a
                    href="{{ route('staf_riset_data.riset.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.riset.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Riset Prospek"
                    title="Riset Prospek"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Riset Prospek</span>
                </a>

                {{-- Segmentasi Prospek --}}
                <a
                    href="{{ route('staf_riset_data.segmen.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('staf_riset_data.segmen.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Segmentasi Prospek"
                    title="Segmentasi Prospek"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span class="sidebar-text truncate">Segmentasi Prospek</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: Info Akun & Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
