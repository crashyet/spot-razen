@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3">
        {{-- Informasi Jumlah Data Dwibahasa (ID/EN) --}}
        <div class="text-xs text-slate-500 font-medium">
            @if ($paginator->firstItem())
                {{ __('pagination.showing') }} <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}</span>{{ __('pagination.to') }}<span class="font-semibold text-slate-800">{{ $paginator->lastItem() }}</span> {{ __('pagination.of') }} <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span> {{ __('pagination.results') }}
            @else
                {{ __('pagination.showing') }} <span class="font-semibold text-slate-800">{{ $paginator->count() }}</span> {{ __('pagination.results') }}
            @endif
        </div>

        {{-- Kontrol Navigasi Angka & Arah --}}
        <div class="flex items-center gap-1.5 self-center sm:self-auto">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="h-9 w-9 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed select-none" aria-disabled="true" aria-label="Sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="h-9 w-9 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-[#1D2F8C] hover:bg-slate-50 hover:border-slate-300 transition-colors shadow-2xs" aria-label="Sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @endif

            {{-- Elemen Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Separator Titik-titik --}}
                @if (is_string($element))
                    <span class="h-9 min-w-9 px-2 inline-flex items-center justify-center text-xs font-semibold text-slate-400 select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Nomor Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="h-9 min-w-9 px-2.5 inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white text-xs font-bold shadow-xs select-none" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="h-9 min-w-9 px-2.5 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:text-[#1D2F8C] hover:bg-slate-50 hover:border-slate-300 text-xs font-semibold transition-colors shadow-2xs" aria-label="Halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="h-9 w-9 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-[#1D2F8C] hover:bg-slate-50 hover:border-slate-300 transition-colors shadow-2xs" aria-label="Berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <span class="h-9 w-9 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed select-none" aria-disabled="true" aria-label="Berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@elseif ($paginator->total() > 0)
    <div class="flex items-center justify-between pt-3 text-xs text-slate-500 font-medium">
        <div>
            Menampilkan <span class="font-semibold text-slate-800">1</span>–<span class="font-semibold text-slate-800">{{ $paginator->total() }}</span> dari <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span> data
        </div>
    </div>
@endif
