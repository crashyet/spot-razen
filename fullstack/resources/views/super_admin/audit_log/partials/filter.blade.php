{{-- Filter pencarian dan jenis aksi audit log --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3 sm:p-3.5 shadow-xs">
    <form method="GET" action="{{ route('super_admin.audit-log.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2.5 sm:gap-3">
        {{-- Input Pencarian --}}
        <div class="flex-1 min-w-0">
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1">Pencarian Aktivitas</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari deskripsi tindakan atau nama pengguna..."
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            />
        </div>

        {{-- Dropdown Jenis Aksi Berbahasa Indonesia --}}
        <div class="w-full lg:w-56 shrink-0">
            <label for="action" class="block text-xs font-semibold text-[#0F172A] mb-1">Jenis Aktivitas</label>
            <select
                id="action"
                name="action"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            >
                <option value="">Semua Aktivitas</option>
                @foreach ($actions as $act)
                    <option value="{{ $act['value'] }}" {{ request('action') === $act['value'] ? 'selected' : '' }}>
                        {{ $act['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Filter & Reset --}}
        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 px-4 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs"
            >
                Filter
            </button>
            @if (request()->hasAny(['search', 'action']))
                <a
                    href="{{ route('super_admin.audit-log.index') }}"
                    class="h-10 px-3 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors flex items-center justify-center text-xs font-medium"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
