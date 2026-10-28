{{-- Navigasi Publik RazenFlow: Swiss Studio Art Direction --}}
<div class="flex items-center gap-6 lg:gap-10">

    {{-- Menu Navigasi Desktop Berkarakter Tipografi Studio --}}
    <nav class="hidden md:flex items-center gap-7 lg:gap-9" aria-label="Navigasi Utama">
        <a href="{{ route('landing') }}"
           class="nav-link font-mono text-[11px] uppercase tracking-[0.14em] transition-colors duration-150 {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-600 hover:text-[#1D2F8C]' }}">
            Beranda
        </a>
        <a href="{{ route('landing') }}#tentang"
           class="nav-link font-mono text-[11px] uppercase tracking-[0.14em] text-slate-600 hover:text-[#1D2F8C] transition-colors duration-150">
            Tentang
        </a>
        <a href="{{ route('landing.produk.index') }}"
           class="nav-link font-mono text-[11px] uppercase tracking-[0.14em] transition-colors duration-150 {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-600 hover:text-[#1D2F8C]' }}">
            Katalog Solusi
        </a>
        <a href="{{ route('landing') }}#klien-mitra"
           class="nav-link font-mono text-[11px] uppercase tracking-[0.14em] text-slate-600 hover:text-[#1D2F8C] transition-colors duration-150">
            Mitra & Standar
        </a>
        <a href="{{ route('landing.kontak') }}"
           class="nav-link font-mono text-[11px] uppercase tracking-[0.14em] transition-colors duration-150 {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-600 hover:text-[#1D2F8C]' }}">
            Kontak
        </a>
    </nav>

    {{-- Tombol Aksi Utama Terinspirasi Referensi BlueLabel --}}
    <div class="hidden md:flex items-center">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}"
                   class="inline-flex items-center justify-center bg-[#1D2F8C] px-5 py-2 text-xs font-mono uppercase tracking-[0.12em] font-medium text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2">
                    Dashboard &rarr;
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center bg-[#1D2F8C] px-5 py-2 text-xs font-mono uppercase tracking-[0.12em] font-medium text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2">
                    Masuk Sistem &rarr;
                </a>
            @endauth
        @else
            <a href="{{ url('/login') }}"
               class="inline-flex items-center justify-center bg-[#1D2F8C] px-5 py-2 text-xs font-mono uppercase tracking-[0.12em] font-medium text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2">
                Masuk Sistem &rarr;
            </a>
        @endif
    </div>

    {{-- Tombol Toggle Menu Mobile --}}
    <button type="button"
            id="mobile-menu-button"
            aria-expanded="false"
            aria-controls="mobile-menu"
            class="inline-flex md:hidden items-center justify-center border border-slate-300 p-2 text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            aria-label="Buka Navigasi">
        <svg id="menu-icon-open" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

</div>

{{-- Backdrop Menu Mobile --}}
<div id="mobile-menu-backdrop" class="hidden md:hidden fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-xs transition-opacity"></div>

{{-- Menu Dropdown Mobile --}}
<div id="mobile-menu" class="hidden md:hidden fixed inset-x-4 top-20 z-50 border border-slate-200 bg-white p-6 shadow-xl transition-all">
    <div class="flex flex-col gap-3 font-mono text-xs uppercase tracking-wider">
        <a href="{{ route('landing') }}" class="mobile-nav-link py-2 {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-800' }} hover:text-[#1D2F8C] border-b border-slate-100">
            Beranda
        </a>
        <a href="{{ route('landing') }}#tentang" class="mobile-nav-link py-2 text-slate-800 hover:text-[#1D2F8C] border-b border-slate-100">
            Tentang
        </a>
        <a href="{{ route('landing.produk.index') }}" class="mobile-nav-link py-2 {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-800' }} hover:text-[#1D2F8C] border-b border-slate-100">
            Katalog Solusi
        </a>
        <a href="{{ route('landing') }}#klien-mitra" class="mobile-nav-link py-2 text-slate-800 hover:text-[#1D2F8C] border-b border-slate-100">
            Mitra & Standar
        </a>
        <a href="{{ route('landing.kontak') }}" class="mobile-nav-link py-2 {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C] font-semibold' : 'text-slate-800' }} hover:text-[#1D2F8C] border-b border-slate-100">
            Kontak
        </a>

        <div class="pt-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex w-full items-center justify-center bg-[#1D2F8C] px-5 py-3 text-xs font-mono uppercase tracking-wider text-white">
                        Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center bg-[#1D2F8C] px-5 py-3 text-xs font-mono uppercase tracking-wider text-white">
                        Masuk Sistem &rarr;
                    </a>
                @endauth
            @else
                <a href="{{ url('/login') }}" class="inline-flex w-full items-center justify-center bg-[#1D2F8C] px-5 py-3 text-xs font-mono uppercase tracking-wider text-white">
                    Masuk Sistem &rarr;
                </a>
            @endif
        </div>
    </div>
</div>
