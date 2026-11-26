@props([
    'name',
    'id' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih salah satu...',
    'required' => false,
    'disabled' => false,
    'size' => 'md',
])

@php
    $id = $id ?? 'custom-select-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', $name) . '-' . substr(md5($name . rand()), 0, 4);
    $selectedVal = (string) old($name, $value ?? '');
    
    // Normalisasi options agar mendukung format key => value maupun [['value' => ..., 'label' => ...]]
    $normalizedOptions = [];
    foreach ($options as $k => $v) {
        if (is_array($v) && array_key_exists('value', $v) && array_key_exists('label', $v)) {
            $normalizedOptions[(string)$v['value']] = (string)$v['label'];
        } else {
            $normalizedOptions[(string)$k] = (string)$v;
        }
    }

    // Temukan label yang terpilih
    $selectedLabel = $placeholder;
    $hasSelected = false;
    foreach ($normalizedOptions as $optVal => $optLabel) {
        if ((string)$optVal === $selectedVal && $selectedVal !== '') {
            $selectedLabel = $optLabel;
            $hasSelected = true;
            break;
        }
    }
@endphp

<div
    class="custom-select-container relative w-full"
    id="{{ $id }}-container"
    data-disabled="{{ $disabled ? 'true' : 'false' }}"
>
    {{-- Input tersembunyi yang terintegrasi dengan validasi dan pengiriman formulir Laravel --}}
    <input
        type="hidden"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $selectedVal }}"
        {{ $required ? 'required' : '' }}
        class="custom-select-input"
    >

    {{-- Tombol Pemicu Dropdown Bergaya Smart Service --}}
    <button
        type="button"
        id="{{ $id }}-trigger"
        class="custom-select-trigger relative w-full h-10 flex items-center pl-3.5 pr-8 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-xl hover:border-[#CBD5E1] focus:outline-none focus:border-[#94A3B8] focus:ring-2 focus:ring-slate-100 transition-colors shadow-2xs text-left cursor-pointer disabled:bg-slate-50 disabled:text-slate-400 disabled:cursor-not-allowed"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $id }}-listbox"
        aria-label="{{ $hasSelected ? $selectedLabel : $placeholder }}"
        title="{{ $hasSelected ? $selectedLabel : $placeholder }}"
        {{ $disabled ? 'disabled' : '' }}
    >
        <span class="custom-select-display-text truncate pr-1 {{ $hasSelected ? 'text-[#0F172A] font-medium' : 'text-[#94A3B8]' }}" data-placeholder="{{ $placeholder }}">
            {{ $selectedLabel }}
        </span>
        <svg class="custom-select-chevron absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#64748B] pointer-events-none transition-transform duration-200 ease-in-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Panel Menu Pilihan Kustom: Lebar dinamis mengikuti konten terpanjang (min-w-full w-max), teks pilihan tidak terpotong --}}
    <div
        id="{{ $id }}-listbox"
        class="custom-select-dropdown hidden absolute left-0 z-50 mt-1 min-w-full w-max max-w-[calc(100vw-2rem)] sm:max-w-md bg-white border border-[#E2E8F0] rounded-xl shadow-xl max-h-60 overflow-y-auto p-1.5 space-y-1 focus:outline-none"
        role="listbox"
        aria-labelledby="{{ $id }}-trigger"
        tabindex="-1"
    >
        @if(!$required && $placeholder)
            @php $isDefaultSelected = ($selectedVal === ''); @endphp
            <div
                id="{{ $id }}-opt-default"
                class="custom-select-item min-h-10 py-2 px-3 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center focus:outline-none {{ $isDefaultSelected ? 'bg-slate-100 text-[#94A3B8] font-medium' : 'text-[#94A3B8] hover:bg-[#F8FAFC] hover:text-[#64748B]' }}"
                role="option"
                data-value=""
                tabindex="-1"
                aria-selected="{{ $isDefaultSelected ? 'true' : 'false' }}"
            >
                <span class="custom-select-check-slot w-5 h-5 mr-2.5 shrink-0 flex items-center justify-center text-[#94A3B8]">
                    @if($isDefaultSelected)
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                </span>
                <span class="custom-select-item-text whitespace-normal sm:whitespace-nowrap break-words pr-2">{{ $placeholder }}</span>
            </div>
        @endif

        @foreach($normalizedOptions as $optVal => $optLabel)
            @php $isSelected = (string)$optVal === $selectedVal && $selectedVal !== ''; @endphp
            <div
                id="{{ $id }}-opt-{{ $loop->index }}"
                class="custom-select-item min-h-10 py-2 px-3 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center focus:outline-none {{ $isSelected ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#0F172A] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}"
                role="option"
                data-value="{{ $optVal }}"
                tabindex="-1"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
            >
                <span class="custom-select-check-slot w-5 h-5 mr-2.5 shrink-0 flex items-center justify-center text-[#1D2F8C]">
                    @if($isSelected)
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                </span>
                <span class="custom-select-item-text whitespace-normal sm:whitespace-nowrap break-words pr-2">{{ $optLabel }}</span>
            </div>
        @endforeach
    </div>
</div>
