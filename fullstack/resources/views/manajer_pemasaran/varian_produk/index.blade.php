@extends('layouts.dashboard')

@section('title', __('dashboard.variant_list_title') . ' - ' . $product->name)
@section('header-title', __('dashboard.variant_list_title'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">
    {{-- Header Halaman --}}
    @include('manajer_pemasaran.varian_produk.partials.header')

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Tabel Varian --}}
    @include('manajer_pemasaran.varian_produk.partials.table')

    {{-- Modal Tambah & Ubah Varian --}}
    @include('manajer_pemasaran.varian_produk.partials.modal')
</div>
@endsection
