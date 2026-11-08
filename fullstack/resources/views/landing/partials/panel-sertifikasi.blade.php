{{-- Panel Sertifikasi Perusahaan Resmi (Terintegrasi di Dalam Section Klien & Mitra) --}}
<div class="mt-10 sm:mt-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl bg-white dark:bg-[#0E172B] border border-slate-200/90 dark:border-slate-800 p-8 sm:p-10 lg:p-12 shadow-2xs transition-colors duration-200">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Kolom Sisi Kiri: Narasi Faktual Kredibilitas & Tata Kelola Mutu --}}
            <div class="lg:col-span-7 space-y-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] dark:text-[#60A5FA] block">
                    {{ __('landing.cert.badge') }}
                </span>
                <h3 class="text-xl sm:text-2xl font-bold text-[#0F172A] dark:text-white tracking-tight">
                    {{ __('landing.cert.title') }}
                </h3>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300 font-normal">
                    {{ __('landing.cert.desc') }}
                </p>
            </div>

            {{-- Kolom Sisi Kanan: Grid 4 Lambang Akreditasi & Sertifikasi Resmi --}}
            <div class="lg:col-span-5">
                <div class="grid grid-cols-2 gap-4 items-center">
                    
                    {{-- 1. IAF (Multilateral Recognition Arrangement) --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 dark:bg-white/95 border border-slate-200/80 dark:border-slate-700 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/iaf-multilateral-recognition.svg') }}"
                            alt="IAF Multilateral Recognition Arrangement"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 2. IAS Accredited MSCB-127 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 dark:bg-white/95 border border-slate-200/80 dark:border-slate-700 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/ias-accredited-mscb-127.svg') }}"
                            alt="IAS Accredited MSCB-127"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 3. RIR Certification ISO 9001:2015 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 dark:bg-white/95 border border-slate-200/80 dark:border-slate-700 h-20 sm:h-22">
                        <img
                            src="{{ asset('images/landing/sertifikasi/rir-iso-9001-2015.svg') }}"
                            alt="RIR Registered ISO 9001:2015"
                            class="max-h-14 w-auto object-contain"
                            loading="lazy"
                        >
                    </div>

                    {{-- 4. RIR Certification ISO 27001:2013 --}}
                    <div class="flex items-center justify-center p-3 rounded-xl bg-slate-50 dark:bg-white/95 border border-slate-200/80 dark:border-slate-700 h-20 sm:h-22">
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
