{{-- Section 8: Clients & Testimonials — Skyshi Trust & Testimonial Architecture --}}
<section id="mitra" class="relative mx-auto w-full max-w-[1320px] px-4 sm:px-6 lg:px-8 py-12 lg:py-20 scroll-mt-24">
    <div id="klien-mitra" class="absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    {{-- Header Klien & Mitra --}}
    <div data-reveal-item class="text-center flex flex-col items-center gap-2 mb-8 sm:mb-10">
        <h2 class="landing-section-title text-[28px] font-bold leading-normal tracking-tight text-[#111111] min-[810px]:text-[42px]">
            {{ __('landing.clients.title_prefix') }} {{ __('landing.clients.title_highlight') }}
        </h2>
        <p class="max-w-4xl text-[14.5px] sm:text-[15px] min-[810px]:text-base lg:text-[17px] leading-relaxed lg:leading-[1.6] text-[#4e5f76]">
            {{ __('landing.clients.description') }}
        </p>
    </div>

    {{-- Marquee Logo Klien & Mitra Resmi Ekosistem Razen Group --}}
    <div data-reveal-item class="clients-marquee-container w-full py-4 sm:py-6 overflow-hidden relative">
        <div class="clients-marquee-track items-center">
            {{-- Set 1: Seluruh Logo Klien & Mitra --}}
            <div class="flex shrink-0 items-center gap-8 sm:gap-12 md:gap-16 pr-8 sm:pr-12 md:pr-16">
                @foreach(__('landing.clients.partner_list') as $mitra)
                    <div class="flex items-center justify-center shrink-0 h-14 sm:h-16 md:h-18 px-1 group"
                         title="{{ $mitra['name'] }}">
                        <img src="{{ asset('images/landing/mitra/' . $mitra['file']) }}"
                             alt="{{ $mitra['name'] }}"
                             class="h-10 sm:h-12 md:h-14 w-auto max-w-[130px] sm:max-w-[160px] md:max-w-[190px] object-contain shrink-0 transition duration-200 group-hover:scale-105"
                             loading="lazy">
                    </div>
                @endforeach
            </div>

            {{-- Set 2: Duplikasi untuk Seamless Infinite Marquee --}}
            <div class="flex shrink-0 items-center gap-8 sm:gap-12 md:gap-16 pr-8 sm:pr-12 md:pr-16" aria-hidden="true">
                @foreach(__('landing.clients.partner_list') as $mitra)
                    <div class="flex items-center justify-center shrink-0 h-14 sm:h-16 md:h-18 px-1 group"
                         title="{{ $mitra['name'] }}">
                        <img src="{{ asset('images/landing/mitra/' . $mitra['file']) }}"
                             alt="{{ $mitra['name'] }}"
                             class="h-10 sm:h-12 md:h-14 w-auto max-w-[130px] sm:max-w-[160px] md:max-w-[190px] object-contain shrink-0 transition duration-200 group-hover:scale-105"
                             loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Panel Akreditasi & Sertifikasi Mutu ISO Ekosistem Razen Group --}}
    <div data-reveal-item class="mt-8 rounded-xl border border-[#d4dff8] bg-[#f0f4fe] p-6 sm:p-8">
        <div class="text-center max-w-3xl mx-auto mb-6 sm:mb-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#eaf0ff] text-[#0e4197] border border-[#d4dff8] mb-2 uppercase tracking-wider">
                {{ __('landing.cert.badge') }}
            </span>
            <h3 class="text-lg sm:text-xl font-bold text-[#0e4197] tracking-tight">
                {{ __('landing.cert.title') }}
            </h3>
            <p class="mt-2 text-xs sm:text-sm text-[#4e5f76] leading-relaxed">
                {{ __('landing.cert.desc') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-stretch">
            {{-- 1. ISO 9001:2015 --}}
            <div class="flex flex-col items-center justify-between p-4 rounded-xl border border-[#d4dff8] bg-white text-center hover:border-[#006dff]/40 transition duration-200">
                <div class="flex items-center justify-center h-16 w-full mb-3">
                    <img src="{{ asset('images/landing/sertifikasi/razen-iso-9001.png') }}"
                         alt="{{ __('landing.cert.iso_9001_title') }}" class="max-h-14 w-auto object-contain" loading="lazy">
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-[#0e4197]">{{ __('landing.cert.iso_9001_title') }}</h4>
                    <p class="text-[11px] text-[#4e5f76] mt-0.5">{{ __('landing.cert.iso_9001_desc') }}</p>
                </div>
            </div>

            {{-- 2. ISO 27001:2013 --}}
            <div class="flex flex-col items-center justify-between p-4 rounded-xl border border-[#d4dff8] bg-white text-center hover:border-[#006dff]/40 transition duration-200">
                <div class="flex items-center justify-center h-16 w-full mb-3">
                    <img src="{{ asset('images/landing/sertifikasi/razen-iso-27001.png') }}"
                         alt="{{ __('landing.cert.iso_27001_title') }}" class="max-h-14 w-auto object-contain" loading="lazy">
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-[#0e4197]">{{ __('landing.cert.iso_27001_title') }}</h4>
                    <p class="text-[11px] text-[#4e5f76] mt-0.5">{{ __('landing.cert.iso_27001_desc') }}</p>
                </div>
            </div>

            {{-- 3. IAF Multilateral Recognition --}}
            <div class="flex flex-col items-center justify-between p-4 rounded-xl border border-[#d4dff8] bg-white text-center hover:border-[#006dff]/40 transition duration-200">
                <div class="flex items-center justify-center h-16 w-full mb-3">
                    <img src="{{ asset('images/landing/sertifikasi/razen-iaf.png') }}"
                         alt="{{ __('landing.cert.iaf_title') }}" class="max-h-14 w-auto object-contain" loading="lazy">
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-[#0e4197]">{{ __('landing.cert.iaf_title') }}</h4>
                    <p class="text-[11px] text-[#4e5f76] mt-0.5">{{ __('landing.cert.iaf_desc') }}</p>
                </div>
            </div>

            {{-- 4. IAS Accredited MSCB-127 --}}
            <div class="flex flex-col items-center justify-between p-4 rounded-xl border border-[#d4dff8] bg-white text-center hover:border-[#006dff]/40 transition duration-200">
                <div class="flex items-center justify-center h-16 w-full mb-3">
                    <img src="{{ asset('images/landing/sertifikasi/razen-ias.png') }}"
                         alt="{{ __('landing.cert.ias_title') }}" class="max-h-14 w-auto object-contain" loading="lazy">
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-[#0e4197]">{{ __('landing.cert.ias_title') }}</h4>
                    <p class="text-[11px] text-[#4e5f76] mt-0.5">{{ __('landing.cert.ias_desc') }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-[#d4dff8]/80 text-center">
            <p class="text-[11px] sm:text-xs text-[#4e5f76]">
                {{ __('landing.cert.attribution') }}
            </p>
        </div>
    </div>

</section>
