{{-- Partial Informasi Produk, Harga, Varian & Tombol Aksi (Kolom Kanan) --}}
<div class="lg:col-span-7 space-y-6">
    <div>
        <div class="flex items-center gap-2 mb-2">
            <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-blue-50 dark:bg-blue-950/70 text-[#1D2F8C] dark:text-[#93C5FD] border border-blue-100 dark:border-blue-900/60">
                {{ $product->brand?->name ?? 'PT. Razen Smart Service' }}
            </span>
            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-100 dark:border-emerald-900/60">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Tersedia untuk Dipesan
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#07194F] dark:text-white tracking-tight leading-tight">
            {{ $product->name }}
        </h1>
    </div>

    {{-- Kotak Harga Bergaya Marketplace --}}
    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 transition-colors">
        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
                Estimasi Biaya / Nilai Penawaran
            </span>
            <div class="text-2xl sm:text-3xl font-black text-[#1D2F8C] dark:text-[#60A5FA]" id="display-harga-produk">
                @if(isset($product->base_price) && $product->base_price > 0)
                    Rp {{ number_format($product->base_price, 0, ',', '.') }}
                @else
                    Paket Penawaran Mitra
                @endif
            </div>
        </div>
        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium sm:text-right">
            <span>SLA Tanggapan: &le; 1x24 Jam</span>
        </div>
    </div>

    {{-- Deskripsi Ringkas Produk --}}
    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">
        {{ $product->description ?? 'Solusi operasional terintegrasi resmi dari PT. Razen Smart Service untuk mendukung efisiensi alur kerja dan akselerasi bisnis Anda.' }}
    </p>

    {{-- Pemilihan Varian / Paket Layanan --}}
    @if($product->variants && $product->variants->isNotEmpty())
        <div class="space-y-3 pt-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Pilihan Paket / Varian Layanan:
            </label>
            <div class="flex flex-wrap gap-2.5" id="container-varian-chips">
                @foreach($product->variants as $index => $variant)
                    <button
                        type="button"
                        class="varian-chip px-4 py-2.5 rounded-xl border text-xs font-semibold transition-all focus:outline-none cursor-pointer {{ $index === 0 ? 'border-[#1D2F8C] dark:border-blue-500 bg-blue-50/70 dark:bg-blue-950/60 text-[#1D2F8C] dark:text-[#60A5FA] shadow-2xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600' }}"
                        data-varian-id="{{ $variant->id }}"
                        data-varian-nama="{{ $variant->nama }}"
                        data-varian-harga="{{ $variant->harga }}"
                        data-varian-harga-format="Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}"
                    >
                        {{ $variant->nama }}
                        <span class="block text-[11px] font-normal text-slate-500 dark:text-slate-400 mt-0.5">
                            Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Tombol Aksi Utama --}}
    <div class="pt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 border-t border-slate-100 dark:border-slate-800">
        {{-- Tombol Chat WhatsApp --}}
        <a
            href="https://wa.me/6281225888805?text={{ urlencode('Halo PT. Razen Smart Service, saya tertarik dengan layanan: ' . $product->name) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-700 shadow-xs"
        >
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
            </svg>
            <span>Konsultasi WhatsApp</span>
        </a>

        {{-- Tombol Jadwalkan Temu / Demo --}}
        <button
            type="button"
            data-modal-open="modal-jadwal-konsultasi"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white border border-slate-300 px-5 py-3.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 shadow-2xs cursor-pointer"
        >
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Jadwalkan Demo</span>
        </button>

        {{-- Tombol Pesan Mandiri --}}
        <button
            type="button"
            data-modal-open="modal-checkout-produk"
            class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] dark:bg-blue-600 px-8 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] dark:hover:bg-blue-700 shadow-xs cursor-pointer"
        >
            Pesan Layanan Sekarang
        </button>
    </div>
</div>
