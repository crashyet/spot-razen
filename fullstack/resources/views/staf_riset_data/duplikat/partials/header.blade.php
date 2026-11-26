{{-- Header judul halaman peninjauan kandidat prospek duplikat --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            {{ __('modules.research.duplicate_header') }}
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            {{ __('modules.research.duplicate_header_sub') }}
        </p>
    </div>
    <div>
        <a
            href="{{ route('staf_riset_data.lead.index') }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>
</div>
