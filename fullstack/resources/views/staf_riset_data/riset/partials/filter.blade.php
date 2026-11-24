{{-- Filter dan Pencarian Dokumen Riset --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 mb-6 shadow-xs">
    <form method="GET" action="{{ route('staf_riset_data.riset.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="search" class="block text-xs font-medium text-[#64748B] mb-1">{{ __('dashboard.search') }}</label>
            <div class="relative">
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('dashboard.search_placeholder') }}"
                    class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-xl text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-hidden focus:border-[#94A3B8] focus:ring-2 focus:ring-slate-100 transition-colors"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filter Brand --}}
        <div>
            <label for="brand_id" class="block text-xs font-medium text-[#64748B] mb-1">Brand</label>
            <x-custom-select
                id="brand_id"
                name="brand_id"
                :value="request('brand_id', '')"
                :options="collect([['value' => '', 'label' => __('dashboard.all_brands')]])->concat($brands->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->name]))->toArray()"
                class="w-full"
            />
        </div>

        {{-- Filter Status Riset --}}
        <div>
            <label for="status" class="block text-xs font-medium text-[#64748B] mb-1">{{ __('dashboard.status') }}</label>
            <x-custom-select
                id="status"
                name="status"
                :value="request('status', '')"
                :options="[
                    ['value' => '', 'label' => __('dashboard.all_status')],
                    ['value' => 'draft', 'label' => __('dashboard.draft')],
                    ['value' => 'submitted', 'label' => __('dashboard.submitted')],
                    ['value' => 'approved', 'label' => __('dashboard.approved')],
                    ['value' => 'rejected', 'label' => __('dashboard.rejected')],
                ]"
                class="w-full"
            />
        </div>

        {{-- Tombol Terapkan & Reset --}}
        <div class="flex items-end gap-2">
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
                :href="route('staf_riset_data.riset.index')"
                title="{{ __('dashboard.reset_filter') }}"
                label="{{ __('dashboard.reset_filter') }}"
                class="rounded-xl"
            />
        </div>
    </form>
</div>
