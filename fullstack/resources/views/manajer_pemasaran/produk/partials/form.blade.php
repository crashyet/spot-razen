@php
    $produk = $produk ?? $product ?? null;
    $brands = $brands ?? collect();
    $productTypes = $productTypes ?? $types ?? collect();
    $owners = $owners ?? collect();
    $prefix = isset($produk) ? "prod-edit-{$produk->id}-" : "prod-create-";
@endphp

@csrf

<div class="space-y-6">
    {{-- Notifikasi error validasi --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm text-red-700">
            <span class="font-bold block mb-1">Terdapat kesalahan pada isian formulir:</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kepemilikan, klasifikasi, dan kategori produk --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3 mb-4">
            Kepemilikan & Kategori Produk
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="{{ $prefix }}brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Brand Pemilik <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}brand_id"
                    name="brand_id"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('brand_id') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Pilih Brand...</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ (string) old('brand_id', $produk->brand_id ?? '') === (string) $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}product_type_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tipe Produk <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}product_type_id"
                    name="product_type_id"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('product_type_id') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Pilih Tipe Produk...</option>
                    @foreach($productTypes as $type)
                        <option value="{{ $type->id }}" {{ (string) old('product_type_id', $produk->product_type_id ?? '') === (string) $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}owner_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Penanggung Jawab (PIC)
                </label>
                <select
                    id="{{ $prefix }}owner_id"
                    name="owner_id"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Belum Ditugaskan</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" {{ (string) old('owner_id', $produk->owner_id ?? '') === (string) $owner->id ? 'selected' : '' }}>
                            {{ $owner->name }} ({{ $owner->roleEnum()?->label() ?? $owner->role }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Informasi inti produk --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3 mb-4">
            Informasi Produk
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}name"
                    name="name"
                    value="{{ old('name', $produk->name ?? '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('name') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Paket Konsultasi Strategi Bisnis"
                >
            </div>

            <div class="md:col-span-2">
                <label for="{{ $prefix }}description" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Deskripsi Lengkap Produk <span class="text-xs text-[#64748B] font-normal">(Wajib jika status Aktif)</span>
                </label>
                <textarea
                    id="{{ $prefix }}description"
                    name="description"
                    rows="3"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Jelaskan nilai, manfaat, dan deskripsi produk..."
                >{{ old('description', $produk->description ?? '') }}</textarea>
            </div>

            <div>
                <label for="{{ $prefix }}target_market" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Target Pasar Ideal (ICP)
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}target_market"
                    name="target_market"
                    value="{{ old('target_market', $produk->target_market ?? '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: UMKM Bertumbuh, Perusahaan Manufaktur"
                >
            </div>

            <div>
                <label for="{{ $prefix }}service_area" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Wilayah Layanan
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}service_area"
                    name="service_area"
                    value="{{ old('service_area', $produk->service_area ?? '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Seluruh Indonesia, Jabodetabek, Global"
                >
            </div>

            <div class="md:col-span-2">
                <label for="{{ $prefix }}terms_conditions" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Syarat dan Ketentuan Layanan
                </label>
                <textarea
                    id="{{ $prefix }}terms_conditions"
                    name="terms_conditions"
                    rows="2"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Klausul penting, ketentuan pembatalan, masa tenggang, dsb..."
                >{{ old('terms_conditions', $produk->terms_conditions ?? '') }}</textarea>
            </div>

            <div>
                <label for="{{ $prefix }}status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Status Produk <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}status"
                    name="status"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="draft" {{ old('status', $produk->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draf (Penyusunan)</option>
                    <option value="active" {{ old('status', $produk->status ?? 'draft') === 'active' ? 'selected' : '' }}>Aktif (Siap Ditawarkan)</option>
                    <option value="paused" {{ old('status', $produk->status ?? 'draft') === 'paused' ? 'selected' : '' }}>Jeda (Dihentikan Sementara)</option>
                    <option value="archived" {{ old('status', $produk->status ?? 'draft') === 'archived' ? 'selected' : '' }}>Arsip (Riwayat Selesai)</option>
                </select>
                <p class="text-[11px] text-[#64748B] mt-1">Produk draf dapat disimpan tanpa melengkapi seluruh data, namun aktivasi membutuhkan kelengkapan data wajib.</p>
            </div>

            @php
                $selectedLangs = old('bahasa_aktif', isset($produk) ? ($produk->bahasa_aktif ?? ['id']) : ['id']);
                if (!is_array($selectedLangs)) {
                    $selectedLangs = ['id'];
                }
            @endphp
            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Bahasa Aktif Bot AI (CB-09)
                </label>
                <div class="grid grid-cols-2 gap-2 mt-1">
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] cursor-pointer text-xs">
                        <input type="checkbox" name="bahasa_aktif[]" value="id" {{ in_array('id', $selectedLangs) ? 'checked' : '' }} class="rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="font-medium text-[#0F172A]">🇮🇩 Indonesia (id)</span>
                    </label>
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] cursor-pointer text-xs">
                        <input type="checkbox" name="bahasa_aktif[]" value="en" {{ in_array('en', $selectedLangs) ? 'checked' : '' }} class="rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="font-medium text-[#0F172A]">🇬🇧 English (en)</span>
                    </label>
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] cursor-pointer text-xs">
                        <input type="checkbox" name="bahasa_aktif[]" value="ar" {{ in_array('ar', $selectedLangs) ? 'checked' : '' }} class="rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="font-medium text-[#0F172A]">🇸🇦 Arab (ar)</span>
                    </label>
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] cursor-pointer text-xs">
                        <input type="checkbox" name="bahasa_aktif[]" value="zh" {{ in_array('zh', $selectedLangs) ? 'checked' : '' }} class="rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="font-medium text-[#0F172A]">🇨🇳 Mandarin (zh)</span>
                    </label>
                </div>
                <p class="text-[11px] text-[#64748B] mt-1">Bot AI akan otomatis mendeteksi dan membalas dalam bahasa pelanggan sesuai pilihan yang diaktifkan.</p>
            </div>
        </div>
    </div>

    {{-- Atribut khusus dinamis sesuai tipe produk --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-3 mb-4">
            <h3 class="text-sm font-bold text-[#0F172A]">
                Atribut Khusus Dinamis
            </h3>
            <p class="text-xs text-[#64748B] mt-0.5">
                Nilai atribut disesuaikan secara otomatis berdasarkan tipe produk yang dipilih di atas.
            </p>
        </div>

        <div
            class="dynamic-product-fields space-y-4"
            data-product-types="{{ json_encode($productTypes) }}"
            data-saved-values="{{ json_encode(old('custom_fields', isset($produk) ? ($produk->custom_field_values ?? []) : [])) }}"
        >
            <p class="no-type-alert text-xs text-[#64748B] py-2">Pilih Tipe Produk di atas untuk memuat isian atribut khusus.</p>
        </div>
    </div>

    {{-- Tanya jawab produk (FAQ) --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">
                    Tanya Jawab Produk (FAQ)
                </h3>
                <p class="text-xs text-[#64748B] mt-0.5">Daftar pertanyaan umum untuk membantu tim pemasaran dan prospek.</p>
            </div>
            <button
                type="button"
                class="add-faq-btn px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                + Tambah FAQ
            </button>
        </div>

        @php
            $existingFaq = old('faq', isset($produk) && is_array($produk->faq) ? $produk->faq : []);
        @endphp

        <div class="faq-container space-y-3" data-faq-count="{{ count($existingFaq) }}">
            @forelse($existingFaq as $idx => $item)
                <div class="faq-row p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-2 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-[#1D2F8C]">Tanya Jawab #{{ $loop->iteration }}</span>
                        <button type="button" class="remove-faq-btn text-xs text-red-600 hover:text-red-700 font-medium cursor-pointer">Hapus</button>
                    </div>
                    <input
                        type="text"
                        name="faq[{{ $idx }}][question]"
                        value="{{ $item['question'] ?? '' }}"
                        placeholder="Pertanyaan..."
                        class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    >
                    <textarea
                        name="faq[{{ $idx }}][answer]"
                        rows="2"
                        placeholder="Jawaban..."
                        class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    >{{ $item['answer'] ?? '' }}</textarea>
                </div>
            @empty
                <p class="empty-faq-alert text-xs text-[#64748B] py-2 text-center">Belum ada FAQ yang ditambahkan.</p>
            @endforelse
        </div>
    </div>

    {{-- Tombol aksi simpan dan batal formulir produk --}}
    <div class="flex items-center justify-end gap-3 pt-2">
        <a
            href="{{ route('manajer_pemasaran.produk.index') }}"
            data-modal-close
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Batal
        </a>
        <button
            type="submit"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
        >
            Simpan Master Produk
        </button>
    </div>
</div>
