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
            @foreach ($b['items'] as $testi)
                <div class="p-6 rounded-2xl border shadow-xs flex flex-col justify-between space-y-4 {{ $cardBg }}">
                    <div class="space-y-3">
                        <div class="flex items-center gap-1 text-amber-400">
                            @for ($i = 0; $i < ($testi['rating'] ?? 5); $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm leading-relaxed italic">
                            &ldquo;{{ $testi['pesan'] ?? '' }}&rdquo;
                        </p>
                    </div>

                    <div class="pt-3 border-t {{ $isDark ? 'border-white/10' : 'border-slate-100' }}">
                        <h4 class="font-bold text-xs sm:text-sm">{{ $testi['nama'] ?? 'Klien' }}</h4>
                        <p class="text-[11px] {{ $textMuted }}">{{ $testi['jabatan'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

