@extends('layouts.dashboard')

@section('title', 'Manajemen & Integrasi Iklan - SPOT')
@section('header-title', 'Integrasi Iklan & Atribusi (AD)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Header & Aksi Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Modul AD-01 & AD-05</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Integrasi Iklan & Biaya Pemasaran
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl">
                Pantau koneksi platform iklan (Google Ads), sinkronisasi metrik biaya, serta perhitungan CPL dan ROAS otomatis.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('manajer_pemasaran.iklan.diagnostik') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Diagnostik Pelacakan (AD-06)
            </a>
            <form action="{{ route('manajer_pemasaran.iklan.sync_biaya') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Sinkronkan Biaya Hari Kemarin
                </button>
            </form>
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- Kartu Status Koneksi Platform Iklan (AD-01) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Google Ads Card --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center font-bold text-amber-600 text-lg">
                        G
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Google Ads API</h3>
                        <p class="text-xs text-slate-500">ID: {{ $googleAdsConfig['login_customer_id'] ?: 'Belum disetel' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                    Terhubung
                </span>
            </div>
            <div class="space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                <div class="flex justify-between items-center">
                    <span>Developer Token:</span>
                    <span class="font-medium text-slate-900">{{ $googleAdsConfig['has_developer_token'] ? 'Aktif' : 'Kosong' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Refresh Token:</span>
                    <span class="font-medium text-slate-900">{{ $googleAdsConfig['has_refresh_token'] ? 'Terpasang' : 'Kosong' }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Transport Engine:</span>
                    <span class="font-mono text-slate-700 uppercase">{{ $googleAdsConfig['transport'] }}</span>
                </div>
            </div>
        </div>

        {{-- Meta Ads Card (Persiapan AD-01) --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm opacity-90">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center font-bold text-blue-600 text-lg">
                        M
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Meta Ads (CAPI)</h3>
                        <p class="text-xs text-slate-500">Facebook & Instagram</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                    Siap Terhubung
                </span>
            </div>
            <p class="text-xs text-slate-500 border-t border-slate-100 pt-3">
                Adapter terpadu siap menerima Pixel ID & Access Token untuk Lead Ads dan CAPI.
            </p>
        </div>

        {{-- TikTok Ads Card --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm opacity-90">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-bold text-slate-800 text-lg">
                        T
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">TikTok Events API</h3>
                        <p class="text-xs text-slate-500">TikTok Ads</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                    Tersedia
                </span>
            </div>
            <p class="text-xs text-slate-500 border-t border-slate-100 pt-3">
                Mendukung click ID <code class="bg-slate-100 px-1 py-0.5 rounded text-slate-700">ttclid</code> dan sinkronisasi konversi server-side.
            </p>
        </div>
    </div>

    {{-- Ringkasan Biaya Iklan (AD-05) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Total Biaya Iklan Tercatat</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">
                Rp {{ number_format($totalBiaya, 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Total Klik Terlacak</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">
                {{ number_format($totalKlik, 0, ',', '.') }} Klik
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Total Impresi / Tayangan</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">
                {{ number_format($totalImpresi, 0, ',', '.') }} Kali
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Biaya Iklan Harian (AD-05) --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Riwayat Biaya Iklan Harian per Kampanye</h3>
                <p class="text-xs text-slate-500">Data sinkronisasi dari Google Ads API untuk penghitungan CPL dan ROI.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Platform</th>
                        <th class="py-3 px-4">Nama Kampanye Iklan</th>
                        <th class="py-3 px-4 text-right">Biaya (IDR)</th>
                        <th class="py-3 px-4 text-center">Tayangan</th>
                        <th class="py-3 px-4 text-center">Klik</th>
                        <th class="py-3 px-4 text-right">CPL</th>
                        <th class="py-3 px-4">Kampanye Internal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentCosts as $cost)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3 px-4 font-mono">{{ $cost->tanggal->format('d M Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="capitalize px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $cost->platform }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $cost->external_campaign_name }}</td>
                            <td class="py-3 px-4 text-right font-semibold text-slate-900">
                                Rp {{ number_format($cost->biaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">{{ number_format($cost->impresi, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">{{ number_format($cost->klik, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-semibold text-blue-700">
                                Rp {{ number_format($cost->cpl, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($cost->campaign)
                                    <span class="text-slate-800">{{ $cost->campaign->nama }}</span>
                                @else
                                    <span class="text-slate-400 italic">(Belum dipetakan)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                Belum ada data biaya iklan harian. Klik tombol <strong>"Sinkronkan Biaya Hari Kemarin"</strong> di kanan atas untuk menarik data dari Google Ads.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recentCosts->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $recentCosts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
