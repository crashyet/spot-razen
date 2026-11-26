{{-- Panel Efisiensi Pemasaran & Penjualan Terpadu --}}
<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
    <div class="border-b border-slate-100 pb-3 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                {{ __('marketing_dashboard.budget_efficiency_title') }}
            </h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                {{ __('marketing_dashboard.budget_efficiency_desc') }}
            </p>
        </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700 w-fit">
            {{ __('marketing_dashboard.efficiency_metrics') }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        {{-- Nilai Estimasi Penjualan Menang --}}
        <div class="pt-2 sm:pt-0 sm:px-3 first:pl-0 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                    {{ __('marketing_dashboard.estimated_won_value') }}
                </span>
                <div class="mt-2 text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight break-words">
                    Rp {{ number_format($ringkasan['nilai_estimasi_penjualan'], 0, ',', '.') }}
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                {{ __('marketing_dashboard.from_approved_proposals') }}
            </p>
        </div>

        {{-- Biaya Kampanye & CPL --}}
        <div class="pt-3 sm:pt-0 sm:px-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        {{ __('marketing_dashboard.campaign_cost') }}
                    </span>
                    @if (!empty($ringkasan['cpl']) && $ringkasan['cpl'] > 0)
                        <span class="text-[10px] font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">
                            {{ __('marketing_dashboard.cpl_label') }}: Rp {{ number_format($ringkasan['cpl'], 0, ',', '.') }}
                        </span>
                    @endif
                </div>
                <div class="mt-2 text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight break-words">
                    Rp {{ number_format($ringkasan['biaya_kampanye'], 0, ',', '.') }}
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                {{ __('marketing_dashboard.active_period_allocation') }}
            </p>
        </div>

        {{-- CAC (Customer Acquisition Cost) --}}
        <div class="pt-3 sm:pt-0 sm:px-4 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                    {{ __('marketing_dashboard.cac_label') }}
                </span>
                <div class="mt-2">
                    @if (!empty($ringkasan['cac']) && $ringkasan['cac'] > 0)
                        <span class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight break-words">
                            Rp {{ number_format($ringkasan['cac'], 0, ',', '.') }}
                        </span>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-150 text-xs text-slate-500 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            <span>{{ __('marketing_dashboard.data_not_available') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                {{ __('marketing_dashboard.cac_desc') }}
            </p>
        </div>

        {{-- ROAS (Return on Ad Spend) --}}
        <div class="pt-3 sm:pt-0 sm:px-4 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                    {{ __('marketing_dashboard.roas_label') }}
                </span>
                <div class="mt-2">
                    @if (!empty($ringkasan['roas']) && $ringkasan['roas'] > 0)
                        <span class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            {{ $ringkasan['roas'] }}x
                        </span>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-150 text-xs text-slate-500 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            <span>{{ __('marketing_dashboard.data_not_available') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                {{ __('marketing_dashboard.roas_desc') }}
            </p>
        </div>
    </div>
</div>
