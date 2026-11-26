@extends('layouts.dashboard')

@section('title', __('dashboard.brand_detail_title') . ' - ' . $brand->name)
@section('header-title', __('dashboard.brand_detail_title'))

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

    {{-- Header Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div
                class="h-10 w-10 sm:h-11 sm:w-11 rounded-xl flex items-center justify-center text-white text-sm sm:text-base font-bold shrink-0 shadow-xs"
                style="background-color: {{ $brand->primary_color ?? '#1D2F8C' }}"
            >
                {{ strtoupper(substr($brand->name, 0, 2)) }}
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                    {{ $brand->name }}
                </h2>
                <p class="text-xs text-[#64748B] mt-0.5">
                    {{ $brand->company_name ?: __('dashboard.obj_brand') }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                data-modal-open="modal-ubah-brand-{{ $brand->slug }}"
                class="w-fit inline-flex items-center justify-center h-10 px-4 rounded-xl bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer whitespace-nowrap"
            >
                {{ __('dashboard.edit_brand') }}
            </button>
            <a
                href="{{ route('super_admin.brand.index') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Tiga Card Informasi Identitas Brand --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
        {{-- Card 1: Status Operasional --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.operational_status') }}
            </span>
            <div class="mt-2.5 flex items-center">
                @if ($brand->is_active)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('dashboard.operating_active') }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                        {{ __('dashboard.operating_inactive') }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Card 2: Domain & Kontak --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.domain_and_contact') }}
            </span>
            <div class="mt-2 text-xs text-[#0F172A] space-y-1">
                <div class="truncate"><span class="text-[#64748B]">Domain:</span> {{ $brand->domain ?: '—' }}</div>
                <div class="truncate"><span class="text-[#64748B]">Email:</span> {{ $brand->sender_email ?: '—' }}</div>
                <div class="truncate"><span class="text-[#64748B]">WhatsApp:</span> {{ $brand->whatsapp_number ?: '—' }}</div>
            </div>
        </div>

        {{-- Card 3: Warna Identitas --}}
        <div class="bg-white p-4 rounded-xl border border-[#E2E8F0] shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                {{ __('dashboard.brand_color_identity') }}
            </span>
            <div class="mt-2.5 flex items-center gap-2.5">
                <span class="h-6 w-6 rounded-lg border border-[#CBD5E1] shadow-2xs shrink-0" style="background-color: {{ $brand->primary_color ?? '#1D2F8C' }}"></span>
                <span class="text-xs sm:text-sm font-mono font-semibold text-[#0F172A]">{{ $brand->primary_color ?? '#1D2F8C' }}</span>
            </div>
        </div>
    </div>

    {{-- Daftar Staf yang Memiliki Izin Akses --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm sm:text-base font-bold text-[#0F172A]">
            {{ __('dashboard.authorized_staff') }}
        </h3>
        <p class="text-xs text-[#64748B] mt-0.5 mb-3.5">
            {{ __('dashboard.authorized_staff_desc') }}
        </p>

        @if ($brand->users->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($brand->users as $user)
                    <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex flex-col justify-between">
                        <span class="text-xs sm:text-sm font-semibold text-[#0F172A] block leading-tight truncate">{{ $user->name }}</span>
                        <span class="text-[11px] text-[#64748B] block mt-1 font-medium">{{ $user->roleEnum()?->label() ?? $user->role }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-lg border border-dashed border-[#CBD5E1] text-center text-xs text-[#94A3B8]">
                {{ __('dashboard.no_staff_allocated') }}
            </div>
        @endif
    </div>

    {{-- Riwayat Log Aktivitas Brand --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm sm:text-base font-bold text-[#0F172A] mb-3">
            {{ __('dashboard.brand_activity_log') }}
        </h3>
        @if ($auditLogs->isNotEmpty())
            <div class="divide-y divide-[#E2E8F0]">
                @foreach ($auditLogs as $log)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs">
                        <div class="pr-2">
                            <span class="font-medium text-[#0F172A]">{{ $log->description ?? $log->action }}</span>
                            <span class="text-[#64748B] ml-1.5">{{ __('dashboard.by_user') }} <strong class="font-semibold text-[#334155]">{{ $log->user_name }}</strong></span>
                        </div>
                        <span class="text-[#94A3B8] shrink-0 text-[11px] font-medium self-start sm:self-auto">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-lg border border-dashed border-[#CBD5E1] text-center text-xs text-[#94A3B8]">
                {{ __('dashboard.no_brand_activity') }}
            </div>
        @endif
    </div>

    {{-- Modal Ubah Brand --}}
    <x-modal
        id="modal-ubah-brand-{{ $brand->slug }}"
        :title="__('forms.brand_edit_title', ['name' => $brand->name])"
        :description="__('forms.brand_edit_desc')"
        size="3xl"
        :autoOpen="(request('action') === 'edit' && request('edit_slug') === $brand->slug) || ($errors->any() && old('_action') === 'edit_brand' && old('_edit_slug') === $brand->slug)"
    >
        <form method="POST" action="{{ route('super_admin.brand.update', $brand->slug) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_brand">
            <input type="hidden" name="_edit_slug" value="{{ $brand->slug }}">
            @include('super_admin.brand.partials.form', ['brand' => $brand, 'users' => $users])
        </form>
    </x-modal>

</div>
@endsection
