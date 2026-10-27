{{-- Filter pencarian, brand, saluran, dan status kampanye --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
    <form method="GET" action="{{ route('manajer_pemasaran.kampanye.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-3">
        {{-- Pencarian --}}
        <div class="flex-1 min-w-0">
            <label for="filter-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Pencarian Kampanye</label>
            <div class="relative">
                <input
                    type="text"
                    id="filter-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kampanye, tujuan, atau target..."
                    class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white rounded-lg border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Brand --}}
        <div class="w-full sm:w-44 lg:w-44 shrink-0">
            <label for="filter-brand" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Brand</label>
            <select
                id="filter-brand"
                name="brand_id"
                class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-lg border border-[#E2E8F0] text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition cursor-pointer"
            >
                <option value="">Semua Brand</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ (string) request('brand_id') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Saluran --}}
        <div class="w-full sm:w-44 lg:w-44 shrink-0">
            <label for="filter-channel" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Saluran</label>
            <select
                id="filter-channel"
                name="channel"
                class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-lg border border-[#E2E8F0] text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition cursor-pointer"
            >
                <option value="">Semua Saluran</option>
                <option value="outbound" {{ request('channel') === 'outbound' ? 'selected' : '' }}>Jemput Bola (Outbound)</option>
                <option value="ads" {{ request('channel') === 'ads' ? 'selected' : '' }}>Iklan Berbayar (Ads)</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="w-full sm:w-40 lg:w-40 shrink-0">
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Status</label>
            <select
                id="filter-status"
                name="status"
                class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-lg border border-[#E2E8F0] text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition cursor-pointer"
            >
                <option value="">Semua Status</option>
                @foreach(['draft' => 'Draf', 'active' => 'Siap Jalan', 'running' => 'Berjalan', 'paused' => 'Dijeda', 'completed' => 'Selesai', 'archived' => 'Diarsipkan'] as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>
                        {{ $lbl }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Aksi --}}
        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 px-4 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs flex items-center justify-center cursor-pointer"
            >
                Terapkan Filter
            </button>
            @if(request()->anyFilled(['search', 'brand_id', 'channel', 'status']))
                <a
                    href="{{ route('manajer_pemasaran.kampanye.index') }}"
                    class="h-10 px-3 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors flex items-center justify-center text-xs sm:text-sm font-semibold cursor-pointer"
                    title="Reset Filter"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
