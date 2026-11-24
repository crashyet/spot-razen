{{-- Filter dan pencarian satu baris untuk prospek lead --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3 sm:p-3.5 shadow-xs">
    <form method="GET" action="{{ route('staf_riset_data.lead.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2.5 sm:gap-3">
        <div class="flex-1 min-w-0">
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.search') }}</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="{{ __('dashboard.search_placeholder') }}"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#CBD5E1] focus:ring-1 focus:ring-slate-200 focus:outline-none transition"
            />
        </div>

        @if ($brands->count() > 1)
            <div class="w-full lg:w-44 shrink-0">
                <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.brand_status') }}</label>
                <x-custom-select
                    id="brand_id"
                    name="brand_id"
                    :options="$brands->pluck('name', 'id')->toArray()"
                    :value="request('brand_id')"
                    :placeholder="__('dashboard.all_brands')"
                />
            </div>
        @endif

        <div class="w-full lg:w-44 shrink-0">
            <label for="whatsapp_consent" class="block text-xs font-semibold text-[#0F172A] mb-1">Izin WhatsApp</label>
            <x-custom-select
                id="whatsapp_consent"
                name="whatsapp_consent"
                :options="[
                    'granted' => 'Sah / Opt-In',
                    'unverified' => 'Belum Terverifikasi',
                    'revoked' => 'Dicabut / Tolak'
                ]"
                :value="request('whatsapp_consent')"
                :placeholder="__('dashboard.all_status')"
            />
        </div>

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
                :href="route('staf_riset_data.lead.index')"
                :title="__('dashboard.reset_filter')"
                :label="__('dashboard.reset_filter')"
            />
        </div>
    </form>
</div>
