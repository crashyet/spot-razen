{{-- Sidebar Khusus Manajer Pemasaran dengan Accordion Bertingkat --}}
<aside
    id="dashboard-sidebar"
    class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E2E8F0] flex flex-col transition-all duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:z-10 overflow-clip"
    aria-label="{{ __('dashboard.role.manajer_pemasaran') }}"
>
    {{-- Header Sidebar: Identitas & Tombol Toggle Desktop / Tutup Mobile --}}
    <x-dashboard.sidebar-header :roleTitle="__('dashboard.role.manajer_pemasaran')" :dashboardRoute="route('manajer_pemasaran.dashboard')" />

    {{-- Daftar Menu Navigasi --}}
    <div class="sidebar-scroll-container flex-1 overflow-y-auto overflow-x-hidden p-3 space-y-5">
        <div>
            <span class="sidebar-section-title block px-3 text-[11px] font-bold uppercase tracking-wider text-[#94A3B8] mb-2">
                {{ __('dashboard.main_menu') }}
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <nav class="space-y-1" aria-label="{{ __('dashboard.main_menu') }}">
                {{-- Tautan Langsung: Dashboard (Tetap aktif saat membuka Atribusi Multi-Touch) --}}
                @php
                    $isDashboardActive = request()->routeIs('manajer_pemasaran.dashboard');
                @endphp
                <a
                    href="{{ route('manajer_pemasaran.dashboard') }}"
                    class="sidebar-nav-item has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] leading-snug transition-colors {{ $isDashboardActive ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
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
                {{ __('dashboard.marketing_finance') }}
            </span>
            <div class="sidebar-section-divider hidden my-2 border-t border-[#E2E8F0]"></div>
            <div class="space-y-1">
                @php
                    $isProductIndex = request()->routeIs('manajer_pemasaran.produk.index');
                    $isActiveProductsPage = $isProductIndex && request('status') === 'active';
                    $isProductListPage = $isProductIndex && request('status') !== 'active';
                    $isProductChild = request()->routeIs([
                        'manajer_pemasaran.produk.show',
                        'manajer_pemasaran.produk.edit',
                        'manajer_pemasaran.produk.varian.*',
                        'manajer_pemasaran.produk.pengetahuan.*',
                        'manajer_pemasaran.produk.saran-segmen.*',
                    ]);
                    $isProductListActive = $isProductListPage || ($isProductChild && request('from') !== 'active_products');
                    $isActiveProductsActive = $isActiveProductsPage || ($isProductChild && request('from') === 'active_products');
                @endphp
                {{-- Menu Accordion: Produk --}}
                <x-dashboard.sidebar-accordion-item
                    id="produk"
                    :label="__('dashboard.master_products')"
                    :items="[
                        [
                            'label' => __('dashboard.product_list'),
                            'route' => 'manajer_pemasaran.produk.index',
                            'isActive' => $isProductListActive,
                        ],
                        [
                            'label' => __('dashboard.active_products'),
                            'url' => route('manajer_pemasaran.produk.index', ['status' => 'active']),
                            'isActive' => $isActiveProductsActive,
                        ],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                @php
                    $isCampaignIndex = request()->routeIs('manajer_pemasaran.kampanye.index');
                    $isCampaignRunningPage = $isCampaignIndex && (request('status') === 'active' || request('status') === 'running');
                    $isCampaignListPage = $isCampaignIndex && request('status') !== 'active' && request('status') !== 'running';
                    $isCampaignChild = request()->routeIs(['manajer_pemasaran.kampanye.show', 'manajer_pemasaran.kampanye.edit']);
                    $isCampaignListActive = $isCampaignListPage || ($isCampaignChild && request('from') !== 'running_campaigns');
                    $isCampaignRunningActive = $isCampaignRunningPage || ($isCampaignChild && request('from') === 'running_campaigns');

                    $isBroadcastActive = request()->routeIs('manajer_pemasaran.broadcast.*');
                    $isIklanActive = request()->routeIs('manajer_pemasaran.iklan.*');
                @endphp
                {{-- Menu Accordion: Kampanye --}}
                <x-dashboard.sidebar-accordion-item
                    id="kampanye"
                    :label="__('dashboard.marketing_campaigns')"
                    :items="[
                        ['label' => __('dashboard.campaign_list'), 'route' => 'manajer_pemasaran.kampanye.index', 'isActive' => $isCampaignListActive],
                        ['label' => __('dashboard.running_campaigns'), 'url' => route('manajer_pemasaran.kampanye.index', ['status' => 'active']), 'isActive' => $isCampaignRunningActive],
                        ['label' => __('dashboard.broadcast_wa'), 'route' => 'manajer_pemasaran.broadcast.index', 'isActive' => $isBroadcastActive],
                        ['label' => __('dashboard.ad_integration'), 'route' => 'manajer_pemasaran.iklan.index', 'isActive' => $isIklanActive],
                        ['label' => __('dashboard.community_invites'), 'route' => 'manajer_pemasaran.undangan_komunitas.index', 'activePatterns' => ['manajer_pemasaran.undangan_komunitas.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Peninjauan Riset, Proposal & Konten --}}
                <x-dashboard.sidebar-accordion-item
                    id="peninjauan-riset"
                    :label="__('dashboard.research_review')"
                    :items="[
                        ['label' => __('dashboard.research_list'), 'route' => 'manajer_pemasaran.peninjauan-riset.index', 'activePatterns' => ['manajer_pemasaran.peninjauan-riset.*']],
                        ['label' => __('dashboard.proposal_review'), 'route' => 'manajer_pemasaran.peninjauan_proposal.index', 'activePatterns' => ['manajer_pemasaran.peninjauan_proposal.*']],
                        ['label' => 'Kepatuhan Konten', 'route' => 'desainer_konten.kepatuhan_konten.index', 'activePatterns' => ['desainer_konten.kepatuhan_konten.*']],
                        ['label' => 'Template & Landing Page', 'route' => 'desainer_konten.template_pemasaran.index', 'activePatterns' => ['desainer_konten.template_pemasaran.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>

                {{-- Menu Accordion: Penjualan & Laporan --}}
                <x-dashboard.sidebar-accordion-item
                    id="penjualan-laporan"
                    :label="__('dashboard.sales_and_reports')"
                    :items="[
                        ['label' => __('dashboard.prospect_segmentation'), 'route' => 'manajer_pemasaran.segmen.index', 'activePatterns' => ['manajer_pemasaran.segmen.*']],
                        ['label' => __('dashboard.sales_pipeline'), 'route' => 'manajer_pemasaran.tahapan_penjualan.index', 'activePatterns' => ['manajer_pemasaran.tahapan_penjualan.*', 'manajer_pemasaran.pipeline.*']],
                        ['label' => __('dashboard.orders'), 'route' => 'manajer_pemasaran.pesanan.index', 'activePatterns' => ['manajer_pemasaran.pesanan.*']],
                        ['label' => __('dashboard.cs_performance'), 'route' => 'manajer_pemasaran.laporan.kinerja_cs.index', 'activePatterns' => ['manajer_pemasaran.laporan.kinerja_cs.*']],
                        ['label' => __('dashboard.cs_evaluation'), 'route' => 'manajer_pemasaran.evaluasi_cs.index', 'activePatterns' => ['manajer_pemasaran.evaluasi_cs.*']],
                        ['label' => __('dashboard.chatbot_report'), 'route' => 'manajer_pemasaran.laporan.chatbot.index', 'activePatterns' => ['manajer_pemasaran.laporan.chatbot.*']],
                        ['label' => __('dashboard.attribution_report'), 'route' => 'manajer_pemasaran.laporan.atribusi.index', 'activePatterns' => ['manajer_pemasaran.laporan.atribusi.*']],
                    ]"
                >
                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </x-dashboard.sidebar-accordion-item>
            </div>
        </div>
    </div>

    {{-- Footer Sidebar: SATU Tombol Keluar --}}
    @include('components.dashboard.sidebar-footer')
</aside>
