{{-- Header Manajemen Aset Merek --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $title ?? __('modules.content.assets_title') }}
        </h1>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $subtitle ?? __('modules.content.assets_subtitle') }}
        </p>
    </div>
    @if(isset($actionRoute) || isset($modalTarget))
        <div>
            <button
                type="button"
                data-modal-open="{{ $modalTarget ?? 'modal-tambah-aset-merek' }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ $actionLabel ?? __('modules.content.add_asset') }}</span>
            </button>
        </div>
    @endif
</div>
