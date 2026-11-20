<div class="flex items-center gap-5 lg:gap-8">
    {{-- Menu Navigasi Desktop --}}
    <nav class="hidden md:flex items-center gap-6 lg:gap-8" aria-label="Navigasi Utama">
        <a href="{{ route('landing') }}" class="nav-link text-sm font-medium transition-colors duration-150 {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#1D2F8C]' }} focus:outline-none">
            Beranda
        </a>
        <a href="{{ route('landing') }}#tentang" class="nav-link text-sm font-medium text-[#64748B] transition-colors duration-150 hover:text-[#1D2F8C] focus:outline-none">
            Tentang Kami
        </a>
        <a href="{{ route('landing.produk.index') }}" class="nav-link text-sm font-medium transition-colors duration-150 {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#1D2F8C]' }} focus:outline-none">
            Produk
        </a>
        <a href="{{ route('landing.kontak') }}" class="nav-link text-sm font-medium transition-colors duration-150 {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:text-[#1D2F8C]' }} focus:outline-none">
            Hubungi Kami
        </a>
    </nav>

    {{-- Tombol Login Desktop --}}
    <div class="hidden md:flex items-center">
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-[#1D2F8C] px-5 py-2 text-sm font-medium text-white transition-colors duration-200 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs">
            Masuk
        </a>
    </div>

    {{-- Tombol Toggle Menu Mobile --}}
    <button type="button" id="mobile-menu-button" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex md:hidden items-center justify-center rounded-xl border border-[#E2E8F0] p-2 text-[#0F172A] transition hover:bg-[#F8FAFC] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]" aria-label="Buka Navigasi">
        <svg id="menu-icon-open" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

{{-- Backdrop Menu Mobile --}}
<div id="mobile-menu-backdrop" class="hidden md:hidden fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-xs transition-opacity"></div>

{{-- Menu Dropdown Mobile --}}
<div id="mobile-menu" class="hidden md:hidden fixed inset-x-4 top-20 z-50 rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xl transition-all">
    <div class="flex flex-col gap-4">
        <a href="{{ route('landing') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing') && !request()->has('tipe') ? 'text-[#1D2F8C]' : 'text-[#0F172A]' }} transition hover:text-[#1D2F8C] py-1">
            Beranda
        </a>
        <a href="{{ route('landing') }}#tentang" class="mobile-nav-link text-base font-semibold text-[#0F172A] transition hover:text-[#1D2F8C] py-1">
            Tentang Kami
        </a>
        <a href="{{ route('landing.produk.index') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing.produk.*') ? 'text-[#1D2F8C]' : 'text-[#0F172A]' }} transition hover:text-[#1D2F8C] py-1">
            Produk
        </a>
        <a href="{{ route('landing.kontak') }}" class="mobile-nav-link text-base font-semibold {{ request()->routeIs('landing.kontak*') ? 'text-[#1D2F8C]' : 'text-[#0F172A]' }} transition hover:text-[#1D2F8C] py-1">
            Hubungi Kami
        </a>

        <div class="pt-4 border-t border-[#E2E8F0]">
            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-3 text-sm font-medium text-white transition-colors duration-200 hover:bg-[#17266F]">
                Masuk
            </a>
        </div>
    </div>
</div>

