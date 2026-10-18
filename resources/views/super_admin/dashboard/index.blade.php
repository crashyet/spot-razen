@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin - Smart Service')
@section('header-title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Sambutan Singkat --}}
    <div class="pt-1 pb-1">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            Selamat Datang, Super Admin
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            Pantau kinerja pemasaran dan aktivitas sistem.
        </p>
    </div>

    {{-- Ringkasan Administrasi Sistem (4 Kartu Compact Riil) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                Brand Aktif
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeBrandsCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">Entitas</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                Pengguna Aktif
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeUsersCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">Akun</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                Produk Aktif
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeProductsCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">Layanan</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                Kampanye Berjalan
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#1D2F8C]">{{ $runningCampaignsCount }}</span>
                <span class="text-[11px] text-emerald-600 font-medium">Berjalan</span>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru (Tabel Data Nyata dari Audit Log) --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">Aktivitas Terbaru</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Catatan tindakan administratif dan aktivitas pengguna terkini.</p>
            </div>
            <a
                href="{{ route('super_admin.audit-log.index') }}"
                class="text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors inline-flex items-center gap-1 self-start sm:self-auto"
            >
                Lihat Semua Aktivitas
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th class="px-4 py-2.5">Waktu</th>
                        <th class="px-4 py-2.5">Pengguna</th>
                        <th class="px-4 py-2.5">Aktivitas</th>
                        <th class="px-4 py-2.5">Modul</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($recentActivities as $activity)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-[#64748B]">
                                <span class="font-medium text-[#0F172A]">{{ $activity->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                                <span class="block text-[11px] text-[#94A3B8]">{{ $activity->created_at?->diffForHumans() }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold text-[#0F172A] block">{{ $activity->user_name }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $activity->user?->roleEnum()?->label() ?? $activity->user_role ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-[#EAF0FF] text-[#1D2F8C]">
                                    {{ $activity->actionLabel() }}
                                </span>
                                @if ($activity->description)
                                    <p class="text-xs text-[#64748B] mt-0.5 line-clamp-1">{{ $activity->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-[#64748B]">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-[#0F172A] text-[11px] font-medium">
                                    {{ $activity->objectLabel() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-xs text-[#64748B]">
                                Belum ada aktivitas audit log yang tercatat pada sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
