{{-- Bilah Pencarian dan Penyaringan Aset Merek --}}
<form method="GET" action="{{ route('desainer_konten.aset_merek.index') }}" class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {{-- Filter Merek --}}
        <div>
            <label for="filter-merek" class="block text-xs font-semibold text-[#0F172A] mb-1">Merek</label>
            <select
                id="filter-merek"
                name="merek_id"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Tipe Aset --}}
        <div>
            <label for="filter-tipe" class="block text-xs font-semibold text-[#0F172A] mb-1">Tipe Aset</label>
            <select
                id="filter-tipe"
                name="tipe_aset"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Tipe</option>
                <option value="logo" {{ request('tipe_aset') == 'logo' ? 'selected' : '' }}>Logo</option>
                <option value="palet_warna" {{ request('tipe_aset') == 'palet_warna' ? 'selected' : '' }}>Palet Warna</option>
                <option value="tipografi" {{ request('tipe_aset') == 'tipografi' ? 'selected' : '' }}>Tipografi</option>
                <option value="panduan_merek" {{ request('tipe_aset') == 'panduan_merek' ? 'selected' : '' }}>Panduan Merek</option>
                <option value="aturan_klaim" {{ request('tipe_aset') == 'aturan_klaim' ? 'selected' : '' }}>Aturan Klaim Konten</option>
            </select>
        </div>

        {{-- Filter Status --}}
        <div>
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1">Status</label>
            <select
                id="filter-status"
                name="status"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="arsip" {{ request('status') == 'arsip' ? 'selected' : '' }}>Diarsipkan</option>
            </select>
        </div>

        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="filter-pencarian" class="block text-xs font-semibold text-[#0F172A] mb-1">Pencarian</label>
            <div class="flex gap-2">
                <input
                    type="text"
                    id="filter-pencarian"
                    name="pencarian"
                    value="{{ request('pencarian') }}"
                    placeholder="Nama aset..."
                    class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
                >
                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shrink-0"
                >
                    Cari
                </button>
                @if(request()->anyFilled(['merek_id', 'tipe_aset', 'status', 'pencarian']))
                    <a
                        href="{{ route('desainer_konten.aset_merek.index') }}"
                        class="px-3 py-2 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors flex items-center justify-center shrink-0"
                        title="Reset Filter"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </div>
</form>
