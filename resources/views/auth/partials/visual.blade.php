{{-- Panel Kiri: Identitas Smart Service (Biru Navy Modern, Teks Putih, 50% Desktop) --}}
<div class="login-branding-panel w-full md:w-1/2 bg-gradient-to-br from-[#07194F] via-[#0D256D] to-[#1D2F8C] text-white flex flex-col justify-between p-8 sm:p-12 lg:p-16 xl:p-20 select-none relative z-10 shrink-0">
    
    {{-- Bagian Atas: Logo dan Identitas Brand --}}
    <div class="relative z-20">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 group focus:outline-none" title="Kembali ke Beranda Smart Service">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 border border-white/20 text-white shadow-xs transition-transform group-hover:scale-105 backdrop-blur-xs">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                    <circle cx="6.5" cy="17.5" r="3.5" />
                </svg>
            </div>
            <div>
                <span class="block text-lg sm:text-xl font-bold tracking-tight text-white leading-none">Smart Service</span>
                <span class="block text-[11px] font-semibold uppercase tracking-widest text-[#CBD5E1] mt-1.5">Sistem Pemasaran Terpadu</span>
            </div>
        </a>
    </div>

    {{-- Bagian Tengah: Judul Sambutan & Deskripsi Rata Kiri --}}
    <div class="relative z-20 my-auto py-8 sm:py-12 max-w-lg text-left">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#93C5FD] mb-3">
            Portal Masuk Internal
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-[1.12]">
            Satu Sistem,<br class="hidden sm:inline">
            Kerja Lebih Terarah.
        </h1>
        <p class="mt-4 sm:mt-5 text-sm sm:text-base leading-relaxed text-[#E2E8F0]">
            Smart Service menyatukan pengelolaan produk, kampanye pemasaran, dan alur kerja operasional dalam satu platform terpusat.
        </p>
    </div>

    {{-- Bagian Bawah: Informasi Copyright --}}
    <div class="relative z-20 hidden md:block text-xs text-[#CBD5E1]/80">
        &copy; {{ date('Y') }} Smart Service. Seluruh hak cipta dilindungi.
    </div>

</div>
