{{-- Header Manajemen Template Pemasaran --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $title ?? 'Template Pemasaran' }}
        </h1>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $subtitle ?? 'Kelola template landing page, seksi proposal, dan naskah komunikasi.' }}
        </p>
    </div>
    @if(isset($modalTarget) || isset($aiModalTarget))
        <div class="flex flex-wrap items-center gap-2">
            @if(isset($aiModalTarget))
                <button
                    type="button"
                    data-modal-open="{{ $aiModalTarget }}"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-xs cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>{{ $aiActionLabel ?? 'Buat Otomatis dengan AI' }}</span>
                </button>
            @endif
            @if(isset($modalTarget))
                <button
                    type="button"
                    data-modal-open="{{ $modalTarget }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors shadow-xs cursor-pointer"
                >
                    {{ $actionLabel ?? 'Buat Template' }}
                </button>
            @endif
        </div>
    @elseif(isset($actionRoute))
        <div>
            <a
                href="{{ $actionRoute }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors shadow-xs"
            >
                {{ $actionLabel ?? 'Kembali' }}
            </a>
        </div>
    @endif
</div>
