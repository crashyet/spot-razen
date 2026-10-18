@csrf

@php
    $prefix = isset($variant) ? "var-edit-{$variant->id}-" : "var-create-";
@endphp

<div class="space-y-4">
    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
            <span class="font-bold block mb-0.5">Terdapat kesalahan isian:</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3">
            Informasi Paket / Varian
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Nama Varian / Paket <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}name"
                    name="name"
                    value="{{ old('name', $variant->name ?? '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('name') ? 'border-red-500' : 'border-[#CBD5E1]' }} focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Paket Starter 1 Bulan, Lisensi Korporat"
                >
            </div>

            <div>
                <label for="{{ $prefix }}sku" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Kode Varian (SKU) <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}sku"
                    name="sku"
                    value="{{ old('sku', $variant->sku ?? '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('sku') ? 'border-red-500' : 'border-[#CBD5E1]' }} focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: KONSUL-STRAT-01"
                >
            </div>

            <div>
                <label for="{{ $prefix }}price" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    id="{{ $prefix }}price"
                    name="price"
                    value="{{ old('price', $variant->price ?? 0) }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('price') ? 'border-red-500' : 'border-[#CBD5E1]' }} focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="{{ $prefix }}quota" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Kuota / Stok Tersedia <span class="text-xs text-[#64748B] font-normal">(Kosongkan jika tak terbatas)</span>
                </label>
                <input
                    type="number"
                    min="0"
                    id="{{ $prefix }}quota"
                    name="quota"
                    value="{{ old('quota', $variant->quota ?? '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    placeholder="Nilai 0 otomatis dianggap habis / tidak tersedia"
                >
            </div>

            <div>
                <label for="{{ $prefix }}valid_from" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Periode Mulai Berlaku
                </label>
                <input
                    type="date"
                    id="{{ $prefix }}valid_from"
                    name="valid_from"
                    value="{{ old('valid_from', isset($variant) && $variant->valid_from ? $variant->valid_from->format('Y-m-d') : '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="{{ $prefix }}valid_until" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Periode Selesai Berlaku
                </label>
                <input
                    type="date"
                    id="{{ $prefix }}valid_until"
                    name="valid_until"
                    value="{{ old('valid_until', isset($variant) && $variant->valid_until ? $variant->valid_until->format('Y-m-d') : '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="{{ $prefix }}tax_info" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Informasi Pajak / Harga Bertingkat
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}tax_info"
                    name="tax_info"
                    value="{{ old('tax_info', $variant->tax_info ?? '') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Sudah termasuk PPN 11%, Min. 5 lisensi"
                >
            </div>

            <div>
                <label for="{{ $prefix }}is_active" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Status Varian
                </label>
                <select
                    id="{{ $prefix }}is_active"
                    name="is_active"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
                    <option value="1" {{ old('is_active', ($variant->is_active ?? true) ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif Ditawarkan</option>
                    <option value="0" {{ old('is_active', ($variant->is_active ?? true) ? '1' : '0') === '0' ? 'selected' : '' }}>Nonaktif / Tidak Ditawarkan</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="{{ $prefix }}special_conditions" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Syarat Khusus Varian
                </label>
                <textarea
                    id="{{ $prefix }}special_conditions"
                    name="special_conditions"
                    rows="2"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    placeholder="Ketentuan batasan sesi, kuota revisi, atau syarat paket khusus ini..."
                >{{ old('special_conditions', $variant->special_conditions ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Tombol Tindakan --}}
    <div class="flex items-center justify-end gap-3 pt-2">
        <a
            href="{{ route('manajer_pemasaran.produk.varian.index', $product) }}"
            data-modal-close
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Batal
        </a>
        <button
            type="submit"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
        >
            Simpan Varian Produk
        </button>
    </div>
</div>
