<x-modal
    id="modal-kelola-tahap"
    title="Pengaturan Tahapan Penjualan Produk"
    description="Sesuaikan alur kualifikasi dan tahapan penjualan khusus produk {{ $product->nama }} tanpa coding."
    size="3xl"
>
    <div class="p-5 sm:p-6 space-y-6">
        {{-- Daftar Tahapan yang Sedang Aktif --}}
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                Tahapan Saat Ini ({{ $product->nama }})
            </h4>

            <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100 bg-white">
                @foreach ($pipelineData['stages'] as $stg)
                    <div class="p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            {{-- Indikator Titik Biru #1D2F8C --}}
                            <span class="w-3.5 h-3.5 rounded-full bg-[#1D2F8C] shrink-0"></span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $stg->nama }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">Urutan {{ $stg->urutan }}</span>
                                    @if ($stg->tipe_tahap === 'menang')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">Menang</span>
                                    @elseif ($stg->tipe_tahap === 'kalah')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-100 text-rose-800">Kalah (Wajib Alasan)</span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-slate-500">{{ $stg->items->count() }} prospek terdaftar</span>
                            </div>
                        </div>

                        {{-- Tindakan Hapus Aman --}}
                        <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                            <form
                                action="{{ route('manajer_pemasaran.tahapan_penjualan.stage.destroy', $stg->id) }}"
                                method="POST"
                                data-confirm="Hapus tahapan {{ $stg->nama }}? Pastikan prospek telah dipindahkan jika ada."
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors text-xs cursor-pointer"
                                    title="Hapus tahap"
                                    aria-label="Hapus tahap {{ $stg->nama }}"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Form Tambah Tahap Baru --}}
        <div class="pt-5 border-t border-slate-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                Tambah Tahapan Baru
            </h4>

            <form
                action="{{ route('manajer_pemasaran.tahapan_penjualan.stage.store', $product->id) }}"
                method="POST"
                class="grid grid-cols-1 sm:grid-cols-12 gap-3"
            >
                @csrf
                <div class="sm:col-span-7 space-y-1">
                    <label for="nama_tahap_baru" class="block text-xs font-semibold text-slate-700">
                        Nama Tahap <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama"
                        id="nama_tahap_baru"
                        required
                        placeholder="Contoh: Demo Produk, Audit Kebutuhan"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shadow-2xs"
                    >
                </div>

                <div class="sm:col-span-5 space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">
                        Tipe Tahapan
                    </label>
                    @php
                        $tipeOptions = [
                            'kustom' => 'Tahap Standar / Kualifikasi',
                            'menang' => 'Tahap Akhir (Menang / Deal)',
                            'kalah' => 'Tahap Akhir (Kalah / Batal)',
                        ];
                    @endphp
                    <x-custom-select
                        name="tipe_tahap"
                        id="tipe_tahap_baru"
                        :options="$tipeOptions"
                        value="kustom"
                        placeholder="Pilih Tipe Tahapan..."
                    />
                </div>

                <input type="hidden" name="warna" value="#1D2F8C">

                <div class="sm:col-span-12 flex justify-end pt-2">
                    <button
                        type="submit"
                        class="px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-blue-900 rounded-xl transition-all shadow-2xs inline-flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambahkan Tahap</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-modal>
