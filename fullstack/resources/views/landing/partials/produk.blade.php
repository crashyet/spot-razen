{{-- Section Produk & Solusi — Bespoke Portfolio Showcase --}}
<section id="produk" class="bg-white py-16 sm:py-20 lg:py-24 border-t border-slate-200 scroll-mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {{-- Header Seksi Produk --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12 sm:mb-16">
            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] block mb-2.5">
                    Katalog Layanan & Solusi
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-[38px] font-semibold tracking-tight text-[#0F172A] leading-[1.2]">
                    Produk & Layanan
                </h2>
                <p class="mt-2.5 text-base text-slate-600 font-normal leading-relaxed">
                    Jelajahi berbagai produk dan layanan yang dipasarkan melalui RazenFlow.
                </p>
                <div class="hidden sm:flex flex-wrap gap-2 mt-3.5 text-xs text-slate-500">
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100">Sewa &amp; Rental Alat Berat</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100">Rental &amp; Transportasi Kendaraan</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100">Manajemen Fasilitas &amp; Gedung</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100">Layanan Kebersihan Komersial</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100">Pengadaan &amp; Dukungan Perangkat IT</span>
                </div>
            </div>
            
            <div class="shrink-0">
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="inline-flex items-center text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
                >
                    Lihat Semua Produk
                </a>
            </div>
        </div>

        @if(isset($products) && $products->isNotEmpty())
            {{-- Grid Portfolio Produk --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($products as $product)
                    <div class="flex flex-col justify-between h-full rounded-2xl border border-slate-200/90 bg-white shadow-2xs hover:border-[#1D2F8C]/40 hover:shadow-md transition-all duration-300 overflow-hidden group">
                        <div>
                            {{-- Area Visual Gambar Produk Nyata --}}
                            <div class="h-52 w-full bg-slate-100 relative overflow-hidden flex items-center justify-center">
                                @if(!empty($product->image_url))
                                    <img
                                        src="{{ asset($product->image_url) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 p-6 text-center">
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">PT. Razen Smart Service</span>
                                        <span class="text-[11px] text-slate-400 mt-1">Layanan Terdaftar</span>
                                    </div>
                                @endif

                                {{-- Tag Kategori Layanan --}}
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold tracking-wide uppercase bg-white/95 text-[#1D2F8C] shadow-xs">
                                        {{ $product->productType?->name ?? 'Layanan Bisnis' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Konten Informasi Produk --}}
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-[#0F172A] group-hover:text-[#1D2F8C] transition-colors leading-snug">
                                    {{ $product->name }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-2">
                                    {{ $product->description ?? 'Solusi operasional terpercaya dari unit bisnis resmi PT. Razen Smart Service.' }}
                                </p>

                                {{-- Varian Paket Riil dari Basis Data --}}
                                @if($product->relationLoaded('variants') && $product->variants->isNotEmpty())
                                    <div class="mt-4 pt-3 border-t border-slate-100">
                                        <span class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">
                                            Pilihan Paket:
                                        </span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($product->variants->take(2) as $v)
                                                <span class="inline-block text-xs bg-slate-100/90 text-slate-700 px-2.5 py-0.5 rounded-md font-medium">
                                                    {{ $v->nama }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Bagian Bawah: Penawaran Harga & Tombol Aksi --}}
                        <div class="px-6 pb-6 pt-0 mt-auto">
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-medium text-slate-400 uppercase tracking-wider">
                                        Penawaran
                                    </span>
                                    <span class="text-sm font-bold text-[#1D2F8C]">
                                        @if(isset($product->base_price) && $product->base_price > 0)
                                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                        @else
                                            Paket Kemitraan
                                        @endif
                                    </span>
                                </div>

                                <a
                                    href="{{ route('landing.produk.show', $product->slug) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0"
                                >
                                    Lihat Detail Solusi
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-12 text-center max-w-xl mx-auto">
                <h3 class="text-base font-semibold text-slate-900 mb-1">Katalog Produk Sedang Diperbarui</h3>
                <p class="text-sm text-slate-500 mb-4">Daftar produk aktif sedang dipersiapkan oleh tim operasional.</p>
                <a
                    href="{{ route('landing.kontak') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#17266F]"
                >
                    Hubungi Layanan Informasi
                </a>
            </div>
        @endif

        {{-- Tombol Produk Selengkapnya di Bawah Section --}}
        <div class="mt-14 sm:mt-16 text-center">
            <a
                href="{{ route('landing.produk.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-8 py-3.5 text-sm font-semibold text-white transition-all duration-200 hover:bg-[#17266F] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2"
            >
                Buka Seluruh Katalog Produk
            </a>
        </div>

    </div>
</section>

