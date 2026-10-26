{{-- Header Publik Smart Service dengan Perilaku Floating Navbar Gaya iOS --}}
<header id="site-header" class="fixed top-0 inset-x-0 z-50 pointer-events-none py-3 sm:py-4 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div id="header-container" class="pointer-events-auto flex items-center justify-between px-4 sm:px-6 py-2.5 transition-all duration-300 border border-transparent bg-transparent">
            {{-- Logo dan Identitas Brand --}}
            <a href="#hero" class="flex items-center gap-2.5 focus:outline-none group">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#07194F] text-white transition-transform group-hover:scale-105 shadow-xs">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        <circle cx="6.5" cy="17.5" r="3.5" />
                    </svg>
                </div>
                <span class="text-base sm:text-lg font-bold tracking-tight text-[#07194F]">Smart Service</span>
            </a>

            {{-- Navigasi dan Tombol Login --}}
            <x-navbar />
        </div>
    </div>
</header>
