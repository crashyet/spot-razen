{{-- Filter pemilihan brand untuk daftar segmen prospek --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3 sm:p-3.5 shadow-xs">
    <form method="GET" action="{{ route('staf_riset_data.segmen.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-2.5 sm:gap-3">
        @if ($brands->count() > 1)
            <div class="w-full sm:w-48 shrink-0">
                <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Brand</label>
                <select
                    id="brand_id"
                    name="brand_id"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                >
                    <option value="">Semua Brand</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) request('brand_id') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex-1 min-w-0">
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1">Cari Segmen</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Nama segmen atau deskripsi..."
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            />
        </div>

        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 px-4 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs"
            >
                Filter
            </button>
            @if (request()->hasAny(['brand_id', 'search']))
                <a
                    href="{{ route('staf_riset_data.segmen.index') }}"
                    class="h-10 px-3 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors flex items-center justify-center text-xs font-medium"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
