{{-- Section 11: Footer — Skyshi Corporate Palette & Precise Multi-Column Architecture --}}
<footer id="footer" class="relative w-full border-t border-[#d4dff8] bg-[#f8faff] text-[#4e5f76] pt-14 pb-10 overflow-hidden">
    {{-- Layer 3: Konten Footer (Selalu Berada di Depan Connected Flow Node Layer 2) --}}
    <div class="relative z-10 mx-auto w-full max-w-7xl lg:max-w-[1440px] px-4 sm:px-6 lg:px-10">

        {{-- 4 Kolom Navigasi dan Profil RazenFlow --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-12 mb-12">

            {{-- Kolom 1: Logo RazenFlow, Deskripsi, dan Alamat Kantor Pusat --}}
            <div class="lg:col-span-5 flex flex-col gap-4">
                <a href="{{ route('landing') }}" class="inline-flex items-center focus:outline-none group" aria-label="RazenFlow Beranda">
                    <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                         alt="RazenFlow"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
                </a>
                <p class="text-sm text-[#4e5f76] leading-relaxed max-w-md">
                    {{ __('landing.footer.desc') }}
                </p>

                <div class="pt-3 border-t border-[#d4dff8]/70">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0e4197] block mb-1">
                        {{ __('landing.footer.hq_title') }}
                    </span>
                    <p class="text-xs sm:text-sm text-[#4e5f76] leading-relaxed">
                        {{ __('landing.footer.hq_address') }}
                    </p>
                </div>
            </div>

            {{-- Kolom 2: Navigasi --}}
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0e4197] mb-3.5">
                    {{ __('landing.footer.col_nav') }}
                </h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('landing') }}#hero" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_home') }}</a></li>
                    <li><a href="{{ route('landing') }}#tentang" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_about') }}</a></li>
                    <li><a href="{{ route('landing.produk.index') }}" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_catalog') }}</a></li>
                    <li><a href="{{ route('landing') }}#mitra" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_partners') }}</a></li>
                    <li><a href="{{ route('landing') }}#faq" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_faq') }}</a></li>
                    <li><a href="{{ route('landing') }}#hubungi-kami" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.link_contact') }}</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Ekosistem Razen --}}
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0e4197] mb-3.5">
                    {{ __('landing.footer.col_ecosystem') }}
                </h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="https://razenteknologi.com/" target="_blank" rel="noopener noreferrer" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.unit_technology') }}</a></li>
                    <li><a href="https://razen.co.id" target="_blank" rel="noopener noreferrer" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.unit_institute') }}</a></li>
                    <li><a href="https://razenstudio.com/" target="_blank" rel="noopener noreferrer" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.unit_studio') }}</a></li>
                    <li><a href="https://razenproject.com/" target="_blank" rel="noopener noreferrer" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.unit_project') }}</a></li>
                    <li><a href="https://razen.co.id" target="_blank" rel="noopener noreferrer" class="text-[#4e5f76] hover:text-[#006dff] transition-colors block">{{ __('landing.footer.unit_group') }}</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Terhubung --}}
            <div class="lg:col-span-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#0e4197] mb-3.5">
                    {{ __('landing.footer.col_connect') }}
                </h4>
                <p class="text-xs text-[#4e5f76] leading-relaxed mb-4">
                    {{ __('landing.footer.connect_desc') }}
                </p>

                {{-- Ikon Sosial Media --}}
                <div class="flex items-center gap-3">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn PT. Razen Smart Service"
                       class="h-9 w-9 rounded-lg border border-[#d4dff8] bg-white flex items-center justify-center text-[#4e5f76] hover:text-[#006dff] hover:border-[#006dff] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram PT. Razen Smart Service"
                       class="h-9 w-9 rounded-lg border border-[#d4dff8] bg-white flex items-center justify-center text-[#4e5f76] hover:text-[#006dff] hover:border-[#006dff] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="mailto:official@razen.co.id" aria-label="Email Resmi PT. Razen Smart Service"
                       class="h-9 w-9 rounded-lg border border-[#d4dff8] bg-white flex items-center justify-center text-[#4e5f76] hover:text-[#006dff] hover:border-[#006dff] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    </a>
                    <a href="https://tiktok.com/@razenflow" target="_blank" rel="noopener noreferrer" aria-label="TikTok Resmi RazenFlow"
                       class="h-9 w-9 rounded-lg border border-[#d4dff8] bg-white flex items-center justify-center text-[#4e5f76] hover:text-[#006dff] hover:border-[#006dff] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.11V9.4a6.33 6.33 0 0 0-5.71 6.32 6.34 6.34 0 0 0 10.82 4.48c1.37-1.36 2.14-3.21 2.14-5.15V8.34a8.28 8.28 0 0 0 4.79 1.52V6.41a4.83 4.83 0 0 1-2.79-.72z"/></svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- Baris Hak Cipta (Tepat di Tengah, Tanpa Tautan Bawah) --}}
        <div class="pt-6 border-t border-[#d4dff8]/70 flex items-center justify-center text-center">
            <p class="text-xs text-[#4e5f76] leading-relaxed max-w-xl">
                © {{ date('Y') }} {{ __('landing.footer.copyright') }}
            </p>
        </div>

    </div>
</footer>
