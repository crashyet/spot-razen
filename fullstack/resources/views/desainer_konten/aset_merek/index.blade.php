@extends('layouts.dashboard')

@section('title', 'Manajemen Aset Merek - Smart Service')
@section('header-title', 'Manajemen Aset Merek')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    {{-- Notifikasi Umpan Balik --}}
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
    @include('desainer_konten.aset_merek.partials.header', [
        'title' => 'Manajemen Aset Merek',
        'subtitle' => 'Kelola identitas visual, logo resmi, palet warna, dan aturan kepatuhan klaim merek.',
        'actionRoute' => route('desainer_konten.aset_merek.create'),
        'actionLabel' => 'Tambah Aset Baru',
    ])

    {{-- Bilah Penyaringan --}}
    @include('desainer_konten.aset_merek.partials.filter')

    {{-- Kontainer Grid / Tabel Aset --}}
    @include('desainer_konten.aset_merek.partials.table')

    {{-- Modal Tambah & Ubah Aset Merek --}}
    @include('desainer_konten.aset_merek.partials.modal')
</div>
@endsection
