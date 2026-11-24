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

<div class="bg-white rounded-xl border border-slate-200 p-2.5 sm:p-3 shadow-xs">
    <form id="filter-dashboard-form" method="GET" action="{{ route('manajer_pemasaran.dashboard') }}">
        {{-- Toolbar Horizontal Satu Baris di Desktop --}}
        <div class="flex flex-col md:flex-row md:items-center gap-2.5">
            {{-- Merek --}}
            <div class="w-full md:w-52 shrink-0">
                <x-custom-select
                    name="merek_id"
                    id="filter-dashboard-merek"
                    :options="$brandOpts"
                    :value="$filters['merek_id']"
                    :placeholder="__('dashboard.all_brands')"
                />
            </div>

            {{-- Produk --}}
            <div class="w-full md:flex-1 min-w-0">
                <x-custom-select
                    name="produk_id"
                    id="filter-dashboard-produk"
                    :options="$prodOpts"
                    :value="$filters['produk_id']"
                    :placeholder="__('dashboard.all_products')"
                />
            </div>

            {{-- Kontrol Pemilihan Periode (Satu Kontrol Ringkas) --}}
            <button
                type="button"
                data-modal-open="modal-filter-periode-dashboard"
                class="h-9 pl-3 pr-5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 hover:border-[#CBD5E1] hover:bg-slate-50 transition-colors flex items-center justify-between gap-2 shrink-0 cursor-pointer shadow-2xs w-full md:w-auto"
                title="Pilih Rentang Tanggal Analitik"
            >
                <div class="flex items-center gap-1.5 truncate">
                    <svg class="w-3.5 h-3.5 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="truncate">{{ $periodeLabel }}</span>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Tombol Filter Lainnya (Kampanye & Sumber Prospek) --}}
            <button
                type="button"
                data-modal-open="modal-filter-lanjutan-dashboard"
                class="h-9 px-3 bg-white border rounded-lg text-xs font-medium transition-colors flex items-center justify-between md:justify-center gap-1.5 shrink-0 cursor-pointer shadow-2xs w-full md:w-auto {{ $extraFiltersCount > 0 ? 'border-[#1D2F8C] text-[#1D2F8C] bg-blue-50/50' : 'border-slate-200 text-slate-700 hover:border-[#1D2F8C] hover:bg-slate-50' }}"
                title="Filter Lanjutan: Kampanye & Sumber Prospek"
            >
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span>Filter Lainnya</span>
                </div>
                @if ($extraFiltersCount > 0)
                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full bg-[#1D2F8C] text-white text-[10px] font-bold">
                        {{ $extraFiltersCount }}
                    </span>
                @endif
            </button>

            {{-- Tombol Terapkan Filter & Reset --}}
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                aria-label="Filter"
                title="Filter"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>

            <x-button-reset
                :href="route('manajer_pemasaran.dashboard')"
                title="Reset semua filter"
                label="Reset filter dashboard"
            />
        </div>

        {{-- Modal Pemilihan Periode Analitik --}}
        <x-modal
            id="modal-filter-periode-dashboard"
            title="Pilih Periode Analitik"
            description="Tentukan rentang tanggal mulai dan tanggal akhir untuk penarikan data analitik eksekutif."
            size="md"
        >
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Mulai</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="input-dashboard-tgl-mulai"
                        value="{{ $tglMulaiVal }}"
                        class="w-full h-9 px-3 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="input-dashboard-tgl-akhir"
                        value="{{ $tglAkhirVal }}"
                        class="w-full h-9 px-3 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>
            </div>

            <x-slot:footer>
                <button
                    type="button"
                    data-modal-close="modal-filter-periode-dashboard"
                    class="px-3.5 py-2 text-xs font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg transition-colors shadow-xs cursor-pointer"
                >
                    Terapkan Periode
                </button>
            </x-slot:footer>
        </x-modal>

        {{-- Modal Filter Lanjutan (Kampanye & Sumber Prospek) --}}
        <x-modal
            id="modal-filter-lanjutan-dashboard"
            title="Filter Lanjutan Analitik"
            description="Persempit hasil analitik berdasarkan kampanye pemasaran atau jalur sumber prospek."
            size="lg"
        >
            <div class="space-y-4">
                {{-- Pilihan Kampanye --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Kampanye Pemasaran</label>
                    <x-custom-select
                        name="kampanye_id"
                        id="filter-dashboard-kampanye-modal"
                        :options="$campOpts"
                        :value="$filters['kampanye_id']"
                        placeholder="Semua Kampanye..."
                    />
                </div>

                {{-- Pilihan Sumber Prospek --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Sumber Prospek</label>
                    <x-custom-select
                        name="sumber_prospek_id"
                        id="filter-dashboard-sumber-modal"
                        :options="$sourceOpts"
                        :value="$filters['sumber_prospek_id']"
                        placeholder="Semua Sumber..."
                    />
                </div>
            </div>

            <x-slot:footer>
                <button
                    type="button"
                    data-modal-close="modal-filter-lanjutan-dashboard"
                    class="px-3.5 py-2 text-xs font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg transition-colors shadow-xs cursor-pointer"
                >
                    Terapkan Filter
                </button>
            </x-slot:footer>
        </x-modal>
    </form>
</div>
