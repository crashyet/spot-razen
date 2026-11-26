@extends('layouts.dashboard')

@section('title', 'Dashboard Staf Riset dan Data - Smart Service')
@section('header-title', 'Dashboard Staf Riset dan Data')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header halaman tanpa pembungkus card --}}
    <div class="pt-1 pb-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Dashboard Staf Riset dan Data
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none leading-normal">
                Pusat riset profil calon klien, pembersihan duplikasi, dan segmentasi prospek.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('staf_riset_data.lead.index') }}"
                class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg shadow-xs transition-colors"
            >
                Kelola Basis Data Prospek
            </a>
        </div>
    </div>

    {{-- Ringkasan Operasional: 4 Indikator Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        {{-- Total Prospek Dapat Diakses --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Prospek</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($totalProspek, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400">Terdaftar Aktif</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                Dari {{ $assignedBrands->count() }} unit merek yang dialokasikan
            </div>
        </div>

        {{-- Butuh Kelengkapan Data --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Perlu Dilengkapi</span>
                @if ($prospekPerluDilengkapi > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        Perlu Tindakan
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($prospekPerluDilengkapi, 0, ',', '.') }}</span>
                <span class="text-xs text-amber-600 font-medium">Kontak / Lokasi</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                Prospek dengan data belum lengkap
            </div>
        </div>

        {{-- Kandidat Duplikat Menunggu --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kandidat Duplikat</span>
                @if ($duplikatMenunggu > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        {{ $duplikatMenunggu }} Menunggu
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($duplikatMenunggu, 0, ',', '.') }}</span>
                <span class="text-xs text-slate-400">Pasangan Kontak</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                <a href="{{ route('staf_riset_data.duplikat.index') }}" class="text-[#1D2F8C] hover:underline font-medium">
                    Periksa deteksi duplikat
                </a>
            </div>
        </div>

        {{-- Dokumen Riset Diproses --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Riset Diproses</span>
                @if ($risetMenungguReview > 0)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                        {{ $risetMenungguReview }} Menunggu Review
                    </span>
                @endif
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($risetDiproses, 0, ',', '.') }}</span>
                <span class="text-xs text-blue-600 font-medium">Draf & Diajukan</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
                {{ $totalSegmen }} segmen prospek terhubung
            </div>
        </div>
    </div>

    {{-- Grid Dua Kolom: Pekerjaan yang Perlu Ditangani --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Kolom 1: Prospek yang Membutuhkan Kelengkapan Data / Tindakan --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Prospek Butuh Kelengkapan Data</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Daftar kontak prospek yang perlu diperiksa dan dilengkapi atributnya</p>
                </div>
                <a
                    href="{{ route('staf_riset_data.lead.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($prospekPerluTindakan as $lead)
                    <div class="p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900 truncate">{{ $lead->nama }}</span>
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $lead->brand?->nama ?? '—' }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                {{ $lead->business?->nama ? 'Perusahaan: ' . $lead->business->nama : 'Lokasi: ' . ($lead->kota ?: 'Kota belum terisi') }}
                                • Telepon: {{ $lead->telepon ?: 'Belum ada nomor' }}
                            </div>
                        </div>
                        <a
                            href="{{ route('staf_riset_data.lead.show', $lead->id_publik) }}"
                            class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors shrink-0"
                        >
                            Lengkapi
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Seluruh data prospek sudah lengkap dan terisi dengan baik.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Kandidat Duplikat yang Perlu Ditinjau --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Kandidat Duplikat Perlu Ditinjau</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pasangan data prospek dengan kemiripan kontak yang terdeteksi sistem</p>
                </div>
                <a
                    href="{{ route('staf_riset_data.duplikat.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-slate-100 flex-1">
                @forelse ($duplikatPerluTinjau as $dup)
                    <div class="p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900 truncate">
                                    {{ $dup->lead?->nama ?? 'Prospek A' }}
                                </span>
                                <span class="text-xs text-slate-400">↔</span>
                                <span class="font-bold text-xs text-slate-900 truncate">
                                    {{ $dup->duplicateLead?->nama ?? 'Prospek B' }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5">
                                Merek: {{ $dup->brand?->nama ?? '—' }} • Skor Kemiripan: <span class="font-semibold text-rose-600">{{ $dup->similarity_score ?? $dup->skor_kemiripan ?? 0 }}%</span>
                            </div>
                        </div>
                        <a
                            href="{{ route('staf_riset_data.duplikat.index') }}"
                            class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-colors shrink-0"
                        >
                            Tinjau
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Tidak ada kandidat duplikat yang menunggu peninjauan saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Aktivitas Riset Prospek Terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Aktivitas Riset Prospek Terbaru</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Dokumen intelijen dan profiling prospek yang baru dikerjakan</p>
            </div>
            <a
                href="{{ route('staf_riset_data.riset.index') }}"
                class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0"
            >
                Buka Seluruh Riset
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-900">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Dokumen Riset</th>
                        <th class="px-4 py-3">Nama Prospek</th>
                        <th class="px-4 py-3">Brand</th>
                        <th class="px-4 py-3 text-center">Skor Kecocokan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($risetTerbaru as $r)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3 font-medium text-slate-900">
                                <span class="font-bold text-[#1D2F8C]">{{ $r->nomor_riset ?? $r->research_number }}</span>
                                <div class="text-[10px] text-slate-400">{{ $r->template?->nama ?? 'Template Standar' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $r->lead?->nama ?? '—' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $r->lead?->business?->nama ?? 'Perorangan / Mandiri' }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $r->brand?->nama ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($r->skor_kecocokan !== null)
                                    <span class="font-bold text-slate-900">{{ number_format($r->skor_kecocokan, 0) }}/100</span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($r->status === 'approved')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                @elseif ($r->status === 'submitted')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                                        Menunggu Review
                                    </span>
                                @elseif ($r->status === 'draft')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Draf
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ ucfirst((string) $r->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center justify-center">
                                    <a
                                        href="{{ route('staf_riset_data.riset.show', $r->id) }}"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-400">
                                Belum ada dokumen riset prospek yang dicatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
