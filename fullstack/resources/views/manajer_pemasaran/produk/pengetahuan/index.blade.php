@extends('layouts.dashboard')

@section('title', __('marketing_products.ai_knowledge_base') . ' - ' . $produk->name)
@section('header-title', __('marketing_products.ai_knowledge_base'))

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">
    {{-- Header & Navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1 border-b border-[#E2E8F0]">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                {{ __('marketing_products.ai_knowledge_base') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                {{ $produk->name }} — {{ __('marketing_products.ai_knowledge_desc') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if(!empty($produk->faq))
                <form action="{{ route('manajer_pemasaran.produk.pengetahuan.sync-faq', $produk) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition-colors cursor-pointer flex items-center gap-1.5 shadow-xs"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>{{ __('marketing_products.sync_faq_to_ai') }}</span>
                    </button>
                </form>
            @endif
            <button
                type="button"
                data-modal-open="modal-tambah-materi-pengetahuan"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ __('marketing_products.add_material') }}</span>
            </button>
            <a
                href="{{ route('manajer_pemasaran.produk.show', $produk) }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800 flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if(session('status_warning'))
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ session('status_warning') }}</span>
        </div>
    @endif

    {{-- Kartu Ringkasan Metrik Materi Pengetahuan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                {{ __('marketing_products.total_documents') }}
            </span>
            <span class="text-2xl font-bold text-[#0F172A] mt-1 block">{{ $documents->count() }}</span>
        </div>
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                {{ __('marketing_products.ready_documents') }}
            </span>
            <span class="text-2xl font-bold text-[#0F172A] mt-1 block">
                {{ $documents->where('status_indeks', 'terindeks')->count() }}
            </span>
        </div>
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">
                {{ __('marketing_products.processing_documents') }}
            </span>
            <span class="text-2xl font-bold text-[#0F172A] mt-1 block">
                {{ $documents->where('status_indeks', 'menunggu')->count() }}
            </span>
        </div>
    </div>

    {{-- Tabel Daftar Dokumen Materi Pengetahuan --}}
    @include('manajer_pemasaran.produk.pengetahuan.partials.tabel_dokumen')

    {{-- Modal Pop-up Tambah Materi Pengetahuan --}}
    @include('manajer_pemasaran.produk.pengetahuan.partials.modal_tambah')
</div>
@endsection
