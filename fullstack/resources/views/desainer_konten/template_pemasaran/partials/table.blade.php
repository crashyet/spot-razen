{{-- Tabel dan Daftar Template Pemasaran --}}
@if($templates->isEmpty())
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-8 text-center shadow-xs">
        <div class="mx-auto w-12 h-12 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[#1D2F8C] mb-3">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h3 class="text-sm font-bold text-[#0F172A]">Belum Ada Template Pemasaran</h3>
        <p class="mt-1 text-xs text-[#64748B] max-w-md mx-auto">
            Tidak ditemukan template pemasaran sesuai filter yang dipilih. Silakan buat template landing page, proposal, atau naskah komunikasi baru.
        </p>
        <div class="mt-4">
            <button
                type="button"
                data-modal-open="modal-tambah-template-pemasaran"
                class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer"
            >
                Buat Template Baru
            </button>
        </div>
    </div>
@else
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-[#E2E8F0] text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 min-w-[220px]">Template & Merek</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Versi</th>
                        <th class="px-4 py-3">Status Konten</th>
                        <th class="px-4 py-3">Kepatuhan Klaim</th>
                        <th class="px-4 py-3 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach($templates as $t)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#0F172A] line-clamp-2 mb-0.5">
                                    {{ $t->judul }}
                                </div>
                                <div class="flex flex-wrap items-center gap-x-1.5 text-xs text-[#64748B]">
                                    <span class="inline-block w-2 h-2 rounded-full shrink-0" style="background-color: {{ $t->brand->warna_utama ?? '#1D2F8C' }};"></span>
                                    <span>{{ $t->brand->nama }}</span>
                                    @if($t->product)
                                        <span>• {{ $t->product->nama }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                    {{ ucwords(str_replace('_', ' ', $t->kategori)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                                    v{{ $t->versi }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($t->status === 'published')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Dipublikasikan
                                    </span>
                                @elseif($t->status === 'approved')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                @elseif($t->status === 'submitted')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Diajukan
                                    </span>
                                @elseif($t->status === 'revision_requested')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Perlu Revisi
                                    </span>
                                @elseif($t->status === 'rejected')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak
                                    </span>
                                @elseif($t->status === 'archived')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-200 text-slate-700 border border-slate-300">
                                        Diarsipkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Draf
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($t->status_kepatuhan === 'passed')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Lolos Aturan
                                    </span>
                                @elseif($t->status_kepatuhan === 'exception_granted')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                        Dispensasi Sah
                                    </span>
                                @elseif($t->status_kepatuhan === 'flagged')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Klaim Bermasalah
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a
                                        href="{{ route('desainer_konten.template_pemasaran.show', $t) }}"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
                                    >
                                        Detail
                                    </a>
                                    <a
                                        href="{{ route('desainer_konten.template_pemasaran.preview', $t) }}"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#0F172A] bg-slate-100 hover:bg-slate-200 transition-colors"
                                        title="Pratinjau Desktop/Ponsel"
                                    >
                                        Pratinjau
                                    </a>
                                    <button
                                        type="button"
                                        data-modal-open="modal-ubah-template-pemasaran-{{ $t->id }}"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#0F172A] bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
                                    >
                                        Ubah
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginasi --}}
        <div class="p-4 border-t border-[#E2E8F0]">
            {{ $templates->links() }}
        </div>
    </div>
@endif
