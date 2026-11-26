@extends('layouts.dashboard')

@section('title', __('marketing_proposals.title') . ' - RazenFlow')
@section('header-title', __('marketing_proposals.title'))

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                {{ __('marketing_proposals.title') }}
            </h2>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                {{ __('marketing_proposals.description') }}
            </p>
        </div>
    </div>

    {{-- Notifikasi Status --}}
    @if (session('status'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2.5">
            <svg class="w-4.5 h-4.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter Peninjauan --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.peninjauan_proposal.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-end gap-3">
            {{-- Input Pencarian --}}
            <div class="w-full lg:flex-1 lg:min-w-0">
                <label for="filter-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('marketing_proposals.search') }}
                </label>
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        id="filter-search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('marketing_proposals.search_placeholder') }}"
                        class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white rounded-xl border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#CBD5E1] focus:ring-1 focus:ring-slate-200 focus:outline-none transition"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Kelompok Filter Dropdown & Aksi Responsif --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3 lg:shrink-0">
                {{-- Dropdown Brand --}}
                <div class="w-full sm:w-44 lg:w-48 shrink-0">
                    <label for="filter-brand" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                        {{ __('marketing_proposals.brand') }}
                    </label>
                    <x-custom-select
                        id="filter-brand"
                        name="brand_id"
                        :options="$brands->pluck('name', 'id')->toArray()"
                        :value="request('brand_id')"
                        :placeholder="__('marketing_proposals.all_brands')"
                    />
                </div>

                {{-- Dropdown Status Tinjauan --}}
                <div class="w-full sm:w-44 lg:w-48 shrink-0">
                    <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                        {{ __('marketing_proposals.review_status') }}
                    </label>
                    <x-custom-select
                        id="filter-status"
                        name="status"
                        :options="[
                            'submitted' => __('marketing_proposals.status_submitted'),
                            'approved' => __('marketing_proposals.status_approved'),
                            'draft' => __('marketing_proposals.status_draft'),
                            'rejected' => __('marketing_proposals.status_rejected'),
                        ]"
                        :value="request('status')"
                        :placeholder="__('marketing_proposals.all_active_statuses')"
                    />
                </div>

                {{-- Tombol Aksi --}}
                <div class="shrink-0 flex items-center gap-2">
                    <button
                        type="submit"
                        class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                        aria-label="{{ __('marketing_proposals.filter') }}"
                        title="{{ __('marketing_proposals.filter') }}"
                    >
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </button>
                    <x-button-reset
                        :href="route('manajer_pemasaran.peninjauan_proposal.index')"
                        :title="__('marketing_proposals.reset_filter')"
                        :label="__('marketing_proposals.reset_filter')"
                    />
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel Proposal Menunggu Review --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-semibold uppercase tracking-wider text-xs">
                        <th class="px-4 py-3.5 w-4/12 min-w-[220px]">{{ __('marketing_proposals.col_document') }}</th>
                        <th class="px-4 py-3.5 w-3/12 min-w-[160px]">{{ __('marketing_proposals.col_prospect_brand') }}</th>
                        <th class="px-4 py-3.5 w-2/12 min-w-[130px] text-right">{{ __('marketing_proposals.col_final_amount') }}</th>
                        <th class="px-4 py-3.5 w-1/12 min-w-[120px] text-center">{{ __('marketing_proposals.col_status') }}</th>
                        <th class="px-4 py-3.5 w-2/12 min-w-[140px]">{{ __('marketing_proposals.col_assigned_sales') }}</th>
                        <th class="px-4 py-3.5 w-1/12 min-w-[110px] text-center">{{ __('marketing_proposals.col_action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @forelse ($proposals as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-[#1D2F8C] block">{{ $p->proposal_number }}</span>
                                <span class="text-xs text-[#0F172A] block font-medium mt-0.5">{{ $p->title }}</span>
                                <span class="text-[11px] text-[#64748B] block mt-0.5">
                                    v{{ $p->version }} &bull; {{ __('marketing_proposals.submitted') }}: {{ $p->submitted_at?->format('d M Y') ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-[#0F172A] block">{{ $p->lead->name }}</span>
                                <span class="text-[11px] text-[#64748B] block mt-0.5">{{ $p->brand->name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold whitespace-nowrap">
                                Rp {{ number_format($p->final_offered_value, 0, ',', '.') }}
                                @if ($p->discount_amount > 0)
                                    <span class="block text-[11px] text-rose-600 font-normal mt-0.5">
                                        {{ __('marketing_proposals.discount') }} Rp {{ number_format($p->discount_amount, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                @php
                                    $badgeStyle = match ($p->status) {
                                        'submitted' => 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold border border-[#1D2F8C]/30',
                                        'approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold',
                                        'draft' => 'bg-slate-100 text-slate-700 font-medium',
                                        'rejected' => 'bg-rose-50 text-rose-700 font-medium',
                                        default => 'bg-slate-100 text-slate-700 font-medium',
                                    };
                                    $statusText = match ($p->status) {
                                        'submitted' => __('marketing_proposals.status_submitted'),
                                        'approved' => __('marketing_proposals.status_approved'),
                                        'draft' => __('marketing_proposals.status_draft'),
                                        'rejected' => __('marketing_proposals.status_rejected'),
                                        default => ucfirst($p->status),
                                    };
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs {{ $badgeStyle }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="text-xs text-[#0F172A] block font-medium">{{ $p->assignedSales?->name ?? __('marketing_proposals.unassigned_pic') }}</span>
                                <span class="text-[11px] text-[#64748B] block mt-0.5">{{ __('marketing_proposals.author') }}: {{ $p->author?->name ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <a
                                    href="{{ route('manajer_pemasaran.peninjauan_proposal.show', $p) }}"
                                    class="h-8 px-3 inline-flex items-center justify-center rounded-lg bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs font-semibold transition-colors shadow-xs"
                                >
                                    {{ $p->status === 'submitted' ? __('marketing_proposals.review_proposal') : __('marketing_proposals.view_details') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        @php
                            $hasFilter = request()->filled('search') || request()->filled('brand_id') || request()->filled('status');
                        @endphp
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-xs sm:text-sm font-medium text-slate-600">
                                    {{ $hasFilter ? __('marketing_proposals.empty_filter') : __('marketing_proposals.empty_proposals') }}
                                </p>
                                @if($hasFilter)
                                    <div class="mt-3">
                                        <a href="{{ route('manajer_pemasaran.peninjauan_proposal.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-[#1D2F8C] bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            {{ __('marketing_proposals.reset_filter') }}
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($proposals->hasPages())
            <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $proposals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
