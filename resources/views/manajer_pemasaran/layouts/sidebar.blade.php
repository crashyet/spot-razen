{{-- Sidebar Khusus Manajer Pemasaran --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 xl:w-72 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="Sidebar Navigasi Manajer Pemasaran"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header roleTitle="Manajer Pemasaran" :dashboardRoute="route('manajer_pemasaran.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">
                Menu Utama
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="Menu Utama Manajer Pemasaran">
                {{-- Tautan Aktif: Dashboard --}}
                <a
                    href="{{ route('manajer_pemasaran.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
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
                Pemasaran & Keuangan
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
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
                    <span class="sidebar-text truncate">Produk</span>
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

                {{-- Navigasi Peninjauan Riset (Tahap 7) --}}
                <a
                    href="{{ route('manajer_pemasaran.peninjauan-riset.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.peninjauan-riset.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Peninjauan Riset"
                    title="Peninjauan Riset"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="sidebar-text truncate">Peninjauan Riset</span>
                </a>

                {{-- Navigasi Peninjauan Proposal (Tahap 8) --}}
                <a
                    href="{{ route('manajer_pemasaran.peninjauan_proposal.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.peninjauan_proposal.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Peninjauan Proposal"
                    title="Peninjauan Proposal"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Peninjauan Proposal</span>
                </a>

                {{-- Navigasi Segmentasi Prospek --}}
                <a
                    href="{{ route('manajer_pemasaran.segmen.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.segmen.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Segmentasi"
                    title="Segmentasi"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span class="sidebar-text truncate">Segmentasi Prospek</span>
                </a>

                {{-- Navigasi Tahapan Penjualan --}}
                <a
                    href="{{ route('manajer_pemasaran.tahapan_penjualan.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.tahapan_penjualan.*', 'manajer_pemasaran.pipeline.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Tahapan Penjualan"
                    title="Tahapan Penjualan"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                    </svg>
                    <span class="sidebar-text truncate">Tahapan Penjualan</span>
                </a>

                {{-- Navigasi Laporan Kinerja CS & Sales --}}
                <a
                    href="{{ route('manajer_pemasaran.laporan.kinerja_cs.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2 rounded-xl text-xs sm:text-sm transition-colors {{ request()->routeIs('manajer_pemasaran.laporan.kinerja_cs.*') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="Kinerja CS & Sales"
                    title="Kinerja CS & Sales"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="sidebar-text truncate">Kinerja CS & Sales</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: Info Akun & Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
