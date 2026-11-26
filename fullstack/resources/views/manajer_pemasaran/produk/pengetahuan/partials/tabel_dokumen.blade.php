{{-- Tabel Daftar Dokumen Materi Pengetahuan --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
        <h3 class="text-sm font-bold text-[#0F172A]">{{ __('marketing_products.knowledge_materials') }}</h3>
        <span class="text-xs text-[#64748B]">{{ __('marketing_products.document_count', ['count' => $documents->count()]) }}</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-[#0F172A]">
            <thead class="bg-[#F8FAFC] text-[11px] font-bold text-[#64748B] uppercase tracking-wider border-b border-[#E2E8F0]">
                <tr>
                    <th class="py-3 px-4">{{ __('marketing_products.doc_title_type') }}</th>
                    <th class="py-3 px-4">{{ __('marketing_products.doc_source') }}</th>
                    <th class="py-3 px-4">{{ __('marketing_products.material_status') }}</th>
                    <th class="py-3 px-4">{{ __('marketing_products.last_processed') }}</th>
                    <th class="py-3 px-4 text-center">{{ __('marketing_products.actions_col') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($documents as $doc)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-bold text-[#0F172A] block">{{ $doc->judul }}</span>
                            @php
                                $typeKey = 'type_' . strtolower($doc->tipe_dokumen);
                                $typeLabel = \Illuminate\Support\Facades\Lang::has('marketing_products.' . $typeKey)
                                    ? __('marketing_products.' . $typeKey)
                                    : $doc->tipe_dokumen;
                            @endphp
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569]">
                                {{ $typeLabel }}
                            </span>
                            @if($doc->berlaku_hingga)
                                <span class="text-[10px] text-[#64748B] ml-1">
                                    (s/d {{ $doc->berlaku_hingga->format('d/m/Y') }})
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($doc->nama_berkas_asli)
                                <span class="font-mono text-[11px] text-[#1D2F8C] flex items-center gap-1 truncate max-w-[200px]">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="truncate">{{ $doc->nama_berkas_asli }}</span>
                                </span>
                                <span class="text-[10px] text-[#64748B]">
                                    {{ number_format(($doc->ukuran_berkas ?? 0) / 1024, 1) }} KB
                                </span>
                            @else
                                <span class="text-[#64748B] italic">Teks Langsung</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($doc->status_indeks === 'terindeks')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>{{ __('marketing_products.status_ready') }}</span>
                                </span>
                            @elseif($doc->status_indeks === 'menunggu')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>{{ __('marketing_products.status_processing') }}</span>
                                </span>
                            @else
                                <div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                        {{ __('marketing_products.status_failed') }}
                                    </span>
                                    @if($doc->pesan_error)
                                        <p class="text-[10px] text-red-600 mt-0.5 max-w-[200px] truncate" title="{{ $doc->pesan_error }}">
                                            {{ $doc->pesan_error }}
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-[#64748B]">
                            {{ $doc->terakhir_disinkronkan_pada ? $doc->terakhir_disinkronkan_pada->format('d M Y, H:i') : __('marketing_products.never_processed') }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <form action="{{ route('manajer_pemasaran.produk.pengetahuan.sync', [$produk, $doc]) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors cursor-pointer flex items-center gap-1"
                                        title="{{ __('marketing_products.resync') }}"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <span>{{ __('marketing_products.resync') }}</span>
                                    </button>
                                </form>

                                <form action="{{ route('manajer_pemasaran.produk.pengetahuan.destroy', [$produk, $doc]) }}" method="POST" data-confirm="{{ __('marketing_products.confirm_delete_doc') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors cursor-pointer"
                                        title="{{ __('marketing_products.delete') }}"
                                    >
                                        {{ __('marketing_products.delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-[#64748B]">
                            <div class="max-w-sm mx-auto space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="font-bold text-[#0F172A]">{{ __('marketing_products.no_knowledge_materials') }}</p>
                                <p class="text-xs text-[#64748B]">{{ __('marketing_products.no_knowledge_materials_desc') }}</p>
                                <div class="pt-2">
                                    <button
                                        type="button"
                                        data-modal-open="modal-tambah-materi-pengetahuan"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>{{ __('marketing_products.add_material') }}</span>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
