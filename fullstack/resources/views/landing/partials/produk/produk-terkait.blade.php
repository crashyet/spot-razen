{{-- Partial Layanan Terkait (Grid Horisontal Elegan Mengikuti Desain Katalog RazenFlow) --}}
@if($relatedProducts && $relatedProducts->isNotEmpty())
    <section id="layanan-terkait" class="scroll-mt-28 sm:scroll-mt-32 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    {{ __('products.related_title') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Solusi komplementer yang relevan untuk mendukung efektivitas bisnis Anda
                </p>
            </div>
            <a href="{{ route('landing.produk.index') }}" class="text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors flex items-center gap-1 shrink-0">
                <span>Semua Katalog</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedProducts as $related)
                <a
                    href="{{ route('landing.produk.show', $related->slug) }}"
                    class="flex flex-col justify-between h-full rounded-2xl border border-slate-200 bg-white hover:border-[#1D2F8C]/40 hover:shadow-md transition-all overflow-hidden group"
                >
                    <div>
                        {{-- Area Gambar Produk --}}
                        <div class="h-44 w-full bg-[#F0EEE9] relative overflow-hidden flex items-center justify-center">
                            @if(!empty($related->image_url))
                                <img
                                    src="{{ asset($related->image_url) }}"
                                    alt="{{ $related->name }}"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                    <svg class="w-8 h-8 text-[#1D2F8C]/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Badge Kategori --}}
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase bg-white/90 text-[#1D2F8C] shadow-2xs backdrop-blur-xs">
                                    {{ $related->productType?->name ?? 'Layanan Bisnis' }}
                                </span>
                            </div>
                        </div>

                        {{-- Konten Informasi Produk --}}
                        <div class="p-4 sm:p-5">
                            <h3 class="text-sm sm:text-base font-bold text-[#07194F] group-hover:text-[#1D2F8C] transition-colors line-clamp-1" title="{{ $related->name }}">
                                {{ $related->name }}
                            </h3>
                            <p class="mt-1.5 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $related->description ?? 'Solusi operasional terpercaya dari unit bisnis resmi PT. Razen Smart Service.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Estimasi Harga --}}
                    <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-0 mt-auto">
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <span class="block text-[10px] font-medium text-slate-400 uppercase tracking-wider">
                                    {{ __('products.cost_estimate') }}
                                </span>
                                <span class="text-xs sm:text-sm font-bold text-[#1D2F8C]">
                                    @if(isset($related->base_price) && $related->base_price > 0)
                                        Rp {{ number_format((float) $related->base_price, 0, ',', '.') }}
                                    @else
                                        {{ __('products.partner_package') }}
                                    @endif
                                </span>
                            </div>
                            <span class="text-xs font-semibold text-[#1D2F8C] group-hover:translate-x-0.5 transition-transform">
                                Detail →
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
