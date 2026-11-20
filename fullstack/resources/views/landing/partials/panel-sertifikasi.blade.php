{{-- Panel Sertifikasi Perusahaan Resmi (Terintegrasi di Dalam Section Klien & Mitra) --}}
<div class="mt-14 sm:mt-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl bg-white border border-slate-200/90 p-8 sm:p-10 lg:p-12 shadow-2xs">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Kolom Sisi Kiri: Narasi Faktual Kredibilitas & Tata Kelola Mutu --}}
            <div class="lg:col-span-7 space-y-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] block">
                    Kepatuhan Regulasi & Standar Internasional
                </span>
                <h3 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                    Komitmen Mutu Layanan dan Perlindungan Aset Informasi
                </h3>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600 font-normal">
                    PT. Razen Smart Service menerapkan kerangka kerja sistem manajemen mutu <strong class="font-semibold text-slate-900">ISO 9001:2015</strong> serta sistem manajemen keamanan informasi dan siber <strong class="font-semibold text-slate-900">ISO/IEC 27001:2013</strong>, diakreditasi oleh IAF dan IAS (MSCB-127) melalui badan sertifikasi RIR untuk menjamin kerahasiaan, integritas, dan keandalan data operasional pelanggan.
                </p>
            </div>

            {{-- Kolom Sisi Kanan: Grid 4 Lambang Akreditasi & Sertifikasi Resmi --}}
            <div class="lg:col-span-5">
                <div class="grid grid-cols-2 gap-4 items-center">
                    
                    {{-- 1. IAF (Multilateral Recognition Arrangement) --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 border border-slate-200/80 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/iaf-multilateral-recognition.svg') }}"
                            alt="IAF Multilateral Recognition Arrangement"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 2. IAS Accredited MSCB-127 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 border border-slate-200/80 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/ias-accredited-mscb-127.svg') }}"
                            alt="IAS Accredited MSCB-127"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 3. RIR Certification ISO 9001:2015 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 border border-slate-200/80 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/rir-iso-9001-2015.svg') }}"
                            alt="RIR Registered ISO 9001:2015"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 4. RIR Certification ISO 27001:2013 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 border border-slate-200/80 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/rir-iso-27001-2013.svg') }}"
                            alt="RIR Registered ISO 27001:2013"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

