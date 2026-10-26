<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">Analitik Corong Konversi Penjualan</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Alur perjalanan prospek dari tahap awal hingga deal dimenangkan. Klik tahapan untuk membuka daftar prospek terkait.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                5 Tahapan Terstruktur
            </span>
        </div>
    </div>

    {{-- Daftar Bar Corong Penjualan Interaktif --}}
    <div class="mt-4 space-y-2.5">
        @foreach ($corong as $index => $tahap)
            <a
                href="{{ $tahap['url_tautan'] }}"
                class="group block p-3 sm:p-3.5 rounded-xl border border-slate-200 hover:border-[#1D2F8C] hover:bg-slate-50/70 transition-all shadow-2xs"
            >
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 mb-2">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#1D2F8C] text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-[#1D2F8C] transition-colors">
                            {{ $tahap['nama'] }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 sm:gap-4 text-xs shrink-0">
                        <div class="text-right">
                            <span class="font-bold text-slate-900 text-xs sm:text-sm">
                                {{ number_format($tahap['jumlah'], 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] text-slate-500">prospek</span>
                        </div>

                        <span class="text-slate-300">|</span>

                        <div class="min-w-[85px] text-right">
                            <span class="font-bold text-emerald-700 text-xs sm:text-sm">
                                {{ $tahap['persentase_konversi'] }}%
                            </span>
                            <span class="text-[10px] text-slate-500 block">konversi</span>
                        </div>

                        @if ($index > 0 && $tahap['penurunan_persen'] > 0)
                            <span class="text-slate-300">|</span>
                            <div class="min-w-[70px] text-right">
                                <span class="font-semibold text-rose-600 text-[11px]">
                                    -{{ $tahap['penurunan_persen'] }}%
                                </span>
                                <span class="text-[10px] text-slate-400 block">penurunan</span>
                            </div>
                        @else
                            <span class="text-slate-300 hidden sm:inline">|</span>
                            <div class="min-w-[70px] text-right hidden sm:block">
                                <span class="text-slate-400 text-[11px]">0%</span>
                                <span class="text-[10px] text-slate-400 block">awal</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Bar Visualisasi Persentase Proporsional --}}
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div
                        class="bg-[#1D2F8C] h-2 rounded-full transition-all duration-300 group-hover:bg-[#17266F]"
                        style="width: {{ max(4, $tahap['persentase_konversi']) }}%"
                    ></div>
                </div>
            </a>
        @endforeach
    </div>
</div>
