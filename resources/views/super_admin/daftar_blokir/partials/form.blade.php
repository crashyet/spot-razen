{{-- Form input untuk penambahan entri daftar blokir global --}}
<div class="space-y-4 text-xs sm:text-sm">
    <div>
        <label for="block_type" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Kanal / Tipe Identifier <span class="text-rose-500">*</span>
        </label>
        <select
            id="block_type"
            name="type"
            required
            class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        >
            <option value="whatsapp" {{ old('type') === 'whatsapp' ? 'selected' : '' }}>Nomor WhatsApp (Contoh: 08123456789 atau 628123456789)</option>
            <option value="email" {{ old('type') === 'email' ? 'selected' : '' }}>Alamat Email (Contoh: nama@domain.com)</option>
            <option value="domain" {{ old('type') === 'domain' ? 'selected' : '' }}>Seluruh Domain (Contoh: spamdomain.com)</option>
        </select>
    </div>

    <div>
        <label for="block_identifier" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Nilai Identifier <span class="text-rose-500">*</span>
        </label>
        <input
            type="text"
            id="block_identifier"
            name="identifier"
            value="{{ old('identifier') }}"
            required
            placeholder="Masukkan nomor, email, atau nama domain..."
            class="w-full h-10 rounded-lg border @error('identifier') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        />
        @error('identifier')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="block_source" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Sumber Permintaan
        </label>
        <input
            type="text"
            id="block_source"
            name="source"
            value="{{ old('source', 'Permintaan Langsung Klien (Unsubscribe)') }}"
            placeholder="Contoh: Tiket CS, Permintaan Klien, Laporan Spam"
            class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        />
    </div>

    <div>
        <label for="block_reason" class="block text-xs font-semibold text-[#0F172A] mb-1">
            Alasan Pemblokiran
        </label>
        <textarea
            id="block_reason"
            name="reason"
            rows="2"
            placeholder="Catatan tambahan mengenai latar belakang pemblokiran..."
            class="w-full rounded-lg border border-[#E2E8F0] bg-white p-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
        >{{ old('reason') }}</textarea>
    </div>

    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
        <button
            type="button"
            data-modal-close="modal-tambah-blokir"
            class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
        >
            Batal
        </button>
        <button
            type="submit"
            class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
        >
            Simpan Pemblokiran
        </button>
    </div>
</div>
