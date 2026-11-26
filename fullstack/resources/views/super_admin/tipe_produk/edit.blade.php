@extends('layouts.dashboard')

@section('title', 'Ubah Tipe Produk - Smart Service')
@section('header-title', 'Ubah Tipe Produk')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Ubah Tipe Produk: {{ $tipe_produk->name }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Perubahan definisi field bersifat non-destruktif dan tidak menghapus data produk yang sudah tersimpan.
            </p>
        </div>
        <a
            href="{{ route('super_admin.tipe_produk.show', $tipe_produk) }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('super_admin.tipe_produk.update', $tipe_produk) }}" method="POST">
        @method('PUT')
        @include('super_admin.tipe_produk.partials.form', ['tipe_produk' => $tipe_produk])
    </form>
</div>
@endsection
