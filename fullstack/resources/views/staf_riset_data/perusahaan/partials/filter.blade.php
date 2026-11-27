{{-- Filter pencarian dan atribut entitas bisnis perusahaan klien --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
    <form method="GET" action="{{ route('staf_riset_data.perusahaan.index') }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)_minmax(0,0.85fr)_minmax(0,0.85fr)_auto] gap-3 sm:gap-3.5 items-end">
            {{-- 1. Pencarian Kata Kunci --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1.5 whitespace-nowrap">
                    {{ __('dashboard.search') }}
                </label>
                <div class="relative">
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, kota, industri..."
                        class="w-full h-10 pl-9 pr-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
                    />
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- 2. Kategori Industri --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label for="category" class="block text-xs font-semibold text-[#0F172A] mb-1.5 whitespace-nowrap">
                    Kategori Industri
                </label>
                <select
                    id="category"
                    name="category"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors cursor-pointer"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories ?? [] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Skala Perusahaan --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label for="scale" class="block text-xs font-semibold text-[#0F172A] mb-1.5 whitespace-nowrap">
                    Skala Perusahaan
                </label>
                <select
                    id="scale"
                    name="scale"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors cursor-pointer"
                >
                    <option value="">Semua Skala</option>
                    @foreach ($scales ?? [] as $sKey => $sLabel)
                        <option value="{{ $sKey }}" {{ request('scale') === $sKey ? 'selected' : '' }}>
                            {{ $sLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 4. Kota / Lokasi --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label for="city" class="block text-xs font-semibold text-[#0F172A] mb-1.5 whitespace-nowrap">
                    Kota / Lokasi
                </label>
                <select
                    id="city"
                    name="city"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors cursor-pointer"
                >
                    <option value="">Semua Lokasi</option>
                    @foreach ($cities ?? [] as $ct)
                        <option value="{{ $ct }}" {{ request('city') === $ct ? 'selected' : '' }}>
                            {{ $ct }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 5. Tombol Filter & Reset --}}
            <div class="sm:col-span-1 lg:col-span-1 flex items-center gap-2">
                <button
                    type="submit"
                    class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#1D2F8C] hover:bg-[#17266F] text-white shadow-xs transition-colors cursor-pointer"
                    title="{{ __('dashboard.filter') }}"
                    aria-label="{{ __('dashboard.filter') }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <a
                    href="{{ route('staf_riset_data.perusahaan.index') }}"
                    class="h-10 w-10 shrink-0 inline-flex items-center justify-center rounded-lg bg-[#1D2F8C] hover:bg-[#17266F] text-white shadow-xs transition-colors cursor-pointer"
                    title="{{ __('dashboard.reset_filter') }}"
                    aria-label="{{ __('dashboard.reset_filter') }}"
                >
                    <svg class="w-4 h-4 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </a>
            </div>

            {{-- Filter Brand Opsional (Hanya jika pengguna mengelola lebih dari 1 brand) --}}
            @if (isset($brands) && $brands->count() > 1)
                <div class="sm:col-span-2 lg:col-span-5 pt-2 border-t border-slate-100 flex items-center gap-2">
                    <label for="brand_id" class="text-xs font-semibold text-[#0F172A] whitespace-nowrap">Brand:</label>
                    <select
                        id="brand_id"
                        name="brand_id"
                        class="h-9 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none cursor-pointer"
                    >
                        <option value="">Semua Brand</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}" {{ (string) request('brand_id') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->nama ?? $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </form>
</div>
