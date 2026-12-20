{{-- Form Parsial Tambah / Ubah Aset Merek --}}
<div class="space-y-4">
    {{-- Pemilihan Merek --}}
    <div>
        <label for="merek_id" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
            Merek Terotorisasi <span class="text-red-500">*</span>
        </label>
        <select
            id="merek_id"
            name="merek_id"
            required
            {{ isset($asset) ? 'disabled' : '' }}
            class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
        >
            <option value="">Pilih Merek...</option>
            @foreach($brands as $b)
                <option value="{{ $b->id }}" {{ (old('merek_id', $asset->merek_id ?? '')) == $b->id ? 'selected' : '' }}>
                    {{ $b->nama }} ({{ $b->nama_perusahaan }})
                </option>
            @endforeach
        </select>
        @if(isset($asset))
            <input type="hidden" name="merek_id" value="{{ $asset->merek_id }}">
        @endif
        @error('merek_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis Aset & Nama Aset --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="tipe_aset" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Tipe Aset <span class="text-red-500">*</span>
            </label>
            <select
                id="tipe_aset"
                name="tipe_aset"
                required
                {{ isset($asset) ? 'disabled' : '' }}
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="logo" {{ (old('tipe_aset', $asset->tipe_aset ?? '')) == 'logo' ? 'selected' : '' }}>Logo Resmi</option>
                <option value="palet_warna" {{ (old('tipe_aset', $asset->tipe_aset ?? '')) == 'palet_warna' ? 'selected' : '' }}>Palet Warna Brand</option>
                <option value="tipografi" {{ (old('tipe_aset', $asset->tipe_aset ?? '')) == 'tipografi' ? 'selected' : '' }}>Tipografi / Font</option>
                <option value="panduan_merek" {{ (old('tipe_aset', $asset->tipe_aset ?? '')) == 'panduan_merek' ? 'selected' : '' }}>Panduan Merek (Brand Guidelines)</option>
                <option value="aturan_klaim" {{ (old('tipe_aset', $asset->tipe_aset ?? '')) == 'aturan_klaim' ? 'selected' : '' }}>Aturan Kepatuhan Klaim</option>
            </select>
            @if(isset($asset))
                <input type="hidden" name="tipe_aset" value="{{ $asset->tipe_aset }}">
            @endif
            @error('tipe_aset')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama_aset" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Nama Aset <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="nama_aset"
                name="nama_aset"
                value="{{ old('nama_aset', $asset->nama_aset ?? '') }}"
                required
                placeholder="Contoh: Logo Utama Horisontal"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
            @error('nama_aset')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Relasi Produk dan Tipe Produk (Opsional) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="produk_id" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Kaitan Produk Khusus (Opsional)
            </label>
            <select
                id="produk_id"
                name="produk_id"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Aset Bersifat Umum untuk Merek</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ (old('produk_id', $asset->produk_id ?? '')) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
            @error('produk_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tipe_produk_id" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Kategori Tipe Produk (Opsional)
            </label>
            <select
                id="tipe_produk_id"
                name="tipe_produk_id"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Seluruh Tipe Produk</option>
                @foreach($productTypes as $pt)
                    <option value="{{ $pt->id }}" {{ (old('tipe_produk_id', $asset->tipe_produk_id ?? '')) == $pt->id ? 'selected' : '' }}>
                        {{ $pt->nama }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Field Khusus Palet Warna --}}
    <div id="field-palet-warna" class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0]">
        <label for="kode_warna_hex" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
            Kode Warna Heksadesimal
        </label>
        <div class="flex items-center gap-3">
            <input
                type="color"
                id="picker-warna"
                value="{{ old('kode_warna_hex', $asset->kode_warna_hex ?? '#1D2F8C') }}"
                class="h-9 w-12 rounded cursor-pointer border border-[#E2E8F0] bg-white p-0.5"
            >
            <input
                type="text"
                id="kode_warna_hex"
                name="kode_warna_hex"
                value="{{ old('kode_warna_hex', $asset->kode_warna_hex ?? '#1D2F8C') }}"
                placeholder="#1D2F8C"
                class="w-48 text-xs sm:text-sm font-mono rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden uppercase"
            >
        </div>
        @error('kode_warna_hex')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Field Unggah Berkas --}}
    <div id="field-berkas" class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0]">
        <label for="berkas" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
            Unggah Berkas Aset
            @if(isset($asset) && $asset->jalur_berkas)
                <span class="text-xs font-normal text-[#64748B]">(Biarkan kosong jika tidak ingin mengganti)</span>
            @endif
        </label>
        <input
            type="file"
            id="berkas"
            name="berkas"
            accept=".jpg,.jpeg,.png,.webp,.svg,.pdf,.ttf,.otf,.woff,.woff2"
            class="block w-full text-xs sm:text-sm text-[#64748B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF0FF] file:text-[#1D2F8C] hover:file:bg-[#D5E2FF]"
        >
        <p class="mt-1 text-[11px] text-[#64748B]">
            Mendukung format gambar (JPG, PNG, WEBP, SVG), dokumen PDF, dan font (TTF, OTF, WOFF). Maksimal 10MB.
        </p>
        @error('berkas')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Field Khusus Aturan Klaim --}}
    <div id="field-aturan-klaim" class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0] space-y-3">
        <h4 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-1.5">
            Aturan Klaim Konten & Penafian
        </h4>
        <div>
            <label for="klaim_terlarang" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Frasa / Kata Klaim Terlarang (Satu per baris)
            </label>
            <textarea
                id="klaim_terlarang"
                name="muatan_aturan[klaim_terlarang]"
                rows="3"
                placeholder="pasti sembuh&#10;garansi 100% untung&#10;bebas risiko"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >{{ old('muatan_aturan.klaim_terlarang', isset($asset->muatan_aturan['klaim_terlarang']) ? implode("\n", $asset->muatan_aturan['klaim_terlarang']) : '') }}</textarea>
        </div>
        <div>
            <label for="teks_wajib" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Teks Penafian Wajib / Disclaimer (Satu per baris)
            </label>
            <textarea
                id="teks_wajib"
                name="muatan_aturan[teks_wajib]"
                rows="2"
                placeholder="Hasil dapat bervariasi pada setiap individu&#10;Syarat dan ketentuan berlaku"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >{{ old('muatan_aturan.teks_wajib', isset($asset->muatan_aturan['teks_wajib']) ? implode("\n", $asset->muatan_aturan['teks_wajib']) : '') }}</textarea>
        </div>
        <div>
            <label for="nomor_izin" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Nomor Izin / Registrasi Resmi (BPOM / Kemenkes / HAKI)
            </label>
            <input
                type="text"
                id="nomor_izin"
                name="muatan_aturan[nomor_izin]"
                value="{{ old('muatan_aturan.nomor_izin', $asset->muatan_aturan['nomor_izin'] ?? '') }}"
                placeholder="Contoh: BPOM RI MD 123456789"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
        </div>
    </div>

    {{-- Status Aktif --}}
    <div class="flex items-center gap-2 pt-2">
        <input type="hidden" name="apakah_aktif" value="0">
        <input
            type="checkbox"
            id="apakah_aktif_{{ $asset?->id ?? 'create' }}"
            name="apakah_aktif"
            value="1"
            {{ old('apakah_aktif', $asset->apakah_aktif ?? true) ? 'checked' : '' }}
            class="h-4 w-4 rounded border-[#E2E8F0] text-[#1D2F8C] focus:ring-[#1D2F8C]"
        >
        <label for="apakah_aktif_{{ $asset?->id ?? 'create' }}" class="text-xs sm:text-sm font-medium text-[#0F172A]">
            Aset Aktif dan Siap Digunakan dalam Konten Pemasaran
        </label>
    </div>

    {{-- Tombol Aksi Simpan & Batal (MP-08) --}}
    <div class="flex items-center justify-end gap-2.5 pt-4 mt-4 border-t border-[#E2E8F0]">
        <button
            type="button"
            data-modal-close
            class="h-10 px-4 inline-flex items-center justify-center rounded-xl text-xs sm:text-sm font-semibold text-[#64748B] bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
        >
            Batal
        </button>
        <button
            type="submit"
            class="h-10 px-5 inline-flex items-center justify-center rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors shadow-xs cursor-pointer"
        >
            {{ $asset ? 'Simpan Perubahan Aset' : 'Simpan Aset Merek' }}
        </button>
    </div>
</div>
