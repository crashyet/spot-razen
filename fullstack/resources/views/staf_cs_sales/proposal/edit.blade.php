@extends('layouts.dashboard')

@section('title', 'Edit Draf Proposal - ' . $proposal->proposal_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header Halaman Form Edit --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('staf_cs_sales.proposal.show', $proposal) }}" class="inline-flex items-center gap-1.5 text-xs text-[#1D2F8C] font-semibold hover:underline mb-1">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Rincian Proposal
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Edit Draf Proposal Penawaran</h1>
            <p class="text-xs sm:text-sm text-[#64748B]">Perbarui rincian item, penawaran harga, atau ringkasan solusi untuk dokumen {{ $proposal->proposal_number }}.</p>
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
        'proposal' => $proposal,
        'actionUrl' => route('staf_cs_sales.proposal.update', $proposal),
        'selectedLead' => $proposal->lead,
        'selectedResearch' => $proposal->research,
        'approvedResearches' => collect(),
        'availableProducts' => $availableProducts,
        'availableSales' => $availableSales,
        'proposalTemplates' => $proposalTemplates ?? collect(),
    ])
</div>
@endsection
