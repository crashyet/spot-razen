@extends('layouts.app')

@section('title', $product->name . ' - ' . ($product->brand?->name ?? 'PT. Razen Smart Service'))
@section('meta_description', Str::limit(strip_tags($product->description ?? 'Layanan unggulan resmi PT. Razen Smart Service'), 155))

@section('content')
<x-header />

{{-- Canvas Produk Editorial Minimalis Berlatar Warm Off-White --}}
<main class="min-h-screen pt-28 sm:pt-32 pb-20 bg-[#FAF9F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Komposisi Utama Dua Kolom Proporsional (48% Galeri, 52% Informasi Produk) --}}
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 xl:gap-16 items-start mb-16 lg:mb-20">
            {{-- Kolom Kiri (~48%): Galeri Visual Produk Bersih & Proporsional --}}
            <div class="w-full lg:w-[48%] shrink-0">
                @include('landing.partials.produk.galeri-produk')
            </div>

            {{-- Kolom Kanan (~52%): Hierarki Tipografi, Harga, Varian Baris & Tombol Aksi --}}
            <div class="w-full lg:w-[52%] min-w-0">
                @include('landing.partials.produk.informasi-produk')
            </div>
        </div>

        {{-- Bagian Lanjutan Bawah: Rincian Lengkap & Informasi Layanan --}}
        <div class="pt-12 sm:pt-16 border-t border-slate-200/80">
            {{-- Container Utama Informasi Detail Layanan (Tanpa Sidebar Permanen) --}}
            <div class="max-w-4xl space-y-12 sm:space-y-16">
                @include('landing.partials.produk.spesifikasi-produk')
            </div>

            {{-- 7. Layanan Terkait jika benar-benar relevan (Di bagian bawah setelah informasi utama) --}}
            @if($relatedProducts && $relatedProducts->isNotEmpty())
                <div class="mt-16 pt-12 border-t border-slate-200/80">
                    @include('landing.partials.produk.produk-terkait')
                </div>
            @endif
        </div>

    </div>
</main>

{{-- Modal Formulir Checkout Pesanan Mandiri (LP-03, LP-04) --}}
@include('landing.partials.produk.formulir-pemesanan')

{{-- Modal Pengajuan Jadwal Konsultasi & Demo Layanan (LP-11) --}}
@include('landing.partials.produk.modal-jadwal-konsultasi')

<x-footer />
<x-widget-chatbot />
@endsection
