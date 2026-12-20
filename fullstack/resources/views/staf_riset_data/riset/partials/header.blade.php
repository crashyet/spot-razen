{{-- Header Halaman Riset Prospek --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ __('modules.research.research_header') }}</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">{{ __('modules.research.research_header_sub') }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <button
            type="button"
            data-modal-open="modal-riset-ai"
            class="h-10 px-4 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-[#1D2F8C] border border-[#1D2F8C]/20 text-xs sm:text-sm font-semibold shadow-2xs transition-colors cursor-pointer whitespace-nowrap"
        >
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span>Riset Otomatis AI</span>
        </button>
        <button
            type="button"
            data-modal-open="modal-tambah-riset"
            class="h-10 px-4 inline-flex items-center justify-center gap-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors cursor-pointer whitespace-nowrap self-start sm:self-auto"
        >
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.research.start_new_research') }}</span>
        </button>
    </div>
</div>
