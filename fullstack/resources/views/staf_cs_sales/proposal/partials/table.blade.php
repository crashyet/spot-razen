{{-- Tabel Daftar Dokumen Proposal Penawaran --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-semibold">
                <tr>
                    <th class="px-4 py-3.5">Nomor & Versi</th>
                    <th class="px-4 py-3.5">Prospek & Brand</th>
                    <th class="px-4 py-3.5">Judul Penawaran</th>
                    <th class="px-4 py-3.5 text-right">Nilai Akhir</th>
                    <th class="px-4 py-3.5 text-center">Status</th>
                    <th class="px-4 py-3.5">Sales PIC</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                @forelse ($proposals as $p)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-[#1D2F8C] block">{{ $p->proposal_number }}</span>
                            <span class="text-[11px] text-[#64748B]">v{{ $p->version }} &bull; {{ $p->proposal_date?->format('d M Y') }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="font-medium text-[#0F172A] block">{{ $p->lead->name }}</span>
                            <span class="text-[11px] text-[#64748B]">{{ $p->brand->name }}</span>
                        </td>
                        <td class="px-4 py-3.5 max-w-xs">
                            <span class="font-medium truncate block" title="{{ $p->title }}">{{ $p->title }}</span>
                            <span class="text-[11px] text-[#64748B]">{{ $p->items_count ?? $p->items()->count() }} item produk</span>
                        </td>
                        <td class="px-4 py-3.5 text-right font-semibold">
                            Rp {{ number_format($p->final_offered_value, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @php
                                $badgeStyle = match ($p->status) {
                                    'draft' => 'bg-slate-100 text-slate-700',
                                    'submitted' => 'bg-[#EAF0FF] text-[#1D2F8C]',
                                    'approved' => 'bg-[#EAF0FF] text-[#1D2F8C] border border-[#1D2F8C]/30',
                                    'presented' => 'bg-indigo-50 text-indigo-700',
                                    'accepted' => 'bg-[#1D2F8C] text-white',
                                    'rejected' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $statusLabel = match ($p->status) {
                                    'draft' => 'Draf',
                                    'submitted' => 'Menunggu Review',
                                    'approved' => 'Disetujui',
                                    'presented' => 'Dipresentasikan',
                                    'accepted' => 'Deal Won',
                                    'rejected' => 'Deal Lost',
                                    default => ucfirst($p->status),
                                };
                            @endphp
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badgeStyle }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="text-xs text-[#0F172A] block">{{ $p->assignedSales?->name ?? 'Belum Ditugaskan' }}</span>
                            <span class="text-[10px] text-[#64748B]">Oleh: {{ $p->author?->name }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <a
                                    href="{{ route('staf_cs_sales.proposal.show', $p) }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#EAF0FF] hover:bg-[#d8e4fe] text-[#1D2F8C] text-xs font-semibold transition-colors"
                                    title="Lihat Rincian"
                                >
                                    Rincian
                                </a>
                                @if ($p->status === 'draft')
                                    <button
                                        type="button"
                                        data-modal-open="modal-ubah-proposal-{{ $p->id }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[#0F172A] text-xs font-medium transition-colors cursor-pointer"
                                        title="{{ __('dashboard.edit') }}"
                                    >
                                        {{ __('dashboard.edit') }}
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-[#64748B]">
                            Belum ada dokumen proposal solusi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($proposals->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0] bg-[#F8FAFC]">
            {{ $proposals->links() }}
        </div>
    @endif
</div>
