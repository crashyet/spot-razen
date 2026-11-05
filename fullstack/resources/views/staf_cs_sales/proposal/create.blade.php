@extends('layouts.dashboard')

@section('title', 'Buat Proposal Penawaran Solusi - Smart Service')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header Halaman Form Buat --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('staf_cs_sales.proposal.index') }}" class="inline-flex items-center gap-1.5 text-xs text-[#1D2F8C] font-semibold hover:underline mb-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Daftar Proposal
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Penyusunan Proposal Solusi Baru</h1>
            <p class="text-xs sm:text-sm text-[#64748B]">Rujuk hasil riset kebutuhan yang telah disetujui untuk menyusun penawaran solusi produk.</p>
        </div>
    </div>

    {{-- Alert Kesalahan Validasi --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
            <span class="font-bold block mb-1">Terdapat kesalahan pengisian formulir:</span>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kategori Partial: Formulir Proposal Bersama --}}
    @include('staf_cs_sales.proposal.partials.form', [
        'proposal' => null,
        'actionUrl' => route('staf_cs_sales.proposal.store'),
        'selectedLead' => $selectedLead,
        'selectedResearch' => $selectedResearch,
        'approvedResearches' => $approvedResearches,
        'availableProducts' => $availableProducts,
        'availableSales' => $availableSales,
        'proposalTemplates' => $proposalTemplates ?? collect(),
    ])
</div>
@endsection
