{{-- Section 10: Contact Us Section — Compact Dark Blue Card with White Form Architecture --}}
<section id="hubungi-kami" class="relative mx-auto w-full max-w-[1320px] px-4 sm:px-6 lg:px-8 py-12 lg:py-16 scroll-mt-24">
    <div id="konsultasi" class="absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div data-reveal-item class="relative overflow-hidden rounded-2xl lg:rounded-3xl bg-[#0e4197] border border-[#2054ab] p-6 sm:p-8 lg:p-10 shadow-lg text-white">
        
        {{-- Pola Square Grid Halus Clean Corporate Background --}}
        <div class="cta-square-grid" aria-hidden="true"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 lg:items-center">

            {{-- Kolom Kiri: Informasi Kontak Resmi Perusahaan (42% Desktop) --}}
            <div class="lg:col-span-5 flex flex-col space-y-6 sm:space-y-7">
                <div class="space-y-3 sm:space-y-3.5">
                    {{-- Label Badge --}}
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-white border border-white/20 w-fit tracking-wider uppercase">
                        {{ __('landing.cta.badge') }}
                    </span>

                    {{-- Headline Besar --}}
                    <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-bold leading-tight tracking-tight text-white">
                        {{ __('landing.cta.title') }}
                    </h2>

                    {{-- Deskripsi Singkat --}}
                    <p class="text-[13.5px] sm:text-[15px] text-white/80 leading-relaxed max-w-lg">
                        {{ __('landing.cta.description') }}
                    </p>
                </div>

                {{-- Informasi Kontak Resmi --}}
                <div class="space-y-4 sm:space-y-4.5 pt-5 sm:pt-6 border-t border-white/15">
                    {{-- Alamat Kantor --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-white border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-blue-200">
                                {{ __('landing.cta.office_label') }}
                            </span>
                            <p class="text-xs sm:text-sm text-white/90 leading-relaxed mt-1 break-words">
                                {{ __('landing.cta.office_value') }}
                            </p>
                        </div>
                    </div>

                    {{-- Email Resmi --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-white border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-blue-200">
                                {{ __('landing.cta.email_label') }}
                            </span>
                            <p class="text-xs sm:text-sm text-white leading-relaxed mt-1 break-words">
                                <a href="mailto:{{ __('landing.cta.email_primary') }}" class="text-white hover:text-blue-100 hover:underline font-medium">
                                    {{ __('landing.cta.email_primary') }}
                                </a>
                            </p>
                        </div>
                    </div>

                    {{-- Telepon / WhatsApp Resmi --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-white border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-blue-200">
                                {{ __('landing.cta.phone_label') }}
                            </span>
                            <p class="text-xs sm:text-sm text-white leading-relaxed mt-1 break-words">
                                <a href="https://wa.me/6281225888805" target="_blank" rel="noopener noreferrer" class="text-white hover:text-blue-100 hover:underline font-medium">
                                    {{ __('landing.cta.phone_primary') }}
                                </a>
                                <span class="text-white/40 mx-1.5">/</span>
                                <span class="text-white/90">{{ __('landing.cta.phone_secondary') }}</span>
                                <span class="block text-xs text-blue-200/80 mt-1">
                                    {{ __('landing.cta.phone_hours') }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Formulir Kontak Modern Putih (58% Desktop) --}}
            <div class="lg:col-span-7">
                <div class="rounded-xl sm:rounded-2xl bg-white p-5 sm:p-6 lg:p-7 shadow-sm text-slate-800">
                    
                    {{-- Flash Message Umpan Balik Sukses --}}
                    @if(session('success') || session('status_kontak'))
                        <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-xs">
                                <strong class="font-bold block mb-0.5">{{ __('landing.cta.success_title') }}</strong>
                                {{ session('success') ?? session('status_kontak') }}
                            </div>
                        </div>
                    @endif

                    {{-- Formulir Kontak Resmi Terintegrasi --}}
                    <form action="{{ route('landing.kontak.store') }}" method="POST" class="space-y-3.5 sm:space-y-4">
                        @csrf

                        {{-- 1. Nama Lengkap --}}
                        <div>
                            <label for="cta-contact-nama" class="block text-[11px] font-bold uppercase tracking-wider text-[#4e5f76] mb-1.5">
                                {{ __('landing.cta.form_name_label') }} <span class="text-rose-500 font-semibold" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="cta-contact-nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                placeholder="{{ __('landing.cta.form_name_placeholder') }}"
                                class="w-full h-10 sm:h-11 rounded-xl bg-[#f8faff] border {{ $errors->has('nama') ? 'border-rose-400 bg-rose-50/20' : 'border-[#d4dff8]' }} px-3.5 sm:px-4 text-xs sm:text-sm text-[#0e4197] placeholder:text-[#4e5f76]/50 focus:bg-white focus:border-[#006dff] focus:outline-none focus:ring-2 focus:ring-[#006dff]/15 transition-all duration-150"
                            >
                            @error('nama')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 2. Alamat Email --}}
                        <div>
                            <label for="cta-contact-email" class="block text-[11px] font-bold uppercase tracking-wider text-[#4e5f76] mb-1.5">
                                {{ __('landing.cta.form_email_label') }} <span class="text-rose-500 font-semibold" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="email"
                                id="cta-contact-email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="{{ __('landing.cta.form_email_placeholder') }}"
                                class="w-full h-10 sm:h-11 rounded-xl bg-[#f8faff] border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-[#d4dff8]' }} px-3.5 sm:px-4 text-xs sm:text-sm text-[#0e4197] placeholder:text-[#4e5f76]/50 focus:bg-white focus:border-[#006dff] focus:outline-none focus:ring-2 focus:ring-[#006dff]/15 transition-all duration-150"
                            >
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 3. Subjek --}}
                        <div>
                            <label for="cta-contact-subjek" class="block text-[11px] font-bold uppercase tracking-wider text-[#4e5f76] mb-1.5">
                                {{ __('landing.cta.form_subject_label') }}
                            </label>
                            <input
                                type="text"
                                id="cta-contact-subjek"
                                name="subjek"
                                value="{{ old('subjek') }}"
                                placeholder="{{ __('landing.cta.form_subject_placeholder') }}"
                                class="w-full h-10 sm:h-11 rounded-xl bg-[#f8faff] border {{ $errors->has('subjek') ? 'border-rose-400 bg-rose-50/20' : 'border-[#d4dff8]' }} px-3.5 sm:px-4 text-xs sm:text-sm text-[#0e4197] placeholder:text-[#4e5f76]/50 focus:bg-white focus:border-[#006dff] focus:outline-none focus:ring-2 focus:ring-[#006dff]/15 transition-all duration-150"
                            >
                            @error('subjek')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 4. Pesan --}}
                        <div>
                            <label for="cta-contact-pesan" class="block text-[11px] font-bold uppercase tracking-wider text-[#4e5f76] mb-1.5">
                                {{ __('landing.cta.form_message_label') }} <span class="text-rose-500 font-semibold" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="cta-contact-pesan"
                                name="pesan"
                                rows="3"
                                required
                                placeholder="{{ __('landing.cta.form_message_placeholder') }}"
                                class="w-full rounded-xl bg-[#f8faff] border {{ $errors->has('pesan') ? 'border-rose-400 bg-rose-50/20' : 'border-[#d4dff8]' }} p-3.5 sm:p-4 text-xs sm:text-sm text-[#0e4197] placeholder:text-[#4e5f76]/50 focus:bg-white focus:border-[#006dff] focus:outline-none focus:ring-2 focus:ring-[#006dff]/15 transition-all duration-150 min-h-[96px] resize-y"
                            >{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Kirim Pesan --}}
                        <div class="pt-1.5 sm:pt-2">
                            <button
                                type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-[#006dff] hover:bg-[#005cd6] text-white font-bold text-xs sm:text-sm px-7 py-3 shadow-sm hover:shadow transition duration-200 cursor-pointer text-center"
                            >
                                <span>{{ __('landing.cta.btn_send') }}</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>
