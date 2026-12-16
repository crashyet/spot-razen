{{-- Partial Informasi Produk (Kolom Kanan ~52% — Hierarki & Spacing Terfinis) --}}
@php
    $firstAvailableVariant = $product->variants->first(fn($v) => $v->isAvailable());
    $isProductAvailable = $product->isActive() && ($product->variants->isEmpty() || $firstAvailableVariant !== null);
    $initialPrice = $firstAvailableVariant ? $firstAvailableVariant->harga : $product->base_price;
    $waNumber = \App\Support\ContactNormalizer::normalizePhone($product->brand?->nomor_whatsapp) ?: '6281225888805';
    $kodeKampanye = request('kampanye') ?? request('utm_campaign');
    $initialVariantName = $firstAvailableVariant?->nama ?? '';
    $initialWaMsg = 'Halo ' . ($product->brand?->nama ?? 'PT. Razen Smart Service') . ', saya tertarik dengan layanan: ' . $product->name . ($initialVariantName ? ' (Paket: ' . $initialVariantName . ')' : '') . ($kodeKampanye ? ' [Kode: ' . $kodeKampanye . ']' : '');
@endphp

<div class="space-y-5">

    {{-- 1. Breadcrumb --}}
    <nav aria-label="Breadcrumb">
        <ol class="flex items-center flex-wrap gap-1.5 text-xs text-slate-400 font-medium">
            <li>
                <a href="{{ route('landing') }}" class="hover:text-slate-800 transition-colors">Beranda</a>
            </li>
            <li class="text-slate-300" aria-hidden="true">·</li>
            <li>
                <a href="{{ route('landing.produk.index') }}" class="hover:text-slate-800 transition-colors">{{ __('products.all_products') }}</a>
            </li>
            <li class="text-slate-300" aria-hidden="true">·</li>
            <li class="text-slate-700 font-semibold truncate max-w-[200px]" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    {{-- 2. Nama Produk (Heading Tegas) & Harga Berdampingan --}}
    <div>
        <h1 class="text-2xl sm:text-3xl lg:text-[34px] xl:text-[38px] font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $product->name }}
        </h1>
        <div class="text-2xl sm:text-3xl font-extrabold text-[#1D2F8C] mt-2 mb-3" id="display-harga-produk">
            @if(isset($initialPrice) && $initialPrice > 0)
                Rp {{ number_format((float) $initialPrice, 0, ',', '.') }}
            @else
                {{ __('products.partner_package') }}
            @endif
        </div>
    </div>

    {{-- 3. Deskripsi Singkat & Link Cepat Spesifikasi --}}
    <div class="space-y-2">
        <p class="text-sm leading-relaxed text-slate-600 max-w-xl">
            {{ $product->description ?? 'Solusi operasional terintegrasi resmi dari PT. Razen Smart Service untuk efisiensi alur kerja dan akselerasi bisnis Anda.' }}
        </p>
        <div class="flex items-center gap-5 text-xs font-semibold text-slate-700 pt-1">
            <a href="#tentang-layanan" class="hover:text-[#1D2F8C] transition-colors">
                Selengkapnya +
            </a>
            @php
                $detailAnchor = ($product->variants && $product->variants->isNotEmpty()) ? '#rincian-paket' : (($product->productType && $product->productType->fields && $product->productType->fields->isNotEmpty()) ? '#spesifikasi-layanan' : '#fasilitas-layanan');
            @endphp
            <a href="{{ $detailAnchor }}" class="hover:text-[#1D2F8C] transition-colors flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                <span>Spesifikasi & Rincian Paket ↓</span>
            </a>
        </div>
    </div>

    {{-- 4. Pilihan Paket Berbentuk Baris Compact (Nama di Kiri, Harga di Kanan) --}}
    @if($product->variants && $product->variants->isNotEmpty())
        <div class="space-y-2.5 pt-1">
            <div class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                Pilihan Paket
            </div>

            <div class="space-y-2" id="container-varian-chips">
                @foreach($product->variants as $index => $variant)
                    @php
                        $isAvail = $variant->isAvailable();
                        $isSelected = ($firstAvailableVariant && $variant->id === $firstAvailableVariant->id);
                    @endphp
                    <button
                        type="button"
                        class="varian-chip w-full p-3 sm:py-3 sm:px-4 rounded-xl border text-xs font-medium transition-all text-left flex items-center justify-between gap-3 {{ !$isAvail ? 'opacity-50 cursor-not-allowed bg-slate-100 border-slate-200 text-slate-400' : 'cursor-pointer' }} {{ $isSelected ? 'border-[#1D2F8C] bg-blue-50/40 text-slate-900 shadow-2xs' : ($isAvail ? 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50/60' : '') }}"
                        data-varian-id="{{ $variant->id }}"
                        data-varian-nama="{{ $variant->nama }}"
                        data-varian-kode="{{ $variant->kode ?? '' }}"
                        data-varian-harga="{{ $variant->harga }}"
                        data-varian-harga-format="Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}"
                        data-varian-syarat="{{ $variant->syarat_khusus ?? '' }}"
                        data-varian-available="{{ $isAvail ? 'true' : 'false' }}"
                        @if(!$isAvail) disabled @endif
                    >
                        <div class="flex-1 min-w-0 pr-2">
                            <span class="font-semibold text-slate-900 block leading-snug">
                                {{ $variant->nama }}
                            </span>
                            @if(!$variant->apakah_kuota_tak_terbatas && $variant->kuota !== null)
                                <span class="text-[11px] {{ $variant->kuota > 0 ? 'text-amber-700' : 'text-rose-600 font-bold' }} block mt-0.5">
                                    {{ $variant->kuota > 0 ? "Sisa kuota: {$variant->kuota} unit" : "Kuota Habis" }}
                                </span>
                            @endif
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs sm:text-sm font-bold {{ $isSelected ? 'text-[#1D2F8C]' : 'text-slate-800' }} varian-price-label">
                                Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                            </span>
                            @if(!$isAvail)
                                <span class="block text-[10px] text-rose-600 font-bold uppercase mt-0.5">Habis</span>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>

            {{-- 5. Ringkasan Bersih Paket Terpilih --}}
            <div id="panel-varian-terpilih" class="p-3.5 bg-blue-50/40 rounded-xl border border-blue-100/70 text-xs {{ $firstAvailableVariant && !empty($firstAvailableVariant->syarat_khusus) ? 'block' : 'hidden' }}">
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold text-[#1D2F8C]">Termasuk dalam Paket:</span>
                    <span id="nama-paket-terpilih" class="font-medium text-[11px] text-slate-500">{{ $firstAvailableVariant?->nama ?? '' }}</span>
                </div>
                <p id="teks-syarat-varian" class="text-xs sm:text-[13px] text-slate-600 leading-relaxed m-0">
                    {{ $firstAvailableVariant?->syarat_khusus ?? '' }}
                </p>
            </div>
        </div>
    @endif

    {{-- 6. Tombol Tindakan Berhierarki Jelas dengan Tinggi Sejajar --}}
    <div class="pt-2">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
            {{-- Tombol Utama: Pesan Layanan Sekarang --}}
            <button
                type="button"
                id="btn-pesan-layanan"
                data-modal-open="modal-checkout-produk"
                @if(!$isProductAvailable) disabled @endif
                class="flex-1 h-11 sm:h-12 inline-flex items-center justify-center rounded-full bg-[#1D2F8C] hover:bg-[#17266F] px-7 text-xs sm:text-sm font-semibold text-white shadow-xs transition-all cursor-pointer text-center {{ !$isProductAvailable ? 'opacity-50 cursor-not-allowed bg-slate-400' : '' }}"
            >
                {{ $isProductAvailable ? __('products.btn_order') : 'Layanan Tidak Tersedia' }}
            </button>

            {{-- Tombol Pendukung: Konsultasi --}}
            <button
                type="button"
                data-modal-open="modal-jadwal-konsultasi"
                class="h-11 sm:h-12 inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 hover:border-slate-400 bg-white hover:bg-slate-50 px-5 text-xs sm:text-sm font-semibold text-slate-700 transition-all cursor-pointer text-center"
            >
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Konsultasi</span>
            </button>

            {{-- Tombol Pendukung: Chat WhatsApp Resmi --}}
            <a
                id="btn-whatsapp-resmi"
                href="https://wa.me/{{ $waNumber }}?text={{ urlencode($initialWaMsg) }}"
                target="_blank"
                rel="noopener noreferrer"
                data-wa-base="https://wa.me/{{ $waNumber }}"
                data-product-name="{{ $product->name }}"
                data-campaign-code="{{ $kodeKampanye }}"
                data-brand-name="{{ $product->brand?->nama ?? 'PT. Razen Smart Service' }}"
                class="h-11 w-11 sm:h-12 sm:w-12 inline-flex items-center justify-center rounded-full bg-[#25D366] hover:bg-[#20BD5A] text-white shadow-2xs hover:shadow-xs transition-all duration-200 cursor-pointer shrink-0 focus:outline-none focus:ring-2 focus:ring-[#25D366]/40"
                title="Chat melalui WhatsApp"
                aria-label="Chat melalui WhatsApp"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-current" viewBox="0 0 448 512" aria-hidden="true">
                    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
                </svg>
            </a>
        </div>
    </div>

</div>
