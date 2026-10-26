@extends('layouts.dashboard')

@section('title', 'Manajemen Kampanye - Smart Service')
@section('header-title', 'Manajemen Kampanye')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Header Halaman & Tombol Tambah --}}
    @include('manajer_pemasaran.kampanye.partials.header')

    {{-- Notifikasi Status / Pesan Kesalahan --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->has('status'))
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900">
            {{ $errors->first('status') }}
        </div>
    @endif

    {{-- Filter & Pencarian Multi-Kriteria --}}
    @include('manajer_pemasaran.kampanye.partials.filter')

    {{-- Tabel Daftar Kampanye --}}
    @include('manajer_pemasaran.kampanye.partials.table')

    {{-- Modal Tambah & Ubah Kampanye --}}
    @include('manajer_pemasaran.kampanye.partials.modal')
</div>
@endsection
