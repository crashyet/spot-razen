{{-- Tabel daftar varian dan paket harga produk --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="py-3 px-4">Nama Varian & SKU</th>
                    <th class="py-3 px-4">Harga Satuan</th>
                    <th class="py-3 px-4">Kuota / Stok</th>
                    <th class="py-3 px-4">Masa Berlaku</th>
                    <th class="py-3 px-4">Ketersediaan</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($product->variants as $v)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-bold text-[#0F172A] block">{{ $v->name }}</span>
                            <span class="text-xs font-mono text-[#64748B]">SKU: {{ $v->sku }}</span>
                            @if($v->special_conditions)
                                <p class="text-[11px] text-[#64748B] mt-0.5 line-clamp-1">Syarat: {{ $v->special_conditions }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-bold text-[#1D2F8C]">
                            Rp {{ number_format($v->price, 0, ',', '.') }}
                            @if($v->tax_info)
                                <span class="block text-[10px] text-[#64748B] font-normal">{{ $v->tax_info }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($v->quota === null)
                                <span class="text-xs text-[#64748B]">Tak Terbatas</span>
                            @elseif($v->quota > 0)
                                <span class="text-xs font-semibold text-[#0F172A]">{{ $v->quota }} kuota</span>
                            @else
                                <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">Habis (0)</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-xs text-[#64748B]">
                            @if($v->valid_from || $v->valid_until)
                                {{ $v->valid_from ? $v->valid_from->format('d/m/Y') : 'Awal' }} s/d {{ $v->valid_until ? $v->valid_until->format('d/m/Y') : 'Seterusnya' }}
                            @else
                                Permanen
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($v->isAvailable())
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-varian-{{ $v->id }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('manajer_pemasaran.produk.varian.destroy', [$product, $v]) }}" method="POST" class="inline" data-confirm="Hapus varian ini? Tindakan ini dicatat dalam log audit.">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-[#64748B]">
                            Belum ada varian atau paket harga untuk produk ini. Klik tombol "+ Tambah Varian Baru" di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
