{{-- Filter pencarian, brand, tipe, dan status master produk --}}
<div class="p-4 bg-white rounded-xl border border-[#E2E8F0] shadow-xs">
    <form method="GET" action="{{ route('manajer_pemasaran.produk.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="lg:col-span-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama produk, deskripsi, atau target pasar..."
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
        </div>
        <div>
            <select
                name="brand_id"
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <option value="">Semua Brand</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ (string) request('brand_id') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <select
                name="product_type_id"
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <option value="">Semua Tipe</option>
                @foreach(($types ?? $productTypes ?? []) as $t)
                    <option value="{{ $t->id }}" {{ (string) request('product_type_id') === (string) $t->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <select
                name="status"
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <option value="">Semua Status</option>
                @foreach(['draft' => 'Draf', 'active' => 'Aktif', 'archived' => 'Diarsipkan'] as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>
                        {{ $lbl }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-5 flex justify-end gap-2 pt-1">
            <a
                href="{{ route('manajer_pemasaran.produk.index') }}"
                class="px-3.5 py-1.5 text-xs sm:text-sm font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
            >
                Reset
            </a>
            <button
                type="submit"
                class="px-4 py-1.5 text-xs sm:text-sm font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
            >
                Terapkan Filter
            </button>
        </div>
    </form>
</div>
