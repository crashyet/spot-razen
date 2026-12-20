{{-- Filter dan Pencarian Template Pemasaran --}}
<form method="GET" action="{{ route('desainer_konten.template_pemasaran.index') }}" class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.8fr)_minmax(0,1.1fr)_minmax(0,1.1fr)_minmax(0,1.1fr)_auto] gap-3 sm:gap-4 items-end">
        {{-- 1. Pencarian Kata Kunci --}}
        <div class="sm:col-span-2 lg:col-span-1">
            <label for="filter-pencarian" class="block text-xs font-semibold text-[#0F172A] mb-1">Pencarian</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    id="filter-pencarian"
                    name="pencarian"
                    value="{{ request('pencarian') }}"
                    placeholder="Cari template pemasaran..."
                    class="w-full h-10 text-xs sm:text-sm pl-9 pr-3 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:outline-hidden"
                >
            </div>
        </div>

        {{-- 2. Filter Merek --}}
        <div>
            <label for="filter-merek" class="block text-xs font-semibold text-[#0F172A] mb-1">Merek</label>
            <x-custom-select
                id="filter-merek"
                name="merek_id"
                :value="request('merek_id', '')"
                :options="collect([['value' => '', 'label' => __('dashboard.all_brands')]])->concat($brands->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->nama]))->toArray()"
                placeholder="Semua Merek"
            />
        </div>

        {{-- 3. Filter Kategori --}}
        <div>
            <label for="filter-kategori" class="block text-xs font-semibold text-[#0F172A] mb-1">Kategori</label>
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
                placeholder="Semua Kategori"
            />
        </div>

        {{-- 4. Filter Status --}}
        <div>
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1">Status</label>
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
                    ['value' => 'published', 'label' => 'Dipublikasikan'],
                ]"
                placeholder="Semua Status"
            />
        </div>

        {{-- 5 & 6. Tombol Filter dan Reset di Ujung Kanan --}}
        <div class="flex items-center gap-2 shrink-0 justify-end sm:col-span-2 lg:col-span-1">
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] hover:bg-[#152369] text-white transition-colors shadow-xs shrink-0 cursor-pointer"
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
</form>
