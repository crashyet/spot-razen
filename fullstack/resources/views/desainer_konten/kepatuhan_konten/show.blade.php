@extends('layouts.dashboard')

@section('title', 'Peninjauan Kepatuhan — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Audit Kepatuhan Konten')

@section('content')
<div class="space-y-6">
    {{-- Header Peninjauan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C]">
                    Peninjauan Kepatuhan
                </a>
                <span class="text-xs text-[#94A3B8]">/</span>
                <span class="text-xs font-medium text-[#1D2F8C]">{{ $template->judul }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Peninjauan Kepatuhan Konten</h1>
            <p class="text-sm text-[#64748B] mt-1">Audit klaim materi pemasaran berdasarkan aturan klaim terlarang dan kewajiban penafian merek.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
            <form action="{{ route('desainer_konten.kepatuhan_konten.check', $template) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                    Pindai Ulang Kepatuhan
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Sukses / Error --}}
    @if(session('pesan_sukses'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif
    @if(session('pesan_error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-800">
            {{ session('pesan_error') }}
        </div>
    @endif

    {{-- Banner Status & Rincian Hasil Audit Pemindaian Otomatis --}}
    @include('desainer_konten.kepatuhan_konten.partials.audit_summary')

    {{-- Pratinjau Teks & Riwayat Peninjauan --}}
    @include('desainer_konten.kepatuhan_konten.partials.content_preview')

    {{-- Form Keputusan Peninjauan Resmi & Dispensasi Klaim --}}
    @include('desainer_konten.kepatuhan_konten.partials.review_form')
</div>
@endsection
