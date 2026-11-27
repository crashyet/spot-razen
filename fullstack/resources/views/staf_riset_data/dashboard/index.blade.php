@extends('layouts.dashboard')

@section('title', 'Dashboard Staf Riset dan Data - Smart Service')
@section('header-title', 'Dashboard Staf Riset dan Data')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header Dashboard: Judul di Kiri, Tombol Aksi di Kanan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-0.5">
        <div class="space-y-1">
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Dashboard Staf Riset dan Data
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-normal">
                Pusat riset profil calon klien, pembersihan duplikasi, dan segmentasi prospek.
            </p>
        </div>
        <div class="shrink-0">
            <a
                href="{{ route('staf_riset_data.lead.index') }}"
                class="h-9 px-4 inline-flex items-center justify-center text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-xs transition-colors whitespace-nowrap"
            >
                Kelola Basis Data Prospek
            </a>
        </div>
    </div>

    {{-- Ringkasan Operasional: 4 Card Statistik Proporsional & Konsisten --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        {{-- Total Prospek --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-2">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Prospek</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($totalProspek, 0, ',', '.') }}</span>
                <span class="text-xs font-medium text-slate-500">Terdaftar Aktif</span>
            </div>
            <div class="text-[11px] text-slate-500 pt-0.5">
                Dari {{ $assignedBrands->count() }} unit merek yang dialokasikan
            </div>
        </div>

        {{-- Perlu Dilengkapi --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Perlu Dilengkapi</span>
                @if ($prospekPerluDilengkapi > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Perlu Tindakan
                    </span>
                @endif
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($prospekPerluDilengkapi, 0, ',', '.') }}</span>
                <span class="text-xs font-medium text-amber-700">Kontak / Lokasi</span>
            </div>
            <div class="text-[11px] text-slate-500 pt-0.5">
                Prospek dengan data belum lengkap
            </div>
        </div>

        {{-- Kandidat Duplikat --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kandidat Duplikat</span>
                @if ($duplikatMenunggu > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        {{ $duplikatMenunggu }} Menunggu
                    </span>
                @endif
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($duplikatMenunggu, 0, ',', '.') }}</span>
                <span class="text-xs font-medium text-slate-500">Pasangan Kontak</span>
            </div>
            <div class="text-[11px] text-slate-500 pt-0.5">
                <a href="{{ route('staf_riset_data.duplikat.index') }}" class="text-[#1D2F8C] hover:underline font-medium inline-flex items-center gap-1">
                    <span>Periksa deteksi duplikat</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Riset Diproses --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Riset Diproses</span>
                @if ($risetMenungguReview > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                        {{ $risetMenungguReview }} Review
                    </span>
                @endif
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ number_format($risetDiproses, 0, ',', '.') }}</span>
                <span class="text-xs font-medium text-slate-500">Draf & Diajukan</span>
            </div>
            <div class="text-[11px] text-slate-500 pt-0.5">
                {{ $totalSegmen }} segmen prospek terhubung
            </div>
        </div>
    </div>

    {{-- Grid Dua Kolom Proporsional: Prospek Butuh Kelengkapan (Lebar) & Kandidat Duplikat --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

        {{-- Kolom 1: Prospek Butuh Kelengkapan Data (Lebih Lebar ~58%) --}}
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 truncate">Prospek Butuh Kelengkapan Data</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">Daftar kontak prospek yang perlu diperiksa dan dilengkapi atributnya</p>
                </div>
                <a
                    href="{{ route('staf_riset_data.lead.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0 whitespace-nowrap"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($prospekPerluTindakan as $lead)
                    <div class="p-3 sm:p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-4 items-center">
                            {{-- Area Kiri: Nama di Baris Atas, Lokasi di Baris Bawah --}}
                            <div class="min-w-0 space-y-1">
                                <div class="h-5 flex items-center min-w-0">
                                    <span class="font-bold text-xs sm:text-sm text-slate-900 truncate leading-none">{{ $lead->nama }}</span>
                                </div>
                                <div class="text-[11px] text-slate-500 truncate leading-none">
                                    {{ $lead->business?->nama ? 'Perusahaan: ' . $lead->business->nama : 'Lokasi: ' . ($lead->kota ?: 'Kota belum terisi') }}
                                </div>
                            </div>

                            {{-- Area Tengah: Badge Brand di Baris Atas, Telepon di Baris Bawah (Tepi Kiri Sejajar) --}}
                            <div class="min-w-0 flex flex-col items-start space-y-1">
                                <span class="inline-flex items-center justify-center h-5 px-2 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 shrink-0 leading-none w-fit">
                                    {{ $lead->brand?->nama ?? '—' }}
                                </span>
                                <div class="text-[11px] text-slate-500 truncate leading-none">
                                    Telepon: {{ $lead->telepon ?: 'Belum ada nomor' }}
                                </div>
                            </div>
                        </div>
                        {{-- Tombol Aksi Lengkapi Sejajar Tengah di Kanan --}}
                        <a
                            href="{{ route('staf_riset_data.lead.show', $lead->id_publik) }}"
                            class="h-8 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors shrink-0 whitespace-nowrap"
                        >
                            Lengkapi
                        </a>
                    </div>
                @empty
                    <div class="p-5 text-center text-xs text-slate-400">
                        Seluruh data prospek sudah lengkap dan terisi dengan baik.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom 2: Kandidat Duplikat Perlu Ditinjau (Lebih Ringkas ~42%) --}}
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 truncate">Kandidat Duplikat Perlu Ditinjau</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">Pasangan data prospek dengan kemiripan kontak</p>
                </div>
                <a
                    href="{{ route('staf_riset_data.duplikat.index') }}"
                    class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0 whitespace-nowrap"
                >
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($duplikatPerluTinjau as $dup)
                    <div class="p-3 sm:p-3.5 hover:bg-slate-50/70 transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5 text-xs text-slate-900 truncate font-bold">
                                <span class="truncate">{{ $dup->lead?->nama ?? 'Prospek A' }}</span>
                                <span class="text-slate-400 font-normal shrink-0">↔</span>
                                <span class="truncate">{{ $dup->duplicateLead?->nama ?? 'Prospek B' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                Merek: {{ $dup->brand?->nama ?? '—' }} <span class="mx-1 text-slate-300">•</span> Skor: <span class="font-semibold text-slate-900">{{ $dup->similarity_score ?? $dup->skor_kemiripan ?? 0 }}%</span>
                            </div>
                        </div>
                        <a
                            href="{{ route('staf_riset_data.duplikat.index') }}"
                            class="h-7 px-3 inline-flex items-center justify-center text-xs font-semibold rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-colors shrink-0 whitespace-nowrap"
                        >
                            Tinjau
                        </a>
                    </div>
                @empty
                    <div class="p-5 text-center">
                        <p class="text-xs font-medium text-slate-600">Tidak ada kandidat duplikat menunggu</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Seluruh kontak calon klien terverifikasi unik.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Aktivitas Riset Prospek Terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Aktivitas Riset Prospek Terbaru</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Dokumen intelijen dan profiling prospek yang baru dikerjakan</p>
            </div>
            <a
                href="{{ route('staf_riset_data.riset.index') }}"
                class="text-xs font-semibold text-[#1D2F8C] hover:underline shrink-0 whitespace-nowrap"
            >
                Buka Seluruh Riset
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-900">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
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
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                @elseif ($r->status === 'submitted')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                                        Menunggu Review
                                    </span>
                                @elseif ($r->status === 'draft')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Draf
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ ucfirst((string) $r->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center">
                                    <a
                                        href="{{ route('staf_riset_data.riset.show', $r->id) }}"
                                        class="h-7 px-3 inline-flex items-center justify-center text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-7 text-center">
                                <p class="text-xs font-medium text-slate-600">Belum ada aktivitas riset prospek terbaru</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Dokumen intelijen dan profiling prospek yang baru dikerjakan akan ditampilkan di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
