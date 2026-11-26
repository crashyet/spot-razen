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
        <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
            {{ __('dashboard.back') }}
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
