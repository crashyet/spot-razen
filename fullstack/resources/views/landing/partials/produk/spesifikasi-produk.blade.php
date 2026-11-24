{{-- Partial Rincian Informasi Lengkap (Tentang, Fasilitas, Paket, Spesifikasi Dinamis, Syarat & Ketentuan, FAQ) --}}
@php
    $verifiedItem = __('products.items.' . $product->slug);
    $verifiedFeatures = is_array($verifiedItem) && !empty($verifiedItem['features']) ? $verifiedItem['features'] : [];
    $verifiedDesc = is_array($verifiedItem) && !empty($verifiedItem['description']) ? $verifiedItem['description'] : null;
    $fullDescription = $verifiedDesc ?: $product->description;
@endphp

<div class="space-y-12 sm:space-y-14">

    {{-- 1. Tentang Layanan --}}
    <section id="tentang-layanan" class="scroll-mt-28 sm:scroll-mt-32 space-y-4">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            Tentang Layanan
        </h2>
        <div class="text-sm sm:text-[15px] leading-relaxed text-slate-600 space-y-3 max-w-3xl">
            <p>
                {{ $fullDescription ?? 'Solusi operasional terpercaya dari unit bisnis resmi PT. Razen Smart Service untuk kebutuhan spesifik organisasi dan bisnis Anda.' }}
            </p>
            @if(!empty($product->target_pasar))
                <p class="text-xs sm:text-sm text-slate-500 leading-normal">
                    <span class="font-semibold text-slate-700">Target Pengguna:</span> {{ $product->target_pasar }}
                </p>
            @endif
        </div>

        {{-- Wilayah Layanan: Satu baris sederhana tanpa kartu pembungkus putih --}}
        @if(!empty($product->wilayah_layanan))
            <div class="pt-1 text-xs sm:text-sm text-slate-600 flex items-center gap-2">
                <span class="font-semibold text-slate-800">Wilayah Layanan:</span>
                <span>{{ $product->wilayah_layanan }}</span>
            </div>
        @endif
    </section>

    {{-- 2. Fasilitas & Keunggulan Layanan (Daftar Bersih 2 Kolom Tanpa Kartu Individual) --}}
    @if(!empty($verifiedFeatures))
        <section id="fasilitas-layanan" class="scroll-mt-28 sm:scroll-mt-32 pt-8 sm:pt-10 border-t border-slate-200/80 space-y-4">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Fasilitas & Keunggulan Layanan
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3.5 max-w-4xl">
                @foreach($verifiedFeatures as $feature)
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#1D2F8C] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-xs sm:text-sm text-slate-700 leading-relaxed font-normal">
                            {{ $feature }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. Rincian & Perbandingan Paket (MP-03) --}}
    @if($product->variants && $product->variants->isNotEmpty())
        @php
            $hasMultipleVariants = $product->variants->count() > 1;
        @endphp
        <section id="rincian-paket" class="scroll-mt-28 sm:scroll-mt-32 pt-8 sm:pt-10 border-t border-slate-200/80 space-y-5">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                {{ $hasMultipleVariants ? 'Rincian & Perbandingan Paket' : 'Rincian Paket' }}
            </h2>
            <div class="grid grid-cols-1 {{ $hasMultipleVariants ? 'sm:grid-cols-2' : 'max-w-lg' }} gap-5">
                @foreach($product->variants as $variant)
                    @php $isAvail = $variant->isAvailable(); @endphp
                    <div class="p-5 rounded-xl border border-slate-200 bg-white flex flex-col justify-between {{ !$isAvail ? 'opacity-60 bg-slate-50/50' : '' }}">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                                    {{ $variant->nama }}
                                </h3>
                                @if(!$isAvail)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-rose-50 text-rose-600 border border-rose-200 shrink-0">
                                        Habis
                                    </span>
                                @elseif(!$variant->apakah_kuota_tak_terbatas && $variant->kuota !== null && $variant->kuota > 0)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                        Sisa {{ $variant->kuota }} unit
                                    </span>
                                @endif
                            </div>
                            <div class="text-base sm:text-lg font-extrabold text-[#1D2F8C]">
                                Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                            </div>
                            @if(!empty($variant->syarat_khusus))
                                <p class="text-xs sm:text-[13px] text-slate-600 pt-3 border-t border-slate-100 leading-relaxed">
                                    {{ $variant->syarat_khusus }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 4. Spesifikasi atau Informasi Teknis Dinamis (MP-01) jika tersedia --}}
    @if($product->productType && $product->productType->fields && $product->productType->fields->isNotEmpty())
        @php
            $customValues = (array) ($product->nilai_bidang_kustom ?? $product->custom_field_values ?? []);
        @endphp
        <section id="spesifikasi-layanan" class="scroll-mt-28 sm:scroll-mt-32 pt-8 sm:pt-10 border-t border-slate-200/80 space-y-4">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                {{ __('products.specs_title') }}
            </h2>
            <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 text-xs sm:text-sm overflow-hidden max-w-3xl">
                @foreach($product->productType->fields as $field)
                    @php
                        $namaField = $field->name ?? $field->nama ?? 'Atribut Layanan';
                        $kunci = $field->kunci_bidang ?? $field->field_key ?? (string) $field->id;
                        $tipeInput = $field->inputType ?? $field->tipe_input ?? 'text';
                        $rawValue = $customValues[$kunci] ?? $customValues[$field->id] ?? null;

                        if ($rawValue === null || (is_string($rawValue) && trim($rawValue) === '')) {
                            $displayVal = '-';
                        } elseif ($tipeInput === 'number' && is_numeric($rawValue)) {
                            $displayVal = number_format((float) $rawValue, 0, ',', '.');
                        } elseif ($tipeInput === 'date' && !empty($rawValue)) {
                            try {
                                $displayVal = \Carbon\Carbon::parse($rawValue)->translatedFormat('d F Y');
                            } catch (\Throwable) {
                                $displayVal = (string) $rawValue;
                            }
                        } elseif (is_array($rawValue)) {
                            $displayVal = implode(', ', $rawValue);
                        } else {
                            $displayVal = (string) $rawValue;
                        }
                    @endphp
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                        <span class="text-slate-800 font-semibold">{{ $namaField }}</span>
                        <span class="text-slate-600 font-medium sm:text-right">{{ $displayVal }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 5. Syarat & Ketentuan (MP-08) jika tersedia --}}
    @if(!empty($product->syarat_ketentuan))
        <section id="syarat-ketentuan" class="scroll-mt-28 sm:scroll-mt-32 pt-8 sm:pt-10 border-t border-slate-200/80 space-y-3">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Syarat & Ketentuan
            </h2>
            <div class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-3xl">
                <p>{{ $product->syarat_ketentuan }}</p>
            </div>
        </section>
    @endif

    {{-- 6. FAQ Produk jika tersedia (MP-04) --}}
    @if(!empty($faqList) && count($faqList) > 0)
        <section id="faq-produk" class="scroll-mt-28 sm:scroll-mt-32 pt-8 sm:pt-10 border-t border-slate-200/80 space-y-4">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            <div class="divide-y divide-slate-200/70 border-y border-slate-200/70 max-w-3xl">
                @foreach($faqList as $faq)
                    @php
                        $tanya = $faq['pertanyaan'] ?? $faq['q'] ?? '';
                        $jawab = $faq['jawaban'] ?? $faq['a'] ?? '';
                    @endphp
                    @if(!empty($tanya) && !empty($jawab))
                        <details class="group py-4 cursor-pointer">
                            <summary class="flex items-center justify-between gap-3 text-sm font-semibold text-slate-900 list-none focus:outline-none">
                                <span>{{ $tanya }}</span>
                                <span class="transition-transform duration-200 group-open:rotate-180 text-slate-400 shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </summary>
                            <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed pr-6">
                                {{ $jawab }}
                            </p>
                        </details>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

</div>
