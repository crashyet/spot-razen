@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna Baru - Smart Service')
@section('header-title', 'Tambah Pengguna')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- Header Formulir --}}
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                Pendaftaran Akun Pengguna
            </h2>
            <p class="text-xs text-[#64748B] mt-0.5">
                Lengkapi informasi kredensial, role kewenangan, dan alokasi akses brand.
            </p>
        </div>
        <a
            href="{{ route('super_admin.pengguna.index') }}"
            class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    {{-- Kartu Formulir Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <form method="POST" action="{{ route('super_admin.pengguna.store') }}" class="space-y-4">
            @csrf
            @include('super_admin.pengguna.partials.form', ['pengguna' => null, 'roles' => $roles, 'brands' => $brands])
        </form>
    </div>

</div>
@endsection
