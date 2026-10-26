{{-- Filter dan Pencarian Dokumen Riset --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 mb-6 shadow-xs">
    <form method="GET" action="{{ route('staf_riset_data.riset.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="search" class="block text-xs font-medium text-[#64748B] mb-1">Cari Riset</label>
            <div class="relative">
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nomor, judul, atau nama prospek..."
                    class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filter Brand --}}
        <div>
            <label for="brand_id" class="block text-xs font-medium text-[#64748B] mb-1">Pilih Brand</label>
            <select
                id="brand_id"
                name="brand_id"
                class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
            >
                <option value="">Semua Brand</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" {{ (string) request('brand_id') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Status Riset --}}
        <div>
            <label for="status" class="block text-xs font-medium text-[#64748B] mb-1">Status Riset</label>
            <select
                id="status"
                name="status"
                class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
            >
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak / Perlu Revisi</option>
            </select>
        </div>

        {{-- Tombol Terapkan & Reset --}}
        <div class="flex items-end gap-2">
            <button
                type="submit"
                class="flex-1 px-4 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors shadow-xs"
            >
                Terapkan
            </button>
            @if (request()->hasAny(['search', 'brand_id', 'status']))
                <a
                    href="{{ route('staf_riset_data.riset.index') }}"
                    class="px-3 py-2 bg-[#EAF0FF] hover:bg-[#D6E4FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold rounded-xl transition-colors"
                    title="Reset Filter"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
