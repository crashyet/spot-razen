@extends('layouts.dashboard')

@section('title', __('leads.detail_title', ['name' => $lead->name]))
@section('header-title', __('leads.detail_lead'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Gagal --}}
    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800 flex items-center gap-2.5" role="alert">
            <svg class="h-4 w-4 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3.75h.008M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Error Validasi Form (AK-03) --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 space-y-1" role="alert">
            <p class="font-bold">Gagal menyimpan perubahan. Mohon periksa isian berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Notifikasi Sukses --}}
    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800 flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Breadcrumb & Aksi Kembali --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <a href="{{ route('staf_riset_data.lead.index') }}" class="hover:text-[#1D2F8C] transition-colors">{{ __('leads.lead_database') }}</a>
            <span>/</span>
            <span class="text-[#0F172A] font-semibold truncate max-w-xs">{{ $lead->name }}</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button
                type="button"
                data-modal-open="modal-ubah-lead-detail"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>{{ __('leads.edit_lead') }}</span>
            </button>
            <button
                type="button"
                data-modal-open="modal-catat-izin"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>{{ __('leads.record_consent_status') }}</span>
            </button>
            <a
                href="{{ route('staf_riset_data.lead.index') }}"
                class="inline-flex items-center justify-center h-9 px-4 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs whitespace-nowrap"
            >
                {{ __('leads.back') }}
            </a>
        </div>
    </div>

    {{-- Detail Informasi Prospek --}}
    @include('staf_riset_data.lead.partials.show')

    {{-- Modal Terkait Prospek --}}
    @include('staf_riset_data.lead.partials.modal')

</div>
@endsection
