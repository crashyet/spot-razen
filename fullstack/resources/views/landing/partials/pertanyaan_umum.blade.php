{{-- Section 9: FAQ — Skyshi Accessible Native Accordion Architecture --}}
<section id="faq" class="mx-auto w-full max-w-[1320px] px-4 sm:px-6 lg:px-8 py-12 lg:py-20 scroll-mt-24">

    {{-- Header FAQ --}}
    <div data-reveal-item class="text-center flex flex-col items-center gap-2 mb-8 sm:mb-12">
        <h2 class="landing-section-title text-[28px] font-bold leading-normal tracking-tight text-[#111111] min-[810px]:text-[42px]">
            {{ __('landing.faq.title_prefix') }} {{ __('landing.faq.title_highlight') }}
        </h2>
        <p class="max-w-2xl text-[14.5px] sm:text-[15px] min-[810px]:text-base lg:text-[17px] leading-relaxed lg:leading-[1.6] text-[#4e5f76]">
            {{ __('landing.faq.description') }}
        </p>
    </div>

    {{-- Daftar Accordion Interaktif Skyshi Style --}}
    <div class="grid gap-3.5 max-w-4xl mx-auto">

        {{-- Pertanyaan 1 --}}
        <details data-reveal-item
                 class="group rounded-xl border border-[#d4dff8] bg-white px-4 py-4.5 sm:px-6 open:bg-[#f0f4fe] transition-colors duration-200">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base sm:text-xl font-semibold text-[#0e4197] focus:outline-none">
                <span>{{ __('landing.faq.q1') }}</span>
                <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f4fe] text-[#0e4197] transition-all group-open:bg-[#0e4197] group-open:text-white">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3.5 pt-3.5 border-t border-[#d4dff8]/60 text-[13.5px] sm:text-[15px] text-[#4e5f76] leading-relaxed">
                {{ __('landing.faq.a1') }}
            </div>
        </details>

        {{-- Pertanyaan 2 --}}
        <details data-reveal-item
                 class="group rounded-xl border border-[#d4dff8] bg-white px-4 py-4.5 sm:px-6 open:bg-[#f0f4fe] transition-colors duration-200">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base sm:text-xl font-semibold text-[#0e4197] focus:outline-none">
                <span>{{ __('landing.faq.q2') }}</span>
                <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f4fe] text-[#0e4197] transition-all group-open:bg-[#0e4197] group-open:text-white">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3.5 pt-3.5 border-t border-[#d4dff8]/60 text-[13.5px] sm:text-[15px] text-[#4e5f76] leading-relaxed">
                {{ __('landing.faq.a2') }}
            </div>
        </details>

        {{-- Pertanyaan 3 --}}
        <details data-reveal-item
                 class="group rounded-xl border border-[#d4dff8] bg-white px-4 py-4.5 sm:px-6 open:bg-[#f0f4fe] transition-colors duration-200">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base sm:text-xl font-semibold text-[#0e4197] focus:outline-none">
                <span>{{ __('landing.faq.q3') }}</span>
                <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f4fe] text-[#0e4197] transition-all group-open:bg-[#0e4197] group-open:text-white">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3.5 pt-3.5 border-t border-[#d4dff8]/60 text-[13.5px] sm:text-[15px] text-[#4e5f76] leading-relaxed">
                {{ __('landing.faq.a3') }}
            </div>
        </details>

        {{-- Pertanyaan 4 --}}
        <details data-reveal-item
                 class="group rounded-xl border border-[#d4dff8] bg-white px-4 py-4.5 sm:px-6 open:bg-[#f0f4fe] transition-colors duration-200">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base sm:text-xl font-semibold text-[#0e4197] focus:outline-none">
                <span>{{ __('landing.faq.q4') }}</span>
                <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f4fe] text-[#0e4197] transition-all group-open:bg-[#0e4197] group-open:text-white">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3.5 pt-3.5 border-t border-[#d4dff8]/60 text-[13.5px] sm:text-[15px] text-[#4e5f76] leading-relaxed">
                {{ __('landing.faq.a4') }}
            </div>
        </details>

        {{-- Pertanyaan 5 --}}
        <details data-reveal-item
                 class="group rounded-xl border border-[#d4dff8] bg-white px-4 py-4.5 sm:px-6 open:bg-[#f0f4fe] transition-colors duration-200">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base sm:text-xl font-semibold text-[#0e4197] focus:outline-none">
                <span>{{ __('landing.faq.q5') }}</span>
                <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f4fe] text-[#0e4197] transition-all group-open:bg-[#0e4197] group-open:text-white">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3.5 pt-3.5 border-t border-[#d4dff8]/60 text-[13.5px] sm:text-[15px] text-[#4e5f76] leading-relaxed">
                {{ __('landing.faq.a5') }}
            </div>
        </details>

    </div>

</section>
