@extends('layouts.dashboard')

@section('title', __('leads.search_title') . ' - RazenFlow')
@section('header-title', __('leads.search_title'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2 text-xs text-[#64748B] mb-1">
                <a href="{{ route('staf_riset_data.lead.index') }}" class="hover:text-[#1D2F8C] transition-colors">{{ __('leads.lead_database') }}</a>
                <span>/</span>
                <span class="text-[#0F172A] font-semibold">{{ __('leads.search_title') }}</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                {{ __('leads.search_title') }}
            </h2>
            <p class="mt-0.5 text-xs sm:text-sm text-[#64748B]">
                {{ __('leads.search_subtitle') }}
            </p>
        </div>
        <a
            href="{{ route('staf_riset_data.lead.index') }}"
            class="inline-flex items-center justify-center h-9 px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs whitespace-nowrap self-start sm:self-auto"
        >
            {{ __('leads.back') }}
        </a>
    </div>

    {{-- Notifikasi Flash --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800 flex items-center gap-2.5 shadow-xs">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 flex items-center gap-2.5 shadow-xs">
            <svg class="h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Kartu Ringkasan & Kuota Penyedia --}}
    @include('staf_riset_data.lead.pencarian.partials.stats')

    {{-- Formulir Pencarian Bisnis --}}
    @include('staf_riset_data.lead.pencarian.partials.search-form')

    {{-- Manajemen Pencarian Terjadwal --}}
    @include('staf_riset_data.lead.pencarian.partials.schedules')

    {{-- Antrean Tinjau Hasil Pencarian --}}
    @include('staf_riset_data.lead.pencarian.partials.candidates')

    {{-- Modal Tambah Jadwal --}}
    @include('staf_riset_data.lead.pencarian.partials.modal-jadwal')

</div>
@endsection
