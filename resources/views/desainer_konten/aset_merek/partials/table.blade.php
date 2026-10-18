{{-- Tampilan Grid dan Tabel Aset Merek --}}
@if($assets->isEmpty())
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-8 text-center shadow-xs">
        <div class="mx-auto w-12 h-12 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[#1D2F8C] mb-3">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <h3 class="text-sm font-bold text-[#0F172A]">Belum Ada Aset Merek</h3>
        <p class="mt-1 text-xs text-[#64748B] max-w-md mx-auto">
            Tidak ditemukan aset merek untuk kriteria penyaringan ini. Silakan tambahkan logo, palet warna, tipografi, atau aturan klaim baru.
        </p>
        <div class="mt-4">
            <button
                type="button"
                data-modal-open="modal-tambah-aset-merek"
                class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer"
            >
                Tambah Aset Pertama
            </button>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($assets as $asset)
            <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden flex flex-col justify-between shadow-xs transition-shadow hover:shadow-md">
                {{-- Pratinjau Visual / Header Kartu --}}
                <div class="p-4 bg-slate-50 border-b border-[#E2E8F0] flex items-center justify-center min-h-[140px] relative">
                    {{-- Status Badge --}}
                    <div class="absolute top-2 right-2">
                        @if($asset->apakah_aktif)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                Diarsipkan
                            </span>
                        @endif
                    </div>

                    {{-- Konten Pratinjau Berdasarkan Tipe Aset --}}
                    @if($asset->tipe_aset === 'logo' && $asset->jalur_berkas)
                        <img
                            src="{{ asset('storage/' . $asset->jalur_berkas) }}"
                            alt="{{ $asset->nama_aset }}"
                            class="max-h-24 max-w-full object-contain"
                            loading="lazy"
                        >
                    @elseif($asset->tipe_aset === 'palet_warna' && $asset->kode_warna_hex)
                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-16 h-16 rounded-xl border-2 border-white shadow-xs" style="background-color: {{ $asset->kode_warna_hex }};"></div>
                            <span class="font-mono text-xs font-bold text-[#0F172A]">{{ $asset->kode_warna_hex }}</span>
                        </div>
                    @elseif($asset->tipe_aset === 'aturan_klaim')
                        <div class="text-center p-2">
                            <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 mb-1">
                                Aturan Kepatuhan Klaim
                            </span>
                            <p class="text-[11px] text-[#64748B] line-clamp-2">
                                {{ count($asset->muatan_aturan['klaim_terlarang'] ?? []) }} frasa terlarang terdaftar
                            </p>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center text-[#64748B]">
                            <svg class="w-10 h-10 mb-1 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-[11px] font-medium text-[#64748B] uppercase tracking-wider">{{ str_replace('_', ' ', $asset->tipe_aset) }}</span>
                        </div>
                    @endif
                </div>

                {{-- Informasi Aset --}}
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="inline-block w-2 h-2 rounded-full" style="background-color: {{ $asset->brand->warna_utama ?? '#1D2F8C' }};"></span>
                            <span class="text-xs font-semibold text-[#1D2F8C] truncate">{{ $asset->brand->nama }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-[#0F172A] line-clamp-1 mb-1" title="{{ $asset->nama_aset }}">
                            {{ $asset->nama_aset }}
                        </h4>
                        <div class="flex flex-wrap gap-1 mb-3">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                {{ ucwords(str_replace('_', ' ', $asset->tipe_aset)) }}
                            </span>
                            @if($asset->product)
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700">
                                    {{ $asset->product->nama }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tindakan Aksi --}}
                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <a
                                href="{{ route('desainer_konten.aset_merek.show', $asset) }}"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
                            >
                                Detail
                            </a>
                            <button
                                type="button"
                                data-modal-open="modal-ubah-aset-merek-{{ $asset->id }}"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
                            >
                                Ubah
                            </button>
                        </div>
                        @if($asset->jalur_berkas)
                            <a
                                href="{{ route('desainer_konten.aset_merek.download', $asset) }}"
                                class="p-1.5 rounded-lg text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors"
                                title="Unduh Berkas"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Navigasi Paginasi --}}
    <div class="mt-4">
        {{ $assets->links() }}
    </div>
@endif
