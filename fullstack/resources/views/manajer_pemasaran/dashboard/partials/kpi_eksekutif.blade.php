{{-- Ringkasan 4 KPI Utama Eksekutif --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
    {{-- Total Prospek --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('modules.marketing.total_prospects') }}</span>
            @if ($ringkasan['tren_prospek_persen'] > 0)
                <span class="text-[11px] font-medium text-emerald-600 flex items-center gap-0.5">
                    +{{ $ringkasan['tren_prospek_persen'] }}%
                </span>
            @elseif ($ringkasan['tren_prospek_persen'] < 0)
                <span class="text-[11px] font-medium text-rose-600 flex items-center gap-0.5">
                    {{ $ringkasan['tren_prospek_persen'] }}%
                </span>
            @else
                <span class="text-[11px] text-slate-400">0%</span>
            @endif
        </div>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-slate-900">{{ number_format($ringkasan['total_prospek'], 0, ',', '.') }}</span>
            <span class="text-xs text-slate-500">vs periode lalu</span>
        </div>
        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Tahap Baru Awal:</span>
            <span class="font-semibold text-slate-800">{{ number_format($ringkasan['prospek_baru'], 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Prospek Terkualifikasi --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('modules.marketing.qualified') }}</span>
            @php
                $rasioKualifikasi = $ringkasan['total_prospek'] > 0 ? round(($ringkasan['prospek_terkualifikasi'] / $ringkasan['total_prospek']) * 100, 1) : 0;
            @endphp
            <span class="text-[11px] font-semibold text-emerald-600">{{ $rasioKualifikasi }}%</span>
        </div>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-slate-900">{{ number_format($ringkasan['prospek_terkualifikasi'], 0, ',', '.') }}</span>
            <span class="text-xs text-emerald-600 font-medium">Lolos Kriteria</span>
        </div>
        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Kesesuaian Profil:</span>
            <span class="font-semibold text-slate-800">Siap Ditawarkan</span>
        </div>
    </div>

    {{-- Proposal Diterbitkan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('modules.marketing.proposals_issued') }}</span>
            <span class="text-[11px] font-medium text-indigo-600">Solusi Produk</span>
        </div>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-slate-900">{{ number_format($ringkasan['proposal_diterbitkan'], 0, ',', '.') }}</span>
            <span class="text-xs text-indigo-600 font-medium">Dokumen Aktif</span>
        </div>
        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Tahap Penawaran:</span>
            <span class="font-semibold text-slate-800">Ditinjau Klien</span>
        </div>
    </div>

    {{-- Prospek Menang & Rasio Konversi --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('modules.marketing.won_leads') }}</span>
            <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                {{ $ringkasan['tingkat_konversi'] }}% Konversi
            </span>
        </div>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-slate-900">{{ number_format($ringkasan['prospek_menang'], 0, ',', '.') }}</span>
            <span class="text-xs text-emerald-600 font-medium">Berhasil Deal</span>
        </div>
        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Hasil Penjualan:</span>
            <span class="font-semibold text-emerald-700">Closing Berhasil</span>
        </div>
    </div>
</div>
