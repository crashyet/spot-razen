{{-- Visualisasi Corong Konversi Penjualan --}}
<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                {{ __('marketing_dashboard.sales_funnel_title') }}
            </h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                {{ __('marketing_dashboard.sales_funnel_desc') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                {{ __('marketing_dashboard.stages_count') }}
            </span>
        </div>
    </div>

    {{-- Daftar Bar Corong Penjualan Interaktif --}}
    <div class="mt-4 space-y-2.5">
        @foreach ($corong as $index => $tahap)
            <a
                href="{{ $tahap['url_tautan'] }}"
                class="group block p-3 sm:p-3.5 rounded-xl border border-slate-200 hover:border-[#1D2F8C] hover:bg-slate-50/70 transition-all shadow-2xs"
            >
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full bg-[#1D2F8C] text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-[#1D2F8C] transition-colors truncate">
                            {{ $tahap['nama'] }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 sm:gap-4 text-xs shrink-0 self-end sm:self-auto">
                        <div class="text-right">
                            <span class="font-bold text-slate-900 text-xs sm:text-sm">
                                {{ number_format($tahap['jumlah'], 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] text-slate-500">{{ __('marketing_dashboard.prospects') }}</span>
                        </div>

                        <span class="text-slate-300">|</span>

                        <div class="min-w-[85px] text-right">
                            <span class="font-bold text-slate-900 text-xs sm:text-sm">
                                {{ $tahap['persentase_konversi'] }}%
                            </span>
                            <span class="text-[10px] text-slate-500 block">{{ __('marketing_dashboard.conversion') }}</span>
                        </div>

                        <span class="text-slate-300">|</span>

                        <div class="min-w-[75px] text-right">
                            @if ($index === 0)
                                <span class="font-semibold text-slate-600 text-[11px]">
                                    {{ $tahap['jumlah'] > 0 ? '100%' : '0%' }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">{{ __('marketing_dashboard.initial_baseline') }}</span>
                            @elseif ($tahap['konversi_tahap'] !== null)
                                <span class="font-semibold text-slate-700 text-[11px]">
                                    {{ $tahap['konversi_tahap'] }}%
                                </span>
                                <span class="text-[10px] text-slate-400 block">{{ __('marketing_dashboard.stage_retention') }}</span>
                            @else
                                <span class="text-slate-400 text-[11px]">—</span>
                                <span class="text-[10px] text-slate-400 block">{{ __('marketing_dashboard.not_available_short') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Bar Visualisasi Persentase Proporsional --}}
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div
                        class="bg-[#1D2F8C] h-2 rounded-full transition-all duration-300 group-hover:bg-[#17266F]"
                        style="width: {{ $tahap['persentase_konversi'] > 0 ? max(2, $tahap['persentase_konversi']) : 0 }}%"
                    ></div>
                </div>
            </a>
        @endforeach
    </div>
</div>
