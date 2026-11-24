@php
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
    $btnClass = $isDark ? 'bg-white text-[#1D2F8C] hover:bg-slate-100' : 'bg-[#1D2F8C] text-white hover:bg-[#17266F]';
    $targetUrl = !empty($b['tautan_tombol']) ? $b['tautan_tombol'] : (($template && $template->product) ? route('landing.produk.show', $template->product->slug) : route('landing') . '#hubungi-kami');
    $btnLabel = !empty($b['teks_tombol']) ? $b['teks_tombol'] : ($template->ajakan_bertindak ?? 'Daftar Sekarang');
@endphp

<div class="space-y-6 max-w-2xl mx-auto py-4">
    @if (!empty($b['judul']))
        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight {{ $isDark ? 'text-white' : 'text-slate-900' }}">
            {{ $b['judul'] }}
        </h2>
    @endif

    @if (!empty($b['konten']))
        <p class="text-sm sm:text-base leading-relaxed {{ $textMuted }} whitespace-pre-line">
            {{ $b['konten'] }}
        </p>
    @endif

    <div class="pt-2 space-y-3">
        <a href="{{ $targetUrl }}" class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all {{ $btnClass }}">
            {{ $btnLabel }}
        </a>
        @if (!empty($b['teks_sekunder']))
            <p class="text-[11px] sm:text-xs {{ $textMuted }} block">
                {{ $b['teks_sekunder'] }}
            </p>
        @endif
    </div>
</div>

