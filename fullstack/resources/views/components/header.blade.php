{{-- Header Publik Resmi PT. Razen Smart Service: Menyatu di Posisi Atas, Full-Width Sticky Normal Saat Scroll --}}
<header id="site-header" class="fixed top-0 inset-x-0 z-50 transition-colors duration-200 bg-transparent border-b border-transparent">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div id="header-container" class="relative mx-auto w-full flex items-center justify-between py-3.5 sm:py-4">
            {{-- Logo Resmi RazenFlow Horizontal: Asli pada Light Mode, Full White pada Dark Mode --}}
            <a href="/" class="flex items-center shrink-0 focus:outline-none group z-10" aria-label="RazenFlow Beranda">
                <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                     alt="RazenFlow"
                     class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102 dark:hidden">
                <img src="{{ asset('images/branding/RazenFlow_logo_white.png') }}"
                     alt="RazenFlow"
                     class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102 hidden dark:block">
            </a>

            {{-- Navigasi dan Tombol Login --}}
            <x-navbar />
        </div>
    </div>
</header>

