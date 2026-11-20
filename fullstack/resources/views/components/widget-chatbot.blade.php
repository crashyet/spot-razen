{{-- Floating Chatbot Widget (Pola Floating Widget Midtrans - Pojok Kanan Bawah) --}}
<div id="container-widget-chatbot" class="fixed bottom-6 right-4 sm:right-6 md:right-8 z-40 select-none">
    
    {{-- Floating Panel Percakapan (Muncul Tepat di Atas Tombol Bulat) --}}
    <div
        id="panel-chatbot"
        class="hidden fixed bottom-22 right-4 sm:right-6 md:right-8 w-[calc(100vw-2rem)] sm:w-96 h-[480px] max-h-[calc(100vh-7rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden transition-all duration-300 origin-bottom-right"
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
                        Asisten RazenFlow
                    </h3>
                    <p class="text-[11px] text-blue-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 inline-block animate-pulse"></span>
                        Status: Sistem Tersedia
                    </p>
                </div>
            </div>

            {{-- Tombol Tutup Panel --}}
            <button
                type="button"
                id="btn-chatbot-close"
                class="w-8 h-8 rounded-lg text-white/80 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-white/40"
                aria-label="Tutup percakapan"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Area Percakapan (Scrollable) --}}
        <div id="area-pesan-chatbot" class="flex-1 p-4 overflow-y-auto space-y-4 bg-slate-50/70 text-xs sm:text-sm">
            
            {{-- Pesan Sambutan Otomatis --}}
            <div class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-full bg-[#1D2F8C]/10 flex items-center justify-center shrink-0 text-[#1D2F8C] font-bold text-xs mt-0.5">
                    RF
                </div>
                <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-none p-3.5 shadow-2xs max-w-[85%] space-y-2">
                    <p class="text-slate-800 leading-relaxed">
                        Halo! Selamat datang di layanan terpadu <strong>PT. Razen Smart Service</strong>.
                    </p>
                    <p class="text-slate-600 leading-relaxed text-[11px] sm:text-xs">
                        Ada yang bisa kami bantu terkait informasi produk, kemitraan operasional, atau layanan pelanggan kami?
                    </p>
                </div>
            </div>

            {{-- Pemberitahuan Transparan Status AI/Bot Backend --}}
            <div class="p-3 bg-amber-50 border border-amber-200/80 rounded-xl text-amber-900 text-[11px] leading-relaxed">
                <span class="font-bold block mb-1">Informasi Layanan Chat:</span>
                Modul integrasi otomatis AI Asisten sedang dalam penyempurnaan berkala. Untuk bantuan cepat langsung dari konsultan kami, silakan gunakan tombol kontak di bawah.
            </div>

            {{-- Aksi Cepat / Tautan Langsung --}}
            <div class="space-y-1.5 pt-1">
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="block w-full text-left p-2.5 rounded-lg bg-white border border-slate-200 hover:border-[#1D2F8C] text-[#1D2F8C] font-semibold text-xs transition-colors"
                >
                    Lihat Seluruh Katalog Produk
                </a>
                <a
                    href="{{ route('landing.kontak') }}"
                    class="block w-full text-left p-2.5 rounded-lg bg-white border border-slate-200 hover:border-[#1D2F8C] text-[#1D2F8C] font-semibold text-xs transition-colors"
                >
                    Kirim Pesan via Formulir Kontak
                </a>
                <a
                    href="https://wa.me/6281225888805?text=Halo%20PT.%20Razen%20Smart%20Service%2C%20saya%20ingin%20konsultasi%20layanan"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block w-full text-left p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 hover:border-emerald-500 text-emerald-800 font-semibold text-xs transition-colors"
                >
                    Chat WhatsApp Tim Operasional Resmi
                </a>
            </div>

            <div id="pesan-respons-interaktif" class="hidden"></div>
        </div>

        {{-- Area Input Pesan --}}
        <div class="p-3 bg-white border-t border-slate-200 shrink-0">
            <form id="form-chatbot" class="flex items-center gap-2">
                <input
                    type="text"
                    id="input-pesan-chatbot"
                    placeholder="Tulis pesan atau pertanyaan..."
                    class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:bg-white transition-all"
                    autocomplete="off"
                >
                <button
                    type="submit"
                    id="btn-kirim-chatbot"
                    class="p-2 rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0"
                    aria-label="Kirim Pesan"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Tombol Bulat Floating Chatbot (Tetap Berada di Bawah Panel) --}}
    <button
        type="button"
        id="btn-chatbot-toggle"
        class="w-14 h-14 rounded-full bg-[#1D2F8C] text-white shadow-xl hover:bg-[#17266F] hover:scale-105 active:scale-95 transition-all duration-200 flex items-center justify-center focus:outline-none focus:ring-4 focus:ring-[#1D2F8C]/30 relative cursor-pointer"
        aria-label="Buka percakapan bantuan"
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
