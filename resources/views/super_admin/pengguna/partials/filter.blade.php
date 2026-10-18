{{-- Filter pencarian pengguna, role, status, dan brand --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3 sm:p-3.5 shadow-xs">
    <form method="GET" action="{{ route('super_admin.pengguna.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2.5 sm:gap-3">
        {{-- Input Pencarian --}}
        <div class="flex-1 min-w-0">
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1">Pencarian</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            />
        </div>

        {{-- Dropdown Role --}}
        <div class="w-full lg:w-44 shrink-0">
            <label for="role" class="block text-xs font-semibold text-[#0F172A] mb-1">Role Pengguna</label>
            <select
                id="role"
                name="role"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            >
                <option value="">Semua Role</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->value }}" {{ request('role') === $r->value ? 'selected' : '' }}>
                        {{ $r->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Dropdown Status --}}
        <div class="w-full lg:w-36 shrink-0">
            <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1">Status Akun</label>
            <select
                id="status"
                name="status"
                class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            >
                <option value="">Semua</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        {{-- Dropdown Brand --}}
        @if ($brands->count() > 0)
            <div class="w-full lg:w-44 shrink-0">
                <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Akses Brand</label>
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

        {{-- Tombol Filter & Reset --}}
        <div class="shrink-0 flex items-center gap-2">
            <button
                type="submit"
                class="h-10 px-4 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs"
            >
                Filter
            </button>
            @if (request()->hasAny(['search', 'role', 'status', 'brand_id']))
                <a
                    href="{{ route('super_admin.pengguna.index') }}"
                    class="h-10 px-3 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors flex items-center justify-center text-xs font-medium"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
