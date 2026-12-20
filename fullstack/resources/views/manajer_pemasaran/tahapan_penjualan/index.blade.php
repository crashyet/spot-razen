@extends('layouts.dashboard')

@section('title', 'Tahapan Penjualan - RazenFlow')
@section('header-title', __('marketing_pipeline.pipeline_title'))

@section('content')
<div class="space-y-6">
    {{-- Notifikasi Sukses --}}
    @if (session('pesan_sukses'))
        <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm shadow-2xs">
            <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="font-medium">{{ session('pesan_sukses') }}</p>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('pesan_error') || $errors->any())
        <div class="flex items-start gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm shadow-2xs">
            <svg class="w-5 h-5 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <p class="font-semibold">{{ session('pesan_error') ?? 'Terdapat kendala pada formulir:' }}</p>
                @if ($errors->any())
                    <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-rose-700">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    {{-- Header Kontrol & Filter Tahapan Penjualan --}}
    @include('components.tahapan_penjualan.header')

    {{-- Tampilan Navigasi Tab Tahapan Penjualan atau Empty State --}}
    @if ($product && $pipelineData)
        @include('components.tahapan_penjualan.stage_list')
    @else
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-10 text-center shadow-xs">
            <div class="w-14 h-14 bg-blue-50 text-[#1D2F8C] rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-[#0F172A]">{{ __('marketing_pipeline.empty_no_product_title') }}</h3>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1 max-w-md mx-auto">
                {{ __('marketing_pipeline.empty_no_product_desc') }}
            </p>
        </div>
    @endif

    {{-- Daftar Prospek Belum Ditautkan ke Produk (DB-02) --}}
    @if (isset($unassignedProductLeads) && $unassignedProductLeads->isNotEmpty())
        <div class="bg-white border border-amber-200 rounded-2xl p-4 sm:p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-[#0F172A]">Prospek Belum Ditautkan Produk ({{ $unassignedProductLeads->count() }})</h3>
                    <p class="text-xs text-[#64748B]">Prospek berikut belum memiliki produk minat spesifik sehingga belum masuk ke papan tahapan produk tertentu.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($unassignedProductLeads as $uLead)
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#0F172A] truncate">{{ $uLead->nama }}</p>
                            <p class="text-[11px] text-[#64748B] truncate">{{ $uLead->business?->name ?? 'Individu' }} &bull; {{ $uLead->telepon ?: ($uLead->email ?: '-') }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800 shrink-0">{{ ucfirst($uLead->status ?: 'new') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Modal Alasan Kalah Wajib --}}
    @include('components.tahapan_penjualan.modal_alasan_kalah')

    {{-- Modal Kelola Tahapan Dinamis Khusus Manajer Pemasaran --}}
    @if ($product && auth()->user()->can('manageStages', $product))
        @include('components.tahapan_penjualan.modal_tahapan')
    @endif
</div>
@endsection
