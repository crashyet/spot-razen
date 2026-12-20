@extends('layouts.dashboard')

@section('title', 'Laporan Kinerja Chatbot AI - RazenFlow')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Kinerja Chatbot AI</h1>
            <p class="text-sm text-slate-500 mt-1">Analisis tingkat penyelesaian otomatis, eskalasi ke CS manusia, dan topik pertanyaan.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('manajer_pemasaran.laporan.chatbot.export', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl shadow-xs transition-colors shrink-0 whitespace-nowrap">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Ekspor Laporan (CSV)
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.laporan.chatbot.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-48">
                <x-custom-select name="merek_id" id="filter_merek" :options="$brands->pluck('nama', 'id')->toArray()" :value="request('merek_id')" placeholder="Semua Merek" />
            </div>
            <div class="w-56">
                <x-custom-select name="produk_id" id="filter_produk" :options="$products->pluck('nama', 'id')->toArray()" :value="request('produk_id')" placeholder="Semua Produk" />
            </div>
            <div class="flex items-center gap-2">
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="px-3 py-2 border border-slate-200 rounded-xl text-xs bg-white text-slate-700 outline-hidden">
                <span class="text-xs text-slate-400">s/d</span>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="px-3 py-2 border border-slate-200 rounded-xl text-xs bg-white text-slate-700 outline-hidden">
            </div>
            <button
                type="submit"
                class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                aria-label="Filter"
                title="Filter"
            >
                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
            <x-button-reset
                :href="route('manajer_pemasaran.laporan.chatbot.index')"
                title="Reset Filter"
                label="Reset filter chatbot"
            />
        </form>
    </div>

    {{-- Grid Metrik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Percakapan Bot</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $laporan['total_percakapan'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Interaksi WhatsApp & live chat</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Selesai Tanpa Manusia</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $laporan['persentase_selesai_tanpa_manusia'] }}%</p>
            <p class="text-xs text-slate-500 mt-1">{{ $laporan['selesai_tanpa_manusia'] }} percakapan diselesaikan bot</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tingkat Serah-Terima (CS)</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $laporan['tingkat_serah_terima_persen'] }}%</p>
            <p class="text-xs text-slate-500 mt-1">{{ $laporan['total_serah_terima'] }} dialihkan ke staf operasional</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Indeks Kepuasan Rata-rata</p>
            @if ($laporan['rata_kepuasan'] !== null)
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ $laporan['rata_kepuasan'] }}<span class="text-sm font-normal text-slate-400">/5.0</span></p>
                <p class="text-xs text-slate-500 mt-1">Penilaian responsif calon pelanggan</p>
            @else
                <p class="text-2xl font-bold text-slate-400 mt-2">&ndash;</p>
                <p class="text-xs text-slate-500 mt-1">Belum ada data survei kepuasan</p>
            @endif
        </div>
    </div>

    {{-- Detail Visual Efisiensi & Serah Terima --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-base font-semibold text-slate-900">Rasio Penyelesaian Otomatisasi</h2>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-xs font-medium text-slate-700 mb-1">
                        <span>Penyelesaian Otomatis Penuh (Bot AI)</span>
                        <span>{{ $laporan['persentase_selesai_tanpa_manusia'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $laporan['persentase_selesai_tanpa_manusia'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-medium text-slate-700 mb-1">
                        <span>Eskalasi ke Staf CS Manusia (Handover)</span>
                        <span>{{ $laporan['tingkat_serah_terima_persen'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $laporan['tingkat_serah_terima_persen'] }}%"></div>
                    </div>
                </div>
            </div>
            <p class="text-xs text-slate-500 pt-2 border-t border-slate-100">
                Tingkat penyelesaian mandiri yang tinggi mencerminkan kelengkapan basis pengetahuan produk (knowledge base) dan akurasi model AI dalam menjawab calon customer.
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h2 class="text-base font-semibold text-slate-900 mb-3">Topik Butuh Penyesuaian Pengetahuan</h2>
            @if(empty($laporan['sampel_topik_tak_terjawab']))
                <div class="py-8 text-center text-xs text-slate-400">
                    Tidak ada topik pertanyaan yang gagal terjawab pada periode ini.
                </div>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($laporan['sampel_topik_tak_terjawab'] as $topik)
                        <div class="py-2.5 flex items-start justify-between gap-2">
                            <div>
                                <p class="font-medium text-slate-800">{{ $topik['prospek'] }}</p>
                                <p class="text-slate-500 mt-0.5">{{ $topik['ringkasan'] }}</p>
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $topik['waktu'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
