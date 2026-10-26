@extends('layouts.dashboard')

@section('title', 'Ubah Brand - ' . $brand->name)
@section('header-title', 'Ubah Brand')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- Header Formulir --}}
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                Perbarui Informasi Brand
            </h2>
            <p class="text-xs text-[#64748B] mt-0.5">
                Ubah identitas visual, informasi legalitas, dan otorisasi akses staf.
            </p>
        </div>
        <a
            href="{{ route('super_admin.brand.index') }}"
            class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    {{-- Kartu Formulir Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <form method="POST" action="{{ route('super_admin.brand.update', $brand->slug) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            @include('super_admin.brand.partials.form', ['brand' => $brand, 'users' => $users])
        </form>
    </div>

</div>
@endsection
