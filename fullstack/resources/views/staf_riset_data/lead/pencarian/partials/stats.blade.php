{{-- Kartu Ringkasan & Kuota Penyedia --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {{-- Antrean Calon Lead --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">{{ __('leads.stat_queue') }}</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ number_format($totalPending) }}</p>
            <p class="text-xs text-[#64748B] mt-0.5">{{ __('leads.stat_queue_sub') }}</p>
        </div>
        <div class="h-11 w-11 rounded-lg bg-[#EAF0FF] border border-[#CBD5E1]/40 flex items-center justify-center text-[#1D2F8C]">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
    </div>

    {{-- Total Telah Diimpor --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">{{ __('leads.stat_imported') }}</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($totalImported) }}</p>
            <p class="text-xs text-[#64748B] mt-0.5">{{ __('leads.stat_imported_sub') }}</p>
        </div>
        <div class="h-11 w-11 rounded-lg bg-emerald-50 border border-emerald-200/60 flex items-center justify-center text-emerald-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>

    {{-- Status Penyedia & Kuota --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs flex items-center justify-between">
        <div class="min-w-0">
            <p class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">{{ __('leads.stat_quota') }}</p>
            @forelse ($providers as $prov)
                <div class="mt-1 flex items-center gap-2">
                    <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-xs font-semibold text-[#0F172A] truncate">{{ $prov['display_name'] ?? 'Google Places' }}:</span>
                    <span class="text-xs font-bold text-[#1D2F8C] whitespace-nowrap">{{ $prov['quota']['remaining'] ?? 'Unlimited' }} sisa</span>
                </div>
            @empty
                <div class="mt-1 flex items-center gap-2">
                    <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-xs font-semibold text-[#0F172A]">Google Places API:</span>
                    <span class="text-xs font-bold text-[#1D2F8C]">Aktif</span>
                </div>
            @endforelse
            <p class="text-xs text-[#64748B] mt-0.5">{{ __('leads.stat_quota_sub') }}</p>
        </div>
        <div class="h-11 w-11 rounded-lg bg-amber-50 border border-amber-200/60 flex items-center justify-center text-amber-600 shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
    </div>
</div>
