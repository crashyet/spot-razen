{{-- Modal Tambah Kebijakan Retensi Data --}}
<x-modal
    id="modal-tambah-kebijakan"
    title="Tambah Kebijakan Retensi Data"
    description="Tetapkan aturan masa simpan data dan tindakan otomatis terhadap data prospek non-aktif."
    size="lg"
>
    <form id="form-kebijakan-retensi" method="POST" action="{{ route('super_admin.pusat_kepatuhan.kebijakan.store') }}" class="space-y-4">
        @csrf

        {{-- Nama Kebijakan --}}
        <div>
            <label for="nama_kebijakan" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Nama Kebijakan <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                name="nama"
                id="nama_kebijakan"
                required
                placeholder="Misal: Retensi Prospek Pasif 180 Hari"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
            >
        </div>

        {{-- Cakupan Merek --}}
        <div>
            <label for="merek_id_kebijakan" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Cakupan Merek
            </label>
            <select name="merek_id" id="merek_id_kebijakan" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                <option value="">Semua Merek (Global Organisasi)</option>
                @foreach ($brands as $br)
                    <option value="{{ $br->id }}">{{ $br->nama }}</option>
                @endforeach
            </select>
            <p class="text-[11px] text-[#64748B] mt-0.5">Pilih merek tertentu atau kosongkan untuk berlaku di seluruh entitas merek.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            {{-- Batas Hari Non-Aktif --}}
            <div>
                <label for="periode_hari" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Batas Masa Simpan (Hari) <span class="text-rose-500">*</span>
                </label>
                <input
                    type="number"
                    name="periode_hari"
                    id="periode_hari"
                    required
                    min="30"
                    max="3650"
                    value="180"
                    class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
                >
            </div>

            {{-- Tindakan --}}
            <div>
                <label for="tindakan_kebijakan" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Tindakan Retensi <span class="text-rose-500">*</span>
                </label>
                <select name="tindakan" id="tindakan_kebijakan" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                    <option value="anonimkan">Anonimkan Data Pribadi (Disarankan)</option>
                    <option value="hapus">Hapus Permanen</option>
                </select>
            </div>
        </div>

        {{-- Deskripsi Kebijakan --}}
        <div>
            <label for="deskripsi_kebijakan" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Deskripsi dan Dasar Kebijakan
            </label>
            <textarea
                name="deskripsi"
                id="deskripsi_kebijakan"
                rows="2"
                placeholder="Alasan kepatuhan organisasi atau hukum perlindungan data pribadi..."
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white"
            ></textarea>
        </div>

        <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-[#1D2F8C] space-y-1">
            <span class="font-semibold block">Proteksi Integritas Bisnis:</span>
            <p class="text-[11px] text-[#1D2F8C]/80">Prospek yang memiliki proposal aktif atau transaksi berjalan akan secara otomatis dilindungi dan dikecualikan dari retensi.</p>
        </div>
    </form>

    <x-slot:footer>
        <button
            type="button"
            data-modal-close="modal-tambah-kebijakan"
            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs font-semibold transition-colors cursor-pointer"
        >
            Batal
        </button>
        <button
            type="submit"
            form="form-kebijakan-retensi"
            class="px-4 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer"
        >
            Simpan Kebijakan
        </button>
    </x-slot:footer>
</x-modal>
