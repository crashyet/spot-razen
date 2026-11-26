@extends('layouts.dashboard')

@section('title', $produk->name . ' - ' . __('marketing_products.product_detail_title'))
@section('header-title', __('marketing_products.product_detail_title'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">
    {{-- Header & Tindakan --}}
    @include('manajer_pemasaran.produk.partials.detail_header')

    {{-- Notifikasi --}}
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

    {{-- Kontrol Status Penawaran Produk --}}
    @include('manajer_pemasaran.produk.partials.detail_lifecycle')

    {{-- Kartu Detail Utama & Kolom Samping --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        <div>
            @include('manajer_pemasaran.produk.partials.detail_main_info')
        </div>
        <div>
            @include('manajer_pemasaran.produk.partials.detail_side_info')
        </div>
    </div>

    {{-- Modal Ubah Master Produk --}}
    @include('manajer_pemasaran.produk.partials.detail_modal')
</div>
@endsection
