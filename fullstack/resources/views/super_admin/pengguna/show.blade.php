@extends('layouts.dashboard')

@section('title', 'Detail Pengguna - ' . $pengguna->name)
@section('header-title', 'Detail Pengguna')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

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
            <a
                href="{{ route('super_admin.pengguna.index', ['action' => 'edit', 'edit_id' => $pengguna->id]) }}"
                class="w-fit inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs whitespace-nowrap"
            >
                Ubah Data
            </a>
            <a
                href="{{ route('super_admin.pengguna.index') }}"
                class="w-fit inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors shadow-2xs whitespace-nowrap"
            >
                Kembali
            </a>
        </div>
    </div>

    {{-- Ringkasan Informasi Akun Compact --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Peran Kewenangan</span>
            <div class="mt-1.5 flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                    {{ $pengguna->roleEnum()?->label() ?? $pengguna->role }}
                </span>
            </div>
        </div>

        <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Status Keaktifan</span>
            <div class="mt-1.5">
                @if ($pengguna->isActive())
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Aktif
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
            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Terdaftar Sejak</span>
            <div class="mt-1.5 text-xs sm:text-sm font-semibold text-[#0F172A]">
                {{ $pengguna->created_at?->format('d M Y, H:i') ?? '—' }}
            </div>
        </div>
    </div>

    {{-- Akses Brand Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] mb-2.5">
            Alokasi Akses Brand
        </h3>
        @if ($pengguna->isSuperAdmin())
            <div class="p-3 rounded-lg bg-[#EAF0FF]/50 border border-[#CBD5E1] text-xs text-[#1D2F8C]">
                Sebagai Super Admin, pengguna ini memiliki kewenangan penuh atas seluruh brand pada sistem.
            </div>
        @elseif ($pengguna->brands->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                @foreach ($pengguna->brands as $brand)
                    <div class="p-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                        <span class="text-xs font-semibold text-[#0F172A] block">{{ $brand->name }}</span>
                        <span class="text-[11px] text-[#64748B] block mt-0.5">{{ $brand->company_name ?? 'Entitas Bisnis' }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#94A3B8]">Belum ada brand yang dialokasikan untuk staf ini.</p>
        @endif
    </div>

    {{-- Riwayat Aktivitas Audit Terkait Pengguna Compact --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] mb-3">
            Riwayat Log Aktivitas Akun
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
            <p class="text-xs text-[#94A3B8]">Belum ada catatan aktivitas audit untuk akun ini.</p>
        @endif
    </div>

</div>
@endsection
