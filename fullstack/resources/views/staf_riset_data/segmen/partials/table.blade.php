{{-- Tabel data daftar segmen prospek --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama Segmen</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Brand</th>
                    <th class="px-4 py-3">Estimasi Anggota</th>
                    <th class="px-4 py-3">Dibuat Oleh</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($segments as $seg)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('staf_riset_data.segmen.show', $seg) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $seg->name }}
                            </a>
                            @if ($seg->description)
                                <p class="text-[11px] text-[#64748B] mt-0.5 line-clamp-1">{{ $seg->description }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($seg->type === 'dynamic')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    Dinamis (Filter Kueri)
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#0F172A]">
                                    Statis (Daftar Tetap)
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $seg->brand->name }}
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-[#0F172A]">
                            @if ($seg->type === 'dynamic')
                                <span class="text-blue-700">{{ $seg->buildQuery()->count() }} prospek terfilter</span>
                            @else
                                <span>{{ $seg->leads()->count() }} prospek terdaftar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $seg->creator ? $seg->creator->name : 'Sistem' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a
                                    href="{{ route('staf_riset_data.segmen.show', $seg) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-segmen-{{ $seg->id }}"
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
                            Belum ada segmen prospek yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($segments->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $segments->links() }}
        </div>
    @endif
</div>
