{{-- Form Parsial Template Pemasaran dengan Pengelompokan Tab Terorganisasi --}}
@php
    $brandOptions = $brands->pluck('nama', 'id')->all();
    $categoryOptions = [
        'landing_page' => 'Landing Page',
        'seksi_proposal' => 'Seksi Penawaran Proposal',
        'naskah_pesan' => 'Naskah Komunikasi (WhatsApp / Email)',
        'faq' => 'Kompilasi Pertanyaan Sering Diajukan',
    ];
    $productOptions = $products->pluck('nama', 'id')->all();
    $campaignOptions = $campaigns->pluck('nama', 'id')->all();
@endphp

<div class="template-modal-form space-y-4">
    {{-- Bilah Tab Pengelompokan Bagian Formulir --}}
    <div class="flex border-b border-[#E2E8F0] gap-2">
        <button
            type="button"
            data-template-tab="info"
            class="px-3.5 py-2 text-xs sm:text-sm border-b-2 border-[#1D2F8C] text-[#1D2F8C] bg-[#EAF0FF] font-bold rounded-t-lg transition-colors cursor-pointer"
        >
            1. Informasi Template
        </button>
        <button
            type="button"
            data-template-tab="konten"
            class="px-3.5 py-2 text-xs sm:text-sm border-b-2 border-transparent text-[#64748B] hover:text-[#0F172A] rounded-t-lg transition-colors cursor-pointer"
        >
            2. Konten Pemasaran
        </button>
        <button
            type="button"
            data-template-tab="blok"
            class="px-3.5 py-2 text-xs sm:text-sm border-b-2 border-transparent text-[#64748B] hover:text-[#0F172A] rounded-t-lg transition-colors cursor-pointer"
        >
            3. Susunan Blok
        </button>
    </div>

    {{-- Panel 1: Informasi Template --}}
    <div class="template-tab-panel space-y-4" data-tab-name="info">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                    Merek Terotorisasi <span class="text-red-500">*</span>
                </label>
                @if(isset($template))
                    <input type="hidden" name="merek_id" value="{{ $template->merek_id }}">
                    <input type="text" disabled value="{{ $template->brand->nama ?? '-' }}" class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-slate-50 px-3 py-2 text-[#64748B]">
                @else
                    <x-custom-select
                        name="merek_id"
                        :options="$brandOptions"
                        :value="old('merek_id')"
                        placeholder="Pilih Merek..."
                        :required="true"
                    />
                @endif
                @error('merek_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                    Kategori Template <span class="text-red-500">*</span>
                </label>
                @if(isset($template))
                    <input type="hidden" name="kategori" value="{{ $template->kategori }}">
                    <input type="text" disabled value="{{ $categoryOptions[$template->kategori] ?? $template->kategori }}" class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-slate-50 px-3 py-2 text-[#64748B]">
                @else
                    <x-custom-select
                        name="kategori"
                        :options="$categoryOptions"
                        :value="old('kategori', 'landing_page')"
                        placeholder="Pilih Kategori..."
                        :required="true"
                    />
                @endif
                @error('kategori')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                    Produk Terkait (Opsional)
                </label>
                <x-custom-select
                    name="produk_id"
                    :options="$productOptions"
                    :value="old('produk_id', $template->produk_id ?? '')"
                    placeholder="Semua Produk Merek"
                />
                @error('produk_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                    Kampanye Terkait (Opsional)
                </label>
                <x-custom-select
                    name="kampanye_id"
                    :options="$campaignOptions"
                    :value="old('kampanye_id', $template->kampanye_id ?? '')"
                    placeholder="Tidak Terikat Kampanye Khusus"
                />
                @error('kampanye_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="judul-{{ $template->id ?? 'baru' }}" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Judul Template <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="judul-{{ $template->id ?? 'baru' }}"
                name="judul"
                value="{{ old('judul', $template->judul ?? '') }}"
                required
                placeholder="Contoh: Template Landing Page Peluncuran Produk Unggulan"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
            @error('judul')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Panel 2: Konten Pemasaran --}}
    <div class="template-tab-panel hidden space-y-4" data-tab-name="konten">
        <div>
            <label for="tajuk_utama-{{ $template->id ?? 'baru' }}" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Tajuk Utama / Headline Promosi
            </label>
            <input
                type="text"
                id="tajuk_utama-{{ $template->id ?? 'baru' }}"
                name="tajuk_utama"
                value="{{ old('tajuk_utama', $template->tajuk_utama ?? '') }}"
                placeholder="Contoh: Solusi Otomasi Pemasaran Terpadu untuk Pertumbuhan Bisnis Anda"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
        </div>

        <div>
            <label for="isi_konten-{{ $template->id ?? 'baru' }}" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Isi Konten Narasi / Pesan <span class="text-red-500">*</span>
            </label>
            <textarea
                id="isi_konten-{{ $template->id ?? 'baru' }}"
                name="isi_konten"
                rows="5"
                required
                placeholder="Tuliskan narasi lengkap penawaran, pesan promosi, atau deskripsi penawaran solusi..."
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >{{ old('isi_konten', $template->isi_konten ?? '') }}</textarea>
            @error('isi_konten')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ajakan_bertindak-{{ $template->id ?? 'baru' }}" class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Teks Ajakan Bertindak (Tombol Aksi)
            </label>
            <input
                type="text"
                id="ajakan_bertindak-{{ $template->id ?? 'baru' }}"
                name="ajakan_bertindak"
                value="{{ old('ajakan_bertindak', $template->ajakan_bertindak ?? '') }}"
                placeholder="Contoh: Daftar Sekarang, Konsultasi Gratis, Hubungi Tim Layanan"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
        </div>
    </div>

    {{-- Panel 3: Susunan Blok --}}
    <div class="template-tab-panel hidden space-y-4" data-tab-name="blok">
        @include('desainer_konten.template_pemasaran.partials.blocks_editor')

        @if(isset($template))
            <div class="p-3.5 bg-blue-50/60 rounded-xl border border-blue-200">
                <label for="catatan_perubahan-{{ $template->id }}" class="block text-xs sm:text-sm font-semibold text-[#1D2F8C] mb-1">
                    Catatan Revisi Versi Baru (v{{ $template->versi + 1 }})
                </label>
                <input
                    type="text"
                    id="catatan_perubahan-{{ $template->id }}"
                    name="catatan_perubahan"
                    placeholder="Contoh: Mengubah tajuk penawaran dan menyusun ulang bagian konten."
                    class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
                >
                <p class="mt-1 text-[11px] text-[#64748B]">
                    Menyimpan form ini akan otomatis membuat snapshot Versi {{ $template->versi + 1 }} tanpa menghapus riwayat versi sebelumnya.
                </p>
            </div>
        @endif
    </div>
</div>
