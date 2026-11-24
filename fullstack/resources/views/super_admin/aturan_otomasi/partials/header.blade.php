<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('modules.automation.title') }}</h1>
        <p class="text-sm text-slate-500 mt-1">
            {{ __('modules.automation.subtitle') }}
        </p>
    </div>
    <div class="flex items-center gap-3">
        <button
            type="button"
            data-modal-open="modal-tambah-aturan"
            class="w-fit inline-flex items-center gap-2 h-10 px-4 rounded-xl text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#15236b] transition-colors shadow-xs shrink-0 whitespace-nowrap cursor-pointer"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.automation.add_rule') }}</span>
        </button>
    </div>
</div>
