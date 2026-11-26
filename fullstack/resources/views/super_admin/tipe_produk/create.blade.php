@extends('layouts.dashboard')

@section('title', 'Tambah Tipe Produk - Smart Service')
@section('header-title', 'Tambah Tipe Produk')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Tambah Tipe Produk Baru
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Definisikan kategori produk dan konfigurasi atribut khusus secara dinamis.
            </p>
        </div>
        <a
            href="{{ route('super_admin.tipe_produk.index') }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('super_admin.tipe_produk.store') }}" method="POST">
        @include('super_admin.tipe_produk.partials.form')
    </form>
</div>
@endsection
