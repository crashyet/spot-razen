{{-- Hero Section — Swiss Editorial, Bilingual & Animated Particle Wave --}}
<section id="hero" class="relative w-full min-h-[100svh] flex flex-col justify-between bg-transparent transition-colors duration-200">
    {{-- Soft Blue Ambient Glow — Khusus Light Mode (Menyebar secara radial di belakang heading Hero, memudar ke putih murni) --}}
    <div class="absolute top-20 sm:top-24 md:top-28 lg:top-32 left-1/2 -translate-x-1/2 w-[760px] sm:w-[940px] md:w-[1100px] h-[380px] sm:h-[440px] rounded-full bg-[radial-gradient(ellipse_at_center,rgba(59,130,246,0.28)_0%,rgba(96,165,250,0.18)_30%,rgba(191,219,254,0.08)_55%,transparent_75%)] pointer-events-none select-none blur-3xl dark:hidden z-0" aria-hidden="true"></div>

    {{-- Subtle Architectural Grid — Latar Belakang Kotak Halus di Belakang Konten Hero --}}
    <div class="hero-architectural-grid absolute inset-0 pointer-events-none select-none z-0" aria-hidden="true"></div>

    {{-- Konten Utama Hero: Terpusat Horizontal & Diturunkan Seimbang --}}
    <div class="relative z-10 mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 md:pt-32 lg:pt-36 text-center flex flex-col items-center">
        
        {{-- Badge Eksplorasi Produk Tanpa Ikon (Teks Rata Tengah Simetris) --}}
        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-blue-50/90 dark:bg-blue-950/70 border border-blue-100 dark:border-blue-900/60 shadow-2xs mb-5 sm:mb-6 transition-colors">
            <span class="text-xs sm:text-sm font-semibold text-[#2563EB] dark:text-[#93C5FD] tracking-wide text-center">
                {{ __('landing.hero.badge') }}
            </span>
        </div>

        {{-- Heading Swiss Editorial Dua Baris --}}
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] xl:text-[62px] font-extrabold tracking-tight leading-[1.15] sm:leading-[1.12] mb-4 sm:mb-5 max-w-5xl">
            <span class="block text-[#0B1528] dark:text-white font-[750]">
                {{ __('landing.hero.heading_line_1') }}
            </span>
            <span class="block text-[#1D63ED] dark:text-[#3B82F6] font-[750]">
                {{ __('landing.hero.heading_line_2') }}
            </span>
        </h1>

        {{-- Deskripsi Swiss Minimalis --}}
        <p class="max-w-2xl text-sm sm:text-base md:text-lg text-slate-600 dark:text-slate-300 font-normal leading-relaxed">
            {{ __('landing.hero.description') }}
        </p>

        {{-- Tombol Aksi Tunggal: Jelajahi (Hanya Teks Rata Tengah Tanpa Ikon Panah) --}}
        <div class="mt-6 sm:mt-7 flex justify-center">
            <a
                href="{{ request()->routeIs('landing') ? '#produk' : route('landing') . '#produk' }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-7 py-3 text-sm sm:text-base font-semibold text-white transition-all duration-200 hover:bg-[#17266F] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 active:scale-98 shadow-xs"
            >
                {{ __('landing.hero.cta_explore') }}
            </a>
        </div>
    </div>

    {{-- Ilustrasi Gelombang Titik-Titik Digital Ambient Beranimasi (Posisi Didekatkan ~60px ke Konten Hero) --}}
    <div id="hero-wave-container" class="relative z-[1] w-full mt-auto -mt-12 sm:-mt-14 md:-mt-16 pointer-events-none select-none flex flex-col items-center h-[300px] sm:h-[380px] md:h-[420px] lg:h-[460px]">
        <canvas
            id="hero-particle-wave-canvas"
            class="w-full absolute top-0 left-0 select-none pointer-events-none"
            aria-hidden="true"
        ></canvas>
        <noscript>
            <img src="{{ asset('images/landing/hero-dot-waves.svg') }}" alt="" class="w-full h-auto dark:hidden">
            <img src="{{ asset('images/landing/hero-dot-waves-dark.svg') }}" alt="" class="w-full h-auto hidden dark:block">
        </noscript>
    </div>
</section>
