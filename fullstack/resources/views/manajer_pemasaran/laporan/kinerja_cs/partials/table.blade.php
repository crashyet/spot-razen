<div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-xs">
    <div class="p-3.5 sm:p-4 border-b border-[#E2E8F0] flex items-center justify-between">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">{{ __('marketing_pipeline.card_summary_title') }}</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">{{ __('marketing_pipeline.card_summary_desc') }}</p>
        </div>
        <span class="text-xs font-semibold text-[#0F172A] bg-slate-100 px-2.5 py-1 rounded-full shrink-0">
            {{ __('marketing_pipeline.staff_registered_badge', ['count' => $kinerjaStaf->count()]) }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-[#0F172A] min-w-[760px] sm:min-w-full">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold text-[#64748B] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 w-1/4">{{ __('marketing_pipeline.col_staff') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_handled') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_not_responded') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_avg_response') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_sla_compliance') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_won') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_conversion') }}</th>
                    <th class="px-3 py-3 text-center">{{ __('marketing_pipeline.col_active_workload') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($kinerjaStaf as $item)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3 font-medium text-[#0F172A]">
                            <div class="font-bold text-[#0F172A] text-xs sm:text-sm">{{ $item['nama'] }}</div>
                            <div class="text-[11px] text-[#64748B]">{{ $item['email'] }}</div>
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-[#0F172A] text-xs sm:text-sm">
                            {{ number_format($item['total_ditangani'], 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center">
                            @if ($item['belum_respons'] > 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $item['belum_respons'] }}
                                </span>
                            @else
                                <span class="text-[#64748B] font-medium">0</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center font-medium text-[#0F172A]">
                            @if ($item['rata_respons_menit'] !== null && $item['rata_respons_menit'] > 0)
                                <span>{{ __('marketing_pipeline.minutes_suffix', ['count' => $item['rata_respons_menit']]) }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center">
                            @if ($item['kepatuhan_sla_persen'] !== null)
                                @if ($item['kepatuhan_sla_persen'] >= 80)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $item['kepatuhan_sla_persen'] }}%
                                    </span>
                                @elseif ($item['kepatuhan_sla_persen'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $item['kepatuhan_sla_persen'] }}%
                                    </span>
                                @else
                                    <span class="text-slate-400 font-medium">0%</span>
                                @endif
                            @else
                                <span class="text-slate-400 font-medium">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-emerald-700 text-xs sm:text-sm">
                            {{ number_format($item['prospek_menang'], 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-[#1D2F8C] text-xs sm:text-sm">
                            @if ($item['rasio_konversi_persen'] !== null)
                                {{ $item['rasio_konversi_persen'] }}%
                            @else
                                <span class="text-slate-400 font-medium">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-[#0F172A] border border-[#E2E8F0]">
                                {{ __('marketing_pipeline.prospects_suffix', ['count' => $item['beban_kerja']]) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-xs text-[#64748B]">
                            {{ __('marketing_pipeline.empty_staff_report') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
