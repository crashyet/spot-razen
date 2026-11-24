@extends('layouts.dashboard')

@section('title', 'Riset Prospek - Smart Service')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Notifikasi Status Sukses --}}
    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] flex items-center justify-between shadow-xs">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- 1. Header Halaman --}}
    @include('staf_riset_data.riset.partials.header')

    {{-- 2. Filter & Pencarian --}}
    @include('staf_riset_data.riset.partials.filter')

    {{-- 3. Tabel Data Riset --}}
    @include('staf_riset_data.riset.partials.table')

    {{-- 4. Modal Tambah & Ubah Riset --}}
    @include('staf_riset_data.riset.partials.modal')
</div>
@endsection
