{{-- Footer Sidebar: Identitas Akun Login & Tombol Keluar Resmi POST --}}
<div class="p-3 border-t border-[#E2E8F0] shrink-0 bg-white">
    {{-- Tampilan Mode Expanded (Penuh) --}}
    <div class="sidebar-footer-expanded flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EAF0FF] text-[#1D2F8C]">
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-semibold text-[#0F172A] truncate" title="{{ auth()->user()?->name }}">
                    {{ auth()->user()?->name }}
                </p>
                <p class="text-[11px] text-[#64748B] truncate">
                    {{ auth()->user()?->roleEnum()?->label() ?? auth()->user()?->role }}
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="m-0 shrink-0">
            @csrf
            <button
                type="submit"
                class="p-2 rounded-xl text-[#64748B] hover:text-rose-600 hover:bg-rose-50 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500"
                title="Keluar dari akun"
                aria-label="Keluar"
            >
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>

    {{-- Tampilan Mode Collapsed (Ikon Ringkas dengan Tooltip) --}}
    <div class="sidebar-footer-collapsed hidden flex-col items-center gap-2">
        <div
            class="has-tooltip flex h-9 w-9 items-center justify-center rounded-xl bg-[#EAF0FF] text-[#1D2F8C]"
            data-tooltip="{{ auth()->user()?->name }} ({{ auth()->user()?->roleEnum()?->label() ?? auth()->user()?->role }})"
            title="{{ auth()->user()?->name }}"
        >
            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button
                type="submit"
                class="has-tooltip p-2 rounded-xl text-[#64748B] hover:text-rose-600 hover:bg-rose-50 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500"
                data-tooltip="Keluar"
                title="Keluar dari akun"
                aria-label="Keluar"
            >
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>
</div>
