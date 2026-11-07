@props([
    'block' => [],
    'template' => null,
])

@php
    $b = \App\Support\BlockContentParser::normalize($block, $template?->product ?? null);
    $tipe = $b['tipe'] ?? 'hero';
    $gaya = $b['gaya'] ?? [];

    $bgClass = match ($gaya['warna_latar'] ?? 'putih') {
        'abu' => 'bg-slate-50 text-slate-900 border-b border-slate-200',
        'biru_muda' => 'bg-[#F0F5FF] text-slate-900 border-b border-blue-100',
        'navy' => 'bg-[#1D2F8C] text-white border-b border-[#17266F]',
        'gelap' => 'bg-slate-900 text-white border-b border-slate-800',
        default => 'bg-white text-slate-900 border-b border-slate-100',
    };

    $spasiClass = match ($gaya['spasi'] ?? 'normal') {
        'rapat' => 'py-8 px-4 sm:px-6',
        'longgar' => 'py-20 px-4 sm:px-8',
        default => 'py-14 px-4 sm:px-6',
    };

    $alignClass = ($gaya['perataan'] ?? 'tengah') === 'kiri' ? 'text-left' : 'text-center mx-auto';
    $isDarkBg = in_array($gaya['warna_latar'] ?? 'putih', ['navy', 'gelap'], true);
@endphp

<section id="{{ $b['id'] }}" class="relative w-full {{ $bgClass }} {{ $spasiClass }} transition-colors">
    <div class="max-w-5xl mx-auto {{ $alignClass }} space-y-6">
        @if ($tipe === 'hero')
            @include('components.landing-blocks.hero', ['b' => $b, 'isDark' => $isDarkBg, 'template' => $template])
        @elseif ($tipe === 'manfaat')
            @include('components.landing-blocks.manfaat', ['b' => $b, 'isDark' => $isDarkBg])
        @elseif ($tipe === 'galeri')
            @include('components.landing-blocks.galeri', ['b' => $b, 'isDark' => $isDarkBg])
        @elseif ($tipe === 'testimoni')
            @include('components.landing-blocks.testimoni', ['b' => $b, 'isDark' => $isDarkBg])
        @elseif ($tipe === 'harga')
            @include('components.landing-blocks.harga', ['b' => $b, 'isDark' => $isDarkBg, 'template' => $template])
        @elseif ($tipe === 'faq')
            @include('components.landing-blocks.faq', ['b' => $b, 'isDark' => $isDarkBg])
        @elseif ($tipe === 'hitung_mundur')
            @include('components.landing-blocks.hitung-mundur', ['b' => $b, 'isDark' => $isDarkBg])
        @elseif ($tipe === 'cta')
            @include('components.landing-blocks.cta', ['b' => $b, 'isDark' => $isDarkBg, 'template' => $template])
        @endif
    </div>
</section>

