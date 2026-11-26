{{-- Filter Pencarian, Status, dan Brand Permintaan Penghapusan Data --}}
<div class="bg-white border border-[#E2E8F0] rounded-xl p-3 sm:p-3.5 shadow-xs">
    <form action="{{ route('super_admin.permintaan_penghapusan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3 items-end">
        <div class="lg:col-span-4">
            <label for="pencarian" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.search') }}</label>
            <input
                type="text"
                id="pencarian"
                name="pencarian"
                value="{{ request('pencarian') }}"
                placeholder="{{ __('modules.deletion_requests.search_placeholder') }}"
                class="w-full h-10 px-3 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] placeholder:text-[#94A3B8] hover:border-slate-400 focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition shadow-2xs"
            />
        </div>
        <div class="lg:col-span-3">
            <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('modules.deletion_requests.col_status') }}</label>
            <x-custom-select
                id="status"
                name="status"
                :options="[
                    'diajukan' => __('modules.deletion_requests.status_submitted'),
                    'diverifikasi' => __('modules.deletion_requests.status_verified'),
                    'selesai' => __('modules.deletion_requests.status_completed'),
                    'ditolak' => __('modules.deletion_requests.status_rejected'),
                ]"
                :value="request('status')"
                :placeholder="__('modules.deletion_requests.all_status')"
            />
        </div>
        <div class="lg:col-span-3">
            <label for="merek_id" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('modules.deletion_requests.col_brand') }}</label>
            @php
                $brandOptions = [];
                foreach ($brands as $b) {
                    $brandOptions[$b->id] = $b->nama ?? $b->name;
                }
            @endphp
            <x-custom-select
                id="merek_id"
                name="merek_id"
                :options="$brandOptions"
                :value="request('merek_id')"
                :placeholder="__('modules.deletion_requests.all_brands')"
            />
        </div>
        <div class="lg:col-span-2 flex items-center gap-2 shrink-0">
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
                :href="route('super_admin.permintaan_penghapusan.index')"
                :title="__('dashboard.reset_filter')"
                :label="__('dashboard.reset_filter')"
            />
        </div>
    </form>
</div>
