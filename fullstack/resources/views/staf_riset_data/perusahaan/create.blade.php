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
        <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
            {{ __('dashboard.back') }}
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
