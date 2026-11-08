{{-- Floating Chatbot Widget & Dark Mode Toggle --}}
<div id="container-widget-chatbot" class="fixed bottom-6 right-4 sm:right-6 md:right-8 z-40 select-none flex flex-col items-center gap-3.5">
    
    {{-- Floating Panel Percakapan (Muncul di Atas Tombol Bulat) --}}
    <div
        id="panel-chatbot"
        class="hidden fixed bottom-24 sm:bottom-28 right-4 sm:right-6 md:right-8 w-[calc(100vw-2rem)] sm:w-96 h-[480px] max-h-[calc(100vh-8rem)] bg-white dark:bg-[#0E172B] rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 flex flex-col overflow-hidden transition-all duration-300 origin-bottom-right z-50"
        role="dialog"
        aria-labelledby="chatbot-header-title"
        aria-modal="true"
    >
        {{-- Header Panel Chatbot --}}
        <div class="bg-[#1D2F8C] px-5 py-4 text-white flex items-center justify-between shrink-0 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center border border-white/20">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div>
                    <h3 id="chatbot-header-title" class="text-sm font-bold tracking-wide">
                        {{ __('landing.chatbot.title') }}
                    </h3>
                    <p class="text-[11px] text-blue-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 inline-block animate-pulse"></span>
                        {{ __('landing.chatbot.status') }}
                    </p>
                </div>
            </div>

            {{-- Tombol Tutup Panel --}}
            <button
                type="button"
                id="btn-chatbot-close"
                class="w-8 h-8 rounded-lg text-white/80 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-white/40"
                aria-label="{{ __('landing.chatbot.close') }}"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Area Percakapan (Scrollable) --}}
        <div id="area-pesan-chatbot" class="flex-1 p-4 overflow-y-auto space-y-4 bg-slate-50/70 dark:bg-slate-900/60 text-xs sm:text-sm">
            {{-- Pesan Sambutan Otomatis --}}
            <div class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-full bg-[#1D2F8C]/10 dark:bg-blue-500/20 flex items-center justify-center shrink-0 text-[#1D2F8C] dark:text-[#60A5FA] font-bold text-xs mt-0.5">
                    RF
                </div>
                <div class="bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 rounded-2xl rounded-tl-none p-3.5 shadow-2xs max-w-[85%] space-y-2">
                    <p class="text-slate-800 dark:text-slate-100 leading-relaxed">
                        {{ __('landing.chatbot.greeting_1') }}
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-[11px] sm:text-xs">
                        {{ __('landing.chatbot.greeting_2') }}
                    </p>
                </div>
            </div>

            {{-- Pemberitahuan Transparan Status AI --}}
            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/80 dark:border-amber-800/60 rounded-xl text-amber-900 dark:text-amber-200 text-[11px] leading-relaxed">
                <span class="font-bold block mb-1">{{ __('landing.chatbot.notice_title') }}</span>
                {{ __('landing.chatbot.notice_desc') }}
            </div>

            {{-- Aksi Cepat / Tautan Langsung --}}
            <div class="space-y-1.5 pt-1">
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="block w-full text-left p-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-[#1D2F8C] text-[#1D2F8C] dark:text-[#60A5FA] font-semibold text-xs transition-colors"
                >
                    {{ __('landing.chatbot.quick_catalog') }}
                </a>
                <a
                    href="{{ route('landing.kontak') }}"
                    class="block w-full text-left p-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-[#1D2F8C] text-[#1D2F8C] dark:text-[#60A5FA] font-semibold text-xs transition-colors"
                >
                    {{ __('landing.chatbot.quick_contact') }}
                </a>
                <a
                    href="https://wa.me/6281225888805?text=Halo%20PT.%20Razen%20Smart%20Service%2C%20saya%20ingin%20konsultasi%20layanan"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block w-full text-left p-2.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 hover:border-emerald-500 text-emerald-800 dark:text-emerald-300 font-semibold text-xs transition-colors"
                >
                    {{ __('landing.chatbot.quick_wa') }}
                </a>
            </div>

            <div id="pesan-respons-interaktif" class="hidden"></div>
        </div>

        {{-- Area Input Pesan --}}
        <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 shrink-0">
            <form id="form-chatbot" class="flex items-center gap-2">
                <input
                    type="text"
                    id="input-pesan-chatbot"
                    placeholder="{{ __('landing.chatbot.placeholder') }}"
                    class="flex-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:bg-white dark:focus:bg-slate-900 transition-all"
                    autocomplete="off"
                >
                <button
                    type="submit"
                    id="btn-kirim-chatbot"
                    class="p-2 rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0"
                    aria-label="{{ __('landing.chatbot.send') }}"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Tombol Dark Mode Mengambang Tepat di Atas Chatbot (Visual Lebih Minimalis, Hit Area Aksesibilitas 44px) --}}
    <button
        type="button"
        id="btn-theme-toggle"
        data-label-dark="{{ __('landing.theme.toggle_dark') }}"
        data-label-light="{{ __('landing.theme.toggle_light') }}"
        aria-label="{{ __('landing.theme.toggle_dark') }}"
        title="{{ __('landing.theme.toggle_dark') }}"
        class="relative w-[38px] h-[38px] sm:w-[41px] sm:h-[41px] rounded-full border border-slate-200/90 dark:border-slate-700 bg-white/95 dark:bg-slate-800/95 text-slate-700 dark:text-amber-400 shadow-md hover:scale-105 active:scale-95 transition-all flex items-center justify-center focus:outline-none focus:ring-4 focus:ring-blue-500/20 cursor-pointer group before:absolute before:-inset-1.5 before:content-['']"
    >
        {{-- Ikon Bulan (Mode Terang -> Beralih ke Mode Gelap) --}}
        <svg id="ikon-tema-bulan" class="w-4 h-4 sm:w-[17px] sm:h-[17px] block dark:hidden text-slate-700 group-hover:text-[#1D2F8C] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>

        {{-- Ikon Matahari (Mode Gelap -> Beralih ke Mode Terang) --}}
        <svg id="ikon-tema-matahari" class="w-4 h-4 sm:w-[17px] sm:h-[17px] hidden dark:block text-amber-400 group-hover:text-amber-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
    </button>

    {{-- Tombol Bulat Floating Chatbot (Tetap Berada di Posisi Asal) --}}
    <button
        type="button"
        id="btn-chatbot-toggle"
        class="w-14 h-14 rounded-full bg-[#1D2F8C] text-white shadow-xl hover:bg-[#17266F] hover:scale-105 active:scale-95 transition-all duration-200 flex items-center justify-center focus:outline-none focus:ring-4 focus:ring-[#1D2F8C]/30 relative cursor-pointer"
        aria-label="{{ __('landing.chatbot.toggle_aria') }}"
    >
        {{-- Ikon Chat --}}
        <svg id="ikon-chat-buka" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>

        {{-- Ikon Silang (Saat Panel Terbuka) --}}
        <svg id="ikon-chat-tutup" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>

        {{-- Dot Notifikasi Hijau Aktif --}}
        <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
    </button>
</div>
