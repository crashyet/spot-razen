{{-- Header halaman varian produk dan tombol tambah varian baru --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ __('dashboard.variant_list_title') }}
        </h2>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">
            {{ $product->name }} — {{ __('dashboard.owning_brand') }}: <span class="font-semibold text-[#0F172A]">{{ $product->brand->name ?? '—' }}</span>
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button
            type="button"
            data-modal-open="modal-tambah-varian"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('dashboard.add_new_variant') }}</span>
        </button>
        <a
            href="{{ route('manajer_pemasaran.produk.show', $product) }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>
</div>
