@extends('layouts.dashboard')

@section('title', 'Detail Brand - ' . $brand->name)
@section('header-title', 'Detail Brand')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

    {{-- Header Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div
                class="h-10 w-10 rounded-xl flex items-center justify-center text-white text-sm font-bold shrink-0 shadow-xs"
                style="background-color: {{ $brand->primary_color ?? '#1D2F8C' }}"
            >
                {{ strtoupper(substr($brand->name, 0, 2)) }}
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
                    {{ $brand->name }}
                </h2>
                <p class="text-xs text-[#64748B]">
                    {{ $brand->company_name ?? 'Entitas Brand' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('super_admin.brand.index', ['action' => 'edit', 'edit_slug' => $brand->slug]) }}"
                class="px-3.5 py-1.5 rounded-lg bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#17266F] transition-colors"
            >
                Ubah Brand
            </a>
            <a
                href="{{ route('super_admin.brand.index') }}"
                class="px-3.5 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
            >
                Kembali
            </a>
        </div>
    </div>

    {{-- Detail Informasi Identitas Brand Compact --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Status Operasional</span>
            <div class="mt-1.5">
                @if ($brand->is_active)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Aktif Beroperasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                        Nonaktif
                    </span>
                @endif
            </div>
        </div>

        <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Domain & Kontak</span>
            <div class="mt-1.5 text-xs text-[#0F172A] space-y-0.5">
                <div><span class="text-[#64748B]">Domain:</span> {{ $brand->domain ?? '—' }}</div>
                <div><span class="text-[#64748B]">Email:</span> {{ $brand->sender_email ?? '—' }}</div>
                <div><span class="text-[#64748B]">WA:</span> {{ $brand->whatsapp_number ?? '—' }}</div>
            </div>
        </div>

        <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Warna Identitas</span>
            <div class="mt-1.5 flex items-center gap-2">
                <span class="h-5 w-5 rounded-md border border-[#E2E8F0]" style="background-color: {{ $brand->primary_color ?? '#1D2F8C' }}"></span>
                <span class="text-xs font-mono font-medium text-[#0F172A]">{{ $brand->primary_color ?? '#1D2F8C' }}</span>
            </div>
        </div>
    </div>

    {{-- Daftar Staf yang Memiliki Akses ke Brand Ini Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] mb-1">
            Staf dengan Izin Akses
        </h3>
        <p class="text-xs text-[#64748B] mb-3">
            Daftar pengguna internal yang telah diberikan otorisasi untuk mengakses modul bisnis di bawah brand ini.
        </p>

        @if ($brand->users->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                @foreach ($brand->users as $user)
                    <div class="p-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                        <span class="text-xs font-semibold text-[#0F172A] block leading-tight">{{ $user->name }}</span>
                        <span class="text-[10px] text-[#64748B] block mt-0.5">{{ $user->roleEnum()?->label() ?? $user->role }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#94A3B8]">Belum ada staf yang dialokasikan secara spesifik ke brand ini.</p>
        @endif
    </div>

    {{-- Riwayat Audit Terkait Brand Ini Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] mb-3">
            Riwayat Log Aktivitas Brand
        </h3>
        @if ($auditLogs->isNotEmpty())
            <div class="divide-y divide-[#E2E8F0]">
                @foreach ($auditLogs as $log)
                    <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs">
                        <div>
                            <span class="font-semibold text-[#0F172A]">{{ $log->description ?? $log->action }}</span>
                            <span class="text-[#64748B] ml-2">oleh {{ $log->user_name }}</span>
                        </div>
                        <span class="text-[#94A3B8] shrink-0 text-[11px]">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#94A3B8]">Belum ada catatan aktivitas audit untuk entitas brand ini.</p>
        @endif
    </div>

</div>
@endsection
