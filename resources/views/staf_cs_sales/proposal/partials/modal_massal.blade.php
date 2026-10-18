{{-- Modal Pembuatan Proposal Massal Berdasarkan Segmen --}}
<x-modal
    id="modal-proposal-massal"
    title="Pembuatan Proposal Massal"
    description="Generate proposal draft secara otomatis untuk seluruh prospek dalam segmen terpilih."
    size="lg"
>
    <form id="form-proposal-massal" method="POST" action="{{ route('staf_cs_sales.proposal.bulk.store') }}" class="space-y-4">
        @csrf

        {{-- Pilihan Segmen --}}
        <div>
            <label for="massal_segment_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Pilih Segmen Prospek <span class="text-rose-500">*</span>
            </label>
            <select name="segment_id" id="massal_segment_id" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                <option value="">-- Pilih Segmen --</option>
                @foreach ($segments as $seg)
                    <option value="{{ $seg->id }}">
                        {{ $seg->nama }} ({{ $seg->brand->name ?? 'Semua Merek' }}) - {{ $seg->leads_count ?? $seg->leads()->count() }} Prospek
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Judul Proposal --}}
        <div>
            <label for="massal_title" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Judul Dasar Proposal <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                name="title"
                id="massal_title"
                required
                value="Proposal Penawaran Solusi Produk"
                placeholder="Contoh: Proposal Penawaran Solusi Produk"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
            >
        </div>

        {{-- Masa Berlaku --}}
        <div>
            <label for="massal_valid_days" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Masa Berlaku Proposal (Hari) <span class="text-rose-500">*</span>
            </label>
            <input
                type="number"
                name="valid_days"
                id="massal_valid_days"
                min="1"
                max="365"
                value="30"
                required
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
            >
        </div>

        {{-- Catatan Pengantar --}}
        <div>
            <label for="massal_notes" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Catatan Pengantar / Syarat Ketentuan
            </label>
            <textarea
                name="notes"
                id="massal_notes"
                rows="3"
                placeholder="Catatan standar proposal yang akan disertakan pada draft..."
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
            ></textarea>
        </div>

        {{-- Kotak Keterangan Keamanan Validasi --}}
        <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-[#1D2F8C] space-y-1">
            <p class="font-semibold">Aturan Pembuatan Massal:</p>
            <ul class="list-disc list-inside space-y-0.5 text-[11px] text-[#1D2F8C]/80">
                <li>Hanya memproses prospek yang memiliki riset tervalidasi/disetujui.</li>
                <li>Prospek yang telah memiliki proposal aktif akan dilewati secara aman.</li>
                <li>Proposal yang dihasilkan berstatus draft untuk ditinjau lebih lanjut.</li>
            </ul>
        </div>
    </form>

    <x-slot:footer>
        <button
            type="button"
            data-modal-close="modal-proposal-massal"
            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs font-semibold transition-colors cursor-pointer"
        >
            Batal
        </button>
        <button
            type="submit"
            form="form-proposal-massal"
            class="px-4 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer"
        >
            Proses Proposal Massal
        </button>
    </x-slot:footer>
</x-modal>
