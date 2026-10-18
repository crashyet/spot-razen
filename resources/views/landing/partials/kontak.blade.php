{{-- Kontak Section (Background Biru Navy #07194F Konsisten, Dua Kolom: Info Layanan Kiri, Form Kontak Kanan) --}}
<section id="kontak" class="bg-[#07194F] text-white py-16 sm:py-20 lg:py-24 border-t border-white/10 scroll-mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {{-- Header Section --}}
        <div class="max-w-2xl">
            <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#93C5FD]">
                Kontak
            </span>
            <h2 class="mt-2 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">
                Hubungi Kami
            </h2>
            <p class="mt-3 text-sm sm:text-base leading-relaxed text-[#CBD5E1]">
                Sampaikan pertanyaan atau kebutuhan alur kerja Anda. Tim Smart Service siap membantu koordinasi operasional tim Anda.
            </p>
        </div>

        {{-- Komposisi Dua Kolom --}}
        <div class="mt-10 sm:mt-12 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-14 items-start">
            
            {{-- Kolom Kiri: Informasi Layanan Resmi --}}
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <h3 class="text-lg font-bold tracking-tight text-white">
                        Pusat Layanan dan Dukungan
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#CBD5E1]">
                        Hubungi kami untuk konsultasi alur operasional, koordinasi akses akun, atau kebutuhan pendampingan implementasi sistem.
                    </p>
                </div>

                <div class="space-y-4 border-t border-white/15 pt-6">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 border border-white/20 text-[#93C5FD]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-[#93C5FD]">Unit Pengelola</span>
                            <span class="text-sm font-medium text-white">Pusat Layanan Terpadu Smart Service</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 border border-white/20 text-[#93C5FD]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-[#93C5FD]">Waktu Operasional</span>
                            <span class="text-sm font-medium text-white">Senin &ndash; Jumat, Jam Kerja Operasional Kantor</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: UI Formulir Kontak Sederhana --}}
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-white/15 bg-white/5 p-6 sm:p-8 backdrop-blur-xs">
                    <form id="landing-contact-form" class="space-y-4">
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            {{-- Field Nama --}}
                            <div>
                                <label for="contact-name" class="block text-xs font-semibold text-white">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    placeholder="Nama Anda"
                                    class="mt-1.5 block w-full rounded-xl border border-white/20 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>

                            {{-- Field Email --}}
                            <div>
                                <label for="contact-email" class="block text-xs font-semibold text-white">
                                    Alamat Email
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    placeholder="nama@email.com"
                                    class="mt-1.5 block w-full rounded-xl border border-white/20 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                                />
                            </div>
                        </div>

                        {{-- Field Subjek --}}
                        <div>
                            <label for="contact-subject" class="block text-xs font-semibold text-white">
                                Subjek
                            </label>
                            <input
                                type="text"
                                id="contact-subject"
                                name="subject"
                                placeholder="Perihal pesan Anda"
                                class="mt-1.5 block w-full rounded-xl border border-white/20 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                            />
                        </div>

                        {{-- Field Pesan --}}
                        <div>
                            <label for="contact-message" class="block text-xs font-semibold text-white">
                                Pesan
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="3"
                                placeholder="Tuliskan pesan Anda..."
                                class="mt-1.5 block w-full rounded-xl border border-white/20 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] transition"
                            ></textarea>
                        </div>

                        {{-- Tombol Kirim Pesan --}}
                        <div class="pt-2">
                            <button
                                type="button"
                                id="contact-submit-btn"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#253ca8] focus:outline-none focus:ring-2 focus:ring-[#93C5FD] focus:ring-offset-2 shadow-xs cursor-pointer"
                            >
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
</section>
