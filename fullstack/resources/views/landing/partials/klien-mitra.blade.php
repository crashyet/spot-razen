{{-- SATU SECTION GABUNGAN: Klien & Mitra Beserta Panel Sertifikasi --}}
<section id="klien-mitra" class="bg-transparent py-8 sm:py-10 lg:py-12 scroll-mt-20 overflow-hidden transition-colors duration-200">
    
    {{-- Header Section: Judul dan Deskripsi --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-6 sm:mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] dark:text-[#60A5FA] block mb-2">
            {{ __('landing.clients.badge') }}
        </span>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold tracking-tight text-[#0F172A] dark:text-white leading-snug max-w-4xl mx-auto">
            {{ __('landing.clients.title') }}
        </h2>
        <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
            {{ __('landing.clients.subtitle') }}
        </p>
    </div>

    {{-- Satu Baris Marquee Logo Mitra Full Color (Bergerak ke Kiri) --}}
    <div class="mitra-marquee-track py-4">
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

            {{-- Looping 2x untuk Infinite Seamless Loop --}}
            @for ($loopIterasi = 0; $loopIterasi < 2; $loopIterasi++)
                @foreach ($mitraResmi as $m)
                    <div class="shrink-0 flex items-center justify-center px-4 h-14 sm:h-16 rounded-xl dark:bg-white/90 dark:py-1">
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
