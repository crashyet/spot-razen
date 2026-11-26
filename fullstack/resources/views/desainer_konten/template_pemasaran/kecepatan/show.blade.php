@extends('layouts.dashboard')

@section('title', 'Laporan Kecepatan Mobile — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Laporan Kecepatan Mobile (LP-10)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    {{-- Header Modul --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C]">
                    Detail Template
                </a>
                <span class="text-xs text-[#94A3B8]">/</span>
                <span class="text-xs font-medium text-[#1D2F8C]">Laporan Kecepatan LP-10</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Audit Kecepatan Mobile & LCP</h1>
            <p class="text-sm text-[#64748B] mt-1">
                Pengukuran Largest Contentful Paint (LCP) pada simulasi jaringan seluler uji 4G (Target SRS: &lt; 2,5 detik).
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
            <form action="{{ route('desainer_konten.template_pemasaran.kecepatan.measure', $template) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#15236b] transition cursor-pointer shadow-xs">
                    Uji Ulang Kecepatan
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('pesan_sukses'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif

    {{-- Kartu Ringkasan Metrik Core Web Vitals --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Skor Kecepatan --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1">Skor Kecepatan Mobile</span>
            <div class="flex items-baseline gap-2">
                @if($report->skor_kecepatan !== null)
                    <span class="text-3xl font-extrabold {{ $report->skor_kecepatan >= 90 ? 'text-emerald-600' : ($report->skor_kecepatan >= 50 ? 'text-amber-600' : 'text-rose-600') }}">
                        {{ $report->skor_kecepatan }}
                    </span>
                    <span class="text-xs text-[#64748B]">/ 100</span>
                @else
                    <span class="text-2xl font-bold text-[#64748B]">Belum Terukur</span>
                @endif
            </div>
            <p class="text-[11px] text-[#64748B] mt-2">Metode: {{ $report->metode_pengukuran ?? 'Chrome Headless' }}</p>
        </div>

        {{-- Largest Contentful Paint (LCP) --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Largest Contentful Paint</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $report->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700' : ($report->status === 'belum_terukur' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-rose-700') }}">
                    {{ $report->apakahLolosLcp() ? 'Lolos SRS (< 2,5s)' : ($report->status === 'belum_terukur' ? 'Belum Diuji' : 'Melebihi Batas') }}
                </span>
            </div>
            <div class="flex items-baseline gap-1">
                @if($report->waktu_lcp !== null)
                    <span class="text-3xl font-extrabold {{ $report->apakahLolosLcp() ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ number_format($report->waktu_lcp, 2) }}
                    </span>
                    <span class="text-xs text-[#64748B]">detik</span>
                @else
                    <span class="text-2xl font-bold text-[#64748B]">-</span>
                @endif
            </div>
            <p class="text-[11px] text-[#64748B] mt-2">Target SRS: &lt; 2,50 detik</p>
        </div>

        {{-- First Contentful Paint (FCP) --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1">First Contentful Paint</span>
            <div class="flex items-baseline gap-1">
                @if($report->waktu_fcp !== null)
                    <span class="text-3xl font-extrabold text-[#0F172A]">{{ number_format($report->waktu_fcp, 2) }}</span>
                    <span class="text-xs text-[#64748B]">detik</span>
                @else
                    <span class="text-2xl font-bold text-[#64748B]">-</span>
                @endif
            </div>
            <p class="text-[11px] text-[#64748B] mt-2">TTFB: {{ $report->waktu_ttfb !== null ? number_format($report->waktu_ttfb, 0) . ' ms' : '-' }}</p>
        </div>

        {{-- Total Bobot Halaman --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1">Total Bobot Payload</span>
            <div class="flex items-baseline gap-1">
                @if($report->total_ukuran_kb !== null)
                    <span class="text-3xl font-extrabold text-[#0F172A]">{{ number_format($report->total_ukuran_kb, 1) }}</span>
                    <span class="text-xs text-[#64748B]">KB</span>
                @else
                    <span class="text-2xl font-bold text-[#64748B]">-</span>
                @endif
            </div>
            <p class="text-[11px] text-[#64748B] mt-2">URL: {{ Str::limit($report->url_diuji ?? '-', 35) }}</p>
        </div>
    </div>

    {{-- Checklist Audit Standar Performa Mobile-First (LP-10) --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">
            Pemeriksaan Optimasi Komponen Mobile-First (LP-10)
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-xl border {{ ($report->audit_rincian['mobile_first_layout'] ?? true) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['mobile_first_layout'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Desain Responsif Mobile-First</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">
                    Tata letak dibangun dengan orientasi layar perangkat seluler, tipografi proporsional, dan penyesuaian breakpoint responsif Tailwind v4.
                </p>
            </div>

            <div class="p-4 rounded-xl border {{ ($report->audit_rincian['gambar_teroptimasi'] ?? true) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['gambar_teroptimasi'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Optimalisasi Gambar & Media Utama</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">
                    Media hero menggunakan pemuatan prioritas (fetchpriority="high") dengan resolusi terkendali untuk mempercepat LCP.
                </p>
            </div>

            <div class="p-4 rounded-xl border {{ ($report->audit_rincian['pemuatan_malas_aktif'] ?? true) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['pemuatan_malas_aktif'] ?? true) ? 'text-emerald-900' : 'text-amber-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Pemuatan Malas (Lazy Loading)</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">
                    Gambar di bawah lipatan (galeri foto dan ulasan testimoni) dimuat secara malas (loading="lazy" & decoding="async") agar tidak membebani render awal.
                </p>
            </div>

            <div class="p-4 rounded-xl border {{ ($report->audit_rincian['skrip_non_blocking'] ?? true) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['skrip_non_blocking'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Skrip Pelacakan Non-Blocking</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">
                    Pelacak konversi dan piksel iklan dimuat dengan atribut defer/async serta DNS prefetch sehingga tidak memblokir jalur render kritis.
                </p>
            </div>
        </div>
    </div>

    {{-- Kotak Peringatan & Rekomendasi Perbaikan --}}
    @if(!empty($report->peringatan) && count($report->peringatan) > 0)
        <div class="bg-white border border-rose-200 rounded-xl p-5 shadow-xs space-y-3">
            <h3 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <span>Catatan Peringatan Performa di Bawah Ambang Batas</span>
            </h3>
            <ul class="space-y-2 text-xs text-rose-800">
                @foreach($report->peringatan as $item)
                    <li class="flex items-start gap-2 p-3 bg-rose-50 rounded-lg border border-rose-100">
                        <span class="font-bold shrink-0">•</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Riwayat Pengujian Kecepatan --}}
    @if(isset($history) && $history->count() > 1)
        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
            <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Riwayat Hasil Pengujian Kecepatan</h3>
            </div>
            <div class="divide-y divide-[#E2E8F0] text-xs">
                @foreach($history as $hist)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-[#1D2F8C]">v{{ $hist->versi }}</span>
                            <span class="font-bold text-[#0F172A]">Skor: {{ $hist->skor_kecepatan }}/100</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $hist->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                LCP: {{ number_format($hist->waktu_lcp, 2) }}s
                            </span>
                        </div>
                        <span class="text-[#64748B]">{{ $hist->created_at ? $hist->created_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

