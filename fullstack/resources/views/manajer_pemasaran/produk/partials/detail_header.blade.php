@php
    $backRoute = request('from') === 'active_products'
        ? route('manajer_pemasaran.produk.index', ['status' => 'active'])
        : route('manajer_pemasaran.produk.index');
@endphp

{{-- Header Detail Master Produk: Identitas di Kiri, Edit Produk & Kembali di Kanan --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div class="space-y-1">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $produk->name }}
        </h2>
        <p class="text-xs sm:text-sm text-[#64748B]">
            {{ __('marketing_products.owning_brand') }}: <span class="font-semibold text-[#0F172A]">{{ $produk->brand->name ?? '—' }}</span>
            <span class="mx-1.5 text-slate-300">|</span>
            {{ __('marketing_products.product_type') }}: <span class="font-semibold text-[#0F172A]">{{ $produk->productType->name ?? '—' }}</span>
        </p>
    </div>

    {{-- Kanan Atas: Edit Produk | Kembali --}}
    <div class="flex items-center gap-2 shrink-0">
        {{-- Edit Produk (Primary) --}}
        <button
            type="button"
            data-modal-open="modal-ubah-master-produk-{{ $produk->slug }}"
            class="h-9 px-4 inline-flex items-center justify-center gap-1.5 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer whitespace-nowrap"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>{{ __('marketing_products.edit_product') }}</span>
        </button>

        {{-- Tombol Kembali (Secondary, teks saja tanpa ikon) --}}
        <a
            href="{{ $backRoute }}"
            class="h-9 px-4 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>
</div>
