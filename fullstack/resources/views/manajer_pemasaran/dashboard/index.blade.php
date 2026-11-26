@extends('layouts.dashboard')

@section('title', __('marketing_dashboard.role_title') . ' - RazenFlow')
@section('header-title', __('marketing_dashboard.role_title'))

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Sambutan & Header Manajer Pemasaran --}}
    <div class="pt-1 pb-1 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">
                {{ __('marketing_dashboard.role_title') }}
            </span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                {{ __('marketing_dashboard.welcome_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none leading-normal">
                {{ __('marketing_dashboard.welcome_desc') }}
            </p>
        </div>

        {{-- Tombol Aksi Kanan: Atribusi Multi-Touch & Kirim Rekap Terjadwal --}}
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a
                href="{{ route('manajer_pemasaran.laporan.atribusi.index') }}"
                class="h-10 px-4 inline-flex items-center justify-center gap-2 text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#d5e2ff] rounded-xl shadow-2xs transition-colors whitespace-nowrap cursor-pointer"
            >
                <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span>{{ __('marketing_dashboard.btn_attribution') }}</span>
            </a>

            <form action="{{ route('manajer_pemasaran.laporan.kirim_terjadwal') }}" method="POST" class="inline">
                @csrf
                <button
                    type="submit"
                    class="h-10 px-4 inline-flex items-center justify-center gap-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-2xs transition-colors cursor-pointer whitespace-nowrap"
                    title="{{ __('marketing_dashboard.send_recap_title') }}"
                >
                    <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ __('marketing_dashboard.btn_send_scheduled_recap') }}</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Status Flash --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800 flex items-center justify-between shadow-2xs">
            <span>{{ session('status') }}</span>
        </div>
    @endif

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
        @include('manajer_pemasaran.dashboard.partials.tabel_produk_terbaru')
        @include('manajer_pemasaran.dashboard.partials.tabel_kampanye_terbaru')
    </div>

    {{-- Modal Informasi Formula --}}
    @include('manajer_pemasaran.dashboard.partials.modal_info_rumus')

</div>
@endsection
