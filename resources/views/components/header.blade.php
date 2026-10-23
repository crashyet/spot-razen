{{-- Header Publik Smart Service dengan Perilaku Floating Navbar Gaya iOS --}}
<header id="site-header" class="fixed top-0 inset-x-0 z-50 pointer-events-none py-3 sm:py-4 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div id="header-container" class="pointer-events-auto mx-auto w-full flex items-center justify-between px-4 sm:px-6 py-2.5 transition-all duration-400 border border-transparent bg-transparent">
            {{-- Logo Resmi RazenFlow Horizontal --}}
            <a href="/" class="flex items-center shrink-0 focus:outline-none group" aria-label="RazenFlow Beranda">
                <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                     alt="RazenFlow"
                     class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
            </a>

            {{-- Navigasi dan Tombol Login --}}
            <x-navbar />
        </div>
    </div>
</header>
