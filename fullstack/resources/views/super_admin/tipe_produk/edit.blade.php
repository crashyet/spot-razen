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
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    <form action="{{ route('super_admin.tipe_produk.update', $tipe_produk) }}" method="POST">
        @method('PUT')
        @include('super_admin.tipe_produk.partials.form', ['tipe_produk' => $tipe_produk])
    </form>
</div>
@endsection
