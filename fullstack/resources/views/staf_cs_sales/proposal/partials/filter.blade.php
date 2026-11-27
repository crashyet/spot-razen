{{-- Filter Pencarian dan Penyaringan Dokumen Proposal Solusi --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
    <form method="GET" action="{{ route('staf_cs_sales.proposal.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1fr)_auto] gap-3 sm:gap-4 items-end">
        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.search') }}</label>
            <div class="relative">
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('dashboard.search_placeholder') }}"
                    class="w-full h-10 text-xs sm:text-sm pl-9 pr-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filter Brand --}}
        <div>
            <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.brand_status') }}</label>
            <x-custom-select
                id="brand_id"
                name="brand_id"
                :options="$brands->pluck('name', 'id')->toArray()"
                :value="request('brand_id')"
                :placeholder="__('dashboard.all_brands')"
            />
        </div>

        {{-- Filter Status --}}
        <div>
            <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">{{ __('dashboard.status') }}</label>
            <x-custom-select
                id="status"
                name="status"
                :options="[
                    'draft' => __('dashboard.draft'),
                    'submitted' => 'Menunggu Review',
                    'approved' => 'Disetujui Manajer',
                    'presented' => 'Dipresentasikan',
                    'accepted' => 'Diterima Prospek',
                    'rejected' => 'Ditolak'
                ]"
                :value="request('status')"
                :placeholder="__('dashboard.all_status')"
            />
        </div>

        {{-- Tombol Aksi Filter & Reset --}}
        <div class="flex items-center gap-2 shrink-0">
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1"
                aria-label="{{ __('dashboard.filter') }}"
                title="{{ __('dashboard.filter') }}"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
            <x-button-reset
                :href="route('staf_cs_sales.proposal.index')"
                :title="__('dashboard.reset_filter')"
                :label="__('dashboard.reset_filter')"
            />
        </div>
    </form>
</div>
