@php
    $isActiveView = request('status') === 'active';
    $typeOptions = [];
    foreach (($types ?? $productTypes ?? []) as $t) {
        $typeOptions[$t->id] = $t->name;
    }
@endphp

{{-- Filter pencarian, brand, tipe, dan status master produk --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
    <form method="GET" action="{{ route('manajer_pemasaran.produk.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-3">
        @if($isActiveView)
            <input type="hidden" name="status" value="active">
        @endif

        {{-- Pencarian --}}
        <div class="flex-1 min-w-0">
            <label for="filter-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_products.search') }}
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="filter-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('marketing_products.search_placeholder') }}"
                    class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white rounded-xl border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#CBD5E1] focus:ring-1 focus:ring-slate-200 focus:outline-none transition"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Brand --}}
        <div class="w-full sm:w-44 lg:w-44 shrink-0">
            <label for="filter-brand" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_products.brand') }}
            </label>
            <x-custom-select
                id="filter-brand"
                name="brand_id"
                :options="$brands->pluck('name', 'id')->toArray()"
                :value="request('brand_id')"
                :placeholder="__('marketing_products.all_brands')"
            />
        </div>

        {{-- Tipe Produk --}}
        <div class="w-full sm:w-44 lg:w-48 shrink-0">
            <label for="filter-type" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_products.product_type') }}
            </label>
            <x-custom-select
                id="filter-type"
                name="product_type_id"
                :options="$typeOptions"
                :value="request('product_type_id')"
                :placeholder="__('marketing_products.all_types')"
            />
        </div>

        {{-- Status --}}
        <div class="w-full sm:w-36 lg:w-36 shrink-0">
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_products.status') }}
            </label>
            @if($isActiveView)
                <div class="h-10 px-3 flex items-center rounded-xl border border-[#E2E8F0] bg-slate-50 text-xs text-[#0F172A] font-semibold">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>{{ __('marketing_products.status_active') }}</span>
                    </span>
                </div>
            @else
                <x-custom-select
                    id="filter-status"
                    name="status"
                    :options="[
                        'draft' => __('marketing_products.status_draft'),
                        'active' => __('marketing_products.status_active'),
                        'paused' => __('marketing_products.status_paused'),
                        'archived' => __('marketing_products.status_archived'),
                    ]"
                    :value="request('status')"
                    :placeholder="__('marketing_products.all_status')"
                />
            @endif
        </div>

        {{-- Tombol Aksi --}}
        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                aria-label="{{ __('marketing_products.filter') }}"
                title="{{ __('marketing_products.filter') }}"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
            <x-button-reset
                :href="$isActiveView ? route('manajer_pemasaran.produk.index', ['status' => 'active']) : route('manajer_pemasaran.produk.index')"
                :title="__('marketing_products.reset_filter')"
                :label="__('marketing_products.reset_filter')"
            />
        </div>
    </form>
</div>
