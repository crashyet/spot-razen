@extends('layouts.dashboard')

@section('title', 'Peninjauan Kepatuhan — ' . $template->judul . ' - Smart Service')
@section('header-title', 'Audit Kepatuhan Konten')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    {{-- Header Peninjauan Kepatuhan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="text-xs font-medium text-[#64748B] hover:text-[#1D2F8C] transition-colors">
                    Peninjauan Kepatuhan
                </a>
                <span class="text-xs text-[#CBD5E1]">/</span>
                <span class="text-xs font-semibold text-[#0F172A] truncate max-w-xs sm:max-w-md">{{ $template->judul }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Peninjauan Kepatuhan Konten
            </h1>
            <p class="mt-0.5 text-xs sm:text-sm text-[#64748B]">
                Audit klaim materi pemasaran berdasarkan aturan klaim terlarang dan kewajiban penafian merek.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a
                href="{{ route('desainer_konten.kepatuhan_konten.index') }}"
                class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                Kembali
            </a>
            <form action="{{ route('desainer_konten.kepatuhan_konten.check', $template) }}" method="POST" class="inline-flex" data-audit-action="rescan">
                @csrf
                <button
                    type="submit"
                    class="h-10 px-4 inline-flex items-center justify-center text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs whitespace-nowrap cursor-pointer"
                >
                    Pindai Ulang Kepatuhan
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Sukses / Error --}}
    @if(session('pesan_sukses'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif
    @if(session('pesan_error'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-semibold text-rose-800">
            {{ session('pesan_error') }}
        </div>
    @endif

    {{-- Banner Status & Rincian Hasil Audit Pemindaian Otomatis --}}
    @include('desainer_konten.kepatuhan_konten.partials.audit_summary')

    {{-- Pratinjau Teks & Riwayat Peninjauan --}}
    @include('desainer_konten.kepatuhan_konten.partials.content_preview')

    {{-- Form Keputusan Peninjauan Resmi & Dispensasi Klaim --}}
    @include('desainer_konten.kepatuhan_konten.partials.review_form')

    {{-- Modal Loading Audit Kepatuhan --}}
    @include('desainer_konten.kepatuhan_konten.partials.audit_loading_modal')
</div>
@endsection
