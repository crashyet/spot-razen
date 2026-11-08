{{-- Section Produk & Solusi — Bespoke Portfolio Showcase --}}
<section id="produk" class="relative z-0 bg-transparent dark:bg-transparent pt-6 sm:pt-7 lg:pt-8 pb-10 sm:pb-12 lg:pb-14 scroll-mt-24 transition-colors duration-200">
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {{-- Header Seksi Produk --}}
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-7 sm:mb-8">
            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] dark:text-[#60A5FA] block mb-2.5">
                    {{ __('landing.products.badge') }}
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-[38px] font-semibold tracking-tight text-[#0F172A] dark:text-white leading-[1.2]">
                    {{ __('landing.products.title') }}
                </h2>
                <p class="mt-2.5 text-base text-slate-600 dark:text-slate-300 font-normal leading-relaxed">
                    {{ __('landing.products.subtitle') }}
                </p>
            </div>
            
            <div class="shrink-0">
                <a
                    href="{{ route('landing.produk.index') }}"
                    class="inline-flex items-center text-sm font-semibold text-[#1D2F8C] dark:text-[#60A5FA] hover:text-[#17266F] dark:hover:text-[#93C5FD] transition-colors"
                >
                    {{ __('landing.products.view_all') }}
                </a>
            </div>
        </div>

        @if(isset($products) && $products->isNotEmpty())
            {{-- Grid Portfolio Produk --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($products as $product)
                    <div class="flex flex-col justify-between h-full rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-[#0E172B] shadow-2xs hover:border-[#1D2F8C]/40 dark:hover:border-blue-500/40 hover:shadow-md transition-all duration-300 overflow-hidden group">
                        <div>
                            {{-- Area Visual Gambar Produk --}}
                            <div class="h-52 w-full bg-slate-100 dark:bg-slate-800/80 relative overflow-hidden flex items-center justify-center">
                                @if(!empty($product->image_url))
                                    <img
                                        src="{{ asset($product->image_url) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 text-slate-400 p-6 text-center">
                                        <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">PT. Razen Smart Service</span>
                                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">{{ __('landing.products.registered_service') }}</span>
                                    </div>
                                @endif

                                {{-- Tag Kategori Layanan --}}
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold tracking-wide uppercase bg-white/95 dark:bg-slate-900/90 text-[#1D2F8C] dark:text-[#60A5FA] shadow-xs">
                                        {{ $product->productType?->name ?? __('landing.products.tag_default') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Konten Informasi Produk --}}
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-[#0F172A] dark:text-white group-hover:text-[#1D2F8C] dark:group-hover:text-[#60A5FA] transition-colors leading-snug">
                                    {{ $product->name }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300 line-clamp-2">
                                    {{ $product->description ?? __('landing.products.desc_default') }}
                                </p>

                                {{-- Varian Paket Riil dari Basis Data --}}
                                @if($product->relationLoaded('variants') && $product->variants->isNotEmpty())
                                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                                        <span class="block text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">
                                            {{ __('landing.products.package_options') }}
                                        </span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($product->variants->take(2) as $v)
                                                <span class="inline-block text-xs bg-slate-100/90 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2.5 py-0.5 rounded-md font-medium">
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
                            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                        {{ __('landing.products.offering') }}
                                    </span>
                                    <span class="text-sm font-bold text-[#1D2F8C] dark:text-[#60A5FA]">
                                        @if(isset($product->base_price) && $product->base_price > 0)
                                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                        @else
                                            {{ __('landing.products.partnership_package') }}
                                        @endif
                                    </span>
                                </div>

                                <a
                                    href="{{ route('landing.produk.show', $product->slug) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] shrink-0"
                                >
                                    {{ __('landing.products.view_detail') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-[#0E172B] p-12 text-center max-w-xl mx-auto">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white mb-1">{{ __('landing.products.empty_title') }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">{{ __('landing.products.empty_desc') }}</p>
                <a
                    href="{{ route('landing.kontak') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#17266F]"
                >
                    {{ __('landing.products.empty_cta') }}
                </a>
            </div>
        @endif

        {{-- Tombol Produk Selengkapnya di Bawah Section --}}
        <div class="mt-8 sm:mt-10 text-center">
            <a
                href="{{ route('landing.produk.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-8 py-3.5 text-sm font-semibold text-white transition-all duration-200 hover:bg-[#17266F] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2"
            >
                {{ __('landing.products.open_catalog') }}
            </a>
        </div>

    </div>
</section>
