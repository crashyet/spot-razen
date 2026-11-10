@extends('layouts.app')

@section('title', $product->name . ' - Detail Solusi PT. Razen Smart Service')
@section('meta_description', Str::limit(strip_tags($product->description ?? 'Layanan unggulan resmi PT. Razen Smart Service'), 155))

@section('content')
<x-header />

<main class="min-h-screen pt-28 sm:pt-32 pb-16 bg-slate-50 dark:bg-[#090A0D] transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Navigasi Kembali ke Katalog Layanan --}}
        <div class="mb-5">
            <a href="{{ route('landing.produk.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1D2F8C] dark:text-[#60A5FA] hover:text-[#17266F] dark:hover:text-blue-300 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Katalog Layanan</span>
            </a>
        </div>

        {{-- Section Utama Detail Produk Bergaya Shopee (Kiri: Galeri Gambar, Kanan: Info & Varian) --}}
        <div class="bg-white dark:bg-[#0E172B] rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden p-6 sm:p-8 lg:p-10 mb-10 transition-colors">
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
