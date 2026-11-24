{{-- Partial Galeri Visual Produk (Kolom Kiri ~48% — Minimalis Proporsional) --}}
@php
    $mediaList = [];
    if (!empty($product->jalur_media) && is_array($product->jalur_media)) {
        $mediaList = array_values(array_filter($product->jalur_media));
    }
    $mainImage = !empty($product->image_url)
        ? asset($product->image_url)
        : (!empty($mediaList) ? (str_starts_with($mediaList[0], 'http') ? $mediaList[0] : asset($mediaList[0])) : null);

    $brochureUrl = null;
    if (!empty($publicBrochure)) {
        $brochureUrl = asset($publicBrochure->jalur_berkas);
    } elseif (!empty($mediaList)) {
        foreach ($mediaList as $m) {
            if (is_string($m) && str_ends_with(strtolower($m), '.pdf')) {
                $brochureUrl = str_starts_with($m, 'http') ? $m : asset($m);
                break;
            }
        }
    }
@endphp

<div class="space-y-4 lg:sticky lg:top-28">
    {{-- Frame Media Produk Berlatar Bersih Tanpa Card Berlapis --}}
    <div class="relative w-full aspect-square bg-[#F0EEE9] rounded-2xl sm:rounded-3xl overflow-hidden flex items-center justify-center group select-none">
        @if($mainImage)
            <img
                id="detail-gambar-utama"
                src="{{ $mainImage }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-opacity duration-300"
                loading="eager"
            >
        @else
            <div id="detail-gambar-fallback" class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-8 text-center">
                <svg class="w-16 h-16 mb-3 text-[#1D2F8C]/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="text-sm font-semibold text-slate-700">{{ $product->brand?->name ?? 'PT. Razen Smart Service' }}</span>
                <span class="text-xs text-slate-400 mt-1">Layanan Resmi Terdaftar</span>
            </div>
        @endif

        {{-- Navigasi Panah Minimalis (Hanya Tampil Jika Multi-Foto) --}}
        @if(count($mediaList) > 1)
            <button
                type="button"
                id="btn-gallery-next"
                class="absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-slate-700 hover:text-slate-900 shadow-xs flex items-center justify-center transition-all opacity-80 hover:opacity-100 cursor-pointer"
                aria-label="Foto Berikutnya"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        {{-- Indikator Titik Minimalis di Bagian Bawah Gambar Sesuai Referensi GRAU --}}
        @if(count($mediaList) > 1)
            <div class="absolute bottom-4 inset-x-0 flex items-center justify-center gap-1.5" id="gallery-dots-container">
                @foreach($mediaList as $index => $img)
                    @php $imgUrl = str_starts_with($img, 'http') ? $img : asset($img); @endphp
                    <button
                        type="button"
                        class="gallery-dot w-2 h-2 rounded-full transition-all cursor-pointer {{ $index === 0 ? 'bg-slate-800 w-3' : 'bg-slate-400/60 hover:bg-slate-600' }}"
                        data-img-src="{{ $imgUrl }}"
                        data-index="{{ $index }}"
                        aria-label="Lihat Slide {{ $index + 1 }}"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Akses Brosur Resmi PDF Jika Tersedia (MP-04) --}}
    @if($brochureUrl)
        <div class="flex items-center justify-end pt-1">
            <a
                href="{{ $brochureUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-[#1D2F8C] transition-colors"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Unduh Brosur Resmi (PDF)</span>
            </a>
        </div>
    @endif
</div>
