@extends('layouts.dashboard')

@section('title', 'Ubah Varian - ' . $variant->name)
@section('header-title', 'Ubah Varian Produk')

@section('content')
<div class="space-y-4 max-w-4xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Ubah Varian: {{ $variant->name }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Produk: <span class="font-semibold text-[#1D2F8C]">{{ $product->name }}</span> (Brand: {{ $product->brand->name ?? '—' }})
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.produk.varian.index', $product) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.produk.varian.update', [$product, $variant]) }}" method="POST">
        @method('PUT')
        @include('manajer_pemasaran.varian_produk.partials.form', ['product' => $product, 'variant' => $variant])
    </form>
</div>
@endsection
