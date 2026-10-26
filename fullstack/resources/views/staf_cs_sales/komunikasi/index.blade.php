@extends('layouts.dashboard')

@section('title', 'Riwayat Komunikasi Prospek - Smart Service')

@section('content')
    {{-- Notifikasi Status Operasi --}}
    @if (session('status'))
        <div class="mb-4 p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Alert Error Validasi --}}
    @if ($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
            <span class="font-bold block mb-1">Gagal menyimpan catatan komunikasi:</span>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kategori Partial: Header --}}
    @include('staf_cs_sales.komunikasi.partials.header')

    {{-- Kategori Partial: Filter --}}
    @include('staf_cs_sales.komunikasi.partials.filter')

    {{-- Kategori Partial: Table --}}
    @include('staf_cs_sales.komunikasi.partials.table')

    {{-- Kategori Partial: Modal --}}
    @include('staf_cs_sales.komunikasi.partials.modal')
@endsection
