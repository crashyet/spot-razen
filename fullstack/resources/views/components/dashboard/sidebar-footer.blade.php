{{-- Footer Sidebar: SATU Tombol Keluar Resmi POST Sesuai Standar UI/UX --}}
<div class="p-3 border-t border-[#E2E8F0] shrink-0 bg-white">
    {{-- Tampilan Mode Expanded (Satu Tombol Logout Berisi Ikon & Teks) --}}
    <div class="sidebar-footer-expanded flex items-center w-full">
        <form method="POST" action="{{ route('logout') }}" class="m-0 w-full">
            @csrf
            <button
                type="submit"
                class="sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[15px] leading-snug font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-colors w-full focus:outline-none focus:ring-2 focus:ring-rose-500 cursor-pointer"
                title="{{ __('dashboard.logout') }}"
                aria-label="{{ __('dashboard.logout') }}"
            >
                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="sidebar-text truncate font-semibold">{{ __('dashboard.logout') }}</span>
            </button>
        </form>
    </div>

    {{-- Tampilan Mode Collapsed (Ikon Ringkas dengan Tooltip) --}}
    <div class="sidebar-footer-collapsed hidden items-center justify-center w-full">
        <form method="POST" action="{{ route('logout') }}" class="m-0 flex justify-center">
            @csrf
            <button
                type="submit"
                class="has-tooltip p-2 rounded-xl text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500 cursor-pointer"
                data-tooltip="{{ __('dashboard.logout') }}"
                title="{{ __('dashboard.logout_account') }}"
                aria-label="{{ __('dashboard.logout_account') }}"
            >
                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="sr-only">{{ __('dashboard.logout') }}</span>
            </button>
        </form>
    </div>
</div>
