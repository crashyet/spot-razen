{{-- Footer Resmi PT. Razen Smart Service: Light Cool-Slate Palette, Tipografi Presisi --}}
<footer id="footer" class="bg-slate-100/90 text-slate-800 pt-16 sm:pt-20 pb-10 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Grid Bagian Atas: Tentang & Alamat (Kiri), 4 Kolom Navigasi (Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 mb-12 sm:mb-16">

            {{-- Kolom Sisi Kiri: Logo RazenFlow, Deskripsi & Alamat Utama --}}
            <div class="lg:col-span-5 space-y-4">
                <a href="/" class="inline-flex items-center focus:outline-none group" aria-label="RazenFlow Beranda">
                    <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                         alt="RazenFlow"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
                </a>
                <p class="text-slate-600 text-sm leading-relaxed max-w-md">
                    RazenFlow menyediakan sentralisasi katalog layanan, penugasan kerja lapangan, pelacakan prospek, serta pelaporan operasional yang transparan dan akuntabel.
                </p>

                {{-- Blok Alamat Utama --}}
                <div class="pt-3 border-t border-slate-200/80">
                    <span class="text-slate-400 font-semibold text-[11px] uppercase tracking-wider block mb-1">Kantor Pusat Operasional</span>
                    <p class="text-slate-700 text-sm leading-relaxed font-normal">
                        Kantor Pojok, Jl. Kusbini No. H55, Klitren, Kec. Gondokusuman, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55222
                    </p>
                </div>
            </div>

            {{-- Kolom Sisi Kanan: 4 Kolom Menu Tautan Horizontal --}}
            <div class="lg:col-span-7">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 items-start">

                    {{-- Kolom 1: Modul Sistem --}}
                    <div>
                        <h4 class="text-[#0F172A] font-bold text-xs uppercase tracking-wider mb-3.5">Modul Sistem</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('landing') }}#hero" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Beranda</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Katalog Produk</a></li>
                            <li><a href="{{ route('landing') }}#tentang" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Tentang Kami</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Hubungi Kami</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 2: Unit Layanan --}}
                    <div>
                        <h4 class="text-[#0F172A] font-bold text-xs uppercase tracking-wider mb-3.5">Unit Layanan</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Perjalanan Ibadah</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Alat Berat & Sipil</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Transportasi Niaga</a></li>
                            <li><a href="{{ route('landing.produk.index') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Kemitraan Layanan</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Regulasi & Bantuan --}}
                    <div>
                        <h4 class="text-[#0F172A] font-bold text-xs uppercase tracking-wider mb-3.5">Regulasi & Bantuan</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Kepatuhan ISO</a></li>
                            <li><a href="{{ route('landing') }}#klien-mitra" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Jejaring Mitra</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Layanan Konsultasi</a></li>
                            <li><a href="{{ route('landing.kontak') }}" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Kontak Resmi</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Divisi --}}
                    <div>
                        <h4 class="text-[#0F172A] font-bold text-xs uppercase tracking-wider mb-3.5">Ekosistem</h4>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="#" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Teknologi</a></li>
                            <li><a href="#" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Project</a></li>
                            <li><a href="#" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Institute</a></li>
                            <li><a href="#" class="text-slate-600 hover:text-[#1D2F8C] transition-colors block">Razen Studio</a></li>
                        </ul>

                        {{-- Baris Ikon Media Sosial & Kontak: Tepat di bawah daftar tautan Ekosistem, rata kiri sejajar huruf E --}}
                        <div class="pt-6 flex items-center justify-start gap-4 flex-nowrap">
                            {{-- LinkedIn --}}
                            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn PT. Razen Smart Service" class="text-slate-400 hover:text-[#1D2F8C] transition-colors inline-flex items-center justify-center">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>

                            {{-- Instagram --}}
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram PT. Razen Smart Service" class="text-slate-400 hover:text-[#1D2F8C] transition-colors inline-flex items-center justify-center">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>

                            {{-- Email --}}
                            <a href="mailto:official@razen.co.id" aria-label="Email Resmi PT. Razen Smart Service" class="text-slate-400 hover:text-[#1D2F8C] transition-colors inline-flex items-center justify-center">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            </a>

                            {{-- TikTok --}}
                            <a href="https://tiktok.com/@razenflow" target="_blank" rel="noopener noreferrer" aria-label="TikTok Resmi RazenFlow" class="text-slate-400 hover:text-[#1D2F8C] transition-colors inline-flex items-center justify-center">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.11V9.4a6.33 6.33 0 0 0-5.71 6.32 6.34 6.34 0 0 0 10.82 4.48c1.37-1.36 2.14-3.21 2.14-5.15V8.34a8.28 8.28 0 0 0 4.79 1.52V6.41a4.83 4.83 0 0 1-2.79-.72z"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Baris Penutup: Hak Cipta Ramping Terpusat --}}
        <div class="pt-6 sm:pt-8 border-t border-slate-200 flex items-center justify-center text-center">
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} PT. Razen Smart Service. Seluruh hak cipta dilindungi.</p>
        </div>
    </div>
</footer>


