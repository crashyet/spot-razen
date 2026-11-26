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
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.produk.store') }}" method="POST">
        @include('manajer_pemasaran.produk.partials.form')
    </form>
</div>
@endsection
