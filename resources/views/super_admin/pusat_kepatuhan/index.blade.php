@extends('layouts.dashboard')

@section('title', 'Pusat Kepatuhan dan Retensi Data - Smart Service')
@section('header-title', 'Pusat Kepatuhan Data')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Judul dan aksi tombol tambah kebijakan --}}
    @include('super_admin.pusat_kepatuhan.partials.header')

    {{-- Kartu ringkasan metrik kepatuhan dan retensi --}}
    @include('super_admin.pusat_kepatuhan.partials.kpi')

    {{-- Tabel daftar kebijakan retensi organisasi --}}
    @include('super_admin.pusat_kepatuhan.partials.kebijakan_table')

    {{-- Kotak pratinjau hasil dry-run retensi data --}}
    @include('super_admin.pusat_kepatuhan.partials.pratinjau')

    {{-- Tabel riwayat audit eksekusi retensi data --}}
    @include('super_admin.pusat_kepatuhan.partials.riwayat')

    {{-- Modal popup form tambah dan edit kebijakan --}}
    @include('super_admin.pusat_kepatuhan.partials.modal')

</div>
@endsection
