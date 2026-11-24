{{-- Komponen tombol reset filter/pencarian UI berbasis ikon SVG --}}
@props([
    'href' => null,
    'type' => 'button',
    'title' => null,
    'label' => null,
    'class' => '',
])

@php
    $title = $title ?? __('dashboard.reset_filter');
    $label = $label ?? __('dashboard.reset_filter');
    $baseClasses = 'h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1 cursor-pointer';
    $mergedClasses = trim($baseClasses . ' ' . $class);
@endphp

@if($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $mergedClasses, 'title' => $title, 'aria-label' => $label]) }}
    >
        <svg class="w-4.5 h-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        <span class="sr-only">{{ $label }}</span>
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $mergedClasses, 'title' => $title, 'aria-label' => $label]) }}
    >
        <svg class="w-4.5 h-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        <span class="sr-only">{{ $label }}</span>
    </button>
@endif

