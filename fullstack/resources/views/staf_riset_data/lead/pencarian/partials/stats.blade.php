{{-- Kartu Ringkasan & Kuota Penyedia --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {{-- Antrean Calon Lead --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 shadow-xs flex items-start justify-between">
        <div>
            <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider leading-none">{{ __('leads.stat_queue') }}</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-1.5 leading-tight">{{ number_format($totalPending) }}</p>
            <p class="text-xs text-[#64748B] mt-0.5 leading-tight">{{ __('leads.stat_queue_sub') }}</p>
        </div>
        <div class="h-9 w-9 rounded-lg bg-[#EAF0FF] border border-[#CBD5E1]/40 flex items-center justify-center text-[#1D2F8C] shrink-0">
            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
    </div>

    {{-- Total Telah Diimpor --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 shadow-xs flex items-start justify-between">
        <div>
            <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider leading-none">{{ __('leads.stat_imported') }}</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-1.5 leading-tight">{{ number_format($totalImported) }}</p>
            <p class="text-xs text-[#64748B] mt-0.5 leading-tight">{{ __('leads.stat_imported_sub') }}</p>
        </div>
        <div class="h-9 w-9 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-600 shrink-0">
            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>

    {{-- Status Kuota Penyedia --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 shadow-xs">
        <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider leading-none mb-2">{{ __('leads.stat_quota') }}</p>
        <div class="space-y-1.5">
            @forelse ($providers as $prov)
                <div class="flex items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="font-medium text-[#0F172A] text-[11px] leading-tight">
                            {{ $prov['display_name'] ?? 'Google Places' }}
                        </span>
                    </div>
                    <span class="font-semibold text-[#1D2F8C] bg-[#EAF0FF] px-1.5 py-0.5 rounded text-[10.5px] whitespace-nowrap shrink-0 leading-none">
                        {{ $prov['quota']['remaining'] ?? 'Unlimited' }} sisa
                    </span>
                </div>
            @empty
                <div class="flex items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="font-medium text-[#0F172A] text-[11px] leading-tight">Google Places API</span>
                    </div>
                    <span class="font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded text-[10.5px] whitespace-nowrap shrink-0 leading-none">
                        Aktif
                    </span>
                </div>
            @endforelse
        </div>
        <p class="text-[11px] text-[#64748B] mt-2 pt-1 border-t border-slate-100 leading-tight">{{ __('leads.stat_quota_sub') }}</p>
    </div>
</div>
