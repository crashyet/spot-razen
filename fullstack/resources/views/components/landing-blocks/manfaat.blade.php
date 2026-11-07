@php
    $cardBg = $isDark ? 'bg-white/10 border-white/15 text-white' : 'bg-white border-slate-200 text-slate-900';
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
@endphp

<div class="space-y-8">
    <div class="space-y-2 max-w-2xl mx-auto">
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 text-left">
            @foreach ($b['items'] as $item)
                <div class="p-5 rounded-2xl border shadow-xs transition-transform hover:-translate-y-0.5 {{ $cardBg }}">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3 {{ $isDark ? 'bg-white/20 text-white' : 'bg-[#EAF0FF] text-[#1D2F8C]' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base mb-1.5">{{ $item['judul'] ?? 'Keunggulan' }}</h3>
                    <p class="text-xs leading-relaxed {{ $textMuted }}">{{ $item['deskripsi'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>

