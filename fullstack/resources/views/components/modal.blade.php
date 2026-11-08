@props([
    'id',
    'title',
    'description' => null,
    'size' => '2xl',
    'static' => false,
    'autoOpen' => false,
])

@php
    $sizeClasses = match($size) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
        default => 'max-w-2xl',
    };
    $shouldAutoOpen = (bool) ($autoOpen || ($errors->any() && isset($id) && $id === 'modal-checkout-produk'));
@endphp

{{-- Komponen modal dialog terpadu dengan latar belakang blur --}}
<div
    id="{{ $id }}"
    class="app-modal fixed inset-0 z-50 {{ $shouldAutoOpen ? 'flex' : 'hidden' }} items-center justify-center p-3 sm:p-4 md:p-6 bg-slate-900/40 backdrop-blur-xs text-left"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    tabindex="-1"
    @if ($static) data-backdrop="static" @endif
    @if ($shouldAutoOpen) data-auto-open="true" @endif
>
    {{-- Kartu dialog modal di tengah layar --}}
    <div class="relative w-full {{ $sizeClasses }} bg-white dark:bg-[#0E172B] rounded-2xl border border-[#E2E8F0] dark:border-slate-800 shadow-xl flex flex-col max-h-[90dvh] overflow-hidden my-auto transform transition-all duration-200">
        
        {{-- Header modal tetap di atas --}}
        <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-[#E2E8F0] dark:border-slate-800 bg-white dark:bg-[#0E172B] shrink-0">
            <div>
                <h3 id="{{ $id }}-title" class="text-base sm:text-lg font-bold text-[#0F172A] dark:text-white tracking-tight">
                    {{ $title }}
                </h3>
                @if ($description)
                    <p class="text-xs text-[#64748B] dark:text-slate-400 mt-0.5 leading-relaxed">
                        {{ $description }}
                    </p>
                @endif
            </div>
            <button
                type="button"
                data-modal-close="{{ $id }}"
                class="rounded-lg p-1.5 text-[#64748B] dark:text-slate-400 hover:text-[#0F172A] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                aria-label="Tutup modal"
            >
                <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        {{-- Konten formulir modal dapat digulir vertikal --}}
        <div class="p-5 sm:p-6 overflow-y-auto flex-1 text-slate-800 dark:text-slate-200">
            {{ $slot }}
        </div>

        {{-- Footer aksi modal opsional --}}
        @if (isset($footer))
            <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-[#E2E8F0] dark:border-slate-800 bg-[#F8FAFC] dark:bg-slate-900 shrink-0">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
