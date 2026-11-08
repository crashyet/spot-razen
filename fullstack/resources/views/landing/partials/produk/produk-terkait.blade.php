{{-- Partial Produk & Solusi Terkait (Bagian Bawah Kanan) --}}
<div class="lg:col-span-4 space-y-4">
    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
        Solusi Terkait Lainnya
    </h2>
    
    @forelse($relatedProducts as $related)
        <a
            href="{{ route('landing.produk.show', $related->slug) }}"
            class="flex items-center gap-3 p-3.5 bg-white dark:bg-[#0E172B] rounded-xl border border-slate-200 dark:border-slate-800 hover:border-[#1D2F8C]/40 dark:hover:border-blue-500/50 hover:shadow-xs transition-all group"
        >
            <div class="w-14 h-14 rounded-lg bg-slate-100 dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center">
                @if(!empty($related->image_url))
                    <img src="{{ asset($related->image_url) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-6 h-6 text-[#1D2F8C]/40 dark:text-blue-400/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 dark:text-white group-hover:text-[#1D2F8C] dark:group-hover:text-[#60A5FA] truncate transition-colors">
                    {{ $related->name }}
                </h3>
                <span class="text-[11px] font-semibold text-[#1D2F8C] dark:text-[#60A5FA]">
                    @if(isset($related->base_price) && $related->base_price > 0)
                        Rp {{ number_format($related->base_price, 0, ',', '.') }}
                    @else
                        Paket Mitra
                    @endif
                </span>
            </div>
        </a>
    @empty
        <p class="text-xs text-slate-500 dark:text-slate-400">Tidak ada produk terkait tambahan saat ini.</p>
    @endforelse
</div>
