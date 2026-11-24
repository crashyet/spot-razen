{{-- Section Tentang Kami — Skyshi Architecture & Value Pillars --}}
<section id="tentang" class="mx-auto w-full max-w-[1320px] px-4 sm:px-6 lg:px-8 py-12 lg:py-20 scroll-mt-24">

    {{-- Header Seksi Tentang --}}
    <div data-reveal-item class="text-center flex flex-col items-center gap-2 mb-10">
        <span class="inline-block rounded-full border border-[#d4dff8] bg-[#f0f4fe] px-3.5 py-1 text-xs font-bold text-[#0e4197]">
            {{ __('landing.about.badge') }}
        </span>
        <h2 class="landing-section-title text-[28px] font-bold leading-normal tracking-tight text-[#111111] min-[810px]:text-[42px]">
            {{ __('landing.about.title_prefix') }} {{ __('landing.about.title_highlight') }}
        </h2>
        <p class="w-full max-w-2xl lg:max-w-[1100px] text-[14.5px] sm:text-[15px] min-[810px]:text-base lg:text-[17px] leading-relaxed lg:leading-[1.6] text-[#4e5f76] text-pretty">
            {{ __('landing.about.description') }}
        </p>
    </div>

    {{-- 3 Pilar Utama Skyshi Style --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Pilar 1 --}}
        <div data-reveal-item
             class="skyshi-card rounded-xl border border-[#d4dff8] bg-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                {{-- Header Horizontal: Ikon & Judul --}}
                <div class="flex items-center gap-4 sm:gap-5 mb-5 sm:mb-6">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-[#f0f4fe] border border-[#d4dff8] flex items-center justify-center shrink-0 text-[#0e4197]">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="7" x="3" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="14" rx="1.5" />
                            <rect width="7" height="7" x="3" y="14" rx="1.5" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl lg:text-[22px] font-bold text-[#0e4197] leading-snug">
                        {{ __('landing.about.pillar_1_title') }}
                    </h3>
                </div>
                <p class="text-[13.5px] sm:text-[14px] lg:text-[15px] text-[#4e5f76] leading-relaxed">
                    {{ __('landing.about.pillar_1_desc') }}
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-[#d4dff8]/60 text-xs sm:text-sm font-semibold text-[#006dff]">
                {{ __('landing.about.pillar_1_footer') }}
            </div>
        </div>

        {{-- Pilar 2 --}}
        <div data-reveal-item
             class="skyshi-card rounded-xl border border-[#d4dff8] bg-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                {{-- Header Horizontal: Ikon & Judul --}}
                <div class="flex items-center gap-4 sm:gap-5 mb-5 sm:mb-6">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-[#f0f4fe] border border-[#d4dff8] flex items-center justify-center shrink-0 text-[#0e4197]">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                            <path d="m8.5 11 1.7 1.7 3.8-3.8" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl lg:text-[22px] font-bold text-[#0e4197] leading-snug">
                        {{ __('landing.about.pillar_2_title') }}
                    </h3>
                </div>
                <p class="text-[13.5px] sm:text-[14px] lg:text-[15px] text-[#4e5f76] leading-relaxed">
                    {{ __('landing.about.pillar_2_desc') }}
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-[#d4dff8]/60 text-xs sm:text-sm font-semibold text-[#006dff]">
                {{ __('landing.about.pillar_2_footer') }}
            </div>
        </div>

        {{-- Pilar 3 --}}
        <div data-reveal-item
             class="skyshi-card rounded-xl border border-[#d4dff8] bg-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                {{-- Header Horizontal: Ikon & Judul --}}
                <div class="flex items-center gap-4 sm:gap-5 mb-5 sm:mb-6">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-[#f0f4fe] border border-[#d4dff8] flex items-center justify-center shrink-0 text-[#0e4197]">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4c0-1.1.9-2 2-2h8a2 2 0 0 1 2 2z" />
                            <path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl lg:text-[22px] font-bold text-[#0e4197] leading-snug">
                        {{ __('landing.about.pillar_3_title') }}
                    </h3>
                </div>
                <p class="text-[13.5px] sm:text-[14px] lg:text-[15px] text-[#4e5f76] leading-relaxed">
                    {{ __('landing.about.pillar_3_desc') }}
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-[#d4dff8]/60 text-xs sm:text-sm font-semibold text-[#006dff]">
                {{ __('landing.about.pillar_3_footer') }}
            </div>
        </div>

    </div>

</section>
