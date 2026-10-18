@extends('layouts.dashboard')

@section('title', 'Ubah Konfigurasi Segmen - Smart Service')
@section('header-title', 'Ubah Segmen')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Ubah Segmen — {{ $segmen->name }}</h2>
            <p class="text-xs text-[#64748B]">Perbarui kriteria filter dinamis untuk memperbarui audiens prospek.</p>
        </div>
        <a href="{{ route('staf_riset_data.segmen.index') }}" class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <form method="POST" action="{{ route('staf_riset_data.segmen.update', $segmen) }}">
            @csrf
            @method('PUT')
            @include('staf_riset_data.segmen.partials.form', [
                'segmen' => $segmen,
                'brands' => [],
                'campaigns' => $campaigns,
                'products' => $products,
            ])
        </form>
    </div>
</div>
@endsection
