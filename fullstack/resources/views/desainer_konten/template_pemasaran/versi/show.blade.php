@extends('layouts.dashboard')

@section('title', 'Detail Snapshot v' . $version->nomor_versi . ' — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Detail Snapshot Versi')

@section('content')
<div class="space-y-6">
    {{-- Header Snapshot --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C]">
                    Detail Template
                </a>
                <span class="text-xs text-[#94A3B8]">/</span>
                <a href="{{ route('desainer_konten.template_pemasaran.versi.index', $template) }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C]">
                    Riwayat Versi
                </a>
                <span class="text-xs text-[#94A3B8]">/</span>
                <span class="text-xs font-medium text-[#1D2F8C]">Snapshot v{{ $version->nomor_versi }}</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Snapshot Versi {{ $version->nomor_versi }}</h1>
                @if($version->nomor_versi == $template->versi_aktif)
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Versi Aktif Saat Ini
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600">
                        Snapshot Arsip
                    </span>
                @endif
            </div>
            <p class="text-sm text-[#64748B] mt-1">Snapshot kondisi template saat revisi disimpan.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('desainer_konten.template_pemasaran.versi.index', $template) }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
            @if($version->nomor_versi != $template->versi_aktif)
                <form action="{{ route('desainer_konten.template_pemasaran.versi.restore', [$template, $version->id]) }}" method="POST" class="inline" data-confirm="Pulihkan versi {{ $version->nomor_versi }}? Versi aktif saat ini akan tetap tersimpan sebagai histori, dan snapshot ini akan dimuat sebagai versi {{ $template->versi_aktif + 1 }}.">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                        Pulihkan ke Versi Baru
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Metadata Snapshot --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block">Nomor Versi</span>
                <span class="font-bold text-[#0F172A] text-sm">v{{ $version->nomor_versi }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Pembuat Revisi</span>
                <span class="font-semibold text-[#0F172A]">{{ $version->pembuatRevisi->nama_lengkap ?? $version->pembuatRevisi->name ?? 'Sistem' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Waktu Tersimpan</span>
                <span class="font-semibold text-[#0F172A]">{{ $version->created_at ? $version->created_at->format('d M Y, H:i:s') : '-' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Catatan Perubahan</span>
                <span class="font-medium text-[#0F172A]">{{ $version->catatan_perubahan ?? 'Tidak ada catatan revisi.' }}</span>
            </div>
        </div>
    </div>

    {{-- Isi Snapshot Konten --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
            <h2 class="text-sm font-bold text-[#0F172A]">Isi Konten Snapshot</h2>
        </div>

        <div class="p-6 space-y-6">
            @php $konten = $version->snapshot_konten ?? []; @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Tajuk Utama (Headline)</label>
                    <div class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0] text-sm font-medium text-[#0F172A]">
                        {{ $konten['tajuk_utama'] ?? '-' }}
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Sub-tajuk (Sub-headline)</label>
                    <div class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0] text-sm text-[#0F172A]">
                        {{ $konten['sub_tajuk'] ?? '-' }}
                    </div>
                </div>
            </div>

            @if(!empty($konten['isi_konten']))
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">Isi / Salinan Teks</label>
                    <div class="p-4 bg-slate-50 rounded-lg border border-[#E2E8F0] text-xs font-mono whitespace-pre-wrap text-[#0F172A]">
                        {{ is_array($konten['isi_konten']) ? json_encode($konten['isi_konten'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $konten['isi_konten'] }}
                    </div>
                </div>
            @endif

            @if(!empty($konten['susunan_blok']) && is_array($konten['susunan_blok']))
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-2">Susunan Blok Konten Snapshot ({{ count($konten['susunan_blok']) }} Blok)</label>
                    <div class="space-y-3">
                        @foreach($konten['susunan_blok'] as $idx => $blok)
                            <div class="p-4 rounded-lg border border-[#E2E8F0] bg-slate-50/70">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded bg-[#1D2F8C] text-white flex items-center justify-center text-xs font-bold">{{ $idx + 1 }}</span>
                                        <span class="text-xs font-bold text-[#0F172A]">
                                            {{ match($blok['tipe'] ?? '') {
                                                'hero' => 'Sorotan Utama',
                                                'manfaat' => 'Manfaat Produk',
                                                'galeri' => 'Galeri',
                                                'testimoni' => 'Testimoni',
                                                'harga' => 'Daftar Harga',
                                                'faq' => 'Tanya Jawab',
                                                'hitung_mundur' => 'Hitung Mundur',
                                                'cta' => 'Tombol Ajakan',
                                                default => ucwords(str_replace('_', ' ', $blok['tipe'] ?? 'Blok')),
                                            } }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-[#64748B]">ID: {{ $blok['id'] ?? '-' }}</span>
                                </div>
                                @if(!empty($blok['judul']))
                                    <p class="text-xs font-semibold text-[#1D2F8C] mb-1">{{ $blok['judul'] }}</p>
                                @endif
                                @if(!empty($blok['deskripsi']))
                                    <p class="text-xs text-[#64748B] mb-2">{{ $blok['deskripsi'] }}</p>
                                @endif
                                @if(!empty($blok['tombol_teks']))
                                    <span class="inline-block px-2.5 py-1 rounded bg-[#1D2F8C] text-white text-[11px] font-medium">
                                        {{ $blok['tombol_teks'] }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
