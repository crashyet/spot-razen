@extends('layouts.dashboard')

@section('title', $asset->nama_aset . ' - Detail Aset Merek')
@section('header-title', 'Detail Aset Merek')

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

    {{-- Header Halaman --}}
    @include('desainer_konten.aset_merek.partials.header', [
        'title' => $asset->nama_aset,
        'subtitle' => 'Merek: ' . $asset->brand->nama . ' | Tipe: ' . ucwords(str_replace('_', ' ', $asset->tipe_aset)),
        'actionRoute' => route('desainer_konten.aset_merek.index'),
        'actionLabel' => 'Daftar Aset',
    ])

    {{-- Detail Parsial Aset --}}
    @include('desainer_konten.aset_merek.partials.show', ['asset' => $asset])
</div>
@endsection
