@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman Sederhana" class="flex gap-2 items-center justify-between pt-2">
        @if ($paginator->onFirstPage())
            <span class="h-9 px-3.5 inline-flex items-center justify-center text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl select-none">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="h-9 px-3.5 inline-flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl hover:text-[#1D2F8C] hover:bg-slate-50 transition-colors shadow-2xs">
                Sebelumnya
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="h-9 px-3.5 inline-flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl hover:text-[#1D2F8C] hover:bg-slate-50 transition-colors shadow-2xs">
                Berikutnya
            </a>
        @else
            <span class="h-9 px-3.5 inline-flex items-center justify-center text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 cursor-not-allowed rounded-xl select-none">
                Berikutnya
            </span>
        @endif
    </nav>
@endif
