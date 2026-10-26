{{-- Hero Section (Background Putih, Sudut Bawah Kiri & Kanan Membulat, Teks Biru #1D2F8C) --}}
<div class="relative bg-[#07194F]">
    <section id="hero" class="relative bg-white pt-28 pb-12 sm:pt-32 sm:pb-14 lg:pt-[176px] lg:pb-16 xl:pt-[178px] xl:pb-20 lg:min-h-[calc(100vh-48px)] flex flex-col justify-between scroll-mt-20 rounded-b-[40px] sm:rounded-b-[56px] lg:rounded-b-[72px]">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-8 xl:gap-10 items-end">
                
                {{-- Kolom Kiri: Label, Judul Kapital Dominan Terstruktur, dan Tombol Aksi --}}
                <div class="lg:col-span-8 xl:col-span-8 2xl:col-span-8 text-left space-y-4 sm:space-y-5">
                    
                    {{-- A. Label Kecil --}}
                    <div>
                        <span class="inline-block text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-[#1D2F8C]">
                            SMART SERVICE
                        </span>
                    </div>

                    {{-- B. Judul Utama Kapital Terstruktur (#1D2F8C Dominan, Diperbesar 10-15%, Rata Kiri Rapat) --}}
                    <h1 class="text-3xl sm:text-[38px] md:text-[46px] lg:text-[54px] xl:text-[62px] 2xl:text-[68px] font-black uppercase tracking-tight text-[#1D2F8C] leading-[1.03] sm:leading-[1.02]">
                        <span class="sm:whitespace-nowrap">KELOLA PEMASARAN.</span><br>
                        SEDERHANAKAN<br class="hidden sm:inline">
                        OPERASIONAL.<br>
                        BERSAMA SMART<br class="hidden sm:inline">
                        SERVICE.
                    </h1>

                    {{-- C. Tombol Aksi Hero di Bawah Judul Kiri --}}
                    <div class="pt-2 sm:pt-3 flex flex-wrap items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-7 py-3.5 text-sm sm:text-base font-semibold text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs cursor-pointer">
                                    Masuk Sistem
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-7 py-3.5 text-sm sm:text-base font-semibold text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs cursor-pointer">
                                    Masuk Sistem
                                </a>
                            @endauth
                        @else
                            <a href="{{ url('/login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-7 py-3.5 text-sm sm:text-base font-semibold text-white transition-colors duration-150 hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs cursor-pointer">
                                Masuk Sistem
                            </a>
                        @endif

                        <a href="#tentang" class="inline-flex items-center justify-center rounded-xl border-2 border-[#1D2F8C] bg-transparent px-6 py-3 text-sm sm:text-base font-semibold text-[#1D2F8C] transition-colors duration-150 hover:bg-[#1D2F8C] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>

                </div>

                {{-- Kolom Kanan: Deskripsi Singkat Hero (Posisi Lebih Rendah dari Judul) --}}
                <div class="lg:col-span-4 xl:col-span-4 2xl:col-span-4 text-left lg:pb-3">
                    <p class="max-w-md text-base sm:text-lg leading-relaxed text-[#64748B]">
                        Satu sistem terintegrasi untuk menyelaraskan katalog produk, materi kampanye promosi, riset prospek, dan pelaksanaan layanan secara transparan.
                    </p>
                </div>

            </div>
        </div>
    </section>
</div>
