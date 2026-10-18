{{-- Header Manajemen Template Pemasaran --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $title ?? 'Template Pemasaran' }}
        </h1>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $subtitle ?? 'Kelola template landing page, seksi proposal, dan naskah komunikasi multi-brand.' }}
        </p>
    </div>
    @if(isset($modalTarget))
        <div>
            <button
                type="button"
                data-modal-open="{{ $modalTarget }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                {{ $actionLabel ?? 'Buat Template' }}
            </button>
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
