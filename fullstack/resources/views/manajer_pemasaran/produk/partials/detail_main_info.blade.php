{{-- Kolom Kiri: Deskripsi Produk, Varian & Paket, Target Pasar/Wilayah, dan FAQ --}}
<div class="space-y-4">
    {{-- Deskripsi Produk: Jarak Vertikal Rapi 12-16px --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">{{ __('marketing_products.product_description') }}</h3>
        <div class="mt-3.5 text-xs sm:text-sm text-[#0F172A] leading-relaxed whitespace-pre-line">{{ trim($produk->description ?: __('marketing_products.no_description')) }}</div>
    </div>

    {{-- Ringkasan Varian & Paket --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
            <h3 class="font-bold text-sm text-[#0F172A]">{{ __('marketing_products.variants_and_packages') }}</h3>
            <a href="{{ route('manajer_pemasaran.produk.varian.index', [$produk, 'action' => 'create']) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">
                {{ __('marketing_products.add_variant_shortcut') }}
            </a>
        </div>

        <div class="space-y-2">
            @forelse($produk->variants as $variant)
                <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs flex items-center justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <span class="font-bold text-[#0F172A] block truncate text-xs sm:text-sm">{{ $variant->name }}</span>
                        @if(!empty($variant->sku))
                            <span class="text-[11px] font-mono text-[#64748B] block truncate mt-0.5">SKU: {{ $variant->sku }}</span>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <span class="whitespace-nowrap font-bold text-[#0F172A] block text-xs sm:text-sm">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                        <span class="text-[10px] font-medium {{ $variant->isAvailable() ? 'text-emerald-600' : 'text-rose-600 font-semibold' }}">
                            {{ $variant->isAvailable() ? __('marketing_products.available') : __('marketing_products.unavailable') }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#64748B] text-center py-3">{{ __('marketing_products.no_variants') }}</p>
            @endforelse
        </div>
    </div>

    {{-- Target Pasar, Wilayah Layanan & Syarat Ketentuan: Layout 65:35 Proporsional --}}
    @if(!empty($produk->target_market) || !empty($produk->service_area) || !empty($produk->terms_conditions))
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3.5">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 lg:gap-6 items-start">
                @if(!empty($produk->target_market))
                    <div class="{{ !empty($produk->service_area) ? 'md:col-span-7 lg:col-span-8' : 'md:col-span-12' }}">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">{{ __('marketing_products.target_market') }}</h4>
                        <p class="text-xs sm:text-sm text-[#0F172A] leading-relaxed">{{ $produk->target_market }}</p>
                    </div>
                @endif
                @if(!empty($produk->service_area))
                    <div class="{{ !empty($produk->target_market) ? 'md:col-span-5 lg:col-span-4 md:border-l md:border-[#E2E8F0]/70 md:pl-5' : 'md:col-span-12' }}">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1.5">{{ __('marketing_products.service_area') }}</h4>
                        <p class="text-xs sm:text-sm text-[#0F172A] leading-relaxed">{{ $produk->service_area }}</p>
                    </div>
                @endif
            </div>

            @if(!empty($produk->terms_conditions))
                <div class="pt-3 border-t border-[#E2E8F0]">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">{{ __('marketing_products.terms_and_conditions') }}</h4>
                    <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line leading-relaxed">{{ $produk->terms_conditions }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- Tanya Jawab Produk (FAQ) --}}
    @if(!empty($produk->faq))
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
            <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">{{ __('marketing_products.product_faq') }}</h3>
            <div class="space-y-2.5">
                @foreach($produk->faq as $faq)
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <h5 class="text-xs font-bold text-[#1D2F8C]">{{ $faq['question'] }}</h5>
                        <p class="text-xs text-[#0F172A] mt-1">{{ $faq['answer'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
