{{-- Section Produk & Solusi — Bespoke Editorial Portfolio Showcase (Inspirasi Ref 5 & Archouse) --}}
<section id="produk" class="bg-white py-20 sm:py-24 lg:py-28 border-b border-slate-200/90 scroll-mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header Seksi Portofolio --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12 sm:mb-16">
            <div class="max-w-3xl">
                <span class="font-mono text-[11px] font-medium uppercase tracking-[0.16em] text-[#1D2F8C] block mb-3.5">
                    [ PORTOFOLIO SOLUSI & KATALOG LAYANAN ]
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-medium tracking-[-0.03em] text-[#0F172A] leading-[1.12]">
                    Solusi operasional terkelola siap pakai untuk kebutuhan bisnis Anda.
                </h2>
                <p class="mt-3 text-base text-slate-600 font-normal leading-relaxed">
                    Portofolio multi-sektor yang didukung transparansi spesifikasi, kesiapan unit armada, dan jaminan kepatuhan SLA pelaksanaan tugas.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('landing.produk.index') }}"
                   class="font-mono text-xs uppercase tracking-[0.12em] font-medium text-[#1D2F8C] hover:text-[#17266F] transition-colors inline-flex items-center gap-1.5">
                    LIHAT SEMUA KATALOG ({{ $products->count() }}) &rarr;
                </a>
            </div>
        </div>

        @if(isset($products) && $products->isNotEmpty())
            @php
                $featuredProduct = $products->first();
                $secondaryProducts = $products->slice(1);
            @endphp

            {{-- 1. Featured Service Showcase dengan Overlapping Floating Card (Inspirasi Ref 5) --}}
            @if($featuredProduct)
                <div class="relative bg-slate-900 border border-slate-200/90 overflow-hidden mb-12 lg:mb-16">
                    {{-- Banner Gambar Layanan Latar Belakang --}}
                    <div class="h-96 sm:h-[460px] lg:h-[500px] w-full relative">
                        @if(!empty($featuredProduct->image_url))
                            <img src="{{ asset($featuredProduct->image_url) }}"
                                 alt="{{ $featuredProduct->name }}"
                                 class="w-full h-full object-cover opacity-85"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full bg-slate-800"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent"></div>
                        
                        <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                            <span class="font-mono text-[10px] uppercase tracking-widest text-slate-300 bg-slate-950/60 px-3 py-1 border border-slate-700">
                                DOKUMENTASI REPRESENTATIF
                            </span>
                        </div>
                    </div>

                    {{-- Overlapping Floating Card Putih (Identik dengan Tata Letak Ref 5: Case Studies) --}}
                    <div class="p-6 sm:p-8 lg:p-0 lg:absolute lg:top-12 lg:left-12 lg:max-w-xl">
                        <div class="bg-white border border-slate-200 p-6 sm:p-8 shadow-lg">
                            <span class="font-mono text-[10px] uppercase tracking-wider font-semibold text-[#1D2F8C] block mb-2">
                                [ {{ $featuredProduct->productType?->name ?? 'LAYANAN UNGGULAN' }} ]
                            </span>

                            <h3 class="text-2xl sm:text-3xl font-medium text-[#0F172A] tracking-[-0.02em] leading-tight">
                                {{ $featuredProduct->name }}:
                            </h3>

                            <p class="mt-2.5 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                                {{ $featuredProduct->description }}
                            </p>

                            {{-- Pilihan Varian Riil dari Database --}}
                            @if($featuredProduct->relationLoaded('variants') && $featuredProduct->variants->isNotEmpty())
                                <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5">
                                    <span class="font-mono text-[10px] text-slate-400 uppercase tracking-wider block">Pilihan Paket:</span>
                                    @foreach($featuredProduct->variants as $variant)
                                        <div class="flex items-center justify-between text-xs py-1">
                                            <span class="text-slate-700">{{ $variant->nama }}</span>
                                            <span class="font-mono text-slate-900 font-medium">Rp {{ number_format($variant->harga, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Tautan Aksi --}}
                            <div class="mt-5 pt-3 border-t border-slate-100">
                                <a href="{{ route('landing.produk.show', $featuredProduct->slug) }}"
                                   class="font-mono text-xs uppercase tracking-[0.12em] font-medium text-[#1D2F8C] hover:text-[#17266F] inline-flex items-center gap-1.5">
                                    Buka Detail Paket & Penawaran &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 2. Secondary Dossier Showcases (2 Kolom Asimetris) --}}
            @if($secondaryProducts->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
                    @foreach ($secondaryProducts as $product)
                        <div class="bg-slate-50 border border-slate-200/90 p-6 sm:p-8 flex flex-col justify-between">
                            <div>
                                {{-- Area Gambar --}}
                                <div class="aspect-[16/9] w-full overflow-hidden bg-slate-200 mb-6 border border-slate-200">
                                    @if(!empty($product->image_url))
                                        <img src="{{ asset($product->image_url) }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-cover transition-transform duration-300 hover:scale-102"
                                             loading="lazy">
                                    @endif
                                </div>

                                <span class="font-mono text-[10px] uppercase tracking-wider text-[#1D2F8C] block mb-2">
                                    [ {{ $product->productType?->name ?? 'LAYANAN OPERASIONAL' }} ]
                                </span>

                                <h4 class="text-xl sm:text-2xl font-medium text-[#0F172A] tracking-[-0.02em]">
                                    {{ $product->name }}
                                </h4>

                                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                                    {{ $product->description }}
                                </p>

                                {{-- Varian Paket --}}
                                @if($product->relationLoaded('variants') && $product->variants->isNotEmpty())
                                    <div class="mt-4 pt-3 border-t border-slate-200 space-y-1.5">
                                        <span class="font-mono text-[10px] text-slate-400 uppercase tracking-wider block">Spesifikasi Varian:</span>
                                        @foreach($product->variants->take(2) as $v)
                                            <div class="flex items-center justify-between text-xs py-1">
                                                <span class="text-slate-700">{{ $v->nama }}</span>
                                                <span class="font-mono text-slate-900 font-medium">Rp {{ number_format($v->harga, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between">
                                <div>
                                    <span class="font-mono text-[10px] text-slate-400 uppercase block">Estimasi Mulai</span>
                                    <span class="font-mono text-xs sm:text-sm font-medium text-[#1D2F8C]">
                                        @if(isset($product->base_price) && $product->base_price > 0)
                                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                        @elseif($product->variants->isNotEmpty())
                                            Rp {{ number_format($product->variants->min('harga'), 0, ',', '.') }}
                                        @else
                                            Paket Kemitraan
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('landing.produk.show', $product->slug) }}"
                                   class="font-mono text-xs uppercase tracking-[0.12em] font-medium text-slate-900 hover:text-[#1D2F8C]">
                                    Rincian Solusi &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        @else
            <div class="border border-slate-200 bg-slate-50 p-12 text-center max-w-xl mx-auto">
                <h3 class="text-base font-medium text-slate-900 mb-1">Katalog Produk Sedang Diperbarui</h3>
                <p class="text-xs text-slate-500 mb-4 font-normal">Daftar produk aktif sedang dipersiapkan oleh tim operasional.</p>
                <a href="{{ route('landing.kontak') }}"
                   class="inline-flex items-center justify-center bg-[#1D2F8C] px-5 py-2.5 text-xs font-mono uppercase tracking-wider text-white">
                    Hubungi Layanan Informasi
                </a>
            </div>
        @endif

        {{-- Tombol Bawah (Inspirasi Ref 5: SEE ALL CASE STUDIES) --}}
        <div class="mt-14 sm:mt-16 text-center">
            <a href="{{ route('landing.produk.index') }}"
               class="inline-flex items-center justify-center bg-[#1D2F8C] px-8 py-3.5 text-xs sm:text-sm font-mono uppercase tracking-[0.14em] font-medium text-white transition-colors duration-150 hover:bg-[#17266F]">
                Buka Seluruh Katalog Layanan &rarr;
            </a>
        </div>

    </div>
</section>
