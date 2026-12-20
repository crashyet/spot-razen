{{-- Modal Tambah Kampanye Broadcast dengan Backdrop Blur --}}
<x-modal
    id="modal-tambah-broadcast"
    :title="__('marketing_campaigns.create_broadcast_title')"
    :description="__('marketing_campaigns.create_broadcast_desc')"
    size="4xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_broadcast')"
>
    <form action="{{ route('manajer_pemasaran.broadcast.store') }}" method="POST" class="space-y-5">
        @csrf
        <input type="hidden" name="_action" value="create_broadcast">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {{-- Merek / Brand --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Merek / Brand <span class="text-rose-500">*</span>
                </label>
                <select name="merek_id" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-white">
                    <option value="">Pilih Brand...</option>
                    @foreach($brands ?? [] as $b)
                        <option value="{{ $b->id }}" {{ old('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama ?? $b->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Segmen Sasaran --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Segmen Sasaran
                </label>
                <select name="segmen_id" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-white">
                    <option value="">Semua Prospek Merek (Tanpa Segmen Khusus)</option>
                    @foreach($segments ?? [] as $s)
                        <option value="{{ $s->id }}" {{ old('segmen_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama ?? $s->name }} ({{ $s->jumlah_anggota ?? 0 }} prospek)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Nama Kampanye <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Promo Akhir Bulan Konsultasi" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Kanal Pengiriman <span class="text-rose-500">*</span>
                </label>
                <select name="kanal" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-white">
                    <option value="whatsapp" {{ old('kanal', 'whatsapp') == 'whatsapp' ? 'selected' : '' }}>WhatsApp Resmi (Gateway Terproteksi)</option>
                    <option value="email" {{ old('kanal') == 'email' ? 'selected' : '' }}>Email Pemasaran</option>
                </select>
            </div>
        </div>

        {{-- Jadwal Pengiriman & Subjek (BC-03) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="broadcast_jadwal_kirim" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Jadwal Pengiriman (Opsional — BC-03)
                </label>
                <input
                    type="datetime-local"
                    id="broadcast_jadwal_kirim"
                    name="jadwal_kirim"
                    value="{{ old('jadwal_kirim') }}"
                    class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-white"
                >
                <p class="text-[11px] text-slate-400 mt-0.5">Kosongkan untuk kirim segera saat diluncurkan, atau isi tanggal & jam untuk penjadwalan otomatis.</p>
            </div>

            <div>
                <label for="broadcast_subjek_a" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Subjek Email (Khusus Kanal Email)
                </label>
                <input
                    type="text"
                    id="broadcast_subjek_a"
                    name="subjek_a"
                    value="{{ old('subjek_a') }}"
                    placeholder="Contoh: Penawaran Khusus Bulan Ini dari Razen"
                    class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2"
                >
            </div>
        </div>

        {{-- Template Pemasaran --}}
        <div>
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                Template Pemasaran (Opsional)
            </label>
            <select name="template_pemasaran_id" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-white">
                <option value="">Pilih Template Terverifikasi atau Ketik Bebas di Bawah...</option>
                @foreach($templates ?? [] as $t)
                    <option value="{{ $t->id }}">{{ $t->judul ?? $t->title }}</option>
                @endforeach
            </select>
        </div>

        {{-- Pesan Broadcast --}}
        <div>
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                Isi Pesan Siaran <span class="text-rose-500">*</span>
            </label>
            <textarea name="pesan" rows="4" required placeholder="Halo Kak {nama}, kami dari {merek} ingin menginformasikan promo spesial..." class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl p-3 font-mono">{{ old('pesan') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-0.5">Variabel: {nama}, {merek}, {perusahaan}, {kota}</p>
        </div>

        {{-- Parameter Perlindungan --}}
        <div class="border-t border-slate-200 pt-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#1D2F8C] mb-2">Parameter Jeda & Circuit Breaker</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Kuota/Hari</label>
                    <input type="number" name="kuota_harian" value="{{ old('kuota_harian', 50) }}" min="1" max="5000" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Jeda Min (s)</label>
                    <input type="number" name="jeda_min_detik" value="{{ old('jeda_min_detik', 15) }}" min="1" max="300" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Jeda Maks (s)</label>
                    <input type="number" name="jeda_maks_detik" value="{{ old('jeda_maks_detik', 45) }}" min="1" max="300" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Ambang Stop (%)</label>
                    <input type="number" step="0.1" name="ambang_gagal_persen" value="{{ old('ambang_gagal_persen', 3.0) }}" min="0.5" max="50" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-200">
            <button
                type="button"
                data-modal-close="modal-tambah-broadcast"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
            >
                {{ __('dashboard.cancel') }}
            </button>
            <button
                type="submit"
                class="inline-flex items-center px-5 py-2 text-xs sm:text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-xs transition cursor-pointer"
            >
                Simpan & Lakukan Audit Filter &rarr;
            </button>
        </div>
    </form>
</x-modal>
