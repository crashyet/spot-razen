{{-- Footer Resmi PT. Razen Smart Service: Light Swiss-Editorial White, Dark Navy Palette --}}
<footer id="footer" class="bg-white dark:bg-[#090A0D] text-slate-800 dark:text-slate-300 pt-8 sm:pt-10 lg:pt-12 pb-5 sm:pb-6 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Grid Bagian Atas: Kolom Kiri (Brand & Alamat) & Kolom Kanan (3 Kolom Navigasi + Ikon Sosial Vertikal) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 mb-6 sm:mb-7">

            {{-- Kolom Sisi Kiri (5 Grid Span): Logo RazenFlow di Atas, Deskripsi & Alamat Kantor --}}
            <div class="lg:col-span-5 space-y-4">
                <a href="/" class="inline-flex items-center focus:outline-none group mb-1" aria-label="RazenFlow Beranda">
                    <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                         alt="RazenFlow"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102 dark:hidden">
                    <img src="{{ asset('images/branding/RazenFlow_logo_white.png') }}"
                         alt="RazenFlow"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102 hidden dark:block">
                </a>
                
                <p id="footer-desc-text" class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed max-w-md">
                    {{ __('landing.footer.desc') }}
                </p>

                {{-- Blok Alamat Kantor Pusat (Tanpa Garis Pembatas di Atasnya Sesuai Ketentuan) --}}
                <div class="pt-2">
                    <span class="text-slate-400 dark:text-slate-500 font-semibold text-[11px] uppercase tracking-wider block mb-1">
                        {{ __('landing.footer.hq_title') }}
                    </span>
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed font-normal">
                        {{ __('landing.footer.hq_address') }}
                    </p>
                </div>
            </div>

            {{-- Kolom Sisi Kanan (7 Grid Span): 3 Kolom Navigasi Sejajar + Ikon Sosial Vertikal di Kanan Ekosistem --}}
            <div class="lg:col-span-7 lg:pt-10">
                <div class="flex flex-wrap sm:flex-nowrap gap-7 sm:gap-8 items-start">
                    
                    {{-- Kolom 1: Modul Sistem --}}
                    <div class="w-1/2 sm:w-auto sm:flex-1">
                        <h4 class="text-[#0F172A] dark:text-white font-bold text-xs uppercase tracking-wider mb-3.5 leading-snug">
                            {{ __('landing.footer.col_modules') }}
                        </h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('landing') }}#hero" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">{{ __('landing.nav.home') }}</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">{{ __('landing.nav.products') }}</a></li>
                            <li><a href="{{ route('landing.tentang') }}" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">{{ __('landing.nav.about') }}</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">{{ __('landing.nav.contact') }}</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 2: Regulasi & Bantuan --}}
                    <div class="w-1/2 sm:w-auto sm:flex-1">
                        <h4 class="text-[#0F172A] dark:text-white font-bold text-xs uppercase tracking-wider mb-3.5 leading-snug">
                            {{ __('landing.footer.col_compliance') }}
                        </h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('landing.tentang') }}#klien-mitra" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Kepatuhan ISO</a></li>
                            <li><a href="{{ route('landing.tentang') }}#klien-mitra" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Jejaring Mitra</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Layanan Konsultasi</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Kontak Resmi</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Divisi Ekosistem --}}
                    <div class="w-1/2 sm:w-auto sm:flex-1">
                        <h4 class="text-[#0F172A] dark:text-white font-bold text-xs uppercase tracking-wider mb-3.5 leading-snug">
                            {{ __('landing.footer.col_ecosystem') }}
                        </h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="#" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Razen Teknologi</a></li>
                            <li><a href="#" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Razen Project</a></li>
                            <li><a href="#" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Razen Institute</a></li>
                            <li><a href="#" class="text-slate-600 dark:text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors block">Razen Studio</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Ikon Media Sosial Vertikal (Urutan: Instagram, TikTok, LinkedIn, Google - Sejajar Heading Ekosistem) --}}
                    <div class="flex sm:flex-col space-x-3.5 sm:space-x-0 sm:space-y-3.5 shrink-0 pt-1 sm:pt-0.5">
                        {{-- Instagram --}}
                        <a href="https://instagram.com/razenflow" target="_blank" rel="noopener noreferrer" aria-label="Instagram RazenFlow" class="text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors inline-flex items-center justify-center">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        
                        {{-- TikTok --}}
                        <a href="https://tiktok.com/@razenflow" target="_blank" rel="noopener noreferrer" aria-label="TikTok RazenFlow" class="text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors inline-flex items-center justify-center">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.11V9.4a6.33 6.33 0 0 0-5.71 6.32 6.34 6.34 0 0 0 10.82 4.48c1.37-1.36 2.14-3.21 2.14-5.15V8.34a8.28 8.28 0 0 0 4.79 1.52V6.41a4.83 4.83 0 0 1-2.79-.72z"/></svg>
                        </a>

                        {{-- LinkedIn --}}
                        <a href="https://linkedin.com/company/razen-smart-service" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn RazenFlow" class="text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors inline-flex items-center justify-center">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>

                        {{-- Google (Profil Bisnis / Maps Resmi) --}}
                        <a href="https://maps.google.com/?q=PT.+Razen+Smart+Service" target="_blank" rel="noopener noreferrer" aria-label="Google Maps Lokasi Kantor PT. Razen Smart Service" class="text-slate-400 hover:text-[#1D2F8C] dark:hover:text-[#60A5FA] transition-colors inline-flex items-center justify-center">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/></svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>

        {{-- Baris Penutup: Hak Cipta Ramping Terpusat dengan Garis Divider Tipis yang Dipertahankan (Hanya Satu Kali) --}}
        <div class="pt-3.5 sm:pt-4 pb-1 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-center text-center">
            <p class="text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 font-normal leading-normal">
                &copy; {{ date('Y') }} {{ __('landing.footer.copyright') }}
            </p>
        </div>
    </div>
</footer>
