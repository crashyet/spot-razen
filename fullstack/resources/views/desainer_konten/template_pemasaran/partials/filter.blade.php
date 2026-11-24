{{-- Filter dan Pencarian Template Pemasaran --}}
<form method="GET" action="{{ route('desainer_konten.template_pemasaran.index') }}" class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div>
            <label for="filter-merek" class="block text-xs font-semibold text-[#0F172A] mb-1">Merek</label>
            <x-custom-select
                id="filter-merek"
                name="merek_id"
                :value="request('merek_id', '')"
                :options="collect([['value' => '', 'label' => __('dashboard.all_brands')]])->concat($brands->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->nama]))->toArray()"
                class="w-full"
            />
        </div>

        <div>
            <label for="filter-kategori" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.all_categories') }}</label>
            <x-custom-select
                id="filter-kategori"
                name="kategori"
                :value="request('kategori', '')"
                :options="[
                    ['value' => '', 'label' => __('dashboard.all_categories')],
                    ['value' => 'landing_page', 'label' => 'Landing Page'],
                    ['value' => 'seksi_proposal', 'label' => 'Seksi Proposal'],
                    ['value' => 'naskah_pesan', 'label' => 'Naskah WhatsApp / Email'],
                    ['value' => 'faq', 'label' => 'Kompilasi FAQ'],
                ]"
                class="w-full"
            />
        </div>

        <div>
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.status') }}</label>
            <x-custom-select
                id="filter-status"
                name="status"
                :value="request('status', '')"
                :options="[
                    ['value' => '', 'label' => __('dashboard.all_status')],
                    ['value' => 'draft', 'label' => __('dashboard.draft')],
                    ['value' => 'submitted', 'label' => __('dashboard.submitted')],
                    ['value' => 'revision_requested', 'label' => __('dashboard.revision_requested')],
                    ['value' => 'approved', 'label' => __('dashboard.approved')],
                ]"
                class="w-full"
            />
        </div>

        <div>
            <label for="filter-pencarian" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('dashboard.search') }}</label>
            <div class="flex gap-2">
                <input
                    type="text"
                    id="filter-pencarian"
                    name="pencarian"
                    value="{{ request('pencarian') }}"
                    placeholder="{{ __('dashboard.search_placeholder') }}"
                    class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#94A3B8] focus:ring-2 focus:ring-slate-100 focus:outline-hidden"
                >
                <button
                    type="submit"
                    class="h-9 sm:h-10 w-9 sm:w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                    aria-label="{{ __('dashboard.filter') }}"
                    title="{{ __('dashboard.filter') }}"
                >
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <x-button-reset
                    :href="route('desainer_konten.template_pemasaran.index')"
                    title="{{ __('dashboard.reset_filter') }}"
                    label="{{ __('dashboard.reset_filter') }}"
                />
            </div>
        </div>
    </div>
</form>
