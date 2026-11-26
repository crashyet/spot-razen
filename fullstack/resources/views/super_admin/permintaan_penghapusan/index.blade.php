@extends('layouts.dashboard')

@section('title', __('modules.deletion_requests.title') . ' - RazenFlow')
@section('header-title', __('modules.deletion_requests.title'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Status / Sukses --}}
    @if (session('status'))
        <div class="flex items-center gap-2.5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs sm:text-sm shadow-xs">
            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="font-medium">{{ session('status') }}</p>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="flex items-center gap-2.5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs sm:text-sm shadow-xs">
            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Header Halaman & Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2 text-xs text-[#64748B] mb-1">
                <span>{{ __('dashboard.compliance_and_audit') }}</span>
                <span>/</span>
                <span class="text-[#0F172A] font-semibold">{{ __('modules.deletion_requests.title') }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                {{ __('modules.deletion_requests.title') }}
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                {{ __('modules.deletion_requests.subtitle') }}
            </p>
        </div>
        <button
            type="button"
            data-modal-open="modal-tambah-permintaan"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-[#17266F] text-white rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition-colors cursor-pointer shrink-0 self-start sm:self-auto"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.deletion_requests.add_request') }}</span>
        </button>
    </div>

    {{-- Filter Pencarian, Status, dan Brand --}}
    @include('super_admin.permintaan_penghapusan.partials.filter')

    {{-- Tabel Permintaan Penghapusan Data --}}
    @include('super_admin.permintaan_penghapusan.partials.table')

    {{-- Modal Tambah Permintaan Baru --}}
    @include('super_admin.permintaan_penghapusan.partials.modal')

</div>
@endsection
