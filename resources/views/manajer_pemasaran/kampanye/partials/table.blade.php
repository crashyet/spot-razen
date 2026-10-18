{{-- Tabel data daftar kampanye pemasaran --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Kampanye</th>
                    <th class="px-4 py-3">Brand & Produk</th>
                    <th class="px-4 py-3">Saluran</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($campaigns as $camp)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('manajer_pemasaran.kampanye.show', $camp->slug) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $camp->name }}
                            </a>
                            <span class="text-[11px] font-mono text-[#64748B]">{{ $camp->slug }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-medium text-[#0F172A] block">{{ $camp->brand->name }}</span>
                            <span class="text-[11px] text-[#64748B]">{{ $camp->product ? $camp->product->name : 'Semua Produk' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $camp->channelLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            <div>{{ $camp->start_date ? $camp->start_date->format('d M Y') : '—' }}</div>
                            <div class="text-[11px]">s.d. {{ $camp->end_date ? $camp->end_date->format('d M Y') : '—' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $camp->statusBadgeClass() }}">
                                {{ $camp->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a
                                    href="{{ route('manajer_pemasaran.kampanye.show', $camp->slug) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-kampanye-{{ $camp->slug }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#64748B]">
                            Tidak ada kampanye yang sesuai dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($campaigns->hasPages())
        <div class="p-3 border-t border-[#E2E8F0]">
            {{ $campaigns->links() }}
        </div>
    @endif
</div>
