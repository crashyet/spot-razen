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
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Kembali
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.kampanye.store') }}" method="POST">
        @include('manajer_pemasaran.kampanye.partials.form')
    </form>
</div>
@endsection
