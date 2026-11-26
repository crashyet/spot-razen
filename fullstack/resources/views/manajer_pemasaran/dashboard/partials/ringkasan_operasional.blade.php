{{-- Ringkasan Operasional Katalog & Kampanye --}}
<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-2.5 shrink-0">
            <span class="w-2.5 h-2.5 rounded-full bg-[#1D2F8C]"></span>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                {{ __('marketing_dashboard.portfolio_title') }}
            </h3>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-6 text-xs divide-x-0 sm:divide-x divide-slate-100 flex-1 md:justify-end">
            <div class="sm:px-4 first:pl-0">
                <span class="text-slate-500 text-[11px] block">
                    {{ __('marketing_dashboard.managed_brands') }}:
                </span>
                <span class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ $activeBrandsCount }}
                </span>
                <span class="text-[10px] text-slate-400 block sm:inline">
                    {{ __('marketing_dashboard.business_units') }}
                </span>
            </div>

            <div class="sm:px-4">
                <span class="text-slate-500 text-[11px] block">
                    {{ __('marketing_dashboard.active_products') }}:
                </span>
                <span class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ $activeProductsCount }}
                </span>
                <span class="text-[10px] text-slate-400 block sm:inline">
                    {{ __('marketing_dashboard.out_of') }} {{ $totalProductsCount }}
                </span>
            </div>

            <div class="sm:px-4">
                <span class="text-slate-500 text-[11px] block">
                    {{ __('marketing_dashboard.running_campaigns') }}:
                </span>
                <span class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ $runningCampaignsCount }}
                </span>
                <span class="text-[10px] text-slate-400 block sm:inline">
                    {{ __('marketing_dashboard.active_status') }}
                </span>
            </div>

            <div class="sm:px-4">
                <span class="text-slate-500 text-[11px] block">
                    {{ __('marketing_dashboard.total_campaigns') }}:
                </span>
                <span class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ $totalCampaignsCount }}
                </span>
                <span class="text-[10px] text-slate-400 block sm:inline">
                    {{ __('marketing_dashboard.all_status') }}
                </span>
            </div>
        </div>
    </div>
</div>
