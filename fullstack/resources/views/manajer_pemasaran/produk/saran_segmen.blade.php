@extends('layouts.dashboard')

@section('title', __('marketing_products.ai_segment_suggestions') . ' - ' . ($produk->name ?? $produk->nama))
@section('header-title', __('marketing_products.ai_segment_suggestions'))

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">
    {{-- Header & Navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                {{ __('marketing_products.ai_segment_suggestions') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                {{ $produk->name ?? $produk->nama }} —
                {{ __('marketing_products.product_type') }}: <span class="font-semibold text-[#0F172A]">{{ $produk->productType?->name ?? $produk->productType?->nama ?? 'Umum' }}</span>
                @if($produk->target_pasar)
                    | {{ __('marketing_products.target_market') }}: <span class="font-semibold text-[#0F172A]">{{ $produk->target_pasar }}</span>
                @endif
            </p>
        </div>
        <div class="shrink-0">
            <a
                href="{{ route('manajer_pemasaran.produk.show', $produk) }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Banner Analisis AI & Kepatuhan UU PDP --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="p-2.5 bg-[#1D2F8C] text-white rounded-lg shadow-xs flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div class="space-y-1.5 flex-1">
                <h3 class="text-sm font-bold text-[#0F172A]">{{ __('marketing_products.market_fit_analysis') }}</h3>
                <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">
                    {{ $analysisSummary }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-2 text-xs text-[#0F172A]">
                    <span class="inline-flex items-center gap-1 font-semibold">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('marketing_products.pdp_compliance') }}:
                    </span>
                    <span class="text-[#64748B]">{{ __('marketing_products.pdp_compliance_desc') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Rekomendasi Segmen --}}
    @if(empty($suggestions))
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-8 text-center shadow-xs">
            <div class="mx-auto w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h4 class="text-sm font-bold text-[#0F172A]">{{ __('marketing_products.no_segment_suggestions') }}</h4>
            <p class="text-xs text-[#64748B] mt-1 max-w-md mx-auto">
                {{ __('marketing_products.no_segment_suggestions_desc') }}
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($suggestions as $index => $item)
                @php
                    $score = $item['match_score'] ?? 80;
                    $filters = $item['filter_criteria'] ?? [];
                @endphp
                <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden">
                    <div class="p-5 space-y-3.5">
                        {{-- Header Kartu & Skor --}}
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                                {{ __('marketing_products.recommendation_label') }} #{{ $index + 1 }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-[#0F172A] border border-[#E2E8F0] flex items-center gap-1">
                                <span>{{ $score }}%</span>
                                <span class="text-[10px] font-normal text-[#64748B]">{{ __('marketing_products.match_label') }}</span>
                            </span>
                        </div>

                        {{-- Nama Segmen --}}
                        <div>
                            <h4 class="text-base font-bold text-[#0F172A] leading-snug">
                                {{ $item['segment_name'] ?? __('marketing_products.potential_segment') }}
                            </h4>
                            <p class="text-xs text-[#64748B] mt-0.5">
                                {{ __('marketing_products.target_market') }}: <span class="font-medium text-[#0F172A]">{{ $item['target_audience'] ?? '-' }}</span>
                            </p>
                        </div>

                        {{-- Alasan Relevansi AI --}}
                        <div class="p-3 rounded-lg bg-[#F8FAFC] text-xs text-[#64748B] leading-relaxed border border-[#E2E8F0]">
                            <strong class="text-[#0F172A] block mb-0.5 font-semibold">{{ __('marketing_products.match_reason_label') }}:</strong>
                            {{ $item['match_reason'] ?? '-' }}
                        </div>

                        {{-- Saluran Komunikasi yang Disarankan --}}
                        @if(!empty($item['recommended_channels']))
                            <div>
                                <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block mb-1">{{ __('marketing_products.priority_channels') }}:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($item['recommended_channels'] as $channel)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-[#0F172A] border border-[#E2E8F0] capitalize">
                                            {{ $channel }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Parameter Filter --}}
                        <div>
                            <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block mb-1">{{ __('marketing_products.filter_criteria') }}:</span>
                            <ul class="text-xs text-[#64748B] space-y-1">
                                @if(!empty($filters['city']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1D2F8C]"></span>
                                        <span>{{ __('marketing_products.filter_city') }}: <strong class="text-[#0F172A]">{{ $filters['city'] }}</strong></span>
                                    </li>
                                @endif
                                @if(!empty($filters['industry_category']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1D2F8C]"></span>
                                        <span>{{ __('marketing_products.filter_industry') }}: <strong class="text-[#0F172A]">{{ $filters['industry_category'] }}</strong></span>
                                    </li>
                                @endif
                                @if(!empty($filters['scale']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1D2F8C]"></span>
                                        <span>{{ __('marketing_products.filter_scale') }}: <strong class="text-[#0F172A]">{{ $filters['scale'] }}</strong></span>
                                    </li>
                                @endif
                                <li class="flex items-center gap-1.5 text-emerald-700 font-medium">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>{{ __('marketing_products.contact_permission') }}: <strong>{{ __('marketing_products.contact_required') }}</strong></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Tombol Terapkan --}}
                    <div class="p-4 bg-[#F8FAFC] border-t border-[#E2E8F0]">
                        <form action="{{ route('manajer_pemasaran.produk.saran-segmen.apply', $produk) }}" method="POST">
                            @csrf
                            <input type="hidden" name="segment_name" value="{{ $item['segment_name'] }}">
                            <input type="hidden" name="match_reason" value="{{ $item['match_reason'] ?? '' }}">

                            @foreach($filters as $fKey => $fVal)
                                <input type="hidden" name="filter_criteria[{{ $fKey }}]" value="{{ is_array($fVal) ? json_encode($fVal) : $fVal }}">
                            @endforeach

                            <button
                                type="submit"
                                class="w-full py-2 px-3 text-xs font-bold text-center text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-xl shadow-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span>{{ __('marketing_products.apply_as_segment') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
