@extends('layouts.dashboard')

@section('title', 'Daftar Pemblokiran Global - Smart Service')
@section('header-title', 'Daftar Blokir Global')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Sukses / Error --}}
    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800 flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Header Tindakan --}}
    @include('super_admin.daftar_blokir.partials.header')

    {{-- Filter & Pencarian Satu Baris --}}
    @include('super_admin.daftar_blokir.partials.filter')

    {{-- Tabel Daftar Blokir --}}
    @include('super_admin.daftar_blokir.partials.table')

    {{-- Modal Tambah Pemblokiran Global --}}
    @include('super_admin.daftar_blokir.partials.modal')

</div>
@endsection
