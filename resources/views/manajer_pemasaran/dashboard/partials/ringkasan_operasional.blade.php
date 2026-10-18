{{-- Ringkasan Operasional Katalog & Kampanye --}}
<div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-[#1D2F8C]"></span>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">Cakupan Portofolio Operasional</h3>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-6 text-xs divide-x-0 sm:divide-x divide-slate-100">
            <div class="sm:px-3 first:pl-0">
                <span class="text-slate-500 text-[11px] block">Merek Dikelola:</span>
                <span class="font-bold text-slate-900">{{ $activeBrandsCount }}</span>
                <span class="text-[10px] text-slate-400">unit bisnis</span>
            </div>
            <div class="sm:px-3">
                <span class="text-slate-500 text-[11px] block">Produk Aktif:</span>
                <span class="font-bold text-slate-900">{{ $activeProductsCount }}</span>
                <span class="text-[10px] text-slate-400">dari {{ $totalProductsCount }}</span>
            </div>
            <div class="sm:px-3">
                <span class="text-slate-500 text-[11px] block">Kampanye Berjalan:</span>
                <span class="font-bold text-emerald-700">{{ $runningCampaignsCount }}</span>
                <span class="text-[10px] text-slate-400">aktif</span>
            </div>
            <div class="sm:px-3">
                <span class="text-slate-500 text-[11px] block">Total Kampanye:</span>
                <span class="font-bold text-slate-900">{{ $totalCampaignsCount }}</span>
                <span class="text-[10px] text-slate-400">semua status</span>
            </div>
        </div>
    </div>
</div>
