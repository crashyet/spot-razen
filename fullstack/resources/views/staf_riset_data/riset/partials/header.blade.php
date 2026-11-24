{{-- Header Halaman Riset Prospek --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ __('modules.research.research_header') }}</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ __('modules.research.research_header_sub') }}</p>
    </div>
    <div class="flex items-center gap-2.5">
        <button
            type="button"
            data-modal-open="modal-tambah-riset"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.research.start_new_research') }}</span>
        </button>
    </div>
</div>
