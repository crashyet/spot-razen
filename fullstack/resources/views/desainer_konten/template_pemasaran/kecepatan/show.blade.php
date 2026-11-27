@extends('layouts.dashboard')

@section('title', 'Laporan Kecepatan Mobile — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Laporan Kecepatan Mobile')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    {{-- Header Modul --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
        <div>
            <div class="flex items-center gap-2 mb-1 text-xs text-[#64748B]">
                <a href="{{ route('desainer_konten.template_pemasaran.show', $template) }}" class="hover:text-[#1D2F8C] transition-colors font-medium">
                    Detail Template
                </a>
                <span class="text-[#CBD5E1]">/</span>
                <span class="font-semibold text-[#0F172A] truncate max-w-xs sm:max-w-md">Laporan Kecepatan Mobile</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Audit Kecepatan Mobile & LCP
            </h1>
            <p class="mt-0.5 text-xs sm:text-sm text-[#64748B]">
                Pengukuran Largest Contentful Paint (LCP) pada simulasi jaringan seluler uji 4G (Target: &lt; 2,5 detik).
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a
                href="{{ route('desainer_konten.template_pemasaran.show', $template) }}"
                class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                Kembali
            </a>
            <form action="{{ route('desainer_konten.template_pemasaran.kecepatan.measure', $template) }}" method="POST" class="inline-flex">
                @csrf
                <button
                    type="submit"
                    class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs whitespace-nowrap cursor-pointer"
                >
                    Uji Ulang Kecepatan
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('pesan_sukses'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif

    @php
        $isValidMeasurement = $report && $report->status !== 'belum_terukur' && $report->waktu_lcp !== null && $report->skor_kecepatan !== null;
    @endphp

    {{-- Kartu Ringkasan Metrik Core Web Vitals (4 Kolom Proporsional) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- 1. Skor Kecepatan Mobile --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1.5">
                    Skor Kecepatan Mobile
                </span>
                <div class="flex items-baseline gap-1.5 min-h-[38px]">
                    @if($isValidMeasurement)
                        <span class="text-3xl font-extrabold {{ $report->skor_kecepatan >= 90 ? 'text-emerald-600' : ($report->skor_kecepatan >= 50 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $report->skor_kecepatan }}
                        </span>
                        <span class="text-xs text-[#64748B]">/ 100</span>
                    @else
                        <span class="text-xl sm:text-2xl font-bold text-slate-500">Belum Diukur</span>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-[#64748B] mt-2 pt-2 border-t border-[#E2E8F0] truncate">
                Metode: {{ $report->metode_pengukuran ?? 'Chrome Headless' }}
            </p>
        </div>

        {{-- 2. Largest Contentful Paint (LCP) --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">
                        Largest Contentful Paint
                    </span>
                    @if($isValidMeasurement)
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $report->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $report->apakahLolosLcp() ? 'Lolos (< 2,5s)' : 'Melebihi Batas' }}
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                            Belum Diukur
                        </span>
                    @endif
                </div>
                <div class="flex items-baseline gap-1.5 min-h-[38px]">
                    @if($isValidMeasurement)
                        <span class="text-3xl font-extrabold {{ $report->apakahLolosLcp() ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ number_format($report->waktu_lcp, 2) }}
                        </span>
                        <span class="text-xs text-[#64748B]">detik</span>
                    @else
                        <span class="text-xl sm:text-2xl font-bold text-slate-500">Belum Diukur</span>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-[#64748B] mt-2 pt-2 border-t border-[#E2E8F0]">
                Target: &lt; 2,50 detik
            </p>
        </div>

        {{-- 3. First Contentful Paint (FCP) --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1.5">
                    First Contentful Paint
                </span>
                <div class="flex items-baseline gap-1.5 min-h-[38px]">
                    @if($isValidMeasurement && $report->waktu_fcp !== null)
                        <span class="text-3xl font-extrabold text-[#0F172A]">
                            {{ number_format($report->waktu_fcp, 2) }}
                        </span>
                        <span class="text-xs text-[#64748B]">detik</span>
                    @else
                        <span class="text-xl sm:text-2xl font-bold text-slate-500">Belum Diukur</span>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-[#64748B] mt-2 pt-2 border-t border-[#E2E8F0] truncate">
                TTFB: {{ $isValidMeasurement && $report->waktu_ttfb !== null ? number_format($report->waktu_ttfb, 0) . ' ms' : 'Belum Diukur' }}
            </p>
        </div>

        {{-- 4. Total Bobot Payload --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1.5">
                    Total Bobot Payload
                </span>
                <div class="flex items-baseline gap-1.5 min-h-[38px]">
                    @if($isValidMeasurement && $report->total_ukuran_kb !== null)
                        <span class="text-3xl font-extrabold text-[#0F172A]">
                            {{ number_format($report->total_ukuran_kb, 1) }}
                        </span>
                        <span class="text-xs text-[#64748B]">KB</span>
                    @else
                        <span class="text-xl sm:text-2xl font-bold text-slate-500">Belum Diukur</span>
                    @endif
                </div>
            </div>
            <p class="text-[11px] text-[#64748B] mt-2 pt-2 border-t border-[#E2E8F0] truncate">
                Jaringan: {{ $report->jaringan_uji ?? 'Mobile 4G' }}
            </p>
        </div>
    </div>

    {{-- Kotak Status Pengujian / Peringatan Performa --}}
    @if(!$isValidMeasurement)
        <div class="bg-white border border-amber-200 rounded-xl p-5 shadow-xs space-y-2">
            <h3 class="text-xs sm:text-sm font-bold text-amber-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>Pengukuran Performa Belum Selesai</span>
            </h3>
            <p class="text-xs text-[#64748B] leading-relaxed">
                Pengujian performa browser nyata belum dapat diselesaikan atau URL kampanye publik belum aktif. Metrik Core Web Vitals (Skor, LCP, FCP, dan Payload) akan terbarui otomatis setelah pengujian berhasil dijalankan.
            </p>
            @if(!empty($report->peringatan) && count($report->peringatan) > 0)
                <div class="mt-2 p-3 bg-amber-50/60 rounded-lg border border-amber-200/70 text-xs text-amber-900 leading-relaxed">
                    {{ $report->peringatan[0] }}
                </div>
            @endif
        </div>
    @elseif(!$report->apakahLolosLcp())
        <div class="bg-white border border-rose-200 rounded-xl p-5 shadow-xs space-y-3">
            <h3 class="text-xs sm:text-sm font-bold text-rose-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>Catatan Peringatan: Waktu Muat di Atas Ambang Batas</span>
            </h3>
            <p class="text-xs text-rose-800 leading-relaxed">
                Waktu Largest Contentful Paint ({{ number_format($report->waktu_lcp, 2) }} detik) melampaui target maksimal 2,50 detik pada simulasi seluler 4G. Lakukan optimasi media dan pemuatan skrip untuk meningkatkan kecepatan halaman.
            </p>
            @if(!empty($report->peringatan) && count($report->peringatan) > 0)
                <ul class="space-y-1.5 text-xs text-rose-800">
                    @foreach($report->peringatan as $item)
                        <li class="p-2.5 bg-rose-50 rounded-lg border border-rose-100 flex items-start gap-2">
                            <span class="font-bold shrink-0">•</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @else
        <div class="bg-white border border-emerald-200 rounded-xl p-5 shadow-xs space-y-1.5">
            <h3 class="text-xs sm:text-sm font-bold text-emerald-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Performa Mobile Memenuhi Standar Target</span>
            </h3>
            <p class="text-xs text-emerald-800 leading-relaxed">
                Waktu muat LCP sebesar {{ number_format($report->waktu_lcp, 2) }} detik telah memenuhi kriteria kecepatan halaman seluler (&lt; 2,50 detik).
            </p>
        </div>
    @endif

    {{-- Checklist Audit Standar Performa Mobile-First --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 sm:p-6 shadow-xs space-y-4">
        <div>
            <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Pemeriksaan Optimasi Komponen Mobile-First</h2>
            <p class="mt-0.5 text-xs text-[#64748B]">Pemeriksaan arsitektur kode dan implementasi komponen untuk memastikan kesiapan render layar seluler.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 text-xs">
            <div class="p-3.5 rounded-xl border {{ ($report->audit_rincian['mobile_first_layout'] ?? true) ? 'bg-emerald-50/40 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['mobile_first_layout'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>Desain Responsif Mobile-First</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">Tata letak dibangun dengan orientasi layar perangkat seluler, tipografi proporsional, dan penyesuaian breakpoint responsif Tailwind v4.</p>
            </div>
            <div class="p-3.5 rounded-xl border {{ ($report->audit_rincian['gambar_teroptimasi'] ?? true) ? 'bg-emerald-50/40 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['gambar_teroptimasi'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>Optimalisasi Gambar & Media Utama</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">Media hero menggunakan pemuatan prioritas (fetchpriority="high") dengan resolusi terkendali untuk mempercepat LCP.</p>
            </div>
            <div class="p-3.5 rounded-xl border {{ ($report->audit_rincian['pemuatan_malas_aktif'] ?? true) ? 'bg-emerald-50/40 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['pemuatan_malas_aktif'] ?? true) ? 'text-emerald-900' : 'text-amber-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>Pemuatan Malas (Lazy Loading)</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">Gambar di bawah lipatan (galeri foto dan ulasan testimoni) dimuat secara malas (loading="lazy" & decoding="async") agar tidak membebani render awal.</p>
            </div>
            <div class="p-3.5 rounded-xl border {{ ($report->audit_rincian['skrip_non_blocking'] ?? true) ? 'bg-emerald-50/40 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                <div class="flex items-center gap-2 font-bold {{ ($report->audit_rincian['skrip_non_blocking'] ?? true) ? 'text-emerald-900' : 'text-rose-900' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>Skrip Pelacakan Non-Blocking</span>
                </div>
                <p class="text-[#64748B] mt-1 leading-relaxed">Pelacak konversi dan piksel iklan dimuat dengan atribut defer/async serta DNS prefetch sehingga tidak memblokir jalur render kritis.</p>
            </div>
        </div>
    </div>

    {{-- Riwayat Pengujian Kecepatan --}}
    @if(isset($history) && $history->count() > 1)
        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">Riwayat Hasil Pengujian Kecepatan</h3>
            </div>
            <div class="divide-y divide-[#E2E8F0] text-xs">
                @foreach($history as $hist)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-[#1D2F8C]">v{{ $hist->versi }}</span>
                            @if($hist->status !== 'belum_terukur' && $hist->skor_kecepatan !== null)
                                <span class="font-bold text-[#0F172A]">Skor: {{ $hist->skor_kecepatan }}/100</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $hist->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    LCP: {{ number_format($hist->waktu_lcp, 2) }}s
                                </span>
                            @else
                                <span class="text-slate-500 font-medium">Belum Diukur</span>
                            @endif
                        </div>
                        <span class="text-[#64748B]">{{ $hist->created_at ? $hist->created_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
