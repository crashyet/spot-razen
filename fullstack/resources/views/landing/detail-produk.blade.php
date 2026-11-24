@extends('layouts.app')

@section('title', $product->name . ' - Detail Solusi PT. Razen Smart Service')
@section('meta_description', Str::limit(strip_tags($product->description ?? 'Layanan unggulan resmi PT. Razen Smart Service'), 155))

@section('content')
<x-header />

<main class="min-h-screen pt-28 sm:pt-32 pb-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Navigasi Kembali ke Katalog Layanan --}}
        <div class="mb-5">
            <a href="{{ route('landing.produk.index') }}" class="inline-flex items-center text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors">
                <span>{{ __('products.back_to_catalog') }}</span>
            </a>
        </div>

        {{-- Section Utama Detail Produk Bergaya Shopee (Kiri: Galeri Gambar, Kanan: Info & Varian) --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden p-6 sm:p-8 lg:p-10 mb-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                {{-- Kolom Kiri: Galeri Gambar Produk --}}
                @include('landing.partials.produk.galeri-produk')

                {{-- Kolom Kanan: Informasi Produk, Harga, Varian & Aksi --}}
                @include('landing.partials.produk.informasi-produk')
            </div>
        </div>

        {{-- Detail Informasi Lanjutan di Bagian Bawah --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
            {{-- Kolom Kiri Bawah: Spesifikasi Dinamis & Jaminan Layanan --}}
            @include('landing.partials.produk.spesifikasi-produk')

            {{-- Kolom Kanan Bawah: Produk & Solusi Terkait --}}
            @include('landing.partials.produk.produk-terkait')
        </div>

    </div>
</main>

{{-- Modal Formulir Checkout Pesanan Mandiri --}}
@include('landing.partials.produk.formulir-pemesanan')

{{-- Modal Penjadwalan Temu & Konsultasi (LP-11) --}}
@include('landing.partials.produk.modal-jadwal-konsultasi')

<x-footer />
<x-widget-chatbot />
@endsection
