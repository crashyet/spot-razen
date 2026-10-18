{{-- Filter Pencarian dan Penyaringan Dokumen Proposal Solusi --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
    <form method="GET" action="{{ route('staf_cs_sales.proposal.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Cari Nomor / Judul / Prospek</label>
            <div class="relative">
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Contoh: PROP-2026 atau PT Maju"
                    class="w-full text-xs sm:text-sm pl-9 pr-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filter Brand --}}
        <div>
            <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Brand</label>
            <select
                name="brand_id"
                id="brand_id"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">Semua Brand</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Status --}}
        <div>
            <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Status Proposal</label>
            <select
                name="status"
                id="status"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui Manajer</option>
                <option value="presented" {{ request('status') === 'presented' ? 'selected' : '' }}>Dipresentasikan</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima Prospek</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        {{-- Tombol Aksi Filter --}}
        <div class="flex items-end gap-2">
            <button
                type="submit"
                class="w-full py-2 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors"
            >
                Terapkan
            </button>
            <a
                href="{{ route('staf_cs_sales.proposal.index') }}"
                class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs sm:text-sm font-semibold transition-colors text-center"
                title="Reset Filter"
            >
                Reset
            </a>
        </div>
    </form>
</div>
