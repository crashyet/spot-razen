@extends('layouts.dashboard')

@section('title', __('marketing_dashboard.attribution_title') . ' - RazenFlow')
@section('header-title', __('marketing_dashboard.attribution_title'))

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header Halaman Atribusi Multi-Touch --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('manajer_pemasaran.dashboard') }}" class="hover:text-[#1D2F8C] transition-colors">
                    {{ __('marketing_dashboard.role_title') }}
                </a>
                <span>/</span>
                <span class="text-slate-800 font-semibold">
                    {{ __('marketing_dashboard.attribution_title') }}
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                {{ __('marketing_dashboard.attribution_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none">
                {{ __('marketing_dashboard.attribution_desc') }}
            </p>
        </div>

        {{-- Tombol Aksi Kanan: Kirim Email, Unduh CSV, Kembali ke Dashboard --}}
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{-- Form Kirim Rekap ke Email --}}
            <form action="{{ route('manajer_pemasaran.laporan.kirim_terjadwal') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="periode" value="mingguan">
                <button
                    type="submit"
                    class="h-10 px-3.5 inline-flex items-center justify-center gap-2 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors cursor-pointer whitespace-nowrap shadow-2xs"
                    title="{{ __('marketing_dashboard.email_recap_title') }}"
                >
                    <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ __('marketing_dashboard.btn_email_recap') }}</span>
                </button>
            </form>

            {{-- Unduh CSV --}}
            <a
                href="{{ route('manajer_pemasaran.laporan.atribusi.export', request()->query()) }}"
                class="h-10 px-3.5 inline-flex items-center justify-center gap-2 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors whitespace-nowrap shadow-2xs"
            >
                <svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>{{ __('marketing_dashboard.btn_download_csv') }}</span>
            </a>

            {{-- Kembali ke Dashboard --}}
            <a
                href="{{ route('manajer_pemasaran.dashboard') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Notifikasi Flash --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800 flex items-center justify-between shadow-2xs">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter Analitik Atribusi --}}
    @php
        $brandOpts = [];
        foreach ($accessibleBrands as $b) {
            $brandOpts[$b->id] = $b->nama;
        }

        $prodOpts = [];
        foreach ($products as $p) {
            $prodOpts[$p->id] = $p->nama ?? $p->name;
        }
    @endphp
    <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.laporan.atribusi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            {{-- Merek --}}
            <div class="lg:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    {{ __('marketing_dashboard.col_brand') }}
                </label>
                <x-custom-select
                    name="merek_id"
                    id="filter-atribusi-merek"
                    :options="$brandOpts"
                    :value="$filters['merek_id']"
                    :placeholder="__('marketing_dashboard.all_brands')"
                />
            </div>

            {{-- Produk --}}
            <div class="lg:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    {{ __('marketing_dashboard.col_product') }}
                </label>
                <x-custom-select
                    name="produk_id"
                    id="filter-atribusi-produk"
                    :options="$prodOpts"
                    :value="$filters['produk_id']"
                    :placeholder="__('marketing_dashboard.all_products')"
                />
            </div>

            {{-- Tanggal Mulai --}}
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    {{ __('marketing_dashboard.start_date') }}
                </label>
                <input
                    type="date"
                    name="tanggal_mulai"
                    id="filter-atribusi-tgl-mulai"
                    value="{{ $filters['tanggal_mulai'] ?? '' }}"
                    class="w-full h-10 px-3.5 text-xs sm:text-sm border border-[#E2E8F0] rounded-xl focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                >
            </div>

            {{-- Tanggal Akhir --}}
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    {{ __('marketing_dashboard.end_date') }}
                </label>
                <input
                    type="date"
                    name="tanggal_akhir"
                    id="filter-atribusi-tgl-akhir"
                    value="{{ $filters['tanggal_akhir'] ?? '' }}"
                    class="w-full h-10 px-3.5 text-xs sm:text-sm border border-[#E2E8F0] rounded-xl focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] bg-white text-slate-800"
                >
            </div>

            {{-- Tombol Aksi: Terapkan & Reset --}}
            <div class="lg:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 h-10 inline-flex items-center justify-center gap-1.5 px-4 bg-[#1D2F8C] text-white text-xs font-semibold rounded-xl hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>{{ __('marketing_dashboard.apply_filter') }}</span>
                </button>

                <x-button-reset
                    :href="route('manajer_pemasaran.laporan.atribusi.index')"
                    :title="__('marketing_dashboard.reset_filter')"
                    :label="__('marketing_dashboard.reset_filter')"
                />
            </div>
        </form>
    </div>

    {{-- Penjelasan Singkat 3 Model Atribusi --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        {{-- First-Touch --}}
        <div class="p-4 sm:p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between h-full shadow-xs">
            <div>
                <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block mb-1.5">
                    {{ __('marketing_dashboard.model_1_title') }}
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ __('marketing_dashboard.model_1_desc') }}
                </p>
            </div>
        </div>

        {{-- Last-Touch --}}
        <div class="p-4 sm:p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between h-full shadow-xs">
            <div>
                <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block mb-1.5">
                    {{ __('marketing_dashboard.model_2_title') }}
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ __('marketing_dashboard.model_2_desc') }}
                </p>
            </div>
        </div>

        {{-- Linear Multi-Touch --}}
        <div class="p-4 sm:p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between h-full shadow-xs">
            <div>
                <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block mb-1.5">
                    {{ __('marketing_dashboard.model_3_title') }}
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ __('marketing_dashboard.model_3_desc') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tabel Komparasi Matriks Atribusi --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                    {{ __('marketing_dashboard.attribution_table_title') }}
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    {{ __('marketing_dashboard.attribution_summary', [
                        'conv' => number_format($atribusi['total_konversi'], 0, ',', '.'),
                        'rev' => $atribusi['total_omzet_format']
                    ]) }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">{{ __('marketing_dashboard.col_channel') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_dashboard.col_ft_conv') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_dashboard.col_ft_rev') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_dashboard.col_lt_conv') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_dashboard.col_lt_rev') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_dashboard.col_lin_conv') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_dashboard.col_lin_rev') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($atribusi['komparasi'] as $row)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#1D2F8C] shrink-0"></span>
                                    <span>{{ $row['kanal'] }}</span>
                                </div>
                            </td>
                            {{-- First Touch --}}
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="font-bold text-slate-900">{{ $row['first_touch']['konversi'] }}</span>
                                <span class="text-[10px] text-slate-400 block">({{ $row['first_touch']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-900 whitespace-nowrap">
                                {{ $row['first_touch']['nilai_format'] }}
                            </td>
                            {{-- Last Touch --}}
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="font-bold text-slate-900">{{ $row['last_touch']['konversi'] }}</span>
                                <span class="text-[10px] text-slate-400 block">({{ $row['last_touch']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-900 whitespace-nowrap">
                                {{ $row['last_touch']['nilai_format'] }}
                            </td>
                            {{-- Linear Multi-Touch --}}
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="font-bold text-slate-900">{{ $row['linear']['konversi'] }}</span>
                                <span class="text-[10px] text-slate-400 block">({{ $row['linear']['persen_konversi'] }}%)</span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900 whitespace-nowrap">
                                {{ $row['linear']['nilai_format'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <div class="max-w-md mx-auto space-y-1.5">
                                    <svg class="w-8 h-8 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <p class="text-xs font-medium text-slate-600">
                                        {{ __('marketing_dashboard.no_attribution_records') }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
