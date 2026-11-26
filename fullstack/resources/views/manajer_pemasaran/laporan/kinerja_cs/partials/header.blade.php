<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1 pb-1">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ __('marketing_pipeline.performance_title') }}
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B] max-w-none leading-normal">
            {{ __('marketing_pipeline.performance_desc') }}
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a
            href="{{ route('manajer_pemasaran.laporan.kinerja_cs.export', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] rounded-lg shadow-xs transition-colors cursor-pointer"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            {{ __('marketing_pipeline.export_csv') }}
        </a>
    </div>
</div>
