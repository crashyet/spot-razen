{{-- Partial Galeri Gambar Produk (Kolom Kiri Gaya Shopee — Berdasarkan Media Riil) --}}
@php
    $mediaList = [];
    if (!empty($product->jalur_media) && is_array($product->jalur_media)) {
        $mediaList = array_values(array_filter($product->jalur_media));
    }
    $mainImage = !empty($product->image_url)
        ? asset($product->image_url)
        : (!empty($mediaList) ? (str_starts_with($mediaList[0], 'http') ? $mediaList[0] : asset($mediaList[0])) : null);
@endphp

<div class="lg:col-span-5 space-y-3">
    {{-- Container Gambar Utama Produk --}}
    <div class="relative w-full aspect-square bg-slate-100 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex items-center justify-center shadow-2xs">
        @if($mainImage)
            <img
                id="detail-gambar-utama"
                src="{{ $mainImage }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-all duration-300"
            >
        @else
            <div id="detail-gambar-fallback" class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 text-slate-400 dark:text-slate-500 p-6 text-center">
                <svg class="w-16 h-16 mb-3 text-[#1D2F8C]/40 dark:text-blue-400/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">PT. Razen Smart Service</span>
                <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">Layanan Resmi Terdaftar</span>
            </div>
        @endif

        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center px-3 py-1 rounded-md text-[11px] font-bold tracking-wide uppercase bg-white/95 dark:bg-slate-900/90 text-[#1D2F8C] dark:text-[#60A5FA] border border-transparent dark:border-slate-700/60 shadow-xs">
                {{ $product->productType?->name ?? 'Layanan Bisnis' }}
            </span>
        </div>
    </div>

    {{-- Daftar Thumbnail Jika Tersedia Lebih Dari 1 Foto Riil --}}
    @if(count($mediaList) > 1)
        <div class="grid grid-cols-5 gap-2 pt-1">
            @foreach($mediaList as $index => $img)
                @php $imgUrl = str_starts_with($img, 'http') ? $img : asset($img); @endphp
                <button
                    type="button"
                    class="thumb-btn aspect-square rounded-lg overflow-hidden {{ $index === 0 ? 'border-2 border-[#1D2F8C] dark:border-blue-500' : 'border border-slate-200 dark:border-slate-700' }} hover:opacity-90 transition-all focus:outline-none"
                    data-img-src="{{ $imgUrl }}"
                    aria-label="Lihat Gambar {{ $index + 1 }}"
                >
                    <img src="{{ $imgUrl }}" alt="{{ $product->name }} Foto {{ $index + 1 }}" class="w-full h-full object-cover">
                </button>
            @endforeach
        </div>
    @endif
</div>
