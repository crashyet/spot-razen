@extends('layouts.dashboard')

@section('title', 'Dashboard Manajer Pemasaran - Smart Service')
@section('header-title', 'Dashboard Manajer Pemasaran')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Sambutan Manajer Pemasaran --}}
    <div class="pt-1 pb-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Dashboard Manajer Pemasaran</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Selamat Datang, Manajer Pemasaran
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none leading-normal">
                Pantau prospek, konversi penjualan, dan kinerja kampanye.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.laporan.atribusi.index') }}"
                class="w-fit inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 rounded-xl shadow-2xs transition-colors whitespace-nowrap"
            >
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span>Atribusi Multi-Touch</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.laporan.kinerja_cs.index') }}"
                class="w-fit inline-flex items-center justify-center px-3.5 py-2 text-xs font-semibold text-[#1D2F8C] bg-white border border-slate-200 hover:bg-slate-50 rounded-xl shadow-2xs transition-colors whitespace-nowrap"
            >
                Laporan Kinerja CS & Sales
            </a>
            <form action="{{ route('manajer_pemasaran.laporan.kirim_terjadwal') }}" method="POST" class="inline">
                @csrf
                <button
                    type="submit"
                    class="w-fit inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-2xs transition-colors cursor-pointer whitespace-nowrap"
                    title="Kirimkan rekap laporan terjadwal saat ini langsung ke email Anda"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Kirim Rekap Terjadwal</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Filter Analitik Terpadu --}}
    @include('manajer_pemasaran.dashboard.partials.filter')

    {{-- Indikator Kunci Bisnis (4 KPI Utama) --}}
    @include('manajer_pemasaran.dashboard.partials.kpi_eksekutif')

    {{-- Panel Efisiensi Pemasaran & Penjualan Terpadu --}}
    @include('manajer_pemasaran.dashboard.partials.efisiensi_pemasaran')

    {{-- Visualisasi Corong Konversi Penjualan --}}
    @include('manajer_pemasaran.dashboard.partials.corong_penjualan')

    {{-- Ringkasan Cakupan Portofolio Operasional --}}
    @include('manajer_pemasaran.dashboard.partials.ringkasan_operasional')

    {{-- Grid Dua Kolom: Produk Terbaru & Kampanye Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Produk Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Produk Terbaru</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Katalog produk terakhir yang didaftarkan pada sistem</p>
                </div>
                <a
                    href="{{ route('manajer_pemasaran.produk.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] hover:underline shrink-0"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-900">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-3.5 py-2.5">Produk</th>
                            <th class="px-3.5 py-2.5">Brand</th>
                            <th class="px-3.5 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentProducts as $prod)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-3.5 py-2.5 font-medium text-slate-900">
                                    <div class="truncate max-w-[180px]">{{ $prod->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $prod->productType?->name ?? '—' }}</div>
                                </td>
                                <td class="px-3.5 py-2.5 text-slate-600">{{ $prod->brand?->name ?? '—' }}</td>
                                <td class="px-3.5 py-2.5">
                                    @if ($prod->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @elseif ($prod->status === 'draft')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            Draf
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            Diarsipkan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3.5 py-6 text-center text-xs text-slate-400">
                                    Belum ada produk yang didaftarkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kampanye Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Kampanye Terbaru</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Aktivitas pemasaran yang baru dijadwalkan atau berjalan</p>
                </div>
                <a
                    href="{{ route('manajer_pemasaran.kampanye.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] hover:underline shrink-0"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-900">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-3.5 py-2.5">Kampanye</th>
                            <th class="px-3.5 py-2.5">Brand</th>
                            <th class="px-3.5 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentCampaigns as $camp)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-3.5 py-2.5 font-medium text-slate-900">
                                    <div class="truncate max-w-[180px]">{{ $camp->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $camp->channelLabel() }}</div>
                                </td>
                                <td class="px-3.5 py-2.5 text-slate-600">{{ $camp->brand?->name ?? '—' }}</td>
                                <td class="px-3.5 py-2.5">
                                    @if ($camp->status === 'running')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Berjalan
                                        </span>
                                    @elseif ($camp->status === 'draft')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            Draf
                                        </span>
                                    @elseif ($camp->status === 'paused')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            Dijeda
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3.5 py-6 text-center text-xs text-slate-400">
                                    Belum ada kampanye yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Modal Informasi Formula --}}
    @include('manajer_pemasaran.dashboard.partials.modal_info_rumus')

</div>
@endsection
