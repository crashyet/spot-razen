@php
    $brandOpts = [];
    foreach ($accessibleBrands as $b) {
        $brandOpts[$b->id] = $b->nama;
    }

    $prodOpts = [];
    foreach ($products as $p) {
        $prodOpts[$p->id] = $p->nama ?? $p->name;
    }

    $stafOpts = [];
    foreach ($stafUsers as $s) {
        $stafOpts[$s->id] = $s->name;
    }

    $hasActiveFilter = (bool) array_filter($filters);
    $tglMulaiVal = $filters['tanggal_mulai'] ?? '';
    $tglAkhirVal = $filters['tanggal_akhir'] ?? '';

    $periodeLabel = ($tglMulaiVal && $tglAkhirVal)
        ? \Carbon\Carbon::parse($tglMulaiVal)->format('d M') . ' – ' . \Carbon\Carbon::parse($tglAkhirVal)->format('d M Y')
        : ($tglMulaiVal
            ? 'Dari ' . \Carbon\Carbon::parse($tglMulaiVal)->format('d M Y')
            : ($tglAkhirVal
                ? 'Hingga ' . \Carbon\Carbon::parse($tglAkhirVal)->format('d M Y')
                : 'Semua Periode'));
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-2.5 sm:p-3 shadow-xs">
    <form id="filter-laporan-kinerja-form" method="GET" action="{{ route('manajer_pemasaran.laporan.kinerja_cs.index') }}">
        {{-- Toolbar Horizontal Satu Baris di Desktop --}}
        <div class="flex flex-col md:flex-row md:items-center gap-2.5">
            {{-- Filter Merek --}}
            <div class="w-full md:w-52 shrink-0">
                <x-custom-select
                    name="merek_id"
                    id="filter-laporan-merek"
                    :options="$brandOpts"
                    :value="$filters['merek_id']"
                    placeholder="Semua Merek..."
                />
            </div>

            {{-- Filter Produk --}}
            <div class="w-full md:flex-1 min-w-0">
                <x-custom-select
                    name="produk_id"
                    id="filter-laporan-produk"
                    :options="$prodOpts"
                    :value="$filters['produk_id']"
                    placeholder="Semua Produk..."
                />
            </div>

            {{-- Filter Staf CS / Sales --}}
            <div class="w-full md:w-52 shrink-0">
                <x-custom-select
                    name="user_id"
                    id="filter-laporan-staf"
                    :options="$stafOpts"
                    :value="$filters['user_id']"
                    placeholder="Semua Staf CS/Sales..."
                />
            </div>

            {{-- Kontrol Pemilihan Periode (Satu Kontrol Ringkas) --}}
            <button
                type="button"
                data-modal-open="modal-filter-periode-laporan"
                class="h-9 px-3 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 hover:border-[#1D2F8C] hover:bg-slate-50 transition-colors flex items-center justify-between gap-2 shrink-0 cursor-pointer shadow-2xs w-full md:w-auto {{ ($tglMulaiVal || $tglAkhirVal) ? 'border-[#1D2F8C] text-[#1D2F8C] bg-blue-50/40' : '' }}"
                title="Pilih Rentang Tanggal Laporan"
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

            {{-- Tombol Terapkan Filter --}}
            <button
                type="submit"
                class="h-9 px-4 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg transition-colors shadow-xs flex items-center justify-center shrink-0 cursor-pointer w-full md:w-auto"
            >
                Terapkan
            </button>

            {{-- Reset Filter jika ada filter yang aktif --}}
            @if($hasActiveFilter)
                <a
                    href="{{ route('manajer_pemasaran.laporan.kinerja_cs.index') }}"
                    class="h-9 px-2.5 text-xs font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg flex items-center justify-center shrink-0 transition-colors"
                    title="Reset semua filter laporan"
                >
                    Reset
                </a>
            @endif
        </div>

        {{-- Modal Pemilihan Periode Tanggal Laporan --}}
        <x-modal
            id="modal-filter-periode-laporan"
            title="Pilih Periode Laporan Kinerja"
            description="Tentukan rentang tanggal mulai dan tanggal akhir untuk mengevaluasi data operasional staf CS & Sales."
            size="md"
        >
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Mulai</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="input-laporan-tgl-mulai"
                        value="{{ $tglMulaiVal }}"
                        class="w-full h-9 px-3 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="input-laporan-tgl-akhir"
                        value="{{ $tglAkhirVal }}"
                        class="w-full h-9 px-3 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                    >
                </div>
            </div>

            <x-slot:footer>
                <button
                    type="button"
                    data-modal-close="modal-filter-periode-laporan"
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
    </form>
</div>
