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

    {{-- Bilah Status & Aksi Cepat --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 flex flex-wrap items-center justify-between gap-3 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
            {{-- Status Publikasi --}}
            <span class="text-xs text-[#64748B]">Status:</span>
            @if($template->status === 'approved')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Disetujui
                </span>
            @elseif($template->status === 'submitted')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    Diajukan untuk Peninjauan
                </span>
            @elseif($template->status === 'revision_requested')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    Perlu Revisi
                </span>
            @else
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                    Draf
                </span>
            @endif

            {{-- Status Kepatuhan Klaim --}}
            <span class="text-xs text-[#64748B] ml-2">Kepatuhan Klaim:</span>
            @if($template->status_kepatuhan === 'passed')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                    Lolos Aturan
                </span>
            @elseif($template->status_kepatuhan === 'exception_granted')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                    Dispensasi Sah Diberikan
                </span>
            @elseif($template->status_kepatuhan === 'flagged')
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-700">
                    Klaim Bermasalah Terdeteksi
                </span>
            @else
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-500">
                    Pending
                </span>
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
                href="{{ route('desainer_konten.template_pemasaran.edit', $template) }}"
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
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-3">
                    Identitas & Relasi Template
                </h3>
                <dl class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <dt class="text-[#64748B] text-xs">Merek Pemilik</dt>
                        <dd class="font-bold text-[#0F172A] mt-0.5">{{ $template->brand->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-[#64748B] text-xs">Produk Terkait</dt>
                        <dd class="font-semibold text-[#0F172A] mt-0.5">{{ $template->product->nama ?? 'Aset Merek Umum' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[#64748B] text-xs">Kampanye</dt>
                        <dd class="font-semibold text-[#0F172A] mt-0.5">{{ $template->campaign->nama ?? 'Seluruh Kampanye' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[#64748B] text-xs">Versi Aktif</dt>
                        <dd class="font-mono font-bold text-[#1D2F8C] mt-0.5">Versi {{ $template->versi }}</dd>
                    </div>
                    <div>
                        <dt class="text-[#64748B] text-xs">Dibuat Oleh</dt>
                        <dd class="text-[#0F172A] mt-0.5">{{ $template->creator->name ?? 'Sistem' }} ({{ $template->created_at->format('d M Y') }})</dd>
                    </div>
                    @if($template->reviewer)
                        <div>
                            <dt class="text-[#64748B] text-xs">Ditinjau Oleh</dt>
                            <dd class="text-[#0F172A] mt-0.5">{{ $template->reviewer->name }} ({{ $template->ditinjau_pada?->format('d M Y') }})</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
