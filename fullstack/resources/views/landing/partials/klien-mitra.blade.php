{{-- Section Klien & Mitra (Inspirasi Ref 4: ACTUALISE DESIGN experience) --}}
<section id="klien-mitra" class="bg-white py-20 sm:py-24 lg:py-28 border-b border-slate-200/90 scroll-mt-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Seksi Kemitraan (Inspirasi Ref 4: experience layout) --}}
        <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-4 pb-8 mb-8 border-b border-slate-200/90">
            <div>
                <span class="font-mono text-[11px] font-medium uppercase tracking-[0.16em] text-[#1D2F8C] block mb-2">
                    [ JEJARING KEMITRAAN RESMI ]
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-medium tracking-[-0.03em] text-[#0F172A]">
                    kemitraan & klien
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-600 font-normal max-w-md">
                Kolaborasi aktif PT. Razen Smart Service bersama institusi kementerian, pemerintah daerah, perguruan tinggi, dan entitas bisnis:
            </p>
        </div>

    </div>

    {{-- Satu Baris Marquee Logo Mitra Full Color (Tanpa Kotak Kartu, Bergerak Mulus ke Kiri) --}}
    <div class="mitra-marquee-track py-6">
        <div class="mitra-marquee-single-row items-center gap-12 sm:gap-16">
            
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

            {{-- Looping 2x untuk Seamless Infinite Scroll --}}
            @for ($loopIterasi = 0; $loopIterasi < 2; $loopIterasi++)
                @foreach ($mitraResmi as $m)
                    <div class="shrink-0 flex items-center justify-center px-4 h-14 sm:h-16">
                        <img src="{{ asset('images/landing/' . $m['file']) }}"
                             alt="{{ $m['nama'] }}"
                             class="max-h-11 sm:max-h-12 max-w-[150px] sm:max-w-[180px] w-auto object-contain transition-transform duration-200 hover:scale-105"
                             loading="lazy">
                    </div>
                @endforeach
            @endfor

        </div>
    </div>

    {{-- Presentasi Kredibilitas Institusional Sertifikasi Mutu & Keamanan Informasi --}}
    @include('landing.partials.panel-sertifikasi')

</section>
