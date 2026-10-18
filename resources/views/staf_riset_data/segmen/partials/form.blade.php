@php
    $isEdit = isset($segmen) && $segmen !== null;
    $prefix = $prefix ?? ($isEdit ? "edit-segmen-{$segmen->id}-" : 'create-segmen-');
    $filters = $isEdit && is_array($segmen->filters) ? $segmen->filters : [];
@endphp

<div class="space-y-4 text-xs sm:text-sm">

    {{-- Brand & Tipe Segmen --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        @if (! $isEdit)
            <div>
                <label for="{{ $prefix }}brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Brand Binaan <span class="text-rose-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}brand_id"
                    name="brand_id"
                    required
                    class="w-full h-10 rounded-lg border @error('brand_id') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Pilih Brand</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) old('brand_id', $segmen->brand_id ?? '') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div class="{{ $isEdit ? 'sm:col-span-2' : '' }}">
            <label for="{{ $prefix }}type" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Tipe Segmentasi <span class="text-rose-500">*</span>
            </label>
            <select
                id="{{ $prefix }}type"
                name="type"
                required
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            >
                <option value="dynamic" {{ old('type', $segmen->type ?? 'dynamic') === 'dynamic' ? 'selected' : '' }}>Dinamis (Otomatis menghitung prospek sesuai kriteria filter)</option>
                <option value="static" {{ old('type', $segmen->type ?? '') === 'static' ? 'selected' : '' }}>Statis (Koleksi prospek tetap / snapshot terkunci)</option>
            </select>
        </div>
    </div>

    {{-- Nama Segmen --}}
    <div>
        <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Nama Segmen Prospek <span class="text-rose-500">*</span>
        </label>
        <input
            type="text"
            id="{{ $prefix }}name"
            name="name"
            value="{{ old('name', $segmen->name ?? '') }}"
            required
            placeholder="Contoh: Manufaktur Skala Menengah Jawa Timur"
            class="w-full h-10 rounded-lg border @error('name') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        />
        @error('name')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="{{ $prefix }}description" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Tujuan & Deskripsi Segmen
        </label>
        <textarea
            id="{{ $prefix }}description"
            name="description"
            rows="2"
            placeholder="Jelaskan karakteristik sasaran atau tujuan promosi segmen ini..."
            class="w-full rounded-lg border border-[#E2E8F0] bg-white p-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        >{{ old('description', $segmen->description ?? '') }}</textarea>
    </div>

    {{-- Kriteria Filter Dinamis --}}
    <div class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0] space-y-3">
        <span class="text-xs font-bold text-[#0F172A] block uppercase tracking-wider">
            Konfigurasi Kriteria Filter Dinamis
        </span>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="{{ $prefix }}filter_city" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Kota / Wilayah Target
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}filter_city"
                    name="filters[city]"
                    value="{{ old('filters.city', $filters['city'] ?? '') }}"
                    placeholder="Semua kota atau sebutkan kota..."
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>

            <div>
                <label for="{{ $prefix }}filter_industry" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Kategori Industri Perusahaan
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}filter_industry"
                    name="filters[industry_category]"
                    value="{{ old('filters.industry_category', $filters['industry_category'] ?? '') }}"
                    placeholder="Semua industri atau sebutkan kategori..."
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div>
                <label for="{{ $prefix }}filter_scale" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Skala Bisnis
                </label>
                <select
                    id="{{ $prefix }}filter_scale"
                    name="filters[scale]"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Semua Skala</option>
                    <option value="micro" {{ old('filters.scale', $filters['scale'] ?? '') === 'micro' ? 'selected' : '' }}>Mikro</option>
                    <option value="small" {{ old('filters.scale', $filters['scale'] ?? '') === 'small' ? 'selected' : '' }}>Kecil</option>
                    <option value="medium" {{ old('filters.scale', $filters['scale'] ?? '') === 'medium' ? 'selected' : '' }}>Menengah</option>
                    <option value="enterprise" {{ old('filters.scale', $filters['scale'] ?? '') === 'enterprise' ? 'selected' : '' }}>Korporat / Enterprise</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}filter_wa" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Status Izin WhatsApp
                </label>
                <select
                    id="{{ $prefix }}filter_wa"
                    name="filters[whatsapp_consent_status]"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Semua Status Izin</option>
                    <option value="granted" {{ old('filters.whatsapp_consent_status', $filters['whatsapp_consent_status'] ?? '') === 'granted' ? 'selected' : '' }}>Wajib Sah / Opt-In</option>
                    <option value="unverified" {{ old('filters.whatsapp_consent_status', $filters['whatsapp_consent_status'] ?? '') === 'unverified' ? 'selected' : '' }}>Belum Diverifikasi</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}filter_email" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Status Izin Email
                </label>
                <select
                    id="{{ $prefix }}filter_email"
                    name="filters[email_consent_status]"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Semua Status Izin</option>
                    <option value="granted" {{ old('filters.email_consent_status', $filters['email_consent_status'] ?? '') === 'granted' ? 'selected' : '' }}>Wajib Sah / Opt-In</option>
                    <option value="unverified" {{ old('filters.email_consent_status', $filters['email_consent_status'] ?? '') === 'unverified' ? 'selected' : '' }}>Belum Diverifikasi</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="{{ $prefix }}filter_campaign" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Berdasarkan Kampanye
                </label>
                <select
                    id="{{ $prefix }}filter_campaign"
                    name="filters[campaign_id]"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Semua Kampanye</option>
                    @foreach ($campaigns as $c)
                        <option value="{{ $c->id }}" {{ (string) old('filters.campaign_id', $filters['campaign_id'] ?? '') === (string) $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}filter_product" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Berdasarkan Minat Produk
                </label>
                <select
                    id="{{ $prefix }}filter_product"
                    name="filters[product_id]"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="">Semua Produk</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" {{ (string) old('filters.product_id', $filters['product_id'] ?? '') === (string) $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Footer Aksi --}}
    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
        @if ($isEdit)
            <button
                type="button"
                data-modal-close="modal-ubah-segmen-{{ $segmen->id }}"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                Batal
            </button>
        @else
            <button
                type="button"
                data-modal-close="modal-tambah-segmen"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                Batal
            </button>
        @endif

        <button
            type="submit"
            class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Segmen' }}
        </button>
    </div>
</div>
