{{-- Filter pencarian, brand, saluran, dan status kampanye --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
    <form method="GET" action="{{ route('manajer_pemasaran.kampanye.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-3">
        {{-- Pencarian --}}
        <div class="flex-1 min-w-0">
            <label for="filter-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.search') }}</label>
            <div class="relative">
                <input
                    type="text"
                    id="filter-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('dashboard.search_placeholder') }}"
                    class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white rounded-lg border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#CBD5E1] focus:ring-1 focus:ring-slate-200 focus:outline-none transition"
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
            <label for="filter-brand" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.brand_status') }}</label>
            <x-custom-select
                id="filter-brand"
                name="brand_id"
                :options="$brands->pluck('name', 'id')->toArray()"
                :value="request('brand_id')"
                :placeholder="__('dashboard.all_brands')"
            />
        </div>

        {{-- Saluran --}}
        <div class="w-full sm:w-44 lg:w-44 shrink-0">
            <label for="filter-channel" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.all_channels') }}</label>
            <x-custom-select
                id="filter-channel"
                name="channel"
                :options="[
                    'outbound' => 'Jemput Bola (Outbound)',
                    'ads' => 'Iklan Berbayar (Ads)'
                ]"
                :value="request('channel')"
                :placeholder="__('dashboard.all_channels')"
            />
        </div>

        {{-- Status --}}
        <div class="w-full sm:w-40 lg:w-40 shrink-0">
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.status') }}</label>
            <x-custom-select
                id="filter-status"
                name="status"
                :options="[
                    'draft' => __('dashboard.draft'),
                    'active' => 'Siap Jalan',
                    'running' => __('dashboard.running'),
                    'paused' => __('dashboard.paused'),
                    'completed' => __('dashboard.completed'),
                    'archived' => __('dashboard.archived')
                ]"
                :value="request('status')"
                :placeholder="__('dashboard.all_status')"
            />
        </div>

        {{-- Tombol Aksi --}}
        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                aria-label="{{ __('dashboard.filter') }}"
                title="{{ __('dashboard.filter') }}"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
            <x-button-reset
                :href="route('manajer_pemasaran.kampanye.index')"
                :title="__('dashboard.reset_filter')"
                :label="__('dashboard.reset_filter')"
            />
        </div>
    </form>
</div>
