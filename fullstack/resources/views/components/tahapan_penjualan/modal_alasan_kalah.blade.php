<x-modal
    id="modal-alasan-kalah"
    title="Alasan Prospek Kalah"
    description="Tahapan kalah mewajibkan pencatatan alasan agar riwayat kualifikasi prospek terdokumentasi dengan baik."
    size="md"
    :static="true"
>
    <form
        id="form-alasan-kalah"
        action="#"
        method="POST"
        class="p-5 sm:p-6 space-y-4"
    >
        @csrf
        <input type="hidden" name="tahapan_id" id="modal-alasan-kalah-tahap-id" value="">
        <input type="hidden" name="_item_id" id="modal-alasan-kalah-item-id" value="">

        {{-- Info Prospek Terpilih --}}
        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800">
            <span class="font-semibold block text-amber-900" id="modal-alasan-kalah-prospek-nama">Prospek Terpilih</span>
            <span>Anda sedang memindahkan prospek ini ke tahap akhir Kalah. Harap tentukan alasan utama kekalahan.</span>
        </div>

        {{-- Dropdown Kustom Alasan Kalah Wajib --}}
        <div class="space-y-1.5">
            <label for="modal-select-alasan-kalah" class="block text-xs font-semibold text-slate-700">
                Kategori Alasan Kalah <span class="text-rose-500">*</span>
            </label>
            @php
                $alasanOptions = [
                    'harga_tidak_sesuai' => 'Harga Tidak Sesuai',
                    'memilih_kompetitor' => 'Memilih Kompetitor',
                    'anggaran_belum_tersedia' => 'Anggaran Belum Tersedia',
                    'kebutuhan_berubah' => 'Kebutuhan Berubah',
                    'tidak_ada_respons' => 'Tidak Ada Respons',
                    'lainnya' => 'Alasan Lainnya',
                ];
            @endphp
            <x-custom-select
                name="kategori_alasan_kalah"
                id="modal-select-alasan-kalah"
                :options="$alasanOptions"
                placeholder="Pilih Alasan Kekalahan..."
                :required="true"
            />
            <p id="error-alasan-kalah" class="hidden text-xs text-rose-600 font-medium">
                Kategori alasan kalah wajib dipilih sebelum menyimpan.
            </p>
        </div>

        {{-- Catatan Tambahan --}}
        <div class="space-y-1.5">
            <label for="modal-catatan-alasan-kalah" class="block text-xs font-semibold text-slate-700">
                Catatan Tambahan (Opsional)
            </label>
            <textarea
                name="catatan_alasan_kalah"
                id="modal-catatan-alasan-kalah"
                rows="3"
                class="w-full px-3 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] transition-all resize-none shadow-2xs"
                placeholder="Tuliskan keterangan pendukung atau alasan kompetitif yang dihadapi..."
            ></textarea>
        </div>

        {{-- Tombol Tindakan --}}
        <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
            <button
                type="button"
                data-modal-close="modal-alasan-kalah"
                id="btn-batal-alasan-kalah"
                class="px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl transition-all shadow-2xs cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                id="btn-simpan-alasan-kalah"
                class="px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-blue-900 rounded-xl transition-all shadow-2xs cursor-pointer"
            >
                Simpan & Pindahkan
            </button>
        </div>
    </form>
</x-modal>
