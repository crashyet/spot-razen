{{-- Partial Spesifikasi & Ketentuan Layanan (Bagian Bawah Kiri) --}}
<div class="lg:col-span-8 space-y-8">
    {{-- Card Atribut & Spesifikasi Dinamis Berbasis Data Tipe Produk --}}
    @if($product->productType && $product->productType->fields && $product->productType->fields->isNotEmpty())
        <div class="bg-white dark:bg-[#0E172B] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-xs transition-colors">
            <h2 class="text-base sm:text-lg font-bold text-[#07194F] dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-[#1D2F8C] dark:text-[#60A5FA]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Spesifikasi & Ketentuan Teknis Layanan
            </h2>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs sm:text-sm">
                @php
                    $customValues = (array) ($product->nilai_bidang_kustom ?? $product->custom_field_values ?? []);
                @endphp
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
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                        <div>
                            <span class="text-slate-800 dark:text-slate-200 font-semibold block">{{ $namaField }}</span>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="text-slate-700 dark:text-slate-300 font-medium block">
                                {{ $displayVal }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Card Jaminan & Komitmen Layanan --}}
    <div class="bg-white dark:bg-[#0E172B] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-xs space-y-3 transition-colors">
        <h2 class="text-base sm:text-lg font-bold text-[#07194F] dark:text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-[#1D2F8C] dark:text-[#60A5FA]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            Jaminan Layanan PT. Razen Smart Service
        </h2>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Setiap transaksi pemesanan layanan dikelola secara transparan dengan pelaporan status terpusat, kepatuhan hukum, dan koordinasi staf operasional terlatih.
        </p>
    </div>
</div>
