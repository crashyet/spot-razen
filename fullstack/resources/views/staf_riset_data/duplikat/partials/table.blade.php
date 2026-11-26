{{-- Tabel daftar pasangan prospek kandidat duplikat --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Prospek A</th>
                    <th class="px-4 py-3">Prospek B</th>
                    <th class="px-4 py-3">Alasan Kesamaan</th>
                    <th class="px-4 py-3">Brand</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($duplicates as $dup)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        {{-- Info Lead A --}}
                        <td class="px-4 py-3">
                            <a href="{{ route('staf_riset_data.lead.show', $dup->lead) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $dup->lead->name }}
                            </a>
                            <div class="text-[11px] text-[#64748B]">{{ $dup->lead->business ? $dup->lead->business->name : 'Individu' }}</div>
                            <div class="text-[11px] font-mono text-[#94A3B8]">{{ $dup->lead->phone ?: $dup->lead->email }}</div>
                        </td>

                        {{-- Info Lead B --}}
                        <td class="px-4 py-3">
                            <a href="{{ route('staf_riset_data.lead.show', $dup->duplicateLead) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $dup->duplicateLead->name }}
                            </a>
                            <div class="text-[11px] text-[#64748B]">{{ $dup->duplicateLead->business ? $dup->duplicateLead->business->name : 'Individu' }}</div>
                            <div class="text-[11px] font-mono text-[#94A3B8]">{{ $dup->duplicateLead->phone ?: $dup->duplicateLead->email }}</div>
                        </td>

                        {{-- Alasan & Skor --}}
                        <td class="px-4 py-3 text-xs">
                            <span class="font-medium text-[#0F172A] block">{{ $dup->similarityReasonLabel() }}</span>
                            <span class="text-[10px] text-[#64748B]">Skor: {{ $dup->similarity_score }}%</span>
                        </td>

                        {{-- Brand --}}
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $dup->brand->name }}
                        </td>

                        {{-- Status Badge --}}
                        <td class="px-4 py-3">
                            @if ($dup->status === 'pending')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Perlu Ditinjau
                                </span>
                            @elseif ($dup->status === 'merged')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Digabung
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                    Diabaikan
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                @if ($dup->status === 'pending')
                                    <button
                                        type="button"
                                        data-modal-open="modal-review-dup-{{ $dup->id }}"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors cursor-pointer"
                                    >
                                        Tinjau
                                    </button>
                                    <form method="POST" action="{{ route('staf_riset_data.duplikat.ignore', $dup) }}" class="inline">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                        >
                                            Bukan Duplikat
                                        </button>
                                    </form>
                                @elseif ($dup->status === 'merged')
                                    <form method="POST" action="{{ route('staf_riset_data.duplikat.unmerge', $dup) }}" class="inline" data-confirm="Batalkan penggabungan kedua prospek ini dan pulihkan data sekunder?">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-xs font-medium rounded-lg text-amber-700 hover:bg-amber-50 border border-amber-200 transition-colors cursor-pointer"
                                        >
                                            Batal Gabung
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#94A3B8]">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#64748B]">
                            Tidak ada pasangan prospek duplikat pada status ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($duplicates->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $duplicates->links() }}
        </div>
    @endif
</div>
