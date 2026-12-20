@extends('layouts.dashboard')

@section('title', $template->judul . ' - Detail Template Pemasaran')
@section('header-title', 'Detail Template Pemasaran')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    @if(session('pesan_sukses'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif

    @if(session('pesan_error'))
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm font-semibold text-red-800">
            {{ session('pesan_error') }}
        </div>
    @endif

    {{-- Header Modul dengan Navigasi Terintegrasi --}}
    <div class="space-y-3 pb-3 border-b border-[#E2E8F0]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    {{ $template->judul }}
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                    Kategori: {{ ucwords(str_replace('_', ' ', $template->kategori)) }} | Versi Aktif: v{{ $template->versi }}
                </p>
            </div>
            <div>
                <a
                    href="{{ route('desainer_konten.template_pemasaran.index') }}"
                    class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
                >
                    Kembali
                </a>
            </div>
        </div>

        {{-- Kelompok Tab Navigasi Menu Sesuai Pola Tab Peninjauan Duplikat --}}
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-xs">
            <a
                href="{{ route('desainer_konten.template_pemasaran.preview', $template) }}"
                class="px-3 py-1.5 rounded-lg font-semibold transition-colors text-[#64748B] hover:text-[#1D2F8C] hover:bg-slate-100 whitespace-nowrap"
            >
                Pratinjau
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.versi.index', $template) }}"
                class="px-3 py-1.5 rounded-lg font-semibold transition-colors text-[#64748B] hover:text-[#1D2F8C] hover:bg-slate-100 whitespace-nowrap"
            >
                Riwayat Versi ({{ $template->versions->count() }})
            </a>

            <a
                href="{{ route('desainer_konten.kepatuhan_konten.show', $template) }}"
                class="px-3 py-1.5 rounded-lg font-semibold transition-colors text-[#64748B] hover:text-[#1D2F8C] hover:bg-slate-100 whitespace-nowrap"
            >
                Hasil Audit Klaim
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}"
                class="px-3 py-1.5 rounded-lg font-semibold transition-colors text-[#64748B] hover:text-[#1D2F8C] hover:bg-slate-100 whitespace-nowrap"
            >
                Uji Kecepatan
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.index', ['action' => 'edit', 'edit_id' => $template->id]) }}"
                class="px-3 py-1.5 rounded-lg font-semibold transition-colors text-[#64748B] hover:text-[#1D2F8C] hover:bg-slate-100 whitespace-nowrap"
            >
                Ubah Konten
            </a>

            @if($template->status === 'draft' || $template->status === 'revision_requested')
                <form method="POST" action="{{ route('desainer_konten.template_pemasaran.submit', $template) }}" class="inline-flex">
                    @csrf
                    <button
                        type="submit"
                        class="px-3.5 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors cursor-pointer shadow-xs whitespace-nowrap"
                    >
                        Ajukan Peninjauan
                    </button>
                </form>
            @endif

            @if($template->status === 'submitted')
                @can('approve', $template)
                    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.approve', $template) }}" class="inline-flex">
                        @csrf
                        <button
                            type="submit"
                            class="px-3.5 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors cursor-pointer shadow-xs whitespace-nowrap"
                        >
                            Setujui Template
                        </button>
                    </form>
                @endcan
            @endif

            @if($template->status === 'approved')
                @can('publish', $template)
                    @if($template->status_kepatuhan === 'flagged')
                        <button
                            type="button"
                            disabled
                            title="Publikasi diblokir karena ada pelanggaran klaim/kebijakan iklan"
                            class="px-3.5 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-rose-700 bg-rose-50 border border-rose-200 cursor-not-allowed shadow-2xs whitespace-nowrap"
                        >
                            Publikasi Terkunci
                        </button>
                    @else
                        <form method="POST" action="{{ route('desainer_konten.template_pemasaran.publish', $template) }}" class="inline-flex">
                            @csrf
                            <button
                                type="submit"
                                class="px-3.5 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors cursor-pointer shadow-xs whitespace-nowrap"
                            >
                                Terbitkan Halaman
                            </button>
                        </form>
                    @endif
                @endcan
            @endif

            @if($template->status === 'published' && in_array($template->status_kepatuhan, ['passed', 'exception_granted'], true))
                <a
                    href="{{ route('kampanye.publik', ['slug' => $template->slug, 'from' => 'detail']) }}"
                    target="_blank"
                    class="px-3.5 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors shadow-xs whitespace-nowrap"
                >
                    Buka Halaman Publik ↗
                </a>
                @can('unpublish', $template)
                    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.unpublish', $template) }}" class="inline-flex">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-1.5 inline-flex items-center justify-center rounded-lg font-semibold text-[#64748B] hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer whitespace-nowrap"
                        >
                            Tarik Publikasi
                        </button>
                    </form>
                @endcan
            @endif
        </div>
    </div>

    {{-- Banner Peringatan Kepatuhan Kebijakan Iklan (Full width) --}}
    @include('desainer_konten.template_pemasaran.partials.compliance_banner')

    {{-- Susunan 2 Kolom (~2:1): Kiri (Status, Narasi, Susunan Blok) & Kanan (Identitas & Relasi) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        {{-- Kolom Kiri: Status Dokumen, Narasi Konten, dan Susunan Blok --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Card Status Dokumen & Kepatuhan Klaim (Ringkas & Proporsional dengan Narasi) --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
                <div class="flex flex-wrap items-center gap-y-2 gap-x-4 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-[#64748B]">Status Dokumen:</span>
                        @if($template->status === 'approved')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                        @elseif($template->status === 'submitted')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-blue-50 text-blue-700 border border-blue-200">Diajukan untuk Peninjauan</span>
                        @elseif($template->status === 'revision_requested')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-amber-50 text-amber-700 border border-amber-200">Perlu Revisi</span>
                        @elseif($template->status === 'published')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Dipublikasikan</span>
                        @else
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-slate-100 text-slate-600 border border-slate-200">Draf</span>
                        @endif
                    </div>

                    <div class="h-4 w-px bg-slate-200 hidden sm:block"></div>

                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-[#64748B]">Kepatuhan Klaim:</span>
                        @if($template->status_kepatuhan === 'passed')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Lolos Aturan</span>
                        @elseif($template->status_kepatuhan === 'exception_granted')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-purple-50 text-purple-700 border border-purple-200">Dispensasi Sah</span>
                        @elseif($template->status_kepatuhan === 'flagged')
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-rose-50 text-rose-700 border border-rose-200">Klaim Bermasalah</span>
                        @else
                            <span class="px-2.5 py-1 rounded-md font-semibold bg-slate-100 text-slate-500 border border-slate-200">Belum Diperiksa</span>
                        @endif
                    </div>

                    @if($template->latestSpeedReport)
                        @php
                            $spRep = $template->latestSpeedReport;
                            $hasValidSp = $spRep && $spRep->status !== 'belum_terukur' && $spRep->waktu_lcp !== null && $spRep->skor_kecepatan !== null;
                        @endphp
                        <div class="h-4 w-px bg-slate-200 hidden sm:block"></div>

                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-[#64748B]">Kecepatan Mobile (LCP):</span>
                            @if($hasValidSp)
                                <a href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}" class="px-2.5 py-0.5 rounded-md font-bold border {{ $spRep->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    {{ number_format($spRep->waktu_lcp, 2) }}s
                                </a>
                            @else
                                <a href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}" class="px-2.5 py-0.5 rounded-md font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    Belum Diukur
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card Narasi Konten Template --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-4">
                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">
                    Narasi Konten Template
                </h3>

                @if($template->tajuk_utama)
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0]">
                        <span class="text-[11px] font-semibold text-[#64748B] block mb-1">Tajuk Utama:</span>
                        <h2 class="text-base sm:text-lg font-bold text-[#0F172A]">{{ $template->tajuk_utama }}</h2>
                    </div>
                @endif

                <div class="prose prose-sm max-w-none text-[#0F172A] whitespace-pre-line leading-relaxed">
                    {{ $template->isi_konten }}
                </div>

                @if($template->ajakan_bertindak)
                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#64748B]">Teks Tombol Aksi (CTA):</span>
                        <span class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-[#1D2F8C]">
                            {{ $template->ajakan_bertindak }}
                        </span>
                    </div>
                @endif
            </div>

            {{-- Card Susunan Blok Komponen Landing Page (Jika ada) --}}
            @if(is_array($template->susunan_blok) && count($template->susunan_blok) > 0)
                <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-3">
                    <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">
                        Susunan Blok Komponen Landing Page
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($template->susunan_blok as $idx => $b)
                            <div class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0]">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#1D2F8C]">
                                        Bagian {{ $idx + 1 }}: {{ match($b['tipe'] ?? '') {
                                            'hero' => 'Sorotan Utama',
                                            'manfaat' => 'Manfaat Produk',
                                            'galeri' => 'Galeri',
                                            'testimoni' => 'Testimoni',
                                            'harga' => 'Daftar Harga',
                                            'faq' => 'Tanya Jawab',
                                            'hitung_mundur' => 'Hitung Mundur',
                                            'cta' => 'Tombol Ajakan',
                                            default => ucwords(str_replace('_', ' ', $b['tipe'] ?? 'Blok Konten')),
                                        } }}
                                    </span>
                                </div>
                                <h4 class="text-xs font-bold text-[#0F172A] mb-0.5">{{ $b['judul'] ?? 'Tanpa Judul' }}</h4>
                                <p class="text-[11px] text-[#64748B] line-clamp-2">{{ $b['konten'] ?? '-' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Identitas & Relasi Template --}}
        @include('desainer_konten.template_pemasaran.partials.sidebar_meta')
    </div>
</div>
@endsection
