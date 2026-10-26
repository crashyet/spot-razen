{{-- Footer Publik Smart Service (Background Putih, Teks & Tautan Navy Bersih Sesuai Hero) --}}
<footer class="bg-white text-[#07194F] border-t border-slate-200">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12 lg:gap-14">
            
            {{-- Kolom Brand & Deskripsi --}}
            <div class="md:col-span-6 space-y-3.5">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1D2F8C] text-white shadow-xs">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            <circle cx="6.5" cy="17.5" r="3.5" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-[#07194F]">Smart Service</span>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-slate-600">
                    Platform digital terintegrasi untuk pengelolaan produk, kampanye pemasaran, dan koordinasi operasional layanan dalam satu pintu terpusat.
                </p>
            </div>

            {{-- Kolom Navigasi Cepat --}}
            <div class="md:col-span-3">
                <span class="text-xs font-bold uppercase tracking-widest text-[#07194F]">
                    Navigasi
                </span>
                <ul class="mt-3.5 space-y-2 text-sm text-slate-600">
                    <li>
                        <a href="#hero" class="transition-colors hover:text-[#1D2F8C]">Beranda</a>
                    </li>
                    <li>
                        <a href="#tentang" class="transition-colors hover:text-[#1D2F8C]">Tentang</a>
                    </li>
                    <li>
                        <a href="#produk" class="transition-colors hover:text-[#1D2F8C]">Produk</a>
                    </li>
                    <li>
                        <a href="#kontak" class="transition-colors hover:text-[#1D2F8C]">Kontak</a>
                    </li>
                </ul>
            </div>

            {{-- Kolom Pusat Layanan Resmi --}}
            <div class="md:col-span-3">
                <span class="text-xs font-bold uppercase tracking-widest text-[#07194F]">
                    Pusat Layanan
                </span>
                <div class="mt-3.5 space-y-1.5 text-sm text-slate-600">
                    <p class="font-semibold text-[#07194F]">Layanan Terpadu Smart Service</p>
                    <p class="text-xs text-slate-500">Senin &ndash; Jumat, Jam Kerja Operasional Kantor</p>
                </div>
            </div>

        </div>

        {{-- Garis Pemisah Tipis & Copyright --}}
        <div class="mt-10 border-t border-slate-200 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                &copy; {{ date('Y') }} Smart Service. Seluruh hak cipta dilindungi.
            </div>
            <div>
                <a href="#hero" class="text-slate-600 transition-colors hover:text-[#1D2F8C]">Kembali ke Atas</a>
            </div>
        </div>
    </div>
</footer>
