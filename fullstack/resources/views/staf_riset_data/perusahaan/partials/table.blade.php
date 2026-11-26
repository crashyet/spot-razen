{{-- Tabel daftar entitas bisnis dan perusahaan klien --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama Perusahaan</th>
                    <th class="px-4 py-3">Kategori Industri</th>
                    <th class="px-4 py-3">Skala</th>
                    <th class="px-4 py-3">Lokasi / Kontak</th>
                    <th class="px-4 py-3">Total Kontak</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($businesses as $biz)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('staf_riset_data.perusahaan.show', $biz) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $biz->name }}
                            </a>
                            <span class="text-[11px] text-[#64748B]">Brand: {{ $biz->brand->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ $biz->industry_category ?: 'Umum / Lainnya' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $biz->scaleLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div>{{ $biz->city ?: 'Kota belum tercatat' }}</div>
                            <div class="text-[#64748B] font-mono text-[11px]">{{ $biz->phone ?: $biz->email ?: '—' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-[#0F172A]">
                            {{ $biz->leads_count }} kontak prospek
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('staf_riset_data.perusahaan.show', $biz) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-perusahaan-{{ $biz->slug }}"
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
                            Belum ada data perusahaan yang tercatat untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($businesses->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $businesses->links() }}
        </div>
    @endif
</div>
