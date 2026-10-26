{{-- Formulir unggah berkas batch CSV atau XLSX --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-5">
    <form action="{{ route('staf_riset_data.lead.import.parse') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Brand Entitas Tujuan <span class="text-rose-500">*</span>
                </label>
                <select
                    id="brand_id"
                    name="brand_id"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
                    <option value="">-- Pilih Brand --</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) old('brand_id') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="file" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Berkas CSV atau XLSX <span class="text-rose-500">* (Maksimal 10 MB)</span>
                </label>
                <input
                    type="file"
                    id="file"
                    name="file"
                    required
                    accept=".csv,.xlsx,.txt"
                    class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                />
            </div>
        </div>

        {{-- Panduan Format Berkas --}}
        <div class="p-3.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs text-[#64748B] space-y-1.5">
            <span class="font-bold text-[#0F172A] block">Ketentuan Berkas Batch:</span>
            <p>&bull; Format berkas didukung: CSV (pemisah koma atau titik koma) dan Microsoft Excel (.xlsx).</p>
            <p>&bull; Baris pertama berkas wajib memuat judul kolom seperti Nama, Telepon, Email, Perusahaan, dll.</p>
            <p>&bull; Setiap baris wajib memiliki Nama Prospek serta minimal satu kanal kontak aktif (nomor telepon atau email).</p>
            <p>&bull; Nomor telepon akan otomatis dinormalisasi ke standar Indonesia (+62) dan diperiksa terhadap Daftar Blokir Global.</p>
        </div>

        <div class="flex justify-end pt-2">
            <button
                type="submit"
                class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                Lanjutkan ke Pemetaan Kolom
            </button>
        </div>
    </form>
</div>
