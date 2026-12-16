@extends('layouts.dashboard')

@section('title', __('marketing_campaigns.broadcast_title') . ' - RazenFlow')
@section('header-title', __('marketing_campaigns.broadcast_title'))

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Header & Aksi Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                {{ __('marketing_campaigns.broadcast_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B] max-w-2xl">
                {{ __('marketing_campaigns.broadcast_desc') }}
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button
                type="button"
                data-modal-open="modal-tambah-broadcast"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-xs transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('marketing_campaigns.add_broadcast') }}</span>
            </button>
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm rounded-xl flex items-center gap-2.5">
            <svg class="w-4.5 h-4.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('info'))
        <div class="p-3.5 bg-blue-50 border border-blue-200 text-blue-800 text-xs sm:text-sm rounded-xl flex items-center gap-2.5">
            <svg class="w-4.5 h-4.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>{{ session('info') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm rounded-xl flex items-center gap-2.5">
            <svg class="w-4.5 h-4.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- 4 Kartu Metrik Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                    {{ __('marketing_campaigns.stat_total_broadcast') }}
                </span>
                <div class="mt-2 text-2xl font-bold text-[#0F172A]">{{ number_format($stats['total_kampanye']) }}</div>
            </div>
            <p class="text-[11px] text-[#94A3B8] mt-2">{{ __('marketing_campaigns.stat_total_broadcast_desc') }}</p>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                    {{ __('marketing_campaigns.stat_running') }}
                </span>
                <div class="mt-2 text-2xl font-bold text-[#0F172A]">{{ number_format($stats['aktif_berjalan']) }}</div>
            </div>
            <p class="text-[11px] text-[#94A3B8] mt-2">{{ __('marketing_campaigns.stat_running_desc') }}</p>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                    {{ __('marketing_campaigns.stat_sent') }}
                </span>
                <div class="mt-2 text-2xl font-bold text-[#0F172A]">{{ number_format($stats['total_terkirim']) }}</div>
            </div>
            <p class="text-[11px] text-[#94A3B8] mt-2">{{ __('marketing_campaigns.stat_sent_desc') }}</p>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                    {{ __('marketing_campaigns.stat_stopped') }}
                </span>
                <div class="mt-2 text-2xl font-bold text-[#0F172A]">
                    {{ number_format($stats['circuit_breaker']) }}
                </div>
            </div>
            <p class="text-[11px] text-[#94A3B8] mt-2">{{ __('marketing_campaigns.stat_stopped_desc') }}</p>
        </div>
    </div>

    {{-- Tabel Daftar Broadcast --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="font-bold text-[#0F172A] text-sm">{{ __('marketing_campaigns.broadcast_list') }}</h3>
            
            {{-- Filter Brand & Status --}}
            <form method="GET" class="grid grid-cols-1 sm:flex sm:items-center gap-2">
                <select name="brand_id" onchange="this.form.submit()" class="w-full sm:w-auto min-w-0 text-xs border border-[#CBD5E1] rounded-lg px-2.5 py-1.5 focus:ring-1 focus:ring-[#1D2F8C] bg-white text-[#0F172A]">
                    <option value="">{{ __('marketing_campaigns.all_brands') }}</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto min-w-0 text-xs border border-[#CBD5E1] rounded-lg px-2.5 py-1.5 focus:ring-1 focus:ring-[#1D2F8C] bg-white text-[#0F172A]">
                    <option value="">{{ __('marketing_campaigns.all_status') }}</option>
                    <option value="draf" {{ request('status') == 'draf' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_draft') }}</option>
                    <option value="terjadwal" {{ request('status') == 'terjadwal' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_scheduled') }}</option>
                    <option value="berjalan" {{ request('status') == 'berjalan' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_running') }}</option>
                    <option value="dijeda" {{ request('status') == 'dijeda' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_paused') }}</option>
                    <option value="dihentikan_circuit_breaker" {{ request('status') == 'dihentikan_circuit_breaker' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_stopped') }}</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>{{ __('marketing_campaigns.status_broadcast_completed') }}</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A]">
                <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] uppercase tracking-wider text-[11px] font-bold">
                    <tr>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.broadcast_name_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.target_segment_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.delivery_settings_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.progress_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.failure_rate_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.status_col') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('marketing_campaigns.actions_col') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($campaigns as $c)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 font-medium text-[#0F172A]">
                                <a href="{{ route('manajer_pemasaran.broadcast.show', $c) }}" class="text-[#1D2F8C] hover:underline font-semibold block">
                                    {{ $c->nama }}
                                </a>
                                <span class="text-[11px] text-[#64748B]">
                                    Brand: {{ $c->brand?->nama ?? '—' }} &bull; Kanal: {{ strtoupper($c->kanal) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-[#475569]">
                                {{ $c->segment?->nama ?? __('marketing_campaigns.all_brand_prospects') }}
                            </td>
                            <td class="py-3 px-4 text-[#475569]">
                                <div>{{ __('marketing_campaigns.messages_per_day', ['count' => $c->kuota_harian]) }}</div>
                                <div class="text-[11px] text-[#94A3B8]">{{ __('marketing_campaigns.delay_seconds', ['min' => $c->jeda_min_detik, 'max' => $c->jeda_maks_detik]) }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#0F172A]">{{ $c->total_terkirim }} / {{ $c->total_lolos_filter }}</div>
                                <div class="text-[11px] text-[#94A3B8]">Target: {{ $c->total_target }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $failRate = $c->tingkat_kegagalan;
                                @endphp
                                <span class="font-semibold {{ $failRate > $c->ambang_gagal_persen ? 'text-rose-600' : ($failRate > 1.5 ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ $failRate }}%
                                </span>
                                <span class="text-[11px] text-[#94A3B8] block">Maks: {{ $c->ambang_gagal_persen }}%</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($c->status === 'berjalan')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 mr-1 bg-emerald-500 rounded-full animate-pulse"></span>
                                        {{ __('marketing_campaigns.status_broadcast_running') }}
                                    </span>
                                @elseif($c->status === 'terjadwal')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ __('marketing_campaigns.status_broadcast_scheduled') }}
                                    </span>
                                @elseif($c->status === 'draf')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                                        {{ __('marketing_campaigns.status_broadcast_draft') }}
                                    </span>
                                @elseif($c->status === 'dijeda')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ __('marketing_campaigns.status_broadcast_paused') }}
                                    </span>
                                @elseif($c->status === 'dihentikan_circuit_breaker')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        {{ __('marketing_campaigns.status_broadcast_stopped') }}
                                    </span>
                                @elseif($c->status === 'selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-[#475569] border border-slate-200">
                                        {{ __('marketing_campaigns.status_broadcast_completed') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('manajer_pemasaran.broadcast.show', $c) }}" class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
                                        {{ __('marketing_campaigns.detail_and_audit') }}
                                    </a>

                                    @if($c->status === 'berjalan' || $c->status === 'dijeda' || $c->status === 'dihentikan_circuit_breaker')
                                        <form action="{{ route('manajer_pemasaran.broadcast.toggle-pause', $c) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 text-xs font-semibold rounded-lg transition-colors cursor-pointer {{ $c->status === 'berjalan' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' }}">
                                                {{ $c->status === 'berjalan' ? __('marketing_campaigns.pause') : __('marketing_campaigns.resume') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-[#64748B]">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <p class="font-bold text-[#0F172A] text-sm">{{ __('marketing_campaigns.empty_broadcast') }}</p>
                                    <p class="text-xs text-[#64748B]">{{ __('marketing_campaigns.empty_broadcast_desc') }}</p>
                                    <div class="pt-2">
                                        <button
                                            type="button"
                                            data-modal-open="modal-tambah-broadcast"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
                                        >
                                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            <span>{{ __('marketing_campaigns.add_broadcast') }}</span>
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="p-3 border-t border-[#E2E8F0]">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Kampanye Broadcast --}}
    @include('manajer_pemasaran.broadcast.partials.modal')
</div>
@endsection
