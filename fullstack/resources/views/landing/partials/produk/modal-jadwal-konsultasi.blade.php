{{-- Modal Penjadwalan Temu / Konsultasi / Demo (LP-11) --}}
<x-modal id="modal-jadwal-konsultasi" title="Jadwalkan Konsultasi atau Demo Layanan" :autoOpen="$errors->has('waktu_jadwal') || $errors->has('tanggal_jadwal')">
    <form action="{{ route('landing.produk.jadwal.store', $product->slug) }}" method="POST" class="space-y-4">
        @csrf
        <p class="text-xs text-slate-500 leading-relaxed">
            Pilih waktu pertemuan langsung dengan tim spesialis kami untuk konsultasi kebutuhan, demo sistem, atau survei kesiapan operasional.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required value="{{ old('nama') }}" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl outline-hidden focus:ring-2 focus:ring-[#1D2F8C]" placeholder="Nama Anda / Perusahaan">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif</label>
                <input type="tel" name="telepon" required value="{{ old('telepon') }}" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl outline-hidden focus:ring-2 focus:ring-[#1D2F8C]" placeholder="08xxxxxxxxxx">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl outline-hidden focus:ring-2 focus:ring-[#1D2F8C]" placeholder="email@perusahaan.com">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Pertemuan</label>
                <select name="tipe_layanan" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl bg-white outline-hidden focus:ring-2 focus:ring-[#1D2F8C]">
                    <option value="konsultasi">Konsultasi Kebutuhan</option>
                    <option value="demo">Demo Produk / Presentasi</option>
                    <option value="survei">Survei Teknis Lapangan</option>
                    <option value="test_drive">Uji Coba / Test Drive Unit</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pertemuan</label>
                <input type="date" name="tanggal_jadwal" min="{{ date('Y-m-d') }}" required value="{{ old('tanggal_jadwal', date('Y-m-d', strtotime('+1 day'))) }}" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl outline-hidden focus:ring-2 focus:ring-[#1D2F8C]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan Jam Pertemuan</label>
                <select name="waktu_jadwal" required class="w-full text-xs p-2.5 border border-slate-200 rounded-xl bg-white outline-hidden focus:ring-2 focus:ring-[#1D2F8C]">
                    <option value="09:00">09:00 WIB (Pagi)</option>
                    <option value="10:30">10:30 WIB (Pagi)</option>
                    <option value="13:30">13:30 WIB (Siang)</option>
                    <option value="15:00">15:00 WIB (Sore)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan / Agenda Khusus</label>
            <textarea name="catatan" rows="2" class="w-full text-xs p-2.5 border border-slate-200 rounded-xl outline-hidden focus:ring-2 focus:ring-[#1D2F8C]" placeholder="Sebutkan kebutuhan khusus atau pertanyaan spesifik yang ingin dibahas..."></textarea>
        </div>

        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" name="persetujuan_pdp" value="1" required class="mt-0.5 rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                <span class="text-[11px] text-slate-600 leading-tight">
                    Saya menyetujui pemrosesan data kontak untuk konfirmasi jadwal temu resmi sesuai Undang-Undang Perlindungan Data Pribadi (UU PDP).
                </span>
            </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <button type="button" data-modal-close="modal-jadwal-konsultasi" class="px-4 py-2 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors">
                Batal
            </button>
            <button type="submit" class="px-5 py-2.5 bg-[#1D2F8C] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 shadow-xs transition-colors">
                Konfirmasi Jadwal Temu
            </button>
        </div>
    </form>
</x-modal>
