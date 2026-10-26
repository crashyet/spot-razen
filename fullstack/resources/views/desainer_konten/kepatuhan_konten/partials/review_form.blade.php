{{-- Form Keputusan Peninjauan Resmi & Dispensasi Klaim --}}
<div class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-xs">
    <h2 class="text-sm font-bold text-[#0F172A] mb-4">Catat Keputusan Peninjauan Resmi</h2>

    <form action="{{ route('desainer_konten.kepatuhan_konten.review', $template) }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-[#64748B] mb-2">Tindakan Peninjauan <span class="text-rose-500">*</span></label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="flex items-center gap-3 p-3 rounded-lg border border-[#E2E8F0] cursor-pointer hover:bg-slate-50">
                    <input type="radio" name="tindakan" value="request_revision" checked class="text-[#1D2F8C] focus:ring-[#1D2F8C]">
                    <div>
                        <span class="block text-xs font-bold text-[#0F172A]">Minta Revisi</span>
                        <span class="block text-[11px] text-[#64748B]">Kembalikan ke desainer dengan catatan</span>
                    </div>
                </label>

                <label class="flex items-center gap-3 p-3 rounded-lg border border-[#E2E8F0] cursor-pointer hover:bg-slate-50">
                    <input type="radio" name="tindakan" value="approve" {{ $template->status_kepatuhan === 'flagged' ? 'disabled' : '' }} class="text-[#1D2F8C] focus:ring-[#1D2F8C]">
                    <div>
                        <span class="block text-xs font-bold text-[#0F172A]">Setujui Publikasi</span>
                        <span class="block text-[11px] text-[#64748B]">
                            @if($template->status_kepatuhan === 'flagged')
                                Terkunci karena ada pelanggaran klaim
                            @else
                                Materi lolos dan siap dipublikasikan
                            @endif
                        </span>
                    </div>
                </label>

                @can('grantException', $template)
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-purple-200 bg-purple-50/30 cursor-pointer hover:bg-purple-50">
                        <input type="radio" name="tindakan" value="grant_exception" class="text-purple-700 focus:ring-purple-700">
                        <div>
                            <span class="block text-xs font-bold text-purple-900">Beri Dispensasi Sah</span>
                            <span class="block text-[11px] text-purple-700">Khusus Pemilik Produk / Otoritas Sah</span>
                        </div>
                    </label>
                @endcan
            </div>
        </div>

        {{-- Kolom Alasan Pengecualian (Tampil Dinamis via JavaScript) --}}
        <div id="kolom-dispensasi" class="hidden p-4 rounded-lg bg-purple-50 border border-purple-200 space-y-3">
            <div>
                <label class="block text-xs font-bold text-purple-900 mb-1">
                    Kategori Alasan Pengecualian Resmi <span class="text-rose-500">*</span>
                </label>
                <x-custom-select
                    name="kategori_alasan_pengecualian"
                    id="kategori_alasan_pengecualian"
                    placeholder="Pilih Kategori Alasan Sah..."
                    :options="[
                        'persetujuan_pemilik_produk' => 'Persetujuan Resmi Pemilik Produk',
                        'dokumen_hukum_tervalidasi' => 'Dokumen Hukum & Legal Terverifikasi',
                        'izin_khusus_direksi' => 'Izin Khusus Direksi / Manajemen Eksekutif',
                        'konteks_edukasi_non_komersial' => 'Konteks Edukasi Non-Komersial',
                    ]"
                />
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#64748B] mb-1">
                Catatan Peninjauan / Alasan Lengkap <span class="text-rose-500">*</span>
            </label>
            <textarea
                name="catatan_peninjauan"
                rows="3"
                required
                placeholder="Tuliskan catatan revisi, dasar persetujuan, atau pertimbangan hukum pemberian dispensasi..."
                class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            ></textarea>
            @error('catatan_peninjauan')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 text-xs font-bold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                Simpan Keputusan Peninjauan
            </button>
        </div>
    </form>
</div>
