@extends('layouts.dashboard')

@section('title', 'Tambah Varian Produk - ' . $product->name)
@section('header-title', 'Tambah Varian Produk')

@section('content')
<div class="space-y-4 max-w-4xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Tambah Varian / Paket Baru
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Produk: <span class="font-semibold text-[#1D2F8C]">{{ $product->name }}</span> (Brand: {{ $product->brand->name ?? '—' }})
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.produk.varian.index', $product) }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.produk.varian.store', $product) }}" method="POST">
        @include('manajer_pemasaran.varian_produk.partials.form', ['product' => $product])
    </form>
</div>
@endsection
