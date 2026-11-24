{{-- Header judul halaman dan tombol tambah tipe produk --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            {{ __('dashboard.product_types_title') }}
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            {{ __('dashboard.product_types_subtitle') }}
        </p>
    </div>
    <div class="shrink-0">
        <button
            type="button"
            data-modal-open="modal-tambah-tipe-produk"
            class="w-fit inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer whitespace-nowrap"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('dashboard.add_product_type') }}</span>
        </button>
    </div>
</div>
