{{-- Tabel Dokumen Riset Prospek --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] uppercase tracking-wider font-bold">
                <tr>
                    <th scope="col" class="py-3.5 px-4 text-left">Dokumen Riset</th>
                    <th scope="col" class="py-3.5 px-4 text-left">Prospek & Perusahaan</th>
                    <th scope="col" class="py-3.5 px-4 text-left">Brand</th>
                    <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap w-36">Skor Kecocokan</th>
                    <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap w-36">Status</th>
                    <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                @forelse ($researches as $res)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        {{-- Dokumen & Nomor Riset --}}
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-[#0F172A]">{{ $res->title }}</div>
                            <div class="text-[11px] text-[#64748B] font-mono mt-0.5">{{ $res->research_number }} (v{{ $res->version }})</div>
                        </td>

                        {{-- Prospek & Perusahaan --}}
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#0F172A]">{{ $res->lead ? $res->lead->name : '—' }}</div>
                            @if ($res->lead && $res->lead->business)
                                <div class="text-[11px] text-[#64748B] mt-0.5">{{ $res->lead->business->name }}</div>
                            @endif
                        </td>

                        {{-- Brand --}}
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                {{ $res->brand ? $res->brand->name : '—' }}
                            </span>
                        </td>

                        {{-- Skor Kecocokan --}}
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if ($res->fit_score !== null)
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $res->fit_score >= 70 ? 'bg-[#EAF0FF] text-[#1D2F8C]' : 'bg-slate-100 text-slate-700' }}">
                                    {{ number_format($res->fit_score, 1) }}%
                                </span>
                            @else
                                <span class="text-xs text-[#94A3B8] italic">Belum dihitung</span>
                            @endif
                        </td>

                        {{-- Status Riset --}}
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if ($res->status === 'approved')
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#1D2F8C] text-white">
                                    Disetujui
                                </span>
                            @elseif ($res->status === 'submitted')
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                    Menunggu Review
                                </span>
                            @elseif ($res->status === 'rejected')
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    Perlu Revisi
                                </span>
                            @else
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    Draf Analisis
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('staf_riset_data.riset.show', $res) }}"
                                    class="h-8 px-2.5 inline-flex items-center justify-center text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#D6E4FF] transition-colors"
                                    title="Lihat Detail Riset"
                                >
                                    Detail
                                </a>

                                @if ($res->isEditable())
                                    <button
                                        type="button"
                                        data-modal-open="modal-ubah-riset-{{ $res->id }}"
                                        class="h-8 px-2.5 inline-flex items-center justify-center text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors cursor-pointer"
                                        title="Lengkapi Analisis & Kuesioner"
                                    >
                                        {{ __('dashboard.edit') }}
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 sm:py-10 px-4 text-center">
                            <div class="max-w-sm mx-auto flex flex-col items-center justify-center text-center">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2.5">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <p class="font-semibold text-xs sm:text-sm text-[#0F172A]">Belum ada dokumen riset prospek.</p>
                                <p class="text-xs text-[#64748B] mt-0.5">Mulai buat dokumen riset baru dari data lead yang ada.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($researches->hasPages())
        <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
            {{ $researches->links() }}
        </div>
    @endif
</div>
