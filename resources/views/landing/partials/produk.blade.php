{{-- Produk Section (Background Putih, 3 Card Layanan yang Dipasarkan Sesuai Konteks SRS Smart Service) --}}
<section id="produk" class="bg-white py-16 sm:py-20 lg:py-24 border-t border-slate-200 scroll-mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {{-- Header Seksi Katalog Layanan --}}
        <div class="max-w-3xl">
            <span class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] mb-2">
                Katalog Layanan
            </span>
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 mb-2">
                Produk & Layanan yang Dipasarkan
            </h2>
            <p class="text-base leading-relaxed text-slate-600">
                Berbagai kategori produk dan layanan yang dapat dikelola serta dipasarkan melalui sistem Smart Service.
            </p>
        </div>

        @php
            // Definisi 3 kategori produk representatif yang dipasarkan melalui sistem Smart Service
            $curatedCards = [
                [
                    'slug' => 'layanan-umroh-haji',
                    'kategori' => 'PERJALANAN & IBADAH',
                    'nama' => 'Layanan Umroh & Haji',
                    'deskripsi' => 'Dukungan pemasaran terpadu untuk paket perjalanan ibadah Umroh dan Haji, mencakup pengelolaan kuota jamaah, promosi paket keberangkatan, dan koordinasi informasi calon jamaah.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Paket Penawaran Mitra',
                ],
                [
                    'slug' => 'sewa-rental-alat-berat',
                    'kategori' => 'ALAT BERAT & KONSTRUKSI',
                    'nama' => 'Sewa & Rental Alat Berat',
                    'deskripsi' => 'Fasilitas pemasaran katalog penyewaan unit armada alat berat proyek, membantu menjangkau calon penyewa kontraktor dan mengelola penawaran unit secara terstruktur.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Sesuai Kebutuhan Proyek',
                ],
                [
                    'slug' => 'rental-transportasi-kendaraan',
                    'kategori' => 'TRANSPORTASI & LOGISTIK',
                    'nama' => 'Rental & Transportasi Kendaraan',
                    'deskripsi' => 'Optimalisasi pemasaran layanan armada kendaraan niaga maupun operasional korporat, mempermudah pemetaan kebutuhan klien dan pengelolaan prospek secara terpadu.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Kontrak Operasional Mitra',
                ],
                [
                    'slug' => 'manajemen-fasilitas-gedung',
                    'kategori' => 'PEMELIHARAAN FASILITAS',
                    'nama' => 'Manajemen Fasilitas & Gedung',
                    'deskripsi' => 'Pengelolaan pemeliharaan menyeluruh untuk gedung kantor dan komersial, mencakup perawatan berkala, kelistrikan, hingga tata ruang operasional.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Kontrak Servis Berkala',
                ],
                [
                    'slug' => 'layanan-kebersihan-komersial',
                    'kategori' => 'KEBERSIHAN & SANITASI',
                    'nama' => 'Layanan Kebersihan Komersial',
                    'deskripsi' => 'Layanan sanitasi profesional untuk kantor, industri, dan ruang usaha dengan standar kebersihan tinggi serta penjadwalan tim yang fleksibel.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Jadwal Fleksibel',
                ],
                [
                    'slug' => 'pengadaan-dukungan-perangkat-it',
                    'kategori' => 'TEKNOLOGI & PERLENGKAPAN',
                    'nama' => 'Pengadaan & Dukungan Perangkat IT',
                    'deskripsi' => 'Penyediaan perlengkapan sistem informasi, perangkat jaringan kantor, serta pemeliharaan teknis perangkat keras untuk mendukung kelancaran usaha.',
                    'harga_label' => 'Keterangan',
                    'harga' => 'Garansi & Dukungan Teknis',
                ],
            ];

            // Tautkan ke rute detail produk jika master produk tersedia di database
            $cards = collect($curatedCards)->map(function ($item) use ($products) {
                $dbProduct = ($products ?? collect())->firstWhere('slug', $item['slug']);
                $url = $dbProduct ? route('landing.produk.show', $dbProduct->slug) : route('landing') . '#kontak';

                return [
                    'kategori' => $item['kategori'],
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'harga_label' => $item['harga_label'],
                    'harga' => $item['harga'],
                    'url' => $url,
                ];
            });
        @endphp

        {{-- Grid 6 Card Produk Responsif 3 Kolom pada Desktop --}}
        <div class="mt-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($cards as $card)
                    <div class="flex flex-col justify-between h-full rounded-2xl border border-slate-200/90 bg-white shadow-xs hover:border-[#1D2F8C]/40 transition-colors overflow-hidden">
                        <div>
                            {{-- Area Gambar Dikosongkan (Placeholder Abu-Abu Muda Netral Sesuai Standar) --}}
                            <div class="h-36 sm:h-40 w-full bg-slate-100/90 border-b border-slate-200/70"></div>

                            {{-- Konten Informasi Produk --}}
                            <div class="p-5 sm:p-6">
                                {{-- Kategori Layanan --}}
                                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-[#1D2F8C]">
                                    {{ $card['kategori'] }}
                                </span>

                                {{-- Nama Layanan / Judul Card --}}
                                <h3 class="mt-1.5 text-base sm:text-lg font-bold text-[#07194F] line-clamp-1" title="{{ $card['nama'] }}">
                                    {{ $card['nama'] }}
                                </h3>

                                {{-- Deskripsi Singkat 2-3 Baris --}}
                                <p class="mt-2 text-xs sm:text-sm leading-relaxed text-slate-600 line-clamp-3">
                                    {{ $card['deskripsi'] }}
                                </p>
                            </div>
                        </div>

                        {{-- Bagian Bawah: Keterangan Penawaran & Tombol Lihat Detail --}}
                        <div class="px-5 pb-5 sm:px-6 sm:pb-6 pt-0 mt-auto">
                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-medium text-slate-400 uppercase tracking-wider">
                                        {{ $card['harga_label'] }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-[#1D2F8C]">
                                        {{ $card['harga'] }}
                                    </span>
                                </div>

                                <a
                                    href="{{ $card['url'] }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0 cursor-pointer"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
