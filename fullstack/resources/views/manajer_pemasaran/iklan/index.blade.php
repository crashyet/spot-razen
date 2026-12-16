@extends('layouts.dashboard')

@section('title', __('marketing_campaigns.ads_integration_title') . ' - RazenFlow')
@section('header-title', __('marketing_campaigns.ads_integration_title'))

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Header & Aksi Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                {{ __('marketing_campaigns.ads_integration_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl">
                {{ __('marketing_campaigns.ads_integration_desc') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('manajer_pemasaran.iklan.diagnostik') }}" class="h-10 px-4 inline-flex items-center text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl shadow-xs transition">
                <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ __('marketing_campaigns.tracking_diagnostics') }}
            </a>
            <form action="{{ route('manajer_pemasaran.iklan.sync_biaya') }}" method="POST">
                @csrf
                <button type="submit" class="h-10 px-4 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-xs transition-colors cursor-pointer">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    {{ __('marketing_campaigns.sync_costs') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- Kartu Status Koneksi Platform Iklan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Google Ads Card --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center font-bold text-amber-600 text-lg">
                            G
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Google Ads API</h3>
                            <p class="text-xs text-slate-500">ID: {{ $googleAdsConfig['login_customer_id'] ?: '-' }}</p>
                        </div>
                    </div>
                    @if(($googleAdsConnection['badge_status'] ?? '') === 'connected')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            {{ __('marketing_campaigns.status_connected') }}
                        </span>
                    @elseif(($googleAdsConnection['badge_status'] ?? '') === 'failed')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                            {{ __('marketing_campaigns.status_failed') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                            {{ __('marketing_campaigns.status_unconfigured') }}
                        </span>
                    @endif
                </div>
                <div class="space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                    <div class="flex justify-between items-center">
                        <span>Developer Token:</span>
                        <span class="font-medium text-slate-900">{{ $googleAdsConfig['has_developer_token'] ? 'Tersedia' : 'Belum Disetel' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Refresh Token:</span>
                        <span class="font-medium text-slate-900">{{ $googleAdsConfig['has_refresh_token'] ? 'Terpasang' : 'Belum Disetel' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Transport:</span>
                        <span class="font-mono text-slate-700 uppercase">{{ $googleAdsConfig['transport'] ?: 'REST' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Meta Ads Card --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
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
                        {{ __('marketing_campaigns.status_unconfigured') }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 border-t border-slate-100 pt-3">
                    Integrasi Meta Conversions API (CAPI) untuk sinkronisasi event konversi server-side Facebook & Instagram.
                </p>
            </div>
        </div>

        {{-- TikTok Ads Card --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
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
                        {{ __('marketing_campaigns.status_unconfigured') }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 border-t border-slate-100 pt-3">
                    Integrasi TikTok Events API untuk sinkronisasi sinyal konversi dan pelacakan click ID secara server-side.
                </p>
            </div>
        </div>
    </div>

    {{-- Ringkasan Biaya Iklan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between h-28">
            <span class="text-xs text-slate-500 font-medium">{{ __('marketing_campaigns.stat_total_ad_cost') }}</span>
            <div class="text-2xl font-bold text-slate-900">
                Rp {{ number_format($totalBiaya, 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between h-28">
            <span class="text-xs text-slate-500 font-medium">{{ __('marketing_campaigns.stat_total_clicks') }}</span>
            <div class="text-2xl font-bold text-slate-900">
                {{ number_format($totalKlik, 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between h-28">
            <span class="text-xs text-slate-500 font-medium">{{ __('marketing_campaigns.stat_total_impressions') }}</span>
            <div class="text-2xl font-bold text-slate-900">
                {{ number_format($totalImpresi, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Biaya Iklan Harian --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-900 text-base">{{ __('marketing_campaigns.ad_cost_history') }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">Catatan pengeluaran iklan harian yang tersinkronisasi untuk analisis performa.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">{{ __('marketing_campaigns.date_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.platform_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.ad_campaign_col') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_campaigns.cost_col') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_campaigns.impressions_col') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_campaigns.clicks_col') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_campaigns.cpl_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.internal_campaign_col') }}</th>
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
                            <td class="py-3 px-4 text-right font-semibold text-slate-900">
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
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                {{ __('marketing_campaigns.empty_ad_costs') }}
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
