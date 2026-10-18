{{-- Tabel Riwayat Komunikasi Prospek --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-semibold">
                <tr>
                    <th class="px-4 py-3.5">Waktu & Kanal</th>
                    <th class="px-4 py-3.5">Prospek & PIC Kontak</th>
                    <th class="px-4 py-3.5">Ringkasan Interaksi</th>
                    <th class="px-4 py-3.5 text-center">Sentimen</th>
                    <th class="px-4 py-3.5">Tindak Lanjut Berikutnya</th>
                    <th class="px-4 py-3.5 text-center">Status Follow-up</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                @forelse ($interactions as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-4 py-3.5">
                            <span class="font-medium text-[#0F172A] block">{{ $item->interaction_date?->format('d M Y H:i') }}</span>
                            @php
                                $typeLabel = match ($item->interaction_type) {
                                    'phone_call' => 'Panggilan Telepon',
                                    'whatsapp_manual' => 'WhatsApp Manual',
                                    'meeting_online' => 'Meeting Online',
                                    'meeting_offline' => 'Tatap Muka',
                                    'email_manual' => 'Email Manual',
                                    default => 'Lainnya',
                                };
                            @endphp
                            <span class="text-[11px] font-semibold text-[#1D2F8C]">{{ $typeLabel }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-[#0F172A] block">{{ $item->lead->name }}</span>
                            <span class="text-[11px] text-[#64748B]">
                                {{ $item->contact_person_name ?: 'Kontak Lead' }}
                                {{ $item->contact_person_role ? '('.$item->contact_person_role.')' : '' }}
                            </span>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                @if ($item->lead->assignedTo)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-[#1D2F8C]">
                                        {{ $item->lead->assignedTo->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                        Belum Ditugaskan
                                    </span>
                                @endif

                                @php
                                    $slaClass = match ($item->lead->status_sla) {
                                        'tepat_waktu', 'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'mendekati_batas' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'terlambat', 'selesai_terlambat' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $slaLabel = match ($item->lead->status_sla) {
                                        'tepat_waktu' => 'SLA Aman',
                                        'selesai' => 'SLA Terpenuhi',
                                        'selesai_terlambat' => 'Respons Terlambat',
                                        'mendekati_batas' => 'Mendekati Batas SLA',
                                        'terlambat' => 'Melewati Batas SLA',
                                        default => 'Menunggu Respons',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $slaClass }}">
                                    {{ $slaLabel }}
                                </span>
                            </div>
                            @if ($item->proposal)
                                <span class="block text-[10px] text-[#1D2F8C] font-semibold mt-1">
                                    Ref: {{ $item->proposal->proposal_number }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 max-w-sm">
                            <p class="text-xs text-[#0F172A] line-clamp-2" title="{{ $item->summary }}">{{ $item->summary }}</p>
                            <span class="text-[10px] text-[#64748B]">Oleh: {{ $item->user?->name }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @php
                                $sentBadge = match ($item->prospect_sentiment) {
                                    'very_positive' => 'bg-[#EAF0FF] text-[#1D2F8C] border border-[#1D2F8C]/20',
                                    'positive' => 'bg-[#EAF0FF] text-[#1D2F8C]',
                                    'neutral' => 'bg-slate-100 text-slate-700',
                                    'hesitant' => 'bg-amber-50 text-amber-800',
                                    'negative' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $sentLabel = match ($item->prospect_sentiment) {
                                    'very_positive' => 'Sangat Tertarik',
                                    'positive' => 'Positif',
                                    'neutral' => 'Netral',
                                    'hesitant' => 'Ragu / Ragu',
                                    'negative' => 'Menolak',
                                    default => ucfirst($item->prospect_sentiment),
                                };
                            @endphp
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $sentBadge }}">
                                {{ $sentLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($item->next_action)
                                <span class="font-medium text-[#0F172A] block text-xs">{{ $item->next_action }}</span>
                                <span class="text-[11px] text-[#64748B]">
                                    Jadwal: {{ $item->next_follow_up_date?->format('d M Y') ?? 'Segera' }}
                                </span>
                            @else
                                <span class="text-xs text-[#94A3B8] italic">Tidak ada agenda</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @if ($item->next_action)
                                @if ($item->is_completed)
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] bg-slate-100 text-slate-600 font-medium">
                                        Selesai
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('staf_cs_sales.komunikasi.complete', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 rounded-lg bg-[#EAF0FF] hover:bg-[#d8e4fe] text-[#1D2F8C] text-[11px] font-semibold transition-colors"
                                            title="Tandai follow-up selesai"
                                        >
                                            Selesaikan
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs text-[#94A3B8]">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-[#64748B]">
                            Belum ada riwayat komunikasi manual yang dicatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($interactions->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0] bg-[#F8FAFC]">
            {{ $interactions->links() }}
        </div>
    @endif
</div>
