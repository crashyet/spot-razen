@php
    $isActiveView = request('status') === 'active';
    $pageTitle = $isActiveView ? __('marketing_products.active_products_title') : __('marketing_products.master_products_title');
@endphp

@extends('layouts.dashboard')

@section('title', $pageTitle . ' - RazenFlow')
@section('header-title', $pageTitle)

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Header Halaman & Tombol Tambah --}}
    @include('manajer_pemasaran.produk.partials.header')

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
    @include('manajer_pemasaran.produk.partials.filter')

    {{-- Tabel Katalog Produk --}}
    @include('manajer_pemasaran.produk.partials.table')

    {{-- Modal Tambah & Ubah Master Produk --}}
    @include('manajer_pemasaran.produk.partials.modal')
</div>
@endsection
