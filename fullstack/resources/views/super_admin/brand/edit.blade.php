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
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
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
