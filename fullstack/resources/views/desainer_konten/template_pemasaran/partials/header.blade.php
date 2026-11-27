{{-- Header Manajemen Template Pemasaran --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $title ?? __('modules.content.templates_title') }}
        </h1>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $subtitle ?? __('modules.content.templates_subtitle') }}
        </p>
    </div>
    @if(isset($modalTarget) || isset($aiModalTarget))
        <div class="flex flex-wrap items-center gap-2">
            @if(isset($aiModalTarget))
                <button
                    type="button"
                    data-modal-open="{{ $aiModalTarget }}"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors shadow-xs cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>{{ $aiActionLabel ?? 'AI Generator' }}</span>
                </button>
            @endif
            @if(isset($modalTarget))
                <button
                    type="button"
                    data-modal-open="{{ $modalTarget }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors shadow-xs cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>{{ $actionLabel ?? __('modules.content.add_template') }}</span>
                </button>
            @endif
        </div>
    @elseif(isset($actionRoute))
        <div>
            <a
                href="{{ $actionRoute }}"
                class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                Kembali
            </a>
        </div>
    @endif
</div>
