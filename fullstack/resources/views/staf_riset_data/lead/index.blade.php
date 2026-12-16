@extends('layouts.dashboard')

@section('title', 'Database Prospek & Lead - RazenFlow')
@section('header-title', 'Database Lead')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Gagal --}}
    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800 flex items-center gap-2.5" role="alert">
            <svg class="h-4 w-4 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3.75h.008M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Notifikasi Sukses --}}
    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800 flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Header Tindakan --}}
    @include('staf_riset_data.lead.partials.header')

    {{-- Filter & Pencarian Satu Baris --}}
    @include('staf_riset_data.lead.partials.filter')

    {{-- Tabel Database Lead --}}
    @include('staf_riset_data.lead.partials.table')

    {{-- Modal Tambah & Ubah Lead --}}
    @include('staf_riset_data.lead.partials.modal')
</div>
@endsection
