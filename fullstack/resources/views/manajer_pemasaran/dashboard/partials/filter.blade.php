@php
    $brandOpts = [];
    foreach ($accessibleBrands as $b) {
        $brandOpts[$b->id] = $b->nama;
    }

    $prodOpts = [];
    foreach ($products as $p) {
        $prodOpts[$p->id] = $p->nama ?? $p->name;
    }

    $campOpts = [];
    foreach ($campaigns as $c) {
        $campOpts[$c->id] = $c->nama;
    }

    $sourceOpts = [];
    foreach ($leadSources as $s) {
        $sourceOpts[$s->id] = $s->nama;
    }

    $extraFiltersCount = ($filters['kampanye_id'] ? 1 : 0) + ($filters['sumber_prospek_id'] ? 1 : 0);
    $hasActiveFilter = (bool) array_filter($filters);
    $tglMulaiVal = $filters['tanggal_mulai'] ?? $ringkasan['rentang']['mulai']->toDateString();
    $tglAkhirVal = $filters['tanggal_akhir'] ?? $ringkasan['rentang']['selesai']->toDateString();
    $periodeLabel = \Carbon\Carbon::parse($tglMulaiVal)->format('d M') . ' – ' . \Carbon\Carbon::parse($tglAkhirVal)->format('d M Y');
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-3.5 shadow-xs">
    <form id="filter-dashboard-form" method="GET" action="{{ route('manajer_pemasaran.dashboard') }}">
        {{-- Toolbar Horizontal Satu Baris di Desktop --}}
        <div class="flex flex-col md:flex-row md:items-center gap-2.5">
            {{-- Merek --}}
            <div class="w-full md:w-56 shrink-0">
                <x-custom-select
                    name="merek_id"
                    id="filter-dashboard-merek"
                    :options="$brandOpts"
                    :value="$filters['merek_id']"
                    :placeholder="__('marketing_dashboard.all_brands')"
                />
            </div>

            {{-- Produk --}}
            <div class="w-full md:flex-1 min-w-[200px]">
                <x-custom-select
                    name="produk_id"
                    id="filter-dashboard-produk"
                    :options="$prodOpts"
                    :value="$filters['produk_id']"
                    :placeholder="__('marketing_dashboard.all_products')"
                />
            </div>

            {{-- Kontrol Pemilihan Periode (Satu Kontrol Ringkas) --}}
            <button
                type="button"
                data-modal-open="modal-filter-periode-dashboard"
                class="h-10 px-3.5 bg-white border border-[#E2E8F0] hover:border-[#CBD5E1] rounded-xl text-xs sm:text-sm font-medium text-[#0F172A] transition-colors flex items-center justify-between gap-2.5 shrink-0 cursor-pointer shadow-2xs w-full md:w-auto"
                title="{{ __('marketing_dashboard.date_range_picker') }}"
            >
                <div class="flex items-center gap-2 truncate">
                    <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="truncate">{{ $periodeLabel }}</span>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Tombol Terapkan Filter & Reset --}}
            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="submit"
                    class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1"
                    aria-label="{{ __('marketing_dashboard.apply_filter') }}"
                    title="{{ __('marketing_dashboard.apply_filter') }}"
                >
                    <svg class="w-4.5 h-4.5 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>

                <x-button-reset
                    :href="route('manajer_pemasaran.dashboard')"
                    :title="__('marketing_dashboard.reset_filter')"
                    :label="__('marketing_dashboard.reset_filter')"
                />
            </div>
        </div>

        {{-- Modal Pemilihan Periode Analitik --}}
        <x-modal
            id="modal-filter-periode-dashboard"
            :title="__('marketing_dashboard.period_modal_title')"
            :description="__('marketing_dashboard.period_modal_desc')"
            size="md"
        >
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">
                        {{ __('marketing_dashboard.start_date') }}
                    </label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="input-dashboard-tgl-mulai"
                        value="{{ $tglMulaiVal }}"
                        class="w-full h-10 px-3.5 text-xs sm:text-sm border border-[#E2E8F0] rounded-xl focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">
                        {{ __('marketing_dashboard.end_date') }}
                    </label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="input-dashboard-tgl-akhir"
                        value="{{ $tglAkhirVal }}"
                        class="w-full h-10 px-3.5 text-xs sm:text-sm border border-[#E2E8F0] rounded-xl focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>

                {{-- Filter Tambahan: Kampanye & Sumber Prospek --}}
                <div class="pt-3 border-t border-slate-100 space-y-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">
                            {{ __('marketing_dashboard.campaign_label') }}
                        </label>
                        <x-custom-select
                            name="kampanye_id"
                            id="filter-dashboard-kampanye-modal"
                            :options="$campOpts"
                            :value="$filters['kampanye_id']"
                            :placeholder="__('marketing_dashboard.all_campaigns')"
                        />
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">
                            {{ __('marketing_dashboard.lead_source_label') }}
                        </label>
                        <x-custom-select
                            name="sumber_prospek_id"
                            id="filter-dashboard-sumber-modal"
                            :options="$sourceOpts"
                            :value="$filters['sumber_prospek_id']"
                            :placeholder="__('marketing_dashboard.all_sources')"
                        />
                    </div>
                </div>
            </div>

            <x-slot:footer>
                <button
                    type="button"
                    data-modal-close="modal-filter-periode-dashboard"
                    class="px-4 py-2 text-xs font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer"
                >
                    {{ __('marketing_dashboard.cancel') }}
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg transition-colors shadow-xs cursor-pointer"
                >
                    {{ __('marketing_dashboard.apply_period') }}
                </button>
            </x-slot:footer>
        </x-modal>
    </form>
</div>
