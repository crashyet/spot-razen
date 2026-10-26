{{-- Filter pencarian, brand, saluran, dan status kampanye --}}
<div class="p-4 bg-white rounded-xl border border-[#E2E8F0] shadow-xs">
    <form method="GET" action="{{ route('manajer_pemasaran.kampanye.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="lg:col-span-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama kampanye, tujuan, atau target..."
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
                name="channel"
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <option value="">Semua Saluran</option>
                <option value="outbound" {{ request('channel') === 'outbound' ? 'selected' : '' }}>Jemput Bola (Outbound)</option>
                <option value="ads" {{ request('channel') === 'ads' ? 'selected' : '' }}>Iklan Berbayar (Ads)</option>
            </select>
        </div>
        <div>
            <select
                name="status"
                class="w-full px-3 py-1.5 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                <option value="">Semua Status</option>
                @foreach(['draft' => 'Draf', 'active' => 'Siap Jalan', 'running' => 'Berjalan', 'paused' => 'Dijeda', 'completed' => 'Selesai', 'archived' => 'Diarsipkan'] as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>
                        {{ $lbl }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-5 flex justify-end gap-2 pt-1">
            <a
                href="{{ route('manajer_pemasaran.kampanye.index') }}"
                class="px-3.5 py-1.5 text-xs sm:text-sm font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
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
