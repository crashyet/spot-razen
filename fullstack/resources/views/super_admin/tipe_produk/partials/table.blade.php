{{-- Tabel data daftar tipe produk --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama Tipe Produk</th>
                    <th class="px-4 py-3">Slug Sistem</th>
                    <th class="px-4 py-3">Jumlah Produk</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($productTypes as $type)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-[#0F172A] block">{{ $type->name }}</span>
                            @if ($type->description)
                                <p class="text-[11px] text-[#64748B] mt-0.5 line-clamp-1">{{ $type->description }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[#64748B]">
                            {{ $type->slug }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $type->products_count }} produk
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('super_admin.tipe_produk.toggle-status', $type->slug) }}" class="inline" data-confirm="Ubah status tipe produk {{ $type->name }}?">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold transition cursor-pointer {{ $type->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full {{ $type->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('super_admin.tipe_produk.show', $type->slug) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-tipe-produk-{{ $type->slug }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#64748B]">
                            Tidak ada tipe produk yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($productTypes->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $productTypes->links() }}
        </div>
    @endif
</div>
