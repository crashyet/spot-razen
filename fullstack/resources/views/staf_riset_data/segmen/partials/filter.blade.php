@php
    $targetRoute = request()->routeIs('manajer_pemasaran.*')
        ? route('manajer_pemasaran.segmen.index')
        : route('staf_riset_data.segmen.index');
@endphp

{{-- Filter pemilihan pencarian, brand, dan tipe segmen --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
    <form method="GET" action="{{ $targetRoute }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
        <div class="flex-1 min-w-0">
            <label for="filter-segment-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_pipeline.search') }}
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="filter-segment-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('marketing_pipeline.search_segment_placeholder') }}"
                    class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white rounded-xl border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#CBD5E1] focus:ring-1 focus:ring-slate-200 focus:outline-none transition"
                />
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="w-full sm:w-48 lg:w-56 shrink-0">
            <label for="filter-segment-brand" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_pipeline.brand') }}
            </label>
            <x-custom-select
                id="filter-segment-brand"
                name="brand_id"
                :value="request('brand_id', '')"
                :options="collect([['value' => '', 'label' => __('marketing_pipeline.all_brands')]])->concat($brands->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->nama ?? $b->name]))->toArray()"
                :placeholder="__('marketing_pipeline.all_brands')"
                class="w-full"
            />
        </div>

        <div class="w-full sm:w-44 lg:w-48 shrink-0">
            <label for="filter-segment-type" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_pipeline.segment_type') }}
            </label>
            <x-custom-select
                id="filter-segment-type"
                name="type"
                :value="request('type', '')"
                :options="[
                    ['value' => '', 'label' => __('marketing_pipeline.all_segment_types')],
                    ['value' => 'dynamic', 'label' => __('marketing_pipeline.type_dynamic_short')],
                    ['value' => 'static', 'label' => __('marketing_pipeline.type_static_short')],
                ]"
                :placeholder="__('marketing_pipeline.all_segment_types')"
                class="w-full"
            />
        </div>

        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                aria-label="{{ __('marketing_pipeline.filter') }}"
                title="{{ __('marketing_pipeline.filter') }}"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
            <x-button-reset
                :href="$targetRoute"
                :title="__('marketing_pipeline.reset_filter')"
                :label="__('marketing_pipeline.reset_filter')"
            />
        </div>
    </form>
</div>
