@extends('layouts.dashboard')

@section('title', 'Ubah Profil Perusahaan - Smart Service')
@section('header-title', 'Ubah Perusahaan')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Ubah Perusahaan — {{ $business->name }}</h2>
            <p class="text-xs text-[#64748B]">Perbarui informasi kontak, alamat, dan skala bisnis.</p>
        </div>
        <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <form method="POST" action="{{ route('staf_riset_data.perusahaan.update', $business) }}">
            @csrf
            @method('PUT')
            @include('staf_riset_data.perusahaan.partials.form', ['business' => $business, 'brands' => []])
        </form>
    </div>
</div>
@endsection
