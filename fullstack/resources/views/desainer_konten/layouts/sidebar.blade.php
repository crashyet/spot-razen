{{-- Sidebar Khusus Desainer / Konten --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 xl:w-72 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="Sidebar Navigasi Desainer / Konten"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header roleTitle="Desainer / Konten" :dashboardRoute="route('desainer_konten.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">
                Menu Utama
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="Menu Utama Desainer / Konten">
                {{-- Tautan Aktif: Dashboard --}}
                <a
                    href="{{ route('desainer_konten.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('desainer_konten.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Dashboard"
                    title="Dashboard"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="sidebar-text truncate">Dashboard</span>
                </a>

                {{-- Tautan: Aset Merek --}}
                <a
                    href="{{ route('desainer_konten.aset_merek.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('desainer_konten.aset_merek.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Aset Merek"
                    title="Aset Merek"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Aset Merek</span>
                </a>

                {{-- Tautan: Template Pemasaran --}}
                <a
                    href="{{ route('desainer_konten.template_pemasaran.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('desainer_konten.template_pemasaran.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Template Pemasaran"
                    title="Template Pemasaran"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Template Pemasaran</span>
                </a>

                {{-- Tautan: Kepatuhan Konten --}}
                <a
                    href="{{ route('desainer_konten.kepatuhan_konten.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('desainer_konten.kepatuhan_konten.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Kepatuhan Konten"
                    title="Kepatuhan Konten"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="sidebar-text truncate">Kepatuhan Konten</span>
                </a>
            </nav>
        </div>
    </div>

    {{-- Footer Sidebar: Info Akun & Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
