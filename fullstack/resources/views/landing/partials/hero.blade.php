{{-- Hero Section — Nusa Sensa Precision Hierarchy & Focused Layout --}}
<section id="hero" class="relative overflow-hidden bg-white hero-skyshi-bg pt-24 sm:pt-28 min-[1200px]:pt-30 pb-4 sm:pb-5 lg:flex-1 lg:flex lg:flex-col lg:justify-center">

    {{-- Layer 1: Ambient Glow Orb --}}
    <div class="hero-glow-orb" aria-hidden="true"></div>

    {{-- Layer 2: Clean Geometric Background Grid --}}
    <div class="hero-clean-grid" aria-hidden="true"></div>

    {{-- Layer 2b: Expanding Circle Animation (Riak Lingkaran Outline Biru Lembut) --}}
    <div class="hero-expanding-circles pointer-events-none z-[1]" aria-hidden="true">
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
        <div class="hero-circle hero-circle-3"></div>
    </div>

    {{-- Layer 3: Moving Clouds (Skyshi-Style Horizontal Cloud Drift) --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-[2]" aria-hidden="true">
        {{-- Awan 1: Sedang Kiri Atas --}}
        <div class="hero-cloud-drift-track hero-cloud-1">
            <svg class="w-48 sm:w-60 h-auto text-white" viewBox="0 0 240 85" fill="currentColor">
                <g opacity="0.82">
                    <rect x="15" y="48" width="210" height="34" rx="17" />
                    <circle cx="45" cy="56" r="16" />
                    <circle cx="75" cy="46" r="28" />
                    <circle cx="125" cy="38" r="36" />
                    <circle cx="172" cy="48" r="26" />
                </g>
            </svg>
        </div>

        {{-- Awan 2: Berbeda Ukuran Kanan Atas --}}
        <div class="hero-cloud-drift-track hero-cloud-2">
            <svg class="w-44 sm:w-56 h-auto text-white" viewBox="0 0 220 80" fill="currentColor">
                <g opacity="0.75">
                    <rect x="12" y="44" width="196" height="32" rx="16" />
                    <circle cx="42" cy="52" r="15" />
                    <circle cx="70" cy="42" r="25" />
                    <circle cx="112" cy="35" r="33" />
                    <circle cx="152" cy="44" r="24" />
                    <circle cx="182" cy="54" r="13" />
                </g>
            </svg>
        </div>

        {{-- Awan 3: Lebih Kecil untuk Kedalaman Visual --}}
        <div class="hero-cloud-drift-track hero-cloud-3 hidden sm:block">
            <svg class="w-32 sm:w-40 h-auto text-[#edf4fe]" viewBox="0 0 170 65" fill="currentColor">
                <g opacity="0.70">
                    <rect x="10" y="36" width="150" height="26" rx="13" />
                    <circle cx="34" cy="42" r="12" />
                    <circle cx="58" cy="34" r="20" />
                    <circle cx="95" cy="28" r="26" />
                    <circle cx="130" cy="37" r="18" />
                </g>
            </svg>
        </div>
    </div>

    {{-- Layer 4: Dual Skyline Architectural Landscape (Tinggi Diperpanjang 30-50px ke Atas) --}}
    <div class="hero-skyline-container absolute inset-x-0 bottom-0 h-22 sm:h-24 pointer-events-none overflow-hidden z-[3]" aria-hidden="true">
        <svg class="hero-skyline-back absolute inset-x-0 bottom-0 w-full h-18 sm:h-20 text-[#d4dff8]/35" viewBox="0 0 1440 80" fill="currentColor" preserveAspectRatio="none">
            <path d="M0 80 L0 50 L120 50 L120 30 L200 30 L200 60 L360 60 L360 25 L440 25 L440 55 L600 55 L600 20 L720 20 L720 50 L900 50 L900 35 L1020 35 L1020 60 L1200 60 L1200 40 L1320 40 L1320 65 L1440 65 L1440 80 Z" />
        </svg>
        <svg class="hero-skyline-front absolute inset-x-0 bottom-0 w-full h-11 sm:h-12 text-[#eaf0ff]/70" viewBox="0 0 1440 48" fill="currentColor" preserveAspectRatio="none">
            <path d="M0 48 L0 25 L160 25 L160 35 L280 35 L280 18 L400 18 L400 30 L560 30 L560 15 L680 15 L680 35 L840 35 L840 20 L980 20 L980 32 L1120 32 L1120 22 L1280 22 L1280 38 L1440 38 L1440 48 Z" />
        </svg>
    </div>

    {{-- Layer 4b: Transisi Gradasi Halus Pertemuan Skyline dengan Background Marquee --}}
    <div class="hero-skyline-blend-gradient absolute inset-x-0 bottom-0 h-20 sm:h-22 pointer-events-none z-[4]" aria-hidden="true"></div>

    {{-- Layer 5: Hero Content (Foreground Layer with Entrance Reveal) --}}
    <div class="relative z-10 mx-auto flex max-w-5xl flex-col items-center gap-4 sm:gap-5 px-4 text-center sm:px-6 lg:px-8 lg:mb-12">

        {{-- 1. Eyebrow Badge Pill --}}
        <div class="hero-reveal">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#d4dff8] bg-[#f0f4fe] px-4 py-1.5 text-xs sm:text-sm font-semibold text-[#0e4197]">
                <span class="h-2 w-2 rounded-full bg-[#006dff] animate-pulse"></span>
                <span>{{ __('landing.hero.badge') }}</span>
            </span>
        </div>

        {{-- 2. Headline Utama — Skala Besar, Berbobot 800, Tiga Baris dengan Gradien Biru-Cyan --}}
        <h1 class="hero-reveal hero-headline-nusasensa">
            {{ __('landing.hero.headline_line_1') }} <br class="hidden min-[1024px]:inline">
            {{ __('landing.hero.headline_line_2') }} <br class="hidden min-[1024px]:inline">
            <span class="hero-headline-gradient">{{ __('landing.hero.headline_gradient') }}</span>
        </h1>

        {{-- 3. Deskripsi Nilai Solusi --}}
        <p class="hero-reveal hero-description-nusasensa max-w-3xl">
            {{ __('landing.hero.description') }}
        </p>

        {{-- 4. Tombol CTA Ganda --}}
        <div class="hero-reveal flex flex-wrap items-center justify-center gap-4 pt-1">
            <a href="{{ route('landing.produk.index') }}"
               class="inline-flex items-center justify-center rounded-lg bg-[#006dff] px-7 py-3 text-base font-semibold text-white transition-colors duration-200 hover:bg-[#1678ff] shadow-sm text-center">
                <span>{{ __('landing.hero.cta_explore') }}</span>
            </a>
            <a href="#hubungi-kami"
               class="inline-flex items-center justify-center rounded-lg border border-[#d4dff8] bg-white px-7 py-3 text-base font-semibold text-[#0e4197] transition-colors duration-200 hover:bg-[#f0f4fe] text-center">
                <span>{{ __('landing.hero.cta_consult') }}</span>
            </a>
        </div>

    </div>
</section>
