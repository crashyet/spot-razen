@php
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
    $detailsBg = $isDark ? 'bg-white/10 border-white/15 text-white' : 'bg-white border-slate-200 text-slate-900';
@endphp

<div class="space-y-8 max-w-3xl mx-auto">
    <div class="space-y-2 text-center">
        @if (!empty($b['judul']))
            <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight {{ $isDark ? 'text-white' : 'text-slate-900' }}">
                {{ $b['judul'] }}
            </h2>
        @endif
        @if (!empty($b['konten']))
            <p class="text-xs sm:text-sm {{ $textMuted }} leading-relaxed">
                {{ $b['konten'] }}
            </p>
        @endif
    </div>

    @if (!empty($b['items']))
        <div class="space-y-3 text-left">
            @foreach ($b['items'] as $faq)
                <details class="group rounded-2xl border shadow-2xs overflow-hidden transition-all {{ $detailsBg }}">
                    <summary class="flex items-center justify-between p-4 sm:p-5 font-bold text-xs sm:text-sm cursor-pointer list-none select-none hover:opacity-90">
                        <span>{{ $faq['pertanyaan'] ?? '' }}</span>
                        <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-1 text-xs sm:text-sm leading-relaxed border-t {{ $isDark ? 'border-white/10 text-slate-200' : 'border-slate-100 text-slate-600' }}">
                        {{ $faq['jawaban'] ?? '' }}
                    </div>
                </details>
            @endforeach
        </div>
    @endif
</div>

