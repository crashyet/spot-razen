{{-- Section 5: Products & Services — RazenFlow 5 Sticky Stacking Cards Architecture --}}
<section id="produk" class="mx-auto flex w-full max-w-[1320px] flex-col gap-8 sm:gap-10 px-4 py-12 sm:px-6 lg:px-8 lg:py-16 scroll-mt-20">

    {{-- Header Seksi Produk & Layanan --}}
    <div data-reveal-item class="flex flex-col gap-2 text-center items-center">
        <span class="inline-block rounded-full border border-[#d4dff8] bg-[#f0f4fe] px-3.5 py-1 text-xs font-bold text-[#0e4197]">
            {{ __('landing.products.badge') }}
        </span>
        <h2 class="landing-section-title text-[28px] font-bold leading-normal tracking-tight text-[#111111] min-[810px]:text-[42px]">
            {{ __('landing.products.title_prefix') }} {{ __('landing.products.title_highlight') }}
        </h2>
        <p class="w-full max-w-4xl lg:max-w-[1100px] text-[14.5px] sm:text-[15px] min-[810px]:text-base lg:text-[17px] leading-relaxed lg:leading-[1.6] text-[#4e5f76] text-center">
            <span class="block">{{ __('landing.products.description_line_1') }}</span>
            <span class="block">{{ __('landing.products.description_line_2') }}</span>
        </p>
    </div>

    @php
        $cardOffsets = [
            ['top_mobile' => 'top-[76px]', 'top_desktop' => 'min-[810px]:top-[88px]', 'z' => 'z-10'],
            ['top_mobile' => 'top-[92px]', 'top_desktop' => 'min-[810px]:top-[104px]', 'z' => 'z-20'],
            ['top_mobile' => 'top-[108px]', 'top_desktop' => 'min-[810px]:top-[120px]', 'z' => 'z-30'],
            ['top_mobile' => 'top-[124px]', 'top_desktop' => 'min-[810px]:top-[136px]', 'z' => 'z-40'],
            ['top_mobile' => 'top-[140px]', 'top_desktop' => 'min-[810px]:top-[152px]', 'z' => 'z-50'],
        ];
    @endphp

    {{-- Kontainer Sticky Stacking Cards --}}
    <div class="flex flex-col isolate gap-8 min-[810px]:gap-10 text-left">
        @forelse ($products as $index => $product)
            @php
                $offset = $cardOffsets[$index % count($cardOffsets)];
                $itemKey = 'products.items.' . $product->slug;
                $hasTrans = \Illuminate\Support\Facades\Lang::has($itemKey);
                $productName = $hasTrans ? __($itemKey . '.name') : $product->nama;
                $productCategory = $hasTrans ? __($itemKey . '.category') : ($product->productType->nama ?? __('landing.products.default_category'));
                $productDesc = $hasTrans ? __($itemKey . '.description') : $product->deskripsi;
                $productFeatures = $hasTrans ? __($itemKey . '.features') : [];

                if (empty($productFeatures) && $product->variants && $product->variants->isNotEmpty()) {
                    $productFeatures = $product->variants->take(4)->map(fn($v) => $v->nama . (!empty($v->syarat_khusus) ? ' — ' . $v->syarat_khusus : ''))->toArray();
                }

                $productImage = null;
                if (!empty($product->foto)) {
                    $productImage = asset('storage/' . $product->foto);
                } elseif (!empty($product->jalur_media) && is_array($product->jalur_media) && !empty($product->jalur_media[0])) {
                    $productImage = asset('storage/' . $product->jalur_media[0]);
                } elseif (file_exists(public_path('images/landing/produk/' . $product->slug . '.jpg'))) {
                    $productImage = asset('images/landing/produk/' . $product->slug . '.jpg');
                } else {
                    $productImage = asset('images/branding/RazenFlow_logo_background_removed.png');
                }
            @endphp
            <article class="sticky-step-card sticky {{ $offset['top_mobile'] }} {{ $offset['z'] }} {{ $offset['top_desktop'] }} grid grid-cols-1 min-[810px]:grid-cols-12 gap-6 min-[810px]:gap-8 min-[1200px]:gap-10 rounded-2xl min-[810px]:rounded-3xl border border-[#d4dff8] bg-[#f4f7fe] p-6 min-[810px]:p-7 min-[1200px]:p-8 min-[810px]:min-h-[420px] min-[1200px]:min-h-[445px] shadow-sm">

                {{-- Kolom Kiri: Nomor, Kategori, Nama Produk, Deskripsi, Fitur Utama & Tombol --}}
                <div class="min-[810px]:col-span-7 flex flex-col justify-between h-full">
                    <div>
                        {{-- Nomor & Badge Kategori --}}
                        <div class="flex items-center gap-3 mb-2.5">
                            <strong class="inline-flex items-center justify-center rounded-xl border border-[#d4dff8] bg-white px-3 py-1 text-base min-[810px]:text-lg font-extrabold text-[#0e4197] shadow-2xs">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </strong>
                            <span class="inline-flex items-center rounded-lg border border-[#d4dff8] bg-white/80 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-[#0e4197]">
                                {{ $productCategory }}
                            </span>
                        </div>

                        {{-- Nama Produk / Layanan --}}
                        <h3 class="text-xl sm:text-2xl min-[810px]:text-[26px] font-bold text-[#0e4197] leading-snug mb-2">
                            <a href="{{ route('landing.produk.show', $product->slug) }}" class="hover:text-[#006dff] transition-colors">
                                {{ $productName }}
                            </a>
                        </h3>

                        {{-- Deskripsi Utama (2–4 Kalimat Informatif) --}}
                        <p class="text-[13px] min-[810px]:text-[14px] text-[#4e5f76] leading-relaxed mb-4">
                            {{ $productDesc }}
                        </p>

                        {{-- 3–4 Poin Informasi / Keunggulan Utama Nyata --}}
                        @if (!empty($productFeatures) && is_array($productFeatures))
                            <ul class="space-y-2 text-xs sm:text-sm text-[#4e5f76] mb-5">
                                @foreach ($productFeatures as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-[#006dff] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="leading-snug">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- Bagian Bawah Kartu: Harga & Tombol Lihat Detail --}}
                    <div class="pt-4 border-t border-[#d4dff8]/60 flex flex-wrap items-center justify-between gap-3 mt-auto">
                        <div>
                            <span class="text-xs text-[#4e5f76] block">{{ __('landing.products.start_from') }}</span>
                            <span class="text-base min-[810px]:text-lg font-bold text-[#0e4197]">
                                @if ($product->variants && $product->variants->first())
                                    Rp {{ number_format($product->variants->first()->harga, 0, ',', '.') }}
                                @else
                                    {{ __('landing.products.partner_offering') }}
                                @endif
                            </span>
                        </div>

                        <a href="{{ route('landing.produk.show', $product->slug) }}"
                           class="inline-flex items-center justify-center rounded-xl bg-[#006dff] hover:bg-[#005cd6] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 shadow-2xs hover:shadow transition-all duration-200 text-center">
                            <span>{{ __('landing.products.view_detail') }}</span>
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Gambar Utama Produk Berkualitas Tinggi --}}
                <div class="min-[810px]:col-span-5 flex items-center justify-center">
                    <div class="w-full h-full min-h-[220px] sm:min-h-[260px] min-[810px]:min-h-[340px] min-[1200px]:min-h-[370px] rounded-2xl overflow-hidden border border-[#d4dff8] bg-white shadow-xs">
                        <img src="{{ $productImage }}"
                             alt="{{ $productName }}"
                             loading="lazy"
                             class="w-full h-full object-cover min-h-[220px] sm:min-h-[260px] max-h-[410px] rounded-2xl transition-transform duration-300 hover:scale-105">
                    </div>
                </div>

            </article>
        @empty
            <div class="rounded-2xl border border-[#d4dff8] bg-[#f0f4fe] p-8 text-center text-[#4e5f76]">
                <p class="text-base">{{ __('landing.products.empty_desc') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Spacer Area Stacking agar kartu terakhir bertumpuk stabil --}}
    <div class="h-6 sm:h-8 min-[810px]:h-12 pointer-events-none select-none" aria-hidden="true"></div>

    {{-- Tombol Navigasi Menuju Katalog Lengkap: Jelajahi Semua Produk --}}
    <div data-reveal-item class="flex justify-center">
        <a href="{{ route('landing.produk.index') }}"
           class="inline-flex items-center justify-center rounded-[10px] bg-[#006dff] hover:bg-[#005cd6] text-white font-semibold text-sm px-7 py-3 shadow-xs hover:shadow transition-all duration-200 cursor-pointer text-center">
            <span>{{ __('landing.products.all_products_button') }}</span>
        </a>
    </div>

</section>
