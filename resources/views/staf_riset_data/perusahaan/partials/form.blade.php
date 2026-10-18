@php
    $isEdit = isset($business) && $business !== null;
    $prefix = $prefix ?? ($isEdit ? "edit-business-{$business->id}-" : 'create-business-');
@endphp

<div class="space-y-4">
    {{-- Brand Afiliasi --}}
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
                    <option value="{{ $b->id }}" {{ (string) old('brand_id', $business->brand_id ?? '') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    {{-- Nama Perusahaan & Kategori Industri --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Nama Perusahaan / Entitas Bisnis <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                id="{{ $prefix }}name"
                name="name"
                value="{{ old('name', $business->name ?? '') }}"
                required
                placeholder="Contoh: PT Razen Optima Digital"
                class="w-full h-10 rounded-lg border @error('name') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="{{ $prefix }}industry_category" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Kategori Industri <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                id="{{ $prefix }}industry_category"
                name="industry_category"
                value="{{ old('industry_category', $business->industry_category ?? '') }}"
                required
                placeholder="Contoh: Perhotelan, Ritel, Teknologi..."
                class="w-full h-10 rounded-lg border @error('industry_category') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
            @error('industry_category')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Skala Usaha & Kota --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}scale" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Skala Bisnis
            </label>
            <select
                id="{{ $prefix }}scale"
                name="scale"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            >
                <option value="">Pilih Skala</option>
                <option value="micro" {{ old('scale', $business->scale ?? '') === 'micro' ? 'selected' : '' }}>Mikro</option>
                <option value="small" {{ old('scale', $business->scale ?? '') === 'small' ? 'selected' : '' }}>Kecil</option>
                <option value="medium" {{ old('scale', $business->scale ?? '') === 'medium' ? 'selected' : '' }}>Menengah</option>
                <option value="enterprise" {{ old('scale', $business->scale ?? '') === 'enterprise' ? 'selected' : '' }}>Korporat / Enterprise</option>
            </select>
        </div>

        <div>
            <label for="{{ $prefix }}city" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Kota / Wilayah
            </label>
            <input
                type="text"
                id="{{ $prefix }}city"
                name="city"
                value="{{ old('city', $business->city ?? '') }}"
                placeholder="Contoh: Surabaya, Jakarta Selatan..."
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
        </div>
    </div>

    {{-- Kontak Telepon & Email Perusahaan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}phone" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Telepon Kantor
            </label>
            <input
                type="text"
                id="{{ $prefix }}phone"
                name="phone"
                value="{{ old('phone', $business->phone ?? '') }}"
                placeholder="021-xxxxxx atau 0812xxxx"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
        </div>

        <div>
            <label for="{{ $prefix }}email" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Email Perusahaan
            </label>
            <input
                type="email"
                id="{{ $prefix }}email"
                name="email"
                value="{{ old('email', $business->email ?? '') }}"
                placeholder="kontak@perusahaan.com"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
        </div>
    </div>

    {{-- Website & Alamat --}}
    <div>
        <label for="{{ $prefix }}website" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Website Resmi
        </label>
        <input
            type="text"
            id="{{ $prefix }}website"
            name="website"
            value="{{ old('website', $business->website ?? '') }}"
            placeholder="perusahaan.com atau https://perusahaan.com"
            class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        />
    </div>

    <div>
        <label for="{{ $prefix }}address" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Alamat Lengkap
        </label>
        <textarea
            id="{{ $prefix }}address"
            name="address"
            rows="2"
            placeholder="Gedung, jalan, kelurahan, kecamatan..."
            class="w-full rounded-lg border border-[#E2E8F0] bg-white p-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        >{{ old('address', $business->address ?? '') }}</textarea>
    </div>

    {{-- Footer Aksi --}}
    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
        @if ($isEdit)
            <button
                type="button"
                data-modal-close="modal-ubah-perusahaan-{{ $business->id }}"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                Batal
            </button>
        @else
            <button
                type="button"
                data-modal-close="modal-tambah-perusahaan"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                Batal
            </button>
        @endif

        <button
            type="submit"
            class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Perusahaan' }}
        </button>
    </div>
</div>
