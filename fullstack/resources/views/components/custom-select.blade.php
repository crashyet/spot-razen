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
    
    // Temukan label yang terpilih
    $selectedLabel = $placeholder;
    $hasSelected = false;
    foreach ($options as $optVal => $optLabel) {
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
        class="custom-select-trigger w-full flex items-center justify-between gap-2 px-3 py-2 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] hover:border-[#1D2F8C] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] transition-all shadow-2xs text-left cursor-pointer disabled:bg-slate-50 disabled:text-slate-400 disabled:cursor-not-allowed"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $id }}-listbox"
        aria-label="{{ $placeholder }}"
        {{ $disabled ? 'disabled' : '' }}
    >
        <span class="custom-select-display-text truncate {{ $hasSelected ? 'text-[#0F172A] font-medium' : 'text-[#94A3B8]' }}">
            {{ $selectedLabel }}
        </span>
        <svg class="custom-select-chevron w-4 h-4 text-[#64748B] shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Panel Menu Pilihan Kustom (Muncul di atas / di bawah, dengan shadow dan border halus) --}}
    <div
        id="{{ $id }}-listbox"
        class="custom-select-dropdown hidden absolute left-0 right-0 z-50 mt-1 bg-white border border-[#E2E8F0] rounded-xl shadow-lg max-h-56 overflow-y-auto p-1.5 space-y-0.5 focus:outline-none"
        role="listbox"
        aria-labelledby="{{ $id }}-trigger"
        tabindex="-1"
    >
        @if(!$required && $placeholder)
            <div
                id="{{ $id }}-opt-default"
                class="custom-select-item px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#64748B] flex items-center justify-between focus:bg-[#EAF0FF] focus:text-[#1D2F8C] focus:outline-none"
                role="option"
                data-value=""
                tabindex="-1"
                aria-selected="{{ $selectedVal === '' ? 'true' : 'false' }}"
            >
                <span>{{ $placeholder }}</span>
                @if($selectedVal === '')
                    <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                @endif
            </div>
        @endif

        @foreach($options as $optVal => $optLabel)
            @php $isSelected = (string)$optVal === $selectedVal && $selectedVal !== ''; @endphp
            <div
                id="{{ $id }}-opt-{{ $loop->index }}"
                class="custom-select-item px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors hover:bg-[#EAF0FF] hover:text-[#1D2F8C] flex items-center justify-between focus:bg-[#EAF0FF] focus:text-[#1D2F8C] focus:outline-none {{ $isSelected ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#0F172A]' }}"
                role="option"
                data-value="{{ $optVal }}"
                tabindex="-1"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
            >
                <span class="truncate">{{ $optLabel }}</span>
                @if($isSelected)
                    <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                @endif
            </div>
        @endforeach
    </div>
</div>
