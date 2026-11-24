@extends('layouts.dashboard')

@section('title', 'Broadcast WhatsApp & Warmup Engine - SPOT')
@section('header-title', 'Kampanye Broadcast (BC-03 & BC-08)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Header & Aksi Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Modul BC-03 & BC-08</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Broadcast Pesan Berpemanas (Warmup Engine)
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl">
                Pengiriman massal bertahap ke segmen prospek dengan jeda acak (15–45s), kepatuhan jam kerja, serta Circuit Breaker otomatis pencegah nomor terblokir.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                data-modal-open="modal-tambah-broadcast"
                class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg shadow-sm transition cursor-pointer"
            >
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Buat Kampanye Broadcast</span>
            </button>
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
    @if(session('info'))
        <div class="p-4 bg-blue-50 border border-blue-200 text-blue-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>{{ session('info') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Kartu Metrik Kesehatan & Ringkasan (BC-08) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Kampanye</span>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total_kampanye']) }}</div>
            <p class="text-xs text-slate-400 mt-1">Seluruh arsip broadcast</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Aktif Berjalan</span>
            <div class="mt-2 text-2xl font-bold text-blue-600">{{ number_format($stats['aktif_berjalan']) }}</div>
            <p class="text-xs text-slate-400 mt-1">Sedang diproses scheduler</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Terkirim</span>
            <div class="mt-2 text-2xl font-bold text-emerald-600">{{ number_format($stats['total_terkirim']) }}</div>
            <p class="text-xs text-slate-400 mt-1">Telah diverifikasi gateway</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Circuit Breaker</span>
            <div class="mt-2 text-2xl font-bold {{ $stats['circuit_breaker'] > 0 ? 'text-rose-600' : 'text-slate-900' }}">
                {{ number_format($stats['circuit_breaker']) }}
            </div>
            <p class="text-xs text-slate-400 mt-1">Kampanye dihentikan darurat</p>
        </div>
    </div>

    {{-- Tabel Daftar Kampanye Broadcast --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="font-bold text-slate-900 text-sm">Daftar Kampanye Broadcast</h3>
            
            {{-- Filter Brand --}}
            <form method="GET" class="flex items-center gap-2">
                <select name="brand_id" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-blue-600">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-blue-600">
                    <option value="">Semua Status</option>
                    <option value="draf" {{ request('status') == 'draf' ? 'selected' : '' }}>Draf</option>
                    <option value="terjadwal" {{ request('status') == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="berjalan" {{ request('status') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="dijeda" {{ request('status') == 'dijeda' ? 'selected' : '' }}>Dijeda</option>
                    <option value="dihentikan_circuit_breaker" {{ request('status') == 'dihentikan_circuit_breaker' ? 'selected' : '' }}>Circuit Breaker</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Kampanye & Brand</th>
                        <th class="py-3 px-4">Segmen Sasaran</th>
                        <th class="py-3 px-4">Pacing & Jeda</th>
                        <th class="py-3 px-4">Progres Kirim</th>
                        <th class="py-3 px-4">Tingkat Gagal (BC-08)</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($campaigns as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-medium text-slate-900">
                                <a href="{{ route('manajer_pemasaran.broadcast.show', $c) }}" class="text-blue-600 hover:underline font-semibold block">
                                    {{ $c->nama }}
                                </a>
                                <span class="text-[11px] text-slate-500">Merek: {{ $c->brand?->nama ?? '-' }} &bull; Kanal: {{ strtoupper($c->kanal) }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                {{ $c->segment?->nama ?? 'Semua Prospek Merek' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <div>{{ $c->kuota_harian }} pesan/hari</div>
                                <div class="text-[11px] text-slate-400">Jeda: {{ $c->jeda_min_detik }}s - {{ $c->jeda_maks_detik }}s</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="font-semibold text-slate-900">{{ $c->total_terkirim }} / {{ $c->total_lolos_filter }}</div>
                                </div>
                                <div class="text-[11px] text-slate-400">Total target: {{ $c->total_target }} (Ditolak: {{ $c->total_ditolak_filter }})</div>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $failRate = $c->tingkat_kegagalan;
                                @endphp
                                <span class="font-semibold {{ $failRate > $c->ambang_gagal_persen ? 'text-rose-600' : ($failRate > 1.5 ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ $failRate }}%
                                </span>
                                <span class="text-[11px] text-slate-400 block">Ambang: {{ $c->ambang_gagal_persen }}%</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($c->status === 'berjalan')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 mr-1 bg-emerald-500 rounded-full animate-pulse"></span> Berjalan
                                    </span>
                                @elseif($c->status === 'terjadwal')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">
                                        Terjadwal
                                    </span>
                                @elseif($c->status === 'draf')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-800">
                                        Draf
                                    </span>
                                @elseif($c->status === 'dijeda')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Dijeda
                                    </span>
                                @elseif($c->status === 'dihentikan_circuit_breaker')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">
                                        Circuit Breaker
                                    </span>
                                @elseif($c->status === 'selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('manajer_pemasaran.broadcast.show', $c) }}" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-800">
                                    Detail & Audit
                                </a>

                                @if($c->status === 'berjalan' || $c->status === 'dijeda' || $c->status === 'dihentikan_circuit_breaker')
                                    <form action="{{ route('manajer_pemasaran.broadcast.toggle-pause', $c) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold {{ $c->status === 'berjalan' ? 'text-amber-600 hover:text-amber-800' : 'text-emerald-600 hover:text-emerald-800' }}">
                                            {{ $c->status === 'berjalan' ? 'Jeda' : 'Lanjutkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Belum ada kampanye broadcast. Klik tombol "Buat Kampanye Broadcast" di atas untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Kampanye Broadcast --}}
    @include('manajer_pemasaran.broadcast.partials.modal')
</div>
@endsection
