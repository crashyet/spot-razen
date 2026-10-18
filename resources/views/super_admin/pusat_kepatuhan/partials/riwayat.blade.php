{{-- Riwayat Pelaksanaan Retensi Data --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-xs">
    <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-[#0F172A]">Riwayat Pelaksanaan Kebijakan Retensi</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Jejak audit eksekusi terjadwal dan manual untuk pemenuhan kepatuhan data.</p>
        </div>
        <a href="{{ route('super_admin.audit-log.index') }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">
            Lihat Seluruh Log
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-2.5">Waktu Eksekusi</th>
                    <th class="px-4 py-2.5">Pelaksana</th>
                    <th class="px-4 py-2.5">Keterangan Aktivitas</th>
                    <th class="px-4 py-2.5">Rincian Hasil</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($riwayatEksekusi as $log)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-2.5 text-[#64748B] whitespace-nowrap">
                            {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-2.5 font-medium text-[#0F172A]">
                            {{ $log->user ? $log->user->name : 'Sistem Terjadwal' }}
                        </td>
                        <td class="px-4 py-2.5 text-[#0F172A]">
                            {{ $log->description }}
                        </td>
                        <td class="px-4 py-2.5 text-[#64748B]">
                            @if (!empty($log->new_values['total_diproses']))
                                <span class="font-semibold text-[#1D2F8C]">{{ $log->new_values['total_diproses'] }} data</span>
                                ({{ $log->new_values['tindakan'] ?? 'diproses' }})
                            @else
                                Selesai
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-[#94A3B8]">
                            Belum ada riwayat pelaksanaan retensi data yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
