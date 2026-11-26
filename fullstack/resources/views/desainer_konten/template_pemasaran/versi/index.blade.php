@extends('layouts.dashboard')

@section('title', 'Riwayat Versi — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Riwayat Versi Template')

@section('content')
<div class="space-y-6">
    {{-- Header Halaman Riwayat Versi --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C]">
                    Detail Template
                </a>
                <span class="text-xs text-[#94A3B8]">/</span>
                <span class="text-xs font-medium text-[#1D2F8C]">Riwayat Versi</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Riwayat Versi Template</h1>
            <p class="text-sm text-[#64748B] mt-1">Daftar snapshot historis untuk template <strong>{{ $template->judul }}</strong>.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Template --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block">Merek</span>
                <span class="font-semibold text-[#0F172A]">{{ $template->merek->nama_merek ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Kategori</span>
                <span class="font-semibold text-[#0F172A]">{{ ucfirst(str_replace('_', ' ', $template->kategori)) }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Versi Aktif Saat Ini</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                    v{{ $template->versi_aktif }}
                </span>
            </div>
            <div>
                <span class="text-[#64748B] block">Total Revisi Tersimpan</span>
                <span class="font-semibold text-[#0F172A]">{{ $versions->count() }} snapshot</span>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Versi --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
            <h2 class="text-sm font-bold text-[#0F172A]">Daftar Snapshot Versi (Terbaru di Atas)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A]">
                <thead class="bg-slate-50 border-b border-[#E2E8F0] text-[#64748B] font-semibold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-6 py-3">Versi</th>
                        <th class="px-6 py-3">Tajuk Utama Snapshot</th>
                        <th class="px-6 py-3">Pembuat Revisi</th>
                        <th class="px-6 py-3">Catatan Perubahan</th>
                        <th class="px-6 py-3">Waktu Penyimpanan</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($versions as $ver)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-bold text-[#1D2F8C]">
                                v{{ $ver->nomor_versi }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-[#0F172A] block max-w-xs truncate" title="{{ $ver->snapshot_konten['tajuk_utama'] ?? '-' }}">
                                    {{ $ver->snapshot_konten['tajuk_utama'] ?? 'Tanpa Tajuk' }}
                                </span>
                                @if(!empty($ver->snapshot_konten['susunan_blok']))
                                    <span class="text-[11px] text-[#64748B]">
                                        {{ count($ver->snapshot_konten['susunan_blok']) }} blok konten
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-[#64748B]">
                                {{ $ver->pembuatRevisi->nama_lengkap ?? $ver->pembuatRevisi->name ?? 'Sistem' }}
                            </td>
                            <td class="px-6 py-4 text-[#64748B] max-w-xs truncate" title="{{ $ver->catatan_perubahan }}">
                                {{ $ver->catatan_perubahan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-[#64748B] whitespace-nowrap">
                                {{ $ver->created_at ? $ver->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($ver->nomor_versi == $template->versi_aktif)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Versi Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-600">
                                        Arsip Historis
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('desainer_konten.template_pemasaran.versi.show', [$template, $ver->id]) }}" class="px-2.5 py-1 text-xs font-semibold rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe7ff] transition">
                                        Lihat Snapshot
                                    </a>
                                    @if($ver->nomor_versi != $template->versi_aktif)
                                        <form action="{{ route('desainer_konten.template_pemasaran.versi.restore', [$template, $ver->id]) }}" method="POST" class="inline" data-confirm="Apakah Anda yakin ingin memulihkan versi {{ $ver->nomor_versi }}? Tindakan ini akan membuat versi baru v{{ $template->versi_aktif + 1 }} dengan isi snapshot tersebut tanpa menghapus histori.">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 text-xs font-semibold rounded bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#64748B]">
                                Belum ada riwayat versi yang tersimpan untuk template ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
