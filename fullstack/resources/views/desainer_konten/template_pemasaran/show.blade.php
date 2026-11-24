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

    {{-- Header Modul --}}
    @include('desainer_konten.template_pemasaran.partials.header', [
        'title' => $template->judul,
        'subtitle' => 'Kategori: ' . ucwords(str_replace('_', ' ', $template->kategori)) . ' | Versi Aktif: v' . $template->versi,
        'actionRoute' => route('desainer_konten.template_pemasaran.index'),
        'actionLabel' => 'Daftar Template',
    ])

    {{-- Banner Peringatan Kepatuhan Kebijakan Iklan LP-08 --}}
    @include('desainer_konten.template_pemasaran.partials.compliance_banner')

    {{-- Bilah Status & Aksi Cepat --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 flex flex-wrap items-center justify-between gap-3 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs text-[#64748B]">Status:</span>
            @if($template->status === 'approved')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
            @elseif($template->status === 'submitted')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">Diajukan untuk Peninjauan</span>
            @elseif($template->status === 'revision_requested')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Perlu Revisi</span>
            @else
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">Draf</span>
            @endif

            <span class="text-xs text-[#64748B] ml-2">Kepatuhan Klaim:</span>
            @if($template->status_kepatuhan === 'passed')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Lolos Aturan</span>
            @elseif($template->status_kepatuhan === 'exception_granted')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">Dispensasi Sah</span>
            @elseif($template->status_kepatuhan === 'flagged')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-700">Klaim Bermasalah</span>
            @else
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-500">Pending</span>
            @endif

            @if($template->latestSpeedReport)
                <span class="text-xs text-[#64748B] ml-2">LCP:</span>
                <a href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}" class="px-2 py-0.5 rounded-md text-xs font-bold {{ $template->latestSpeedReport->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ number_format($template->latestSpeedReport->waktu_lcp, 2) }}s
                </a>
            @endif
        </div>

        {{-- Kelompok Tombol Aksi --}}
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('desainer_konten.template_pemasaran.preview', $template) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
            >
                Pratinjau Layar
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.versi.index', $template) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
            >
                Riwayat Versi ({{ $template->versions->count() }})
            </a>

            <a
                href="{{ route('desainer_konten.kepatuhan_konten.show', $template) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 transition-colors"
            >
                Hasil Audit Klaim
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition-colors"
            >
                Kecepatan (LP-10)
            </a>

            <a
                href="{{ route('desainer_konten.template_pemasaran.index', ['action' => 'edit', 'edit_id' => $template->id]) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
            >
                Ubah Konten
            </a>

            @if($template->status === 'draft' || $template->status === 'revision_requested')
                <form method="POST" action="{{ route('desainer_konten.template_pemasaran.submit', $template) }}">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer shadow-xs"
                    >
                        Ajukan Peninjauan
                    </button>
                </form>
            @endif

            @if($template->status === 'submitted')
                @can('approve', $template)
                    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.approve', $template) }}">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors cursor-pointer shadow-xs"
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
                            title="Publikasi diblokir karena ada pelanggaran klaim/kebijakan iklan (LP-08)"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 bg-slate-200 cursor-not-allowed shadow-xs"
                        >
                            Publikasi Terkunci (LP-08)
                        </button>
                    @else
                        <form method="POST" action="{{ route('desainer_konten.template_pemasaran.publish', $template) }}">
                            @csrf
                            <button
                                type="submit"
                                class="px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer shadow-xs"
                            >
                                Terbitkan Halaman
                            </button>
                        </form>
                    @endif
                @endcan
            @endif

            @if($template->status === 'published')
                <a
                    href="{{ route('kampanye.publik', $template->slug) }}"
                    target="_blank"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-xs"
                >
                    Buka Halaman Publik ↗
                </a>
                @can('unpublish', $template)
                    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.unpublish', $template) }}">
                        @csrf
                        <button
                            type="submit"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold text-amber-700 bg-amber-100 hover:bg-amber-200 transition-colors cursor-pointer"
                        >
                            Tarik Publikasi
                        </button>
                    </form>
                @endcan
            @endif
        </div>
    </div>

    {{-- Ringkasan dan Isi Konten --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Konten Utama & Blok Landing Page --}}
        <div class="lg:col-span-2 space-y-5">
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

            {{-- Susunan Blok Landing Page --}}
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

        {{-- Metadata Samping --}}
        @include('desainer_konten.template_pemasaran.partials.sidebar_meta')
    </div>
</div>
@endsection
