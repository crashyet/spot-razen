@extends('layouts.dashboard')

@section('title', 'Dashboard Desainer / Konten - Smart Service')
@section('header-title', 'Dashboard Desainer / Konten')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    {{-- Sambutan Desainer / Konten --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Ruang Kerja Desainer & Konten
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B] max-w-none leading-normal">
                Kelola aset visual brand, template promosi, dan audit kepatuhan konten.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('desainer_konten.template_pemasaran.index', ['action' => 'create']) }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                Buat Template Baru
            </a>
            <a href="{{ route('desainer_konten.aset_merek.index', ['action' => 'create']) }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe7ff] transition">
                Unggah Aset
            </a>
        </div>
    </div>

    {{-- Ringkasan Metrik Desainer --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Brand Terhubung</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-[#0F172A]">{{ $assignedBrands->count() }}</span>
                <span class="text-xs text-[#94A3B8]">Entitas Akses</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Total Aset Merek</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-[#1D2F8C]">{{ $totalAset }}</span>
                <a href="{{ route('desainer_konten.aset_merek.index') }}" class="text-xs text-[#1D2F8C] hover:underline">Kelola Aset</a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Template Pemasaran</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-[#0F172A]">{{ $totalTemplate }}</span>
                <a href="{{ route('desainer_konten.template_pemasaran.index') }}" class="text-xs text-[#1D2F8C] hover:underline">Lihat Semua</a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Menunggu Peninjauan</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold {{ $perluPeninjauan > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $perluPeninjauan }}</span>
                <a href="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="text-xs text-[#1D2F8C] hover:underline">Cek Kepatuhan</a>
            </div>
        </div>
    </div>

    {{-- Akses Cepat Modul --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('desainer_konten.aset_merek.index') }}" class="block p-5 bg-white rounded-xl border border-[#E2E8F0] shadow-xs hover:border-[#1D2F8C] transition group">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] flex items-center justify-center group-hover:bg-[#1D2F8C] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-[#0F172A] group-hover:text-[#1D2F8C] transition">Aset Merek</h3>
            </div>
            <p class="text-xs text-[#64748B]">Kelola logo, panduan merek, palet warna, tipografi, dan aturan klaim terlarang merek.</p>
        </a>

        <a href="{{ route('desainer_konten.template_pemasaran.index') }}" class="block p-5 bg-white rounded-xl border border-[#E2E8F0] shadow-xs hover:border-[#1D2F8C] transition group">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] flex items-center justify-center group-hover:bg-[#1D2F8C] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-[#0F172A] group-hover:text-[#1D2F8C] transition">Template Pemasaran</h3>
            </div>
            <p class="text-xs text-[#64748B]">Editor blok landing page, proposal, pesan WhatsApp, email, dan pratinjau desktop/mobile.</p>
        </a>

        <a href="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="block p-5 bg-white rounded-xl border border-[#E2E8F0] shadow-xs hover:border-[#1D2F8C] transition group">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-9 h-9 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] flex items-center justify-center group-hover:bg-[#1D2F8C] group-hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-[#0F172A] group-hover:text-[#1D2F8C] transition">Kepatuhan Konten</h3>
            </div>
            <p class="text-xs text-[#64748B]">Audit otomatis klaim terlarang, kepatuhan penafian wajib, dan pencatatan dispensasi resmi.</p>
        </a>
    </div>

    {{-- Brand yang Dialokasikan & Template Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Brand yang Dialokasikan --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
            <div class="border-b border-[#E2E8F0] pb-3 mb-4">
                <h3 class="text-sm font-bold text-[#0F172A]">Brand yang Dialokasikan</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Daftar unit bisnis yang diotorisasi untuk Anda kelola.</p>
            </div>

            @if ($assignedBrands->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($assignedBrands as $brand)
                        <div class="p-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
                            <div
                                class="h-9 w-9 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0 shadow-xs"
                                style="background-color: {{ $brand->warna_primer ?? '#1D2F8C' }}"
                            >
                                {{ strtoupper(substr($brand->nama_merek ?? $brand->name ?? 'BR', 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs font-semibold text-[#0F172A] truncate">{{ $brand->nama_merek ?? $brand->name }}</h4>
                                <p class="text-[11px] text-[#64748B] truncate">{{ $brand->nama_perusahaan ?? $brand->company_name ?? 'Unit Bisnis' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6 text-xs text-[#94A3B8]">
                    Belum ada brand yang dialokasikan ke akun Anda. Silakan hubungi Super Admin.
                </div>
            @endif
        </div>

        {{-- Template Terbaru --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
            <div class="border-b border-[#E2E8F0] pb-3 mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0F172A]">Materi Pemasaran Terkini</h3>
                    <p class="text-xs text-[#64748B] mt-0.5">Revisi template terakhir yang sedang dikerjakan.</p>
                </div>
                <a href="{{ route('desainer_konten.template_pemasaran.index') }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-[#E2E8F0]">
                @forelse($recentTemplates as $rt)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="min-w-0">
                            <a href="{{ route('desainer_konten.template_pemasaran.show', $rt) }}" class="font-bold text-[#0F172A] hover:text-[#1D2F8C] truncate block">
                                {{ $rt->judul }}
                            </a>
                            <span class="text-[#64748B] text-[11px]">
                                {{ $rt->brand->nama_merek ?? '-' }} &bull; v{{ $rt->versi_aktif }} &bull; {{ ucfirst(str_replace('_', ' ', $rt->kategori)) }}
                            </span>
                        </div>
                        <a href="{{ route('desainer_konten.template_pemasaran.show', $rt) }}" class="px-2.5 py-1 text-xs font-semibold rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe7ff] transition shrink-0 ml-3">
                            Buka
                        </a>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-[#94A3B8]">
                        Belum ada template yang dibuat. Mulai buat template landing page atau proposal sekarang.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
