{{-- Ringkasan 4 KPI Utama Eksekutif --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    {{-- Total Prospek --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between h-full">
        <div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    {{ __('marketing_dashboard.total_prospects') }}
                </span>
                @if ($ringkasan['tren_prospek_persen'] > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold text-slate-700 bg-slate-100 border border-slate-200">
                        +{{ $ringkasan['tren_prospek_persen'] }}%
                    </span>
                @elseif ($ringkasan['tren_prospek_persen'] < 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold text-slate-700 bg-slate-100 border border-slate-200">
                        {{ $ringkasan['tren_prospek_persen'] }}%
                    </span>
                @else
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium text-slate-500 bg-slate-50 border border-slate-100">
                        0%
                    </span>
                @endif
            </div>
            <div class="mt-2.5 flex items-baseline justify-between gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($ringkasan['total_prospek'], 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-500">
                    {{ __('marketing_dashboard.vs_last_period') }}
                </span>
            </div>
        </div>
        <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>{{ __('marketing_dashboard.new_initial_stage') }}:</span>
            <span class="font-bold text-slate-800">{{ number_format($ringkasan['prospek_baru'], 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Prospek Terkualifikasi --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between h-full">
        <div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    {{ __('marketing_dashboard.qualified_prospects') }}
                </span>
                @php
                    $rasioKualifikasi = $ringkasan['total_prospek'] > 0 ? round(($ringkasan['prospek_terkualifikasi'] / $ringkasan['total_prospek']) * 100, 1) : 0;
                @endphp
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold text-slate-700 bg-slate-100 border border-slate-200">
                    {{ $rasioKualifikasi }}%
                </span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($ringkasan['prospek_terkualifikasi'], 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    {{ __('marketing_dashboard.passed_criteria') }}
                </span>
            </div>
        </div>
        <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>{{ __('marketing_dashboard.profile_fit') }}:</span>
            <span class="font-bold text-slate-800">{{ __('marketing_dashboard.ready_to_offer') }}</span>
        </div>
    </div>

    {{-- Proposal Diterbitkan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between h-full">
        <div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    {{ __('marketing_dashboard.proposals_issued') }}
                </span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold text-slate-700 bg-slate-100 border border-slate-200">
                    {{ __('marketing_dashboard.product_solutions') }}
                </span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($ringkasan['proposal_diterbitkan'], 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    {{ __('marketing_dashboard.active_documents') }}
                </span>
            </div>
        </div>
        <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>{{ __('marketing_dashboard.offering_stage') }}:</span>
            <span class="font-bold text-slate-800">{{ __('marketing_dashboard.client_reviewing') }}</span>
        </div>
    </div>

    {{-- Prospek Menang & Rasio Konversi --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col justify-between h-full">
        <div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    {{ __('marketing_dashboard.won_leads') }}
                </span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold text-slate-700 bg-slate-100 border border-slate-200">
                    {{ $ringkasan['tingkat_konversi'] }}% {{ __('marketing_dashboard.conversion_rate') }}
                </span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($ringkasan['prospek_menang'], 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    {{ __('marketing_dashboard.deal_success') }}
                </span>
            </div>
        </div>
        <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>{{ __('marketing_dashboard.sales_outcome') }}:</span>
            <span class="font-bold text-slate-800">{{ __('marketing_dashboard.closing_success') }}</span>
        </div>
    </div>
</div>
