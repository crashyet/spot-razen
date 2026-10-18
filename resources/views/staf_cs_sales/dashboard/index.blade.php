@extends('layouts.dashboard')

@section('title', 'Dashboard Staf CS & Sales - Smart Service')
@section('header-title', 'Dashboard Staf CS & Sales')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header halaman tanpa pembungkus card --}}
    <div class="pt-1 pb-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Dashboard Staf CS & Sales
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl leading-normal">
                Pusat penanganan cepat prospek masuk, kepatuhan batas waktu SLA respons pertama, dan pengawalan proposal penjualan aktif.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('staf_cs_sales.tahapan_penjualan.index') }}"
                class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg shadow-xs transition-colors"
            >
                Buka Tahapan Penjualan
            </a>
        </div>
    </div>

    {{-- Ringkasan Pekerjaan CS & Sales: 4 Indikator Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        {{-- Prospek Ditugaskan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Prospek Ditugaskan</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($prospekDitugaskan, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400">Total Kontak</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                Alokasi penanganan aktif Anda
            </div>
        </div>

        {{-- Menunggu Respons Pertama --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Menunggu Respons</span>
                @if ($prospekMenungguRespons > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        {{ $prospekMenungguRespons }} Perlu Respons
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($prospekMenungguRespons, 0, ',', '.') }}</span>
                <span class="text-xs text-amber-600 font-medium">Belum Dihubungi</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                Membutuhkan sapaan awal staf
            </div>
        </div>

        {{-- Terlambat SLA --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Terlambat SLA</span>
                @if ($prospekTerlambatSla > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        Peringatan
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($prospekTerlambatSla, 0, ',', '.') }}</span>
                <span class="text-xs text-rose-600 font-medium">> 120 Menit</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                Melewati batas waktu respons pertama
            </div>
        </div>

        {{-- Proposal Aktif --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Proposal Aktif</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($proposalAktifCount, 0, ',', '.') }}</span>
                <span class="text-xs text-blue-600 font-medium">Dalam Proses</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                <a href="{{ route('staf_cs_sales.proposal.index') }}" class="text-[#1D2F8C] hover:underline font-medium">
                    Lihat proposal penawaran
                </a>
            </div>
        </div>
    </div>

    {{-- Prioritas Penanganan Prospek & Proposal Solusi --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Kolom 1: Prioritas Penanganan Prospek Masuk --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Prioritas Penanganan Prospek</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Daftar prospek yang paling membutuhkan respons pertama atau tindak lanjut</p>
                </div>
                <a
                    href="{{ route('staf_cs_sales.komunikasi.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0"
                >
                    Catat Interaksi
                </a>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($prospekPrioritas as $lead)
                    <div class="p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900 truncate">{{ $lead->nama }}</span>
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $lead->brand?->nama ?? '—' }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                Telepon: <span class="font-mono text-slate-700">{{ $lead->telepon ?: '—' }}</span>
                                • Ditugaskan: {{ $lead->waktu_ditugaskan ? $lead->waktu_ditugaskan->diffForHumans() : 'Baru' }}
                            </div>
                            <div class="mt-1 flex items-center gap-2">
                                @if ($lead->status_sla === 'terlambat')
                                    <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Terlambat SLA
                                    </span>
                                @elseif ($lead->waktu_respons_pertama === null)
                                    <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu Respons
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Tepat Waktu
                                    </span>
                                @endif
                            </div>
                        </div>
                        <a
                            href="{{ route('staf_cs_sales.komunikasi.index', ['search' => $lead->nama]) }}"
                            class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors shrink-0"
                        >
                            Hubungi
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Tidak ada antrean prospek mendesak yang menunggu respons saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Proposal Solusi Perlu Tindak Lanjut --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Proposal Perlu Tindak Lanjut</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Dokumen penawaran solusi aktif yang sedang berjalan ke prospek</p>
                </div>
                <a
                    href="{{ route('staf_cs_sales.proposal.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($proposalTindakLanjut as $prop)
                    <div class="p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900 truncate">{{ $prop->nomor_proposal ?? $prop->proposal_number }}</span>
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $prop->brand?->nama ?? '—' }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                Prospek: <span class="font-medium text-slate-800">{{ $prop->lead?->nama ?? '—' }}</span>
                                • Nilai: <span class="font-semibold text-slate-900">Rp {{ number_format($prop->total_anggaran ?? $prop->total_amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-blue-50 text-[#1D2F8C] border border-blue-200">
                                    {{ ucfirst((string) $prop->status) }}
                                </span>
                            </div>
                        </div>
                        <a
                            href="{{ route('staf_cs_sales.proposal.show', $prop->id) }}"
                            class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors shrink-0"
                        >
                            Detail
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Belum ada proposal solusi yang sedang berjalan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Ringkasan Tahapan Penjualan (Pipeline Progress Ringkas) --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Ringkasan Tahapan Penjualan</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Sebaran prospek aktif yang Anda tangani pada setiap tahapan transaksi
                </p>
            </div>
            <a
                href="{{ route('staf_cs_sales.tahapan_penjualan.index') }}"
                class="inline-flex items-center text-xs font-semibold text-[#1D2F8C] hover:underline"
            >
                Kelola Papan Tahapan
            </a>
        </div>

        @if ($tahapanRingkasan->isNotEmpty())
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($tahapanRingkasan as $tahap)
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/70">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $tahap->warna ?? '#1D2F8C' }};"></span>
                            <span class="text-xs font-semibold text-slate-800 truncate">{{ $tahap->nama }}</span>
                        </div>
                        <div class="text-lg font-bold text-slate-900 mt-1">
                            {{ $tahap->prospek_count }} <span class="text-[10px] font-normal text-slate-500">prospek</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-6 text-xs text-slate-400">
                Tahapan penjualan belum dikonfigurasi untuk produk pada merek Anda.
            </div>
        @endif
    </div>

</div>
@endsection
