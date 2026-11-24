{{-- Sidebar Khusus Staf CS / Sales dengan Accordion Bertingkat --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-x-hidden"
    aria-label="{{ __('dashboard.role.staf_cs_sales') }}"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header :roleTitle="__('dashboard.role.staf_cs_sales')" :dashboardRoute="route('staf_cs_sales.dashboard')" />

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
                    href="{{ route('staf_cs_sales.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-xl text-[15px] leading-snug transition-colors {{ request()->routeIs('staf_cs_sales.dashboard') ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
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
                {{ __('dashboard.service_sales') }}
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
                {{-- Navigasi Live Chat Inbox (CS-01) --}}
                <a
                    href="{{ route('staf_cs_sales.inbox.index') }}"
                    class="sidebar-nav-item has-tooltip flex items-center justify-between px-3 py-2.5 rounded-xl text-[15px] leading-snug transition-colors {{ request()->routeIs('staf_cs_sales.inbox.*') ? 'bg-[#1D2F8C] text-white font-semibold shadow-xs' : 'text-[#1D2F8C] bg-[#EAF0FF]/60 hover:bg-[#EAF0FF] font-medium' }}"
                    data-tooltip="{{ __('dashboard.live_chat_inbox') }}"
                    title="{{ __('dashboard.live_chat_inbox') }}"
                >
                    <div class="flex items-center gap-3 truncate">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span class="sidebar-text truncate">{{ __('dashboard.live_chat_inbox') }}</span>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ request()->routeIs('staf_cs_sales.inbox.*') ? 'bg-white/20 text-white' : 'bg-[#1D2F8C] text-white' }}">
                        CS-01
                    </span>
                </a>

                {{-- Menu Accordion: Komunikasi --}}
                <x-dashboard.sidebar-accordion-item
                    id="komunikasi"
                    :label="__('dashboard.communication')"
                    :items="[
                        ['label' => __('dashboard.prospect_communication'), 'route' => 'staf_cs_sales.komunikasi.index', 'activePatterns' => ['staf_cs_sales.komunikasi.*']],
                        ['label' => __('dashboard.quick_replies'), 'route' => 'staf_cs_sales.balasan_cepat.index', 'activePatterns' => ['staf_cs_sales.balasan_cepat.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Penjualan --}}
                <x-dashboard.sidebar-accordion-item
                    id="penjualan"
                    :label="__('dashboard.sales')"
                    :items="[
                        ['label' => __('dashboard.solution_proposals'), 'route' => 'staf_cs_sales.proposal.index', 'activePatterns' => ['staf_cs_sales.proposal.*']],
                        ['label' => __('dashboard.sales_pipeline'), 'route' => 'staf_cs_sales.tahapan_penjualan.index', 'activePatterns' => ['staf_cs_sales.tahapan_penjualan.*', 'staf_cs_sales.pipeline.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: SATU Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
