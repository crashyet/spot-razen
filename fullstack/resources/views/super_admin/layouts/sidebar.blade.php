{{-- Sidebar Khusus Super Admin dengan Accordion Bertingkat --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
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
                {{-- Tautan Langsung: Dashboard --}}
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
                {{-- Menu Accordion: Brand & Pengguna --}}
                <x-dashboard.sidebar-accordion-item
                    id="brand-pengguna"
                    label="Brand & Pengguna"
                    :items="[
                        ['label' => 'Brand Binaan', 'route' => 'super_admin.brand.index', 'activePatterns' => ['super_admin.brand.*']],
                        ['label' => 'Pengguna Internal', 'route' => 'super_admin.pengguna.index', 'activePatterns' => ['super_admin.pengguna.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Produk & Kampanye --}}
                <x-dashboard.sidebar-accordion-item
                    id="produk-kampanye"
                    label="Produk & Kampanye"
                    :items="[
                        ['label' => 'Master Produk', 'route' => 'manajer_pemasaran.produk.index', 'activePatterns' => ['manajer_pemasaran.produk.*']],
                        ['label' => 'Tipe Produk', 'route' => 'super_admin.tipe_produk.index', 'activePatterns' => ['super_admin.tipe_produk.*']],
                        ['label' => 'Kampanye Pemasaran', 'route' => 'manajer_pemasaran.kampanye.index', 'activePatterns' => ['manajer_pemasaran.kampanye.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Riset & Prospek --}}
                <x-dashboard.sidebar-accordion-item
                    id="riset-prospek"
                    label="Riset & Prospek"
                    :items="[
                        ['label' => 'Database Lead', 'route' => 'staf_riset_data.lead.index', 'activePatterns' => ['staf_riset_data.lead.*']],
                        ['label' => 'Template Riset', 'route' => 'super_admin.template-riset.index', 'activePatterns' => ['super_admin.template-riset.*']],
                        ['label' => 'Bobot Skor Riset', 'route' => 'super_admin.konfigurasi-bobot.index', 'activePatterns' => ['super_admin.konfigurasi-bobot.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Kepatuhan & Audit --}}
                <x-dashboard.sidebar-accordion-item
                    id="kepatuhan-audit"
                    label="Kepatuhan & Audit"
                    :items="[
                        ['label' => 'Pusat Kepatuhan', 'route' => 'super_admin.pusat_kepatuhan.index', 'activePatterns' => ['super_admin.pusat_kepatuhan.*']],
                        ['label' => 'Daftar Blokir Global', 'route' => 'super_admin.daftar_blokir.index', 'activePatterns' => ['super_admin.daftar_blokir.*']],
                        ['label' => 'Permintaan Penghapusan', 'route' => 'super_admin.permintaan_penghapusan.index', 'activePatterns' => ['super_admin.permintaan_penghapusan.*']],
                        ['label' => 'Pencadangan Data (AK-06)', 'route' => 'super_admin.pencadangan.index', 'activePatterns' => ['super_admin.pencadangan.*']],
                        ['label' => 'Aturan Otomasi (AK-09)', 'route' => 'super_admin.aturan_otomasi.index', 'activePatterns' => ['super_admin.aturan_otomasi.*']],
                        ['label' => 'Webhook Keluar (AK-10)', 'route' => 'super_admin.webhook_keluar.index', 'activePatterns' => ['super_admin.webhook_keluar.*']],
                        ['label' => 'Log Audit Aktivitas', 'route' => 'super_admin.audit-log.index', 'activePatterns' => ['super_admin.audit-log.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: SATU Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
