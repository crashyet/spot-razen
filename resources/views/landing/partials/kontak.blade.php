{{-- Seksi Hubungi Kami Dua Kolom: Formulir Pesan & Kartu Panel Solid Navy --}}
<section id="kontak" class="py-16 sm:py-20 bg-slate-200 scroll-mt-24 border-t border-slate-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
            
            {{-- Kolom Kiri: Formulir Pesan Kontak --}}
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    {{-- Header Formulir --}}
                    <span class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] mb-2">
                        HUBUNGI KAMI
                    </span>
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 mb-3">
                        Komunikasi Lancar, Solusi Terintegrasi.
                    </h2>
                    <p class="text-slate-700 text-sm sm:text-base max-w-xl mb-6">
                        Hubungi tim kami untuk konsultasi dan solusi operasional bisnis Anda.
                    </p>

                    {{-- Form Fields --}}
                    <form id="landing-contact-form" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact-name" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    placeholder="Nama Lengkap"
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            <div>
                                <label for="contact-company" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Perusahaan / Institusi
                                </label>
                                <input
                                    type="text"
                                    id="contact-company"
                                    name="company"
                                    placeholder="Nama Perusahaan"
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            <div>
                                <label for="contact-phone" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input
                                    type="tel"
                                    id="contact-phone"
                                    name="phone"
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            <div>
                                <label for="contact-email" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Alamat Email
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    placeholder="nama@perusahaan.com"
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="contact-subject" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Subjek Pesan
                                </label>
                                <input
                                    type="text"
                                    id="contact-subject"
                                    name="subject"
                                    placeholder="Topik atau Kebutuhan Layanan"
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="contact-message" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Isi Pesan
                                </label>
                                <textarea
                                    id="contact-message"
                                    name="message"
                                    rows="4"
                                    placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."
                                    class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                ></textarea>
                            </div>
                        </div>

                        {{-- Tombol Kirim Pesan --}}
                        <div class="pt-2">
                            <button
                                type="submit"
                                id="contact-submit-btn"
                                class="flex items-center gap-2 bg-[#1D2F8C] hover:bg-[#15236b] text-white font-semibold text-sm px-7 py-3 rounded-xl shadow-md transition-all self-start cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>Kirim Pesan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Informasi Kontak Solid Navy --}}
            <div class="lg:col-span-5">
                <div class="bg-[#1D2F8C] text-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between h-full shadow-xl">
                    {{-- Bagian Atas Kartu Kontak --}}
                    <div>
                        <span class="block text-blue-200 text-xs font-semibold uppercase tracking-wider mb-2">
                            INFORMASI KONTAK
                        </span>
                        <h3 class="text-2xl font-bold text-white mb-6 pb-6 border-b border-white/15">
                            Layanan Dukungan & Kemitraan
                        </h3>

                        {{-- Daftar Tiga Poin Informasi Kontak --}}
                        <div class="space-y-6">
                            {{-- Kantor Utama --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Kantor Operasional
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        Gedung Smart Service, Jl. Cempaka Wangi No. 22, Jakarta Pusat, Indonesia
                                    </p>
                                </div>
                            </div>

                            {{-- Email Dukungan --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Surel Bantuan
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        support@smartservice.id / info@smartservice.id
                                    </p>
                                </div>
                            </div>

                            {{-- Layanan Pelanggan --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Hubungi Kami
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        +62 21 2002 2012 (Senin &ndash; Jumat, 08.00 &ndash; 17.00 WIB)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Bawah Kartu Kontak (Footer Sosial Media) --}}
                    <div class="pt-6 border-t border-white/15 flex items-center justify-between mt-8">
                        <span class="text-sm text-blue-200 font-medium">Ikuti kami:</span>
                        <div class="flex items-center gap-2">
                            {{-- Facebook --}}
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            {{-- X / Twitter --}}
                            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            {{-- Instagram --}}
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            {{-- YouTube --}}
                            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
