{{-- SATU SECTION GABUNGAN: Klien & Mitra (Satu Baris Full Color) Serta Panel Sertifikasi --}}
<section id="klien-mitra" class="bg-slate-50/70 py-16 sm:py-20 lg:py-24 border-t border-slate-200 scroll-mt-20 overflow-hidden">
    
    {{-- Header Section: Judul dan Deskripsi Natural --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-10 sm:mb-12">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] block mb-2">
            Klien & Mitra Strategis
        </span>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold tracking-tight text-[#0F172A] leading-snug">
            Kolaborasi terpercaya bersama institusi pemerintah, perguruan tinggi, dan unit usaha.
        </h2>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl mx-auto">
            Menghubungkan layanan operasional dengan transparansi dan kepatuhan standar kerja.
        </p>
    </div>

    {{-- Satu Baris Marquee Logo Mitra Full Color (Tanpa Kotak Kartu Individual, Bergerak ke Kiri) --}}
    <div class="mitra-marquee-track py-4">
        <div class="mitra-marquee-single-row items-center gap-12 sm:gap-16">
            
            {{-- Set Logo Mitra Resmi Full Color (Tanpa Logo Unit Razen) --}}
            @php
                $mitraResmi = [
                    ['nama' => 'Kementerian Sosial RI', 'file' => 'mitra/kementerian-sosial-ri.svg'],
                    ['nama' => 'Universitas AMIKOM Yogyakarta', 'file' => 'mitra/universitas-amikom-yogyakarta.png'],
                    ['nama' => 'Kota Madiun', 'file' => 'mitra/kota-madiun.svg'],
                    ['nama' => 'Kabupaten Malang', 'file' => 'mitra/kabupaten-malang.svg'],
                    ['nama' => 'Kabupaten Lombok Utara', 'file' => 'mitra/kabupaten-lombok-utara.svg'],
                    ['nama' => 'Kabupaten Lombok Barat', 'file' => 'mitra/kabupaten-lombok-barat.jpg'],
                    ['nama' => 'TAMPIAR Nusantara', 'file' => 'mitra/tampiar.svg'],
                    ['nama' => 'Mami Clean Professional', 'file' => 'mitra/mami-clean.svg'],
                ];
            @endphp

            {{-- Looping 2x untuk Infinite Seamless Loop --}}
            @for ($loopIterasi = 0; $loopIterasi < 2; $loopIterasi++)
                @foreach ($mitraResmi as $m)
                    <div class="shrink-0 flex items-center justify-center px-4 h-14 sm:h-16">
                        <img
                            src="{{ asset('images/landing/' . $m['file']) }}"
                            alt="{{ $m['nama'] }}"
                            class="max-h-11 sm:max-h-12 max-w-[150px] sm:max-w-[180px] w-auto object-contain transition-transform duration-200 hover:scale-105"
                            loading="lazy"
                        >
                    </div>
                @endforeach
            @endfor

        </div>
    </div>

    {{-- Bagian Bawah: Panel Kredibilitas Sertifikasi Mutu & Keamanan --}}
    @include('landing.partials.panel-sertifikasi')

</section>

