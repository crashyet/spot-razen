@php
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($b['items'] as $img)
                <div class="group relative overflow-hidden rounded-2xl border shadow-xs {{ $isDark ? 'border-white/15 bg-white/5' : 'border-slate-200 bg-slate-100' }}">
                    <img src="{{ $img['url'] ?? '/images/branding/razenflow_simbol_transparan.png' }}" alt="{{ $img['keterangan'] ?? 'Galeri Foto' }}" loading="lazy" decoding="async" class="w-full h-48 sm:h-56 object-cover transition-transform duration-300 group-hover:scale-105">
                    @if (!empty($img['keterangan']))
                        <div class="p-3 bg-black/60 backdrop-blur-xs text-white text-xs text-left absolute bottom-0 inset-x-0">
                            {{ $img['keterangan'] }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

