@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna - Smart Service')
@section('header-title', 'Manajemen Pengguna')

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

    @if (session('error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800 flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header Tindakan --}}
    @include('super_admin.pengguna.partials.header')

    {{-- Form Filter & Pencarian Satu Baris Compact --}}
    @include('super_admin.pengguna.partials.filter')

    {{-- Tabel Pengguna --}}
    @include('super_admin.pengguna.partials.table')

    {{-- Modal Tambah & Ubah Pengguna --}}
    @include('super_admin.pengguna.partials.modal')

</div>
@endsection
