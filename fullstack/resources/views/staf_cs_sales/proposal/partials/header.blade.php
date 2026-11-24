{{-- Header Halaman Proposal Solusi --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ __('modules.sales.proposal_header') }}</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ __('modules.sales.proposal_header_sub') }}</p>
    </div>
    <div class="flex items-center gap-3">
        <button
            type="button"
            data-modal-open="modal-proposal-massal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E2E8F0] hover:bg-slate-50 text-[#1D2F8C] text-xs sm:text-sm font-semibold transition-colors shadow-2xs cursor-pointer"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span>{{ __('modules.sales.bulk_segment_proposal') }}</span>
        </button>

        <button
            type="button"
            data-modal-open="modal-tambah-proposal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs cursor-pointer"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.sales.create_new_proposal') }}</span>
        </button>
    </div>
</div>
