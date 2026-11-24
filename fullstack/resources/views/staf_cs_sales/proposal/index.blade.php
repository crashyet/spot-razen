@extends('layouts.dashboard')

@section('title', 'Proposal Penawaran Solusi - Smart Service')

@section('content')
    {{-- Notifikasi Status Operasi --}}
    @if (session('status'))
        <div class="mb-4 p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Kategori Partial: Header --}}
    @include('staf_cs_sales.proposal.partials.header')

    {{-- Kategori Partial: Filter --}}
    @include('staf_cs_sales.proposal.partials.filter')

    {{-- Kategori Partial: Table --}}
    @include('staf_cs_sales.proposal.partials.table')

    {{-- Kategori Partial: Modal Proposal Massal --}}
    @include('staf_cs_sales.proposal.partials.modal_massal')

    {{-- Kategori Partial: Modal Tambah & Ubah Proposal --}}
    @include('staf_cs_sales.proposal.partials.modal')
@endsection
