<div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
    <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">Rekapitulasi Kinerja Staf CS & Sales</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">Indikator operasional dihitung otomatis berdasarkan data riwayat penanganan prospek aktual</p>
        </div>
        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full shrink-0">
            {{ $kinerjaStaf->count() }} Staf Terdaftar
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-900 min-w-[760px] sm:min-w-full">
            <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 w-1/4">Staf CS / Sales</th>
                    <th class="px-3 py-3 text-center">Ditangani</th>
                    <th class="px-3 py-3 text-center">Belum Respons</th>
                    <th class="px-3 py-3 text-center">Rata-rata Respons</th>
                    <th class="px-3 py-3 text-center">Kepatuhan SLA</th>
                    <th class="px-3 py-3 text-center">Menang</th>
                    <th class="px-3 py-3 text-center">Konversi</th>
                    <th class="px-3 py-3 text-center">Beban Kerja Aktif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($kinerjaStaf as $item)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3 font-medium text-slate-900">
                            <div class="font-bold text-slate-900 text-xs sm:text-sm">{{ $item['nama'] }}</div>
                            <div class="text-[11px] text-slate-500">{{ $item['email'] }}</div>
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-slate-900 text-xs sm:text-sm">
                            {{ number_format($item['total_ditangani'], 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center">
                            @if ($item['belum_respons'] > 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $item['belum_respons'] }}
                                </span>
                            @else
                                <span class="text-slate-400 font-medium">0</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center font-medium text-slate-700">
                            @if ($item['rata_respons_menit'] > 0)
                                <span>{{ $item['rata_respons_menit'] }} mnt</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center">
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
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-emerald-700 text-xs sm:text-sm">
                            {{ number_format($item['prospek_menang'], 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-[#1D2F8C] text-xs sm:text-sm">
                            {{ $item['rasio_konversi_persen'] }}%
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $item['beban_kerja'] }} prospek
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-400">
                            Belum ada data staf CS/Sales yang ditugaskan pada cakupan merek yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
