@extends('layouts.dashboard')

@section('title', 'Ubah Pengguna - Smart Service')
@section('header-title', 'Ubah Pengguna')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- Header Formulir --}}
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                Perbarui Informasi Pengguna
            </h2>
            <p class="text-xs text-[#64748B] mt-0.5">
                Ubah profil, role kewenangan, reset kata sandi, dan perizinan akses brand.
            </p>
        </div>
        <a
            href="{{ route('super_admin.pengguna.index') }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    @if ($pengguna->isLastActiveSuperAdmin())
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800 flex items-start gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <span class="font-bold">Perhatian:</span> Akun ini merupakan Super Admin aktif terakhir pada sistem. Role dan status aktif akun ini dilindungi dari penurunan hak akses atau penonaktifan demi mencegah hilangnya akses administratif sistem.
            </div>
        </div>
    @endif

    {{-- Kartu Formulir Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <form method="POST" action="{{ route('super_admin.pengguna.update', $pengguna) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('super_admin.pengguna.partials.form', ['pengguna' => $pengguna, 'roles' => $roles, 'brands' => $brands])
        </form>
    </div>

</div>
@endsection
