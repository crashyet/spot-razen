{{-- Section Tentang Kami — Swiss Editorial Layout Tanpa Divider Dekoratif --}}
<section id="tentang" class="bg-transparent py-8 sm:py-10 lg:py-12 scroll-mt-20 transition-colors duration-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {{-- Header Seksi Tentang RazenFlow --}}
        <div class="mb-8 sm:mb-10">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] dark:text-[#60A5FA] block mb-2.5">
                {{ __('landing.about.badge') }}
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-[38px] font-semibold tracking-tight text-[#0F172A] dark:text-white leading-[1.2]">
                {{ __('landing.about.title') }}
            </h2>
            <p class="mt-2.5 text-base text-slate-600 dark:text-slate-300 font-normal leading-relaxed max-w-4xl">
                {{ __('landing.about.subtitle') }}
            </p>
        </div>

        {{-- Grid Editorial 12 Kolom Seimbang --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            
            {{-- Kolom Kiri: Profil & Misi Operasional --}}
            <div class="lg:col-span-5 space-y-4">
                <p class="text-base sm:text-lg text-slate-700 dark:text-slate-300 leading-relaxed font-normal">
                    {{ __('landing.about.desc') }}
                </p>
                <div class="pt-3 text-xs text-slate-500 dark:text-slate-400 space-y-1">
                    <p class="font-medium text-slate-700 dark:text-slate-200">PT. Razen Smart Service</p>
                    <p>{{ __('landing.about.address') }}</p>
                </div>
            </div>

            {{-- Kolom Kanan: 3 Pilar Kapabilitas Nyata (Clean Spacing Tanpa Divider Garis Dekoratif) --}}
            <div class="lg:col-span-7 space-y-6 sm:space-y-7">
                <div class="space-y-1.5">
                    <h3 class="text-base sm:text-lg font-bold text-[#0F172A] dark:text-white">
                        {{ __('landing.about.pillar_1_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ __('landing.about.pillar_1_desc') }}
                    </p>
                </div>

                <div class="space-y-1.5">
                    <h3 class="text-base sm:text-lg font-bold text-[#0F172A] dark:text-white">
                        {{ __('landing.about.pillar_2_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ __('landing.about.pillar_2_desc') }}
                    </p>
                </div>

                <div class="space-y-1.5">
                    <h3 class="text-base sm:text-lg font-bold text-[#0F172A] dark:text-white">
                        {{ __('landing.about.pillar_3_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ __('landing.about.pillar_3_desc') }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
