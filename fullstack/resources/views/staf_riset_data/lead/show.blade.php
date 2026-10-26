@extends('layouts.dashboard')

@section('title', 'Detail Prospek - ' . $lead->name)
@section('header-title', 'Detail Prospek')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Sukses --}}
    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800 flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Breadcrumb & Aksi Kembali --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <a href="{{ route('staf_riset_data.lead.index') }}" class="hover:text-[#1D2F8C]">Database Lead</a>
            <span>/</span>
            <span class="text-[#0F172A] font-semibold">{{ $lead->name }}</span>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                data-modal-open="modal-catat-izin"
                class="px-3 py-1.5 rounded-lg bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                Catat Status Izin Kontak
            </button>
            <a href="{{ route('staf_riset_data.lead.index') }}" class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Detail Informasi Prospek --}}
    @include('staf_riset_data.lead.partials.show')

    {{-- Modal Terkait Prospek --}}
    @include('staf_riset_data.lead.partials.modal')

</div>
@endsection
