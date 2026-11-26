@extends('layouts.dashboard')

@section('title', 'Tambah Kampanye - Smart Service')
@section('header-title', 'Tambah Kampanye')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Rancang Kampanye Baru
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Penyusunan aktivitas pemasaran, penentuan anggaran, dan target capaian prospek.
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.kampanye.index') }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.kampanye.store') }}" method="POST">
        @include('manajer_pemasaran.kampanye.partials.form')
    </form>
</div>
@endsection
