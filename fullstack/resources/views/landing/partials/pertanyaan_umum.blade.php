{{-- Seksi Pertanyaan Umum (FAQ) Model 2 Kolom Berbasis SRS Smart Service --}}
@php
    // Daftar 5 kategori menu sidebar dan butir pertanyaan jawaban selaras SRS
    $faqCategories = [
        ['id' => '1', 'label' => 'Informasi Umum'],
        ['id' => '2', 'label' => 'Pemesanan & Alur Layanan'],
        ['id' => '3', 'label' => 'Verifikasi & Operasional'],
        ['id' => '4', 'label' => 'Akun & Hak Akses'],
        ['id' => '5', 'label' => 'Rekapitulasi & Komisi'],
    ];

    $faqList = [
        [
            'id' => '1',
            'pertanyaan' => 'Apa itu Smart Service dan bagaimana cara kerjanya?',
            'jawaban' => 'Smart Service adalah platform manajemen dan pemasaran terpadu untuk mengelola katalog produk, penugasan teknisi, verifikasi operasional, serta pemantauan komisi secara real-time.',
        ],
        [
            'id' => '2',
            'pertanyaan' => 'Bagaimana alur pemesanan layanan oleh pelanggan?',
            'jawaban' => 'Pelanggan memilih layanan dari katalog, melengkapi formulir kebutuhan, lalu sistem menerbitkan tiket registrasi layanan untuk ditindaklanjuti tim operasional.',
        ],
        [
            'id' => '3',
            'pertanyaan' => 'Bagaimana proses verifikasi dan penugasan jadwal kerja dilakukan?',
            'jawaban' => 'Setiap pengajuan yang masuk divalidasi oleh verifikator sebelum diterbitkan surat tugas dan dialokasikan ke jadwal teknisi atau unit pelaksana terkait.',
        ],
        [
            'id' => '4',
            'pertanyaan' => 'Siapa saja pengguna yang memiliki hak akses sistem?',
            'jawaban' => 'Sistem Smart Service menerapkan RBAC untuk 5 peran: Super Admin, Manajemen Pemasaran, Verifikator Operasional, Teknisi/Pelaksana, dan Pelanggan.',
        ],
        [
            'id' => '5',
            'pertanyaan' => 'Bagaimana transparansi rekapitulasi data dan komisi layanan?',
            'jawaban' => 'Seluruh riwayat penugasan dan kalkulasi bagi hasil terekam otomatis dalam dashboard laporan kinerja yang dapat diaudit secara transparan.',
        ],
    ];
@endphp

<section id="faq" class="py-12 sm:py-14 bg-slate-50 scroll-mt-24 border-t border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        {{-- Header Seksi Rata Kiri Ramping --}}
        <div class="mb-6 sm:mb-8 text-left">
            <span class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] mb-2">
                FAQ
            </span>
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 mb-3">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-slate-600 text-sm sm:text-base max-w-none w-full mb-6 sm:mb-8">
                Informasi lengkap mengenai alur pemesanan, verifikasi, dan operasional Smart Service.
            </p>
        </div>

        {{-- Tata Letak Grid 2 Kolom Kompak --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Sidebar Kategori dan Kartu Bantuan Kontak --}}
            <aside class="lg:col-span-4 space-y-2.5">
                {{-- Daftar Tombol Kategori Vertikal Ramping --}}
                <div class="space-y-2" role="tablist" aria-label="Kategori Pertanyaan Umum">
                    @foreach ($faqCategories as $index => $cat)
                        <button type="button"
                                data-faq-tab="{{ $cat['id'] }}"
                                role="tab"
                                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                class="w-full text-left py-2.5 px-3.5 text-sm rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-between {{ $index === 0 ? 'bg-[#1D2F8C] text-white shadow-sm font-semibold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium' }}">
                            <span>{{ $cat['label'] }}</span>
                            <svg class="h-3.5 w-3.5 shrink-0 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endforeach
                </div>

                {{-- Kartu Bantuan Kontak (Callout Card) Ramping --}}
                <div class="bg-[#1D2F8C] text-white rounded-2xl p-4 sm:p-5 text-center shadow-sm mt-4">
                    <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 flex items-center justify-center text-white mb-3">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1">
                        Punya pertanyaan lain?
                    </h3>
                    <p class="text-xs text-blue-100 leading-relaxed mb-3">
                        Tim kami siap membantu menjawab pertanyaan Anda seputar layanan Smart Service.
                    </p>
                    <a href="{{ route('landing.kontak') }}"
                       class="inline-block bg-white text-[#1D2F8C] font-semibold py-1.5 px-4 text-xs rounded-full hover:bg-slate-100 transition-colors shadow-xs">
                        Hubungi Kami
                    </a>
                </div>
            </aside>

            {{-- Kolom Kanan: Daftar Accordion FAQ Interaktif Ramping --}}
            <main class="lg:col-span-8 space-y-2.5" data-faq-container>
                @foreach ($faqList as $index => $item)
                    <div class="faq-card rounded-xl transition-all duration-300 cursor-pointer select-none {{ $index === 0 ? 'bg-[#1D2F8C] text-white shadow-sm p-4 sm:p-5 is-active' : 'bg-white border border-slate-200 text-slate-800 py-3 px-4 hover:border-slate-300' }}"
                         data-faq-index="{{ $index }}"
                         role="region"
                         aria-label="{{ $item['pertanyaan'] }}">
                        <div class="flex items-center justify-between gap-3">
                            <h4 class="faq-question text-sm sm:text-[15px] leading-snug {{ $index === 0 ? 'text-white font-bold' : 'text-slate-800 font-semibold' }}">
                                {{ $item['pertanyaan'] }}
                            </h4>
                            <div class="faq-icon-container w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition-colors {{ $index === 0 ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                                {{-- Ikon Plus Saat Tertutup --}}
                                <svg class="faq-icon-plus w-3.5 h-3.5 {{ $index === 0 ? 'hidden' : 'block' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                {{-- Ikon Minus Saat Terbuka --}}
                                <svg class="faq-icon-minus w-3.5 h-3.5 {{ $index === 0 ? 'block' : 'hidden' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                </svg>
                            </div>
                        </div>

                        {{-- Teks Jawaban Kompak --}}
                        <div class="faq-answer {{ $index === 0 ? 'block' : 'hidden' }} text-blue-100 text-xs sm:text-sm leading-relaxed mt-2.5 border-t border-white/20 pt-2.5">
                            {{ $item['jawaban'] }}
                        </div>
                    </div>
                @endforeach
            </main>
        </div>
    </div>
</section>

