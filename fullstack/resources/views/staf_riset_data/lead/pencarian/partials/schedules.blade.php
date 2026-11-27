{{-- Manajemen Pencarian Terjadwal --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 sm:p-6 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-[#0F172A] flex items-center gap-2">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ __('leads.scheduled_search_title') }}
            </h3>
            <p class="text-xs text-[#64748B] mt-0.5">
                {{ __('leads.scheduled_search_subtitle') }}
            </p>
        </div>

        <button
            type="button"
            data-modal-open="modal-tambah-jadwal"
            class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl bg-[#EAF0FF] text-[#1D2F8C] text-xs font-semibold hover:bg-[#d5e2ff] transition-colors border border-blue-200 shadow-2xs cursor-pointer whitespace-nowrap self-start sm:self-auto"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('leads.btn_add_schedule') }}</span>
        </button>
    </div>

    {{-- Tabel Daftar Jadwal Terdaftar --}}
    <div class="overflow-x-auto rounded-lg border border-[#E2E8F0]">
        <table class="w-full text-left text-xs text-[#0F172A]">
            <thead class="bg-[#F8FAFC] text-[10px] font-bold text-[#64748B] uppercase tracking-wider border-b border-[#E2E8F0]">
                <tr>
                    <th class="p-3">Kata Kunci & Lokasi</th>
                    <th class="p-3">Penyedia</th>
                    <th class="p-3">Frekuensi & Kuota</th>
                    <th class="p-3">Terakhir Jalan</th>
                    <th class="p-3">Total Didapat</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($schedules as $sch)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="p-3">
                            <span class="font-bold text-[#0F172A]">{{ $sch->kata_kunci }}</span>
                            <span class="flex items-center gap-1 text-[11px] text-[#64748B] mt-0.5">
                                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>{{ $sch->lokasi }}</span>
                            </span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded font-mono text-[10px] bg-slate-100 text-[#0F172A] uppercase">{{ $sch->penyedia }}</span>
                        </td>
                        <td class="p-3">
                            <span class="font-semibold text-[#1D2F8C] uppercase">{{ $sch->frekuensi }}</span>
                            <span class="text-[#64748B] text-[11px]"> (Maks {{ $sch->kuota_maksimal }}/run)</span>
                        </td>
                        <td class="p-3 text-[#64748B]">
                            {{ $sch->terakhir_dijalankan_at ? $sch->terakhir_dijalankan_at->diffForHumans() : 'Belum pernah' }}
                        </td>
                        <td class="p-3 font-semibold text-[#0F172A]">
                            {{ number_format($sch->total_ditemukan) }} calon
                        </td>
                        <td class="p-3">
                            @if ($sch->apakah_aktif)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">Dijeda</span>
                            @endif
                        </td>
                        <td class="p-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.run', $sch) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] text-[11px] font-semibold cursor-pointer" title="Jalankan pencarian sekarang">
                                        ▶ Jalankan
                                    </button>
                                </form>

                                <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.toggle', $sch) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-[#0F172A] text-[11px] font-medium cursor-pointer" title="Ubah status">
                                        {{ $sch->apakah_aktif ? 'Jeda' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.destroy', $sch) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal pencarian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 rounded hover:bg-rose-50 text-rose-600 text-[11px] font-medium cursor-pointer" title="Hapus jadwal">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-5 px-4 text-center text-xs text-[#64748B]">
                            Belum ada jadwal pencarian berulang. Klik tombol <b>Tambah Jadwal</b> di atas untuk membuat jadwal baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
