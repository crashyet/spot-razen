@php
    $isActiveView = request('status') === 'active';
@endphp
{{-- Header judul halaman dan tombol tambah master produk --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $isActiveView ? __('marketing_products.active_products_title') : __('marketing_products.master_products_title') }}
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $isActiveView ? __('marketing_products.active_products_subtitle') : __('marketing_products.master_products_subtitle') }}
        </p>
    </div>
    <button
        type="button"
        data-modal-open="modal-tambah-master-produk"
        class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer shrink-0"
    >
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>{{ __('marketing_products.add_product') }}</span>
    </button>
</div>
