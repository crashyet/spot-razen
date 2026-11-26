{{-- Komponen Menu Induk Accordion Bertingkat dengan Submenu --}}
@props([
    'id',
    'label',
    'items' => [],
])

@php
    $isAnyActive = false;
    foreach ($items as $item) {
        $isActive = isset($item['isActive'])
            ? (bool) $item['isActive']
            : (isset($item['activePatterns']) ? request()->routeIs($item['activePatterns']) : (isset($item['route']) ? request()->routeIs($item['route'] . '*') : false));
        if ($isActive) {
            $isAnyActive = true;
            break;
        }
    }
@endphp

<div class="sidebar-accordion-group">
    {{-- Tombol Menu Utama dengan Chevron --}}
    <button
        type="button"
        class="sidebar-accordion-btn sidebar-nav-item has-tooltip flex items-center justify-between w-full px-2.5 py-2.5 rounded-xl text-[14px] leading-snug transition-colors cursor-pointer {{ $isAnyActive ? 'bg-[#EAF0FF]/60 text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-medium' }}"
        data-tooltip="{{ $label }}"
        title="{{ $label }}"
        aria-expanded="{{ $isAnyActive ? 'true' : 'false' }}"
        aria-controls="submenu-{{ $id }}"
    >
        <span class="flex items-center gap-2.5 min-w-0">
            {{ $slot }}
            <span class="sidebar-text font-medium break-words leading-tight">{{ $label }}</span>
        </span>
        <svg class="sidebar-accordion-chevron h-4 w-4 shrink-0 transition-transform duration-200 text-[#94A3B8] ml-1.5 {{ $isAnyActive ? 'rotate-180 text-[#1D2F8C]' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Daftar Submenu Bertingkat --}}
    <div
        id="submenu-{{ $id }}"
        class="sidebar-submenu {{ $isAnyActive ? '' : 'hidden' }} pl-7 pr-1 py-1 space-y-1"
    >
        @foreach($items as $item)
            @php
                $activePatterns = $item['activePatterns'] ?? (isset($item['route']) ? [$item['route'] . '*'] : []);
                $isActive = isset($item['isActive'])
                    ? (bool) $item['isActive']
                    : (isset($item['activePatterns']) ? request()->routeIs($item['activePatterns']) : (isset($item['route']) ? request()->routeIs($item['route'] . '*') : false));
                $url = isset($item['url']) ? $item['url'] : (isset($item['route']) ? route($item['route'], $item['params'] ?? []) : '#');
            @endphp
            <a
                href="{{ $url }}"
                class="sidebar-subnav-item flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-[14px] leading-snug transition-colors {{ $isActive ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 font-normal' }}"
                data-active="{{ $isActive ? 'true' : 'false' }}"
            >
                <span class="h-1.5 w-1.5 rounded-full shrink-0 {{ $isActive ? 'bg-[#1D2F8C]' : 'bg-[#CBD5E1]' }}" aria-hidden="true"></span>
                <span class="break-words leading-tight">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>

