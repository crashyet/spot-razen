@extends('layouts.dashboard')

@section('title', 'Tambah Master Produk - Smart Service')
@section('header-title', 'Tambah Master Produk')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Tambah Master Produk
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Susun katalog produk baru untuk brand binaan Anda. Produk draf dapat disimpan tanpa melengkapi seluruh data.
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.produk.index') }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.produk.store') }}" method="POST">
        @include('manajer_pemasaran.produk.partials.form')
    </form>
</div>
@endsection
