{{-- Detail Parsial Aset Merek --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Kolom Kiri: Pratinjau Visual & Aksi Berkas --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block mb-3">
                Pratinjau Fisik Aset
            </span>

            @if($asset->tipe_aset === 'logo' && $asset->jalur_berkas)
                <div class="p-6 bg-slate-50 rounded-xl border border-[#E2E8F0] flex items-center justify-center min-h-[180px]">
                    <img
                        src="{{ asset('storage/' . $asset->jalur_berkas) }}"
                        alt="{{ $asset->nama_aset }}"
                        class="max-h-36 max-w-full object-contain"
                    >
                </div>
            @elseif($asset->tipe_aset === 'palet_warna' && $asset->kode_warna_hex)
                <div class="p-6 bg-slate-50 rounded-xl border border-[#E2E8F0] flex flex-col items-center justify-center gap-2">
                    <div class="w-24 h-24 rounded-2xl border-4 border-white shadow-md" style="background-color: {{ $asset->kode_warna_hex }};"></div>
                    <span class="font-mono text-base font-bold text-[#0F172A]">{{ $asset->kode_warna_hex }}</span>
                </div>
            @elseif($asset->tipe_aset === 'aturan_klaim')
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-center">
                    <span class="text-xs font-bold text-amber-800 block mb-1">Pedoman Kepatuhan Klaim</span>
                    <span class="text-[11px] text-amber-700">Aturan pembatasan klaim dan teks penafian wajib</span>
                </div>
            @else
                <div class="p-6 bg-slate-50 rounded-xl border border-[#E2E8F0] text-center text-[#64748B]">
                    <svg class="w-12 h-12 mx-auto mb-2 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs font-medium uppercase tracking-wider">{{ str_replace('_', ' ', $asset->tipe_aset) }}</span>
                </div>
            @endif

            @if($asset->jalur_berkas)
                <div class="mt-4 pt-4 border-t border-[#E2E8F0]">
                    <a
                        href="{{ route('desainer_konten.aset_merek.download', $asset) }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Berkas Aset
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom Kanan: Metadata & Informasi Lengkap --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-4">
                Informasi & Spesifikasi Aset
            </h3>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div>
                    <dt class="text-[#64748B] text-xs">Merek Terkait</dt>
                    <dd class="font-bold text-[#0F172A] mt-0.5">{{ $asset->brand->nama }} ({{ $asset->brand->nama_perusahaan }})</dd>
                </div>

                <div>
                    <dt class="text-[#64748B] text-xs">Tipe Aset</dt>
                    <dd class="font-semibold text-[#1D2F8C] mt-0.5">{{ ucwords(str_replace('_', ' ', $asset->tipe_aset)) }}</dd>
                </div>

                <div>
                    <dt class="text-[#64748B] text-xs">Produk Terkait</dt>
                    <dd class="font-medium text-[#0F172A] mt-0.5">{{ $asset->product->nama ?? 'Aset Umum Merek' }}</dd>
                </div>

                <div>
                    <dt class="text-[#64748B] text-xs">Tipe Produk</dt>
                    <dd class="font-medium text-[#0F172A] mt-0.5">{{ $asset->productType->nama ?? 'Semua Kategori' }}</dd>
                </div>

                <div>
                    <dt class="text-[#64748B] text-xs">Status Ketersediaan</dt>
                    <dd class="mt-0.5">
                        @if($asset->apakah_aktif)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif Operasional
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                Diarsipkan
                            </span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-[#64748B] text-xs">Dibuat Oleh</dt>
                    <dd class="font-medium text-[#0F172A] mt-0.5">{{ $asset->creator->name ?? 'Sistem' }} ({{ $asset->created_at->format('d M Y, H:i') }})</dd>
                </div>
            </dl>

            {{-- Detail Spesifik Aturan Klaim Merek --}}
            @if($asset->tipe_aset === 'aturan_klaim' && is_array($asset->muatan_aturan))
                <div class="mt-5 pt-5 border-t border-[#E2E8F0] space-y-4">
                    <h4 class="text-xs sm:text-sm font-bold text-[#0F172A]">
                        Aturan & Frasa Kepatuhan Konten
                    </h4>

                    @if(!empty($asset->muatan_aturan['nomor_izin']))
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <span class="text-xs font-semibold text-[#64748B] block">Nomor Izin / Registrasi Resmi:</span>
                            <span class="text-xs font-mono font-bold text-[#0F172A]">{{ $asset->muatan_aturan['nomor_izin'] }}</span>
                        </div>
                    @endif

                    <div>
                        <span class="text-xs font-semibold text-red-700 block mb-1.5">
                            Daftar Klaim Terlarang (Dilarang Digunakan dalam Materi Promosi):
                        </span>
                        <ul class="list-disc list-inside space-y-1 text-xs text-[#0F172A] bg-red-50 p-3 rounded-lg border border-red-200">
                            @forelse($asset->muatan_aturan['klaim_terlarang'] ?? [] as $klaim)
                                <li>{{ $klaim }}</li>
                            @empty
                                <li class="text-[#64748B]">Tidak ada klaim spesifik yang didaftarkan.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div>
                        <span class="text-xs font-semibold text-[#1D2F8C] block mb-1.5">
                            Teks Penafian Wajib / Disclaimer:
                        </span>
                        <ul class="list-disc list-inside space-y-1 text-xs text-[#0F172A] bg-[#EAF0FF] p-3 rounded-lg border border-blue-200">
                            @forelse($asset->muatan_aturan['teks_wajib'] ?? [] as $teks)
                                <li>{{ $teks }}</li>
                            @empty
                                <li class="text-[#64748B]">Tidak ada penafian wajib yang didaftarkan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        {{-- Tindakan Aset --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 flex flex-wrap items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('desainer_konten.aset_merek.index', ['action' => 'edit', 'edit_id' => $asset->id]) }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
                >
                    Ubah Metadata
                </a>
                <form method="POST" action="{{ route('desainer_konten.aset_merek.toggle-status', $asset) }}">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
                    >
                        {{ $asset->apakah_aktif ? 'Arsipkan Aset' : 'Aktifkan Kembali' }}
                    </button>
                </form>
            </div>

            <form
                method="POST"
                action="{{ route('desainer_konten.aset_merek.destroy', $asset) }}"
                data-confirm="Apakah Anda yakin ingin menghapus aset merek ini secara permanen?"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-red-700 bg-red-50 hover:bg-red-100 transition-colors cursor-pointer"
                >
                    Hapus Aset
                </button>
            </form>
        </div>
    </div>
</div>
