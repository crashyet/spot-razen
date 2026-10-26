@extends('layouts.dashboard')

@section('title', 'Ubah Produk - Smart Service')
@section('header-title', 'Ubah Produk')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Ubah Produk: {{ $produk->name }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Brand: <span class="font-semibold text-[#1D2F8C]">{{ $produk->brand->name ?? '—' }}</span> | Status: <span class="font-semibold text-[#0F172A]">{{ $produk->status === 'active' ? 'Aktif' : ($produk->status === 'draft' ? 'Draf' : 'Diarsipkan') }}</span>
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.produk.show', $produk) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.produk.update', $produk) }}" method="POST">
        @method('PUT')
        @include('manajer_pemasaran.produk.partials.form', ['produk' => $produk])
    </form>
</div>
@endsection
