{{-- Panel Efisiensi Pemasaran & Penjualan Terpadu --}}
<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
    <div class="border-b border-slate-100 pb-3 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900">Efisiensi Anggaran & Nilai Penjualan</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">Analisis efektivitas pengeluaran pemasaran terhadap hasil konversi bisnis</p>
        </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
            Metrik Efisiensi
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        {{-- Nilai Estimasi Penjualan Menang --}}
        <div class="pt-2 sm:pt-0 sm:px-3 first:pl-0">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Estimasi Nilai Menang</span>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                Rp {{ number_format($ringkasan['nilai_estimasi_penjualan'], 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
                Dari proposal yang disetujui klien
            </p>
        </div>

        {{-- Biaya Kampanye & CPL --}}
        <div class="pt-3 sm:pt-0 sm:px-4">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Biaya Kampanye</span>
                @if ($ringkasan['cpl'])
                    <span class="text-[10px] font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">
                        CPL: Rp {{ number_format($ringkasan['cpl'], 0, ',', '.') }}
                    </span>
                @endif
            </div>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                Rp {{ number_format($ringkasan['biaya_kampanye'], 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
                Total alokasi anggaran periode aktif
            </p>
        </div>

        {{-- CAC (Customer Acquisition Cost) --}}
        <div class="pt-3 sm:pt-0 sm:px-4">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Biaya Akuisisi (CAC)</span>
            <div class="mt-1.5 text-sm sm:text-base font-semibold text-slate-500">
                @if (!empty($ringkasan['cac']) && $ringkasan['cac'] > 0)
                    Rp {{ number_format($ringkasan['cac'], 0, ',', '.') }}
                @else
                    <span class="text-slate-400 font-normal italic">Data belum tersedia</span>
                @endif
            </div>
            <p class="text-[11px] text-slate-400 mt-1">
                Biaya riil per akuisisi pelanggan
            </p>
        </div>

        {{-- ROAS (Return on Ad Spend) --}}
        <div class="pt-3 sm:pt-0 sm:px-4">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Pengembalian Iklan (ROAS)</span>
            <div class="mt-1.5 text-sm sm:text-base font-semibold text-slate-500">
                @if (!empty($ringkasan['roas']) && $ringkasan['roas'] > 0)
                    {{ $ringkasan['roas'] }}x
                @else
                    <span class="text-slate-400 font-normal italic">Data belum tersedia</span>
                @endif
            </div>
            <p class="text-[11px] text-slate-400 mt-1">
                Rasio pendapatan atas belanja kampanye
            </p>
        </div>
    </div>
</div>
