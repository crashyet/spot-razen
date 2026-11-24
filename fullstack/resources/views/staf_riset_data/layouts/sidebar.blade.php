{{-- Sidebar Khusus Staf Riset dan Data dengan Accordion Bertingkat --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="{{ __('dashboard.role.staf_riset_data') }}"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header :roleTitle="__('dashboard.role.staf_riset_data')" :dashboardRoute="route('staf_riset_data.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-bold uppercase tracking-wider text-[#94A3B8] mb-2">
                {{ __('dashboard.main_menu') }}
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="{{ __('dashboard.main_menu') }}">
                {{-- Tautan Langsung: Dashboard --}}
                <a
                    href="{{ route('staf_riset_data.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-xl text-[15px] leading-snug transition-colors {{ request()->routeIs('staf_riset_data.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
                    data-tooltip="{{ __('dashboard.dashboard') }}"
                    title="{{ __('dashboard.dashboard') }}"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="sidebar-text truncate">{{ __('dashboard.dashboard') }}</span>
                </a>
            </nav>
        </div>

        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-bold uppercase tracking-wider text-[#94A3B8] mb-2">
                {{ __('dashboard.research_segmentation') }}
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
                {{-- Menu Accordion: Data Prospek --}}
                <x-dashboard.sidebar-accordion-item
                    id="data-prospek"
                    :label="__('dashboard.prospect_data')"
                    :items="[
                        ['label' => __('dashboard.lead_database'), 'route' => 'staf_riset_data.lead.index', 'activePatterns' => ['staf_riset_data.lead.*']],
                        ['label' => __('dashboard.company_profiles'), 'route' => 'staf_riset_data.perusahaan.index', 'activePatterns' => ['staf_riset_data.perusahaan.*']],
                        ['label' => __('dashboard.duplicate_detection'), 'route' => 'staf_riset_data.duplikat.index', 'activePatterns' => ['staf_riset_data.duplikat.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Riset & Segmentasi --}}
                <x-dashboard.sidebar-accordion-item
                    id="riset-segmen"
                    :label="__('dashboard.research_and_analysis')"
                    :items="[
                        ['label' => __('dashboard.prospect_research'), 'route' => 'staf_riset_data.riset.index', 'activePatterns' => ['staf_riset_data.riset.*']],
                        ['label' => __('dashboard.prospect_segmentation'), 'route' => 'staf_riset_data.segmen.index', 'activePatterns' => ['staf_riset_data.segmen.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: SATU Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
