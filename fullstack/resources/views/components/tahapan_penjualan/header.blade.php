{{-- Header Halaman Tahapan Penjualan --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            {{ __('modules.sales.pipeline_header') }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            {{ __('modules.sales.pipeline_header_sub') }}
        </p>
    </div>

    @if ($product && auth()->user()->can('manageStages', $product))
        <div class="flex items-center gap-2 shrink-0">
            <button
                type="button"
                data-modal-open="modal-kelola-tahap"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-300 text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-xl text-xs sm:text-sm font-semibold shadow-2xs transition-all cursor-pointer"
            >
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>{{ __('modules.sales.stage_settings') }}</span>
            </button>
        </div>
    @endif
</div>

{{-- Filter Merek dan Produk --}}
<div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-xs">
    <form
        action="{{ request()->url() }}"
        method="GET"
        id="form-filter-pipeline"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end"
    >
        {{-- Pilihan Merek --}}
        <div class="lg:col-span-4 space-y-1.5">
            <label class="block text-xs font-semibold text-slate-700">
                Pilih Merek
            </label>
            @php
                $brandOptions = [];
                foreach ($brands as $b) {
                    $brandOptions[$b->id] = $b->nama;
                }
            @endphp
            <x-custom-select
                name="brand_id"
                id="filter-brand-id"
                :options="$brandOptions"
                :value="$selectedBrandId"
                placeholder="Pilih Merek Bisnis..."
            />
        </div>

        {{-- Pilihan Produk --}}
        <div class="lg:col-span-4 xl:col-span-5 space-y-1.5">
            <label class="block text-xs font-semibold text-slate-700">
                Pilih Produk
            </label>
            @php
                $productOptions = [];
                foreach ($products as $p) {
                    $productOptions[$p->id] = $p->nama;
                }
            @endphp
            <x-custom-select
                name="product_id"
                id="filter-product-id"
                :options="$productOptions"
                :value="$selectedProductId"
                placeholder="Pilih Produk..."
            />
        </div>

        {{-- Tombol Tampilkan --}}
        <div class="sm:col-span-2 lg:col-span-4 xl:col-span-3">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 bg-[#1D2F8C] hover:bg-blue-900 text-white rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap shrink-0 shadow-2xs transition-all cursor-pointer"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span>Tampilkan Tahapan</span>
            </button>
        </div>
    </form>
</div>
