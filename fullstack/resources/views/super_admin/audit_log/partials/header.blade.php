{{-- Header judul halaman dan status append-only audit log --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
            {{ __('dashboard.title') }}
        </h2>
        <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
            {{ __('dashboard.subtitle') }}
        </p>
    </div>
    <div
        class="w-fit inline-flex items-center gap-2 text-xs text-[#64748B] bg-white border border-[#E2E8F0] px-3 py-1.5 rounded-lg shadow-xs self-start sm:self-auto cursor-help"
        title="{{ __('dashboard.append_only_tooltip') }}"
    >
        <span class="h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
        <span class="font-medium text-[#0F172A] whitespace-nowrap">{{ __('dashboard.append_only_badge') }}</span>
    </div>
</div>
