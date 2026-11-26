{{-- Header halaman varian produk dan tombol tambah varian baru --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div>
        <div class="flex items-center gap-2">
            <a href="{{ route('manajer_pemasaran.produk.show', $product) }}" class="inline-flex items-center gap-1 text-xs text-[#1D2F8C] hover:underline font-semibold">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>{{ __('dashboard.back_to_product_detail') }}</span>
            </a>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A] mt-1">
            {{ __('dashboard.variant_list_title') }}: {{ $product->name }}
        </h2>
        <p class="text-xs sm:text-sm text-[#64748B]">
            {{ __('dashboard.owning_brand') }}: <span class="font-semibold text-[#0F172A]">{{ $product->brand->name ?? '—' }}</span> | {{ __('dashboard.variant_subtitle') }}
        </p>
    </div>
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
</div>
