@extends('layouts.dashboard')

@section('title', 'Laporan Atribusi Multi-Touch - Smart Service')
@section('header-title', 'Analitik Model Atribusi Penjualan')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Analitik Pemasaran Lanjutan (DB-08)</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Model Atribusi Penjualan Multi-Touch
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none">
                Bandingkan kontribusi kanal pemasaran menggunakan model First-Touch, Last-Touch, dan Linear Multi-Touch.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            {{-- Tombol Kirim Laporan ke Email (DB-07) --}}
            <form action="{{ route('manajer_pemasaran.laporan.kirim_terjadwal') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="periode" value="mingguan">
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors cursor-pointer"
                    title="Kirimkan rekap laporan ini langsung ke email Anda"
                >
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Kirim Rekap ke Email (DB-07)</span>
                </button>
            </form>

            <a
                href="{{ route('manajer_pemasaran.laporan.atribusi.export', request()->query()) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
            >
                <svg class="w-4 h-4 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Unduh CSV</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.dashboard') }}"
                class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors"
            >
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.laporan.atribusi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Merek</label>
                <select name="merek_id" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                    <option value="">Semua Brand</option>
                    @foreach($accessibleBrands as $b)
                        <option value="{{ $b->id }}" {{ ($filters['merek_id'] ?? null) == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Produk</label>
                <select name="produk_id" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ ($filters['produk_id'] ?? null) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                </div>
                <button type="submit" class="px-4 py-2 bg-[#1D2F8C] text-white text-xs font-semibold rounded-lg hover:bg-[#17266F] transition-colors shrink-0">
                    Terapkan
                </button>
            </div>
        </form>
    </div>

    {{-- Penjelasan Singkat 3 Model Atribusi --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
            <span class="text-xs font-bold text-[#1D2F8C] uppercase tracking-wider block mb-1">1. First-Touch (Awal)</span>
            <p class="text-xs text-slate-600 leading-relaxed">
                100% nilai diatribusikan ke kanal pertama yang membawa prospek masuk (cocok untuk evaluasi efisiensi brand awareness & iklan akuisisi awal).
            </p>
        </div>
        <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-100">
            <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block mb-1">2. Last-Touch (Penutup)</span>
            <p class="text-xs text-slate-600 leading-relaxed">
                100% nilai diatribusikan ke interaksi/kanal terakhir sebelum prospek konversi (cocok untuk mengukur efektivitas kanal closing & transaksi).
            </p>
        </div>
        <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block mb-1">3. Linear (Multi-Touch)</span>
            <p class="text-xs text-slate-600 leading-relaxed">
                Nilai konversi dibagi rata ke seluruh titik sentuh yang dilalui pelanggan sepanjang customer journey (representasi adil kolaborasi seluruh kanal).
            </p>
        </div>
    </div>

    {{-- Tabel Komparasi Matriks Atribusi --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Perbandingan Distribusi Konversi & Nilai Penjualan per Kanal</h3>
                <p class="text-xs text-slate-500 mt-0.5">Total Konversi: <strong>{{ $atribusi['total_konversi'] }}</strong> prospek | Total Omzet: <strong>{{ $atribusi['total_omzet_format'] }}</strong></p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="py-3 px-4">Kanal Pemasaran</th>
                        <th class="py-3 px-4 text-center bg-blue-50/40">First-Touch (Konv.)</th>
                        <th class="py-3 px-4 text-right bg-blue-50/40">First-Touch (Omzet)</th>
                        <th class="py-3 px-4 text-center bg-amber-50/40">Last-Touch (Konv.)</th>
                        <th class="py-3 px-4 text-right bg-amber-50/40">Last-Touch (Omzet)</th>
                        <th class="py-3 px-4 text-center bg-emerald-50/40">Linear (Konv.)</th>
                        <th class="py-3 px-4 text-right bg-emerald-50/40">Linear (Omzet)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($atribusi['komparasi'] as $row)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 font-semibold text-slate-900 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#1D2F8C]"></span>
                                {{ $row['kanal'] }}
                            </td>
                            {{-- First Touch --}}
                            <td class="py-3 px-4 text-center bg-blue-50/20">
                                <span class="font-bold text-slate-900">{{ $row['first_touch']['konversi'] }}</span>
                                <span class="text-[11px] text-slate-400 block">({{ $row['first_touch']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-900 bg-blue-50/20">
                                {{ $row['first_touch']['nilai_format'] }}
                            </td>
                            {{-- Last Touch --}}
                            <td class="py-3 px-4 text-center bg-amber-50/20">
                                <span class="font-bold text-slate-900">{{ $row['last_touch']['konversi'] }}</span>
                                <span class="text-[11px] text-slate-400 block">({{ $row['last_touch']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-900 bg-amber-50/20">
                                {{ $row['last_touch']['nilai_format'] }}
                            </td>
                            {{-- Linear Multi-Touch --}}
                            <td class="py-3 px-4 text-center bg-emerald-50/20">
                                <span class="font-bold text-emerald-800">{{ $row['linear']['konversi'] }}</span>
                                <span class="text-[11px] text-slate-400 block">({{ $row['linear']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-800 bg-emerald-50/20">
                                {{ $row['linear']['nilai_format'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400 italic">
                                Belum ada data konversi penjualan yang tercatat pada rentang waktu ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
