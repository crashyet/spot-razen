{{-- Footer Resmi PT. Razen Smart Service — Clean Studio Editorial --}}
<footer id="footer" class="bg-white text-slate-800 pt-16 sm:pt-20 pb-12 border-t border-slate-200/90">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Grid Atas: Identitas Perusahaan & 4 Kolom Menu Navigasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 mb-14 sm:mb-16">

            {{-- Kolom Kiri: Branding Perusahaan & Alamat Fisik --}}
            <div class="lg:col-span-5 space-y-4">
                <a href="/" class="inline-block focus:outline-none group mb-2" aria-label="RazenFlow Beranda">
                    <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                         alt="RazenFlow"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
                </a>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-md font-normal">
                    RazenFlow adalah platform operasional terpadu yang dikembangkan oleh PT. Razen Smart Service untuk memfasilitasi standardisasi katalog layanan, penugasan teknis lapangan, dan kepatuhan standar kerja.
                </p>

                {{-- Detail Alamat & Kontak Resmi --}}
                <div class="pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600 font-normal">
                    <div>
                        <span class="font-mono text-[10px] text-slate-400 uppercase tracking-wider block">Kantor Operasional:</span>
                        <p class="text-slate-800">Kantor Pojok, Jl. Kusbini No. H55, Klitren, Kec. Gondokusuman, Kota Yogyakarta, DIY 55222</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-1 pt-1 font-mono text-[11px] text-slate-500">
                        <span>Email: kontak@razen.co.id</span>
                        <span>Hotline: +62 851-8370-0720</span>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: 4 Kolom Menu Navigasi Presisi --}}
            <div class="lg:col-span-7">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 items-start">

                    {{-- Kolom 1: Navigasi --}}
                    <div>
                        <h4 class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-[#0F172A] mb-4">Navigasi</h4>
                        <ul class="space-y-2.5 text-xs sm:text-sm">
                            <li><a href="{{ route('landing') }}#hero" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Beranda</a></li>
                            <li><a href="{{ route('landing') }}#tentang" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Tentang Kami</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Katalog Solusi</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Hubungi Kami</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 2: Portofolio --}}
                    <div>
                        <h4 class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-[#0F172A] mb-4">Portofolio</h4>
                        <ul class="space-y-2.5 text-xs sm:text-sm">
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Perjalanan Ibadah</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Alat Berat Sipil</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Transportasi Niaga</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Paket Kemitraan</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Kepatuhan --}}
                    <div>
                        <h4 class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-[#0F172A] mb-4">Kepatuhan</h4>
                        <ul class="space-y-2.5 text-xs sm:text-sm">
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">ISO 9001:2015</a></li>
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">ISO/IEC 27001</a></li>
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Akreditasi IAF & IAS</a></li>
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Jejaring Mitra</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Ekosistem --}}
                    <div>
                        <h4 class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-[#0F172A] mb-4">Ekosistem</h4>
                        <ul class="space-y-2.5 text-xs sm:text-sm">
                            <li><a href="{{ route('landing') }}#logo-marquee" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Teknologi</a></li>
                            <li><a href="{{ route('landing') }}#logo-marquee" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Project</a></li>
                            <li><a href="{{ route('landing') }}#logo-marquee" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Institute</a></li>
                            <li><a href="{{ route('landing') }}#logo-marquee" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Studio</a></li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>

        {{-- Baris Bawah: Hak Cipta & Navigasi Cepat --}}
        <div class="pt-8 border-t border-slate-200/90 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-xs text-slate-500">
            <p class="font-normal">&copy; {{ date('Y') }} PT. Razen Smart Service. Seluruh hak cipta dilindungi.</p>
            <a href="{{ route('landing') }}#hero" class="hover:text-[#1D2F8C] transition-colors">
                KEMBALI KE ATAS &uarr;
            </a>
        </div>

    </div>
</footer>
