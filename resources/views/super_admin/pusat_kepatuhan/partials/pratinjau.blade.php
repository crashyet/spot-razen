{{-- Pratinjau Kandidat Retensi Data --}}
@if ($pratinjauPertama)
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs mb-5 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E2E8F0] pb-3">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Pratinjau Retensi Data (Dry-Run)</h3>
                <p class="text-[11px] text-[#64748B]">Simulasi prospek yang memenuhi kriteria kebijakan aktif sebelum eksekusi dilakukan.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    Kandidat: {{ number_format($pratinjauPertama['total_kandidat']) }} Data
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                    Dikecualikan (Proposal Aktif): {{ number_format($pratinjauPertama['total_dikecualikan']) }} Data
                </span>
            </div>
        </div>

        <div class="text-xs text-[#64748B]">
            <span class="font-semibold text-[#0F172A]">Kriteria Penapisan:</span> {{ $pratinjauPertama['kriteria'] }}
        </div>

        @if ($pratinjauPertama['contoh_kandidat']->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#0F172A]">
                    <thead class="bg-slate-50 border-b border-[#E2E8F0] text-[10px] font-bold uppercase tracking-wider text-[#64748B]">
                        <tr>
                            <th class="px-3 py-2">Nama Prospek</th>
                            <th class="px-3 py-2">Merek</th>
                            <th class="px-3 py-2">Perusahaan</th>
                            <th class="px-3 py-2">Tanggal Terdaftar</th>
                            <th class="px-3 py-2">Aktivitas Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($pratinjauPertama['contoh_kandidat'] as $ld)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-3 py-2 font-medium">{{ $ld->name }}</td>
                                <td class="px-3 py-2 text-[#64748B]">{{ $ld->brand?->name ?? '—' }}</td>
                                <td class="px-3 py-2 text-[#64748B]">{{ $ld->business?->name ?? 'Individu' }}</td>
                                <td class="px-3 py-2 text-[#64748B]">{{ $ld->created_at->format('d M Y') }}</td>
                                <td class="px-3 py-2 text-[#64748B]">{{ $ld->updated_at ? $ld->updated_at->format('d M Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-xs text-[#94A3B8] italic">Saat ini tidak ada prospek yang memenuhi kriteria retensi aktif.</p>
        @endif
    </div>
@endif
