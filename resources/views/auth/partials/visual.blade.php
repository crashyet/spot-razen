{{-- Panel Kiri: Identitas Smart Service (Biru Navy Modern, Teks Putih, 50% Desktop) --}}
<div class="login-branding-panel w-full md:w-1/2 bg-gradient-to-br from-[#07194F] via-[#0D256D] to-[#1D2F8C] text-white flex flex-col justify-between p-8 sm:p-12 lg:p-16 xl:p-20 select-none relative z-10 shrink-0">
    
    {{-- Bagian Atas: Logo Resmi RazenFlow (sama dengan navbar landing page) --}}
    <div class="relative z-20">
        <a href="{{ route('landing') }}" class="inline-flex items-center shrink-0 group focus:outline-none" title="Kembali ke Beranda Smart Service">
            <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                 alt="RazenFlow"
                 class="h-9 sm:h-10 w-auto object-contain brightness-0 invert transition-transform group-hover:scale-102">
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
