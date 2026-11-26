@extends('layouts.dashboard')

@section('title', 'Edit Draf Proposal - ' . $proposal->proposal_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header Halaman Form Edit --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="mb-3">
                <a href="{{ route('staf_cs_sales.proposal.show', $proposal) }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                    {{ __('dashboard.back') }}
                </a>
            </div>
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
