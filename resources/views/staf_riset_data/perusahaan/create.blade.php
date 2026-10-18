@extends('layouts.dashboard')

@section('title', 'Pendaftaran Perusahaan Baru - Smart Service')
@section('header-title', 'Tambah Perusahaan')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Pendaftaran Entitas Bisnis Baru</h2>
            <p class="text-xs text-[#64748B]">Lengkapi informasi legalitas dan kategori usaha profil perusahaan.</p>
        </div>
        <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <form method="POST" action="{{ route('staf_riset_data.perusahaan.store') }}">
            @csrf
            @include('staf_riset_data.perusahaan.partials.form', ['business' => null, 'brands' => $brands])
        </form>
    </div>
</div>
@endsection
