{{-- Tabel data daftar master produk dan varian --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Brand</th>
                    <th class="px-4 py-3">Kategori Tipe</th>
                    <th class="px-4 py-3">Varian & Rentang Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($products as $prod)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('manajer_pemasaran.produk.show', $prod->slug) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $prod->name }}
                            </a>
                            <span class="text-[11px] font-mono text-[#64748B]">{{ $prod->slug }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $prod->brand->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $prod->productType->name }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#0F172A]">
                            <div class="font-medium">{{ $prod->variants_count }} varian paket</div>
                            @if($prod->variants_min_price !== null)
                                <div class="text-[11px] text-[#64748B] font-mono">
                                    Rp {{ number_format($prod->variants_min_price, 0, ',', '.') }}
                                    @if($prod->variants_min_price != $prod->variants_max_price)
                                        - {{ number_format($prod->variants_max_price, 0, ',', '.') }}
                                    @endif
                                </div>
                            @else
                                <span class="text-[11px] text-[#94A3B8]">Harga belum diatur</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $prod->statusBadgeClass() }}">
                                {{ $prod->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a
                                    href="{{ route('manajer_pemasaran.produk.show', $prod->slug) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-master-produk-{{ $prod->slug }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                                <a
                                    href="{{ route('manajer_pemasaran.produk.varian.index', $prod->slug) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
                                >
                                    Varian
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#64748B]">
                            Tidak ada produk yang sesuai dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-3 border-t border-[#E2E8F0]">
            {{ $products->links() }}
        </div>
    @endif
</div>
