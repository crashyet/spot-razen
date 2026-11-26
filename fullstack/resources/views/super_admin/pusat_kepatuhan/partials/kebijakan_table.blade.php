{{-- Tabel Daftar Kebijakan Retensi Data Aktif --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-xs mb-5">
    <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-[#0F172A]">Kebijakan Retensi Data Prospek</h3>
            <p class="text-[11px] text-[#64748B] mt-0.5">Konfigurasi batas waktu penyimpanan dan tindakan otomatis terhadap data non-aktif.</p>
        </div>
        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
            {{ $kebijakanList->count() }} Kebijakan
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama Kebijakan</th>
                    <th class="px-4 py-3">Cakupan Merek</th>
                    <th class="px-4 py-3">Batas Non-Aktif</th>
                    <th class="px-4 py-3">Tindakan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Eksekusi Terakhir</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($kebijakanList as $kb)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <span class="font-bold text-[#0F172A] block">{{ $kb->nama }}</span>
                            <span class="text-[11px] text-[#64748B]">{{ $kb->deskripsi ?: 'Tidak ada deskripsi' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ $kb->brand ? $kb->brand->name : 'Semua Merek (Global)' }}
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-[#1D2F8C]">
                            {{ $kb->periode_hari }} Hari
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if ($kb->tindakan === 'anonimkan')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                                    Anonimkan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    Hapus Permanen
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <form method="POST" action="{{ route('super_admin.pusat_kepatuhan.kebijakan.toggle', $kb) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold transition-colors cursor-pointer {{ $kb->apakah_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200' }}"
                                    title="Klik untuk mengubah status aktif"
                                >
                                    {{ $kb->apakah_aktif ? 'Aktif' : 'Non-Aktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $kb->dieksekusi_terakhir_pada ? $kb->dieksekusi_terakhir_pada->translatedFormat('d M Y, H:i') : 'Belum pernah' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if ($kb->apakah_aktif)
                                <div class="inline-flex items-center justify-center">
                                    <form method="POST" action="{{ route('super_admin.pusat_kepatuhan.kebijakan.eksekusi', $kb) }}" class="inline" data-confirm="Jalankan eksekusi kebijakan '{{ $kb->nama }}' sekarang? Tindakan ini akan memproses prospek non-aktif yang memenuhi kriteria.">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                        >
                                            Jalankan Sekarang
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-[#94A3B8] italic">Non-aktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-[#64748B]">
                            Belum ada kebijakan retensi yang dikonfigurasi. Klik tombol 'Tambah Kebijakan Retensi' untuk menetapkan kebijakan baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
