@extends('layouts.dashboard')

@section('title', 'Laporan Kinerja Staf CS & Sales - Smart Service')
@section('header-title', 'Laporan Kinerja CS & Sales')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Judul dan tombol ekspor laporan CSV --}}
    @include('manajer_pemasaran.laporan.kinerja_cs.partials.header')

    {{-- Formulir filter merek, produk, staf, dan periode --}}
    @include('manajer_pemasaran.laporan.kinerja_cs.partials.filter')

    {{-- Tabel rekapitulasi indikator kinerja staf aktual --}}
    @include('manajer_pemasaran.laporan.kinerja_cs.partials.table')

</div>
@endsection
