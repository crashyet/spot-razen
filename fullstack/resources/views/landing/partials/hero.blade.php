{{-- Hero Section — Layout dua kolom, teks kiri, ilustrasi kanan, full-screen desktop proporsional --}}
<section id="hero" class="relative hero-section w-full scroll-mt-20 overflow-hidden">
    <div class="hero-content-container mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-8 xl:gap-10 items-center w-full">

            {{-- Kolom Kiri: Label, Judul, Deskripsi, Poin, Tombol (50% pada XL, 58% pada LG) --}}
            <div class="lg:col-span-7 xl:col-span-6 flex flex-col justify-center">

                {{-- Label kecil (16px ke heading) --}}
                <span class="inline-block text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#2563EB] mb-4">
                    SMART SERVICE
                </span>

                {{-- Judul utama dua baris dengan animasi ketik otomatis (20-24px ke deskripsi) --}}
                <h1 class="text-3xl sm:text-4xl lg:text-[40px] xl:text-[45px] font-extrabold leading-[1.18] tracking-tight text-[#07194F] mb-5 sm:mb-6">
                    <span class="block">Pemasaran Lebih Mudah,</span>
                    <span class="inline-block min-h-[1.25em]">
                        <span id="teks-ketik" class="text-[#2563EB]"></span><span class="animate-pulse text-[#2563EB]">|</span>
                    </span>
                </h1>

                {{-- Deskripsi (20px ke daftar keunggulan) --}}
                <p class="max-w-lg text-base sm:text-lg leading-relaxed text-[#64748B] mb-5">
                    Kelola produk, kampanye pemasaran, prospek, dan aktivitas penjualan melalui satu sistem pemasaran yang terintegrasi.
                </p>

                {{-- Tiga poin keunggulan (jarak antarbullet 10-12px, 24px ke tombol CTA) --}}
                <ul class="space-y-2.5 sm:space-y-3 mb-6">
                    <li class="flex items-center gap-2.5 text-sm sm:text-base text-[#07194F]">
                        <svg class="w-5 h-5 shrink-0 text-[#2563EB]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Kelola berbagai jenis produk.
                    </li>
                    <li class="flex items-center gap-2.5 text-sm sm:text-base text-[#07194F]">
                        <svg class="w-5 h-5 shrink-0 text-[#2563EB]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Jalankan pemasaran lebih terarah.
                    </li>
                    <li class="flex items-center gap-2.5 text-sm sm:text-base text-[#07194F]">
                        <svg class="w-5 h-5 shrink-0 text-[#2563EB]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Pantau prospek dan hasil pemasaran.
                    </li>
                </ul>

                {{-- Tombol aksi --}}
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#produk"
                       class="inline-flex items-center justify-center rounded-xl bg-[#2563EB] px-7 py-3.5 text-sm sm:text-base font-semibold text-white transition-colors duration-150 hover:bg-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2 shadow-sm">
                        Jelajahi Solusi
                    </a>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center rounded-xl border-2 border-[#1D2F8C] bg-transparent px-6 py-3 text-sm sm:text-base font-semibold text-[#1D2F8C] transition-colors duration-150 hover:bg-[#1D2F8C] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]">
                                Masuk Sistem
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center rounded-xl border-2 border-[#1D2F8C] bg-transparent px-6 py-3 text-sm sm:text-base font-semibold text-[#1D2F8C] transition-colors duration-150 hover:bg-[#1D2F8C] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]">
                                Masuk Sistem
                            </a>
                        @endauth
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-[#1D2F8C] bg-transparent px-6 py-3 text-sm sm:text-base font-semibold text-[#1D2F8C] transition-colors duration-150 hover:bg-[#1D2F8C] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]">
                            Masuk Sistem
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kolom Kanan: Ilustrasi diperbesar proporsional 15-20% --}}
            <div class="flex items-center justify-center lg:justify-end lg:col-span-5 xl:col-span-6">
                <div class="hero-illustration-area relative w-full max-w-sm sm:max-w-md lg:max-w-xl xl:max-w-2xl group">
                    {{-- Efek ambient gradient yang menyatu secara alami dan berubah saat hover --}}
                    <div class="hero-illustration-glow" aria-hidden="true"></div>
                    <div class="hero-illustration-float relative z-10 w-full flex items-center justify-center lg:justify-end">
                        <img src="{{ asset('images/landing/hero-illustration.png') }}"
                             alt="Ilustrasi seseorang bekerja mengelola pemasaran digital menggunakan laptop"
                             class="w-full h-auto max-h-[440px] xl:max-h-[480px] object-contain block select-none pointer-events-none"
                             width="940"
                             height="526"
                             loading="eager">
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Marquee 6 Logo Ekosistem Razen — Posisi Paling Bawah di Dalam Hero (Tanpa Heading) --}}
    <div id="logo-marquee" class="relative w-full mt-8 sm:mt-10 lg:mt-auto pt-6 sm:pt-8 pb-1 overflow-hidden" aria-label="Ekosistem Unit Usaha Razen">
        <div class="logo-marquee-track relative w-full overflow-hidden" data-logo-marquee>
            <div class="logo-marquee-inner flex w-max items-center shrink-0">
                {{-- Set 1 --}}
                <div class="logo-marquee-set flex shrink-0 items-center gap-12 pr-12">
                    <img src="{{ asset('images/landing/logos/razen-technology.svg') }}" alt="Razen Technology" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio.svg') }}" alt="Razen Studio" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-institute.png') }}" alt="Razen Institute" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio-entertainment.png') }}" alt="Razen Studio Entertainment" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-project.svg') }}" alt="Razen Project" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/kolhype.png') }}" alt="Kolhype" class="logo-marquee-item shrink-0" loading="lazy">
                </div>
                {{-- Set 2 (duplikasi untuk loop mulus) --}}
                <div class="logo-marquee-set flex shrink-0 items-center gap-12 pr-12" aria-hidden="true">
                    <img src="{{ asset('images/landing/logos/razen-technology.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-institute.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio-entertainment.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-project.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/kolhype.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                </div>
                {{-- Set 3 (duplikasi untuk layar lebar) --}}
                <div class="logo-marquee-set flex shrink-0 items-center gap-12 pr-12" aria-hidden="true">
                    <img src="{{ asset('images/landing/logos/razen-technology.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-institute.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio-entertainment.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-project.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/kolhype.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                </div>
                {{-- Set 4 (duplikasi penutup loop tanpa jeda) --}}
                <div class="logo-marquee-set flex shrink-0 items-center gap-12 pr-12" aria-hidden="true">
                    <img src="{{ asset('images/landing/logos/razen-technology.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-institute.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-studio-entertainment.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/razen-project.svg') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                    <img src="{{ asset('images/landing/logos/kolhype.png') }}" alt="" class="logo-marquee-item shrink-0" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
