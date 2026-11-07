@php
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
    $headingClass = $isDark ? 'text-white' : 'text-slate-900';
    $btnPrimary = $isDark ? 'bg-white text-[#1D2F8C] hover:bg-slate-100' : 'bg-[#1D2F8C] text-white hover:bg-[#17266F]';
    $btnSecondary = $isDark ? 'border border-white/60 text-white hover:bg-white/10' : 'border border-slate-300 text-slate-700 hover:bg-slate-100';
@endphp

<div class="space-y-6">
    @php
        $badgeText = !empty($b['badge_teks']) ? $b['badge_teks'] : 'Sorotan Utama';
    @endphp
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $isDark ? 'bg-white/20 text-white' : 'bg-[#EAF0FF] text-[#1D2F8C]' }}">
        {{ $badgeText }}
    </span>

    @if (!empty($b['judul']))
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight {{ $headingClass }} max-w-3xl mx-auto">
            {{ $b['judul'] }}
        </h1>
    @endif

    @if (!empty($b['konten']))
        <p class="text-sm sm:text-base leading-relaxed max-w-2xl mx-auto {{ $textMuted }} whitespace-pre-line">
            {{ $b['konten'] }}
        </p>
    @endif

    @if (!empty($b['teks_tombol']) || !empty($b['teks_tombol_sekunder']))
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            @if (!empty($b['teks_tombol']))
                <a href="{{ $b['tautan_tombol'] }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-xs sm:text-sm shadow-md transition-all {{ $btnPrimary }}">
                    {{ $b['teks_tombol'] }}
                </a>
            @endif
            @if (!empty($b['teks_tombol_sekunder']))
                <a href="{{ $b['tautan_tombol_sekunder'] }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl font-semibold text-xs sm:text-sm transition-all {{ $btnSecondary }}">
                    {{ $b['teks_tombol_sekunder'] }}
                </a>
            @endif
        </div>
    @endif

    @if (!empty($b['media_url']))
        <div class="pt-6 max-w-3xl mx-auto">
            <img src="{{ $b['media_url'] }}" alt="{{ $b['judul'] }}" loading="eager" fetchpriority="high" decoding="async" class="w-full h-auto max-h-[380px] object-cover rounded-2xl shadow-lg border {{ $isDark ? 'border-white/10' : 'border-slate-200' }}">
        </div>
    @endif
</div>
