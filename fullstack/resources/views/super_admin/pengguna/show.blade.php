@extends('layouts.dashboard')

@section('title', __('dashboard.user_detail_title') . ' - ' . $pengguna->name)
@section('header-title', __('dashboard.user_detail_title'))

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Notifikasi Sukses / Error --}}
    @if (session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5 shadow-2xs">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm text-rose-800 flex items-center gap-2.5 shadow-2xs">
            <svg class="h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                {{ $pengguna->name }}
            </h2>
            <p class="text-xs text-[#64748B] mt-0.5">
                {{ $pengguna->email }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                data-modal-open="modal-ubah-pengguna-{{ $pengguna->id }}"
                class="w-fit inline-flex items-center justify-center h-10 px-4 rounded-xl bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer whitespace-nowrap"
            >
                {{ __('dashboard.edit_user_data') }}
            </button>
            <a
                href="{{ route('super_admin.pengguna.index') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Tiga Card Ringkasan Informasi Akun Pengguna --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
        {{-- Card 1: Peran Kewenangan --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.role_authority') }}
            </span>
            <div class="mt-2.5 flex items-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                    {{ $pengguna->roleEnum()?->label() ?? $pengguna->role }}
                </span>
            </div>
        </div>

        {{-- Card 2: Status Keaktifan --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.activation_status') }}
            </span>
            <div class="mt-2.5 flex items-center">
                @if ($pengguna->isActive())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('dashboard.active') }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                        {{ __('dashboard.inactive') }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Card 3: Terdaftar Sejak --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.registered_since') }}
            </span>
            <div class="mt-2.5 text-xs sm:text-sm font-semibold text-[#0F172A]">
                {{ $pengguna->created_at?->translatedFormat('d M Y, H:i') ?? '—' }}
            </div>
        </div>
    </div>

    {{-- Alokasi Akses Brand --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm sm:text-base font-bold text-[#0F172A] mb-3">
            {{ __('dashboard.brand_access_allocation') }}
        </h3>
        @if ($pengguna->isSuperAdmin())
            <div class="p-3.5 rounded-lg bg-[#EAF0FF]/60 border border-[#CBD5E1] text-xs sm:text-sm text-[#1D2F8C] flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ __('dashboard.super_admin_all_brands_note') }}</span>
            </div>
        @elseif ($pengguna->brands->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($pengguna->brands as $brand)
                    <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex flex-col justify-between">
                        <span class="text-xs sm:text-sm font-semibold text-[#0F172A] block leading-tight truncate">{{ $brand->name }}</span>
                        <span class="text-[11px] text-[#64748B] block mt-1 font-medium truncate">{{ $brand->company_name ?: __('dashboard.obj_brand') }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-lg border border-dashed border-[#CBD5E1] text-center text-xs text-[#94A3B8]">
                {{ __('dashboard.no_brands_allocated_user') }}
            </div>
        @endif
    </div>

    {{-- Riwayat Log Aktivitas Akun --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm sm:text-base font-bold text-[#0F172A] mb-3">
            {{ __('dashboard.user_activity_log') }}
        </h3>
        @if ($auditLogs->isNotEmpty())
            <div class="divide-y divide-[#E2E8F0]">
                @foreach ($auditLogs as $log)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-start justify-between gap-1.5 text-xs">
                        <div class="space-y-1 pr-4 min-w-0 flex-1">
                            <p class="font-medium text-[#0F172A] leading-relaxed break-words">
                                {{ $log->description ?? $log->action }}
                            </p>
                            <p class="text-[11px] text-[#64748B]">
                                {{ __('dashboard.by_user') }} <strong class="font-semibold text-[#334155]">{{ $log->user_name }}</strong>
                            </p>
                        </div>
                        <span class="text-[#94A3B8] shrink-0 text-[11px] font-medium whitespace-nowrap self-start">
                            {{ $log->created_at?->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-lg border border-dashed border-[#CBD5E1] text-center text-xs text-[#94A3B8]">
                {{ __('dashboard.no_user_activity') }}
            </div>
        @endif
    </div>

    {{-- Modal Ubah Pengguna --}}
    <x-modal
        id="modal-ubah-pengguna-{{ $pengguna->id }}"
        :title="__('forms.user_edit_title', ['name' => $pengguna->name])"
        :description="__('forms.user_edit_desc')"
        size="2xl"
        :autoOpen="(request('action') === 'edit' && (string)request('edit_id') === (string)$pengguna->id) || ($errors->any() && old('_action') === 'edit_user' && (string)old('_edit_user_id') === (string)$pengguna->id)"
    >
        <form method="POST" action="{{ route('super_admin.pengguna.update', $pengguna) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_user">
            <input type="hidden" name="_edit_user_id" value="{{ $pengguna->id }}">
            @include('super_admin.pengguna.partials.form', ['user' => $pengguna, 'roles' => $roles, 'brands' => $brands])
        </form>
    </x-modal>

</div>
@endsection
