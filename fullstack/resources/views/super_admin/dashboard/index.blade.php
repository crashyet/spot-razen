@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin - Smart Service')
@section('header-title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Sambutan Singkat --}}
    <div class="pt-1 pb-1">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ __('dashboard.welcome_user', ['name' => auth()->user()?->name ?? 'Super Admin']) }}
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ __('dashboard.welcome_desc') }}
        </p>
    </div>

    {{-- Ringkasan Administrasi Sistem (4 Kartu Compact Riil) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                {{ __('dashboard.active_brands') }}
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeBrandsCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">{{ __('dashboard.entities') }}</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                {{ __('dashboard.active_users') }}
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeUsersCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">{{ __('dashboard.accounts') }}</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                {{ __('dashboard.active_products') }}
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $activeProductsCount }}</span>
                <span class="text-[11px] text-[#64748B] font-medium">{{ __('dashboard.services') }}</span>
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-white shadow-xs">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B] block truncate">
                {{ __('dashboard.running_campaigns_count') }}
            </span>
            <div class="mt-1.5 flex items-baseline justify-between">
                <span class="text-xl sm:text-2xl font-bold text-[#1D2F8C]">{{ $runningCampaignsCount }}</span>
                <span class="text-[11px] text-emerald-600 font-medium">{{ __('dashboard.running') }}</span>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru (Tabel Data Nyata dari Audit Log) --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">{{ __('dashboard.recent_activities') }}</h3>
                <p class="text-xs text-[#64748B] mt-0.5">{{ __('dashboard.recent_activities_desc') }}</p>
            </div>
            <a
                href="{{ route('super_admin.audit-log.index') }}"
                class="text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors inline-flex items-center gap-1 self-start sm:self-auto"
            >
                {{ __('dashboard.view_all_activities') }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th class="px-4 py-2.5">{{ __('dashboard.time') }}</th>
                        <th class="px-4 py-2.5">{{ __('dashboard.user') }}</th>
                        <th class="px-4 py-2.5">{{ __('dashboard.activity') }}</th>
                        <th class="px-4 py-2.5">{{ __('dashboard.module') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($recentActivities as $activity)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-[#64748B]">
                                <span class="font-medium text-[#0F172A]">{{ $activity->created_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</span>
                                <span class="block text-[11px] text-[#94A3B8]">{{ $activity->created_at?->locale(app()->getLocale())->diffForHumans() }}</span>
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
                                {{ __('dashboard.no_audit_activities') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
