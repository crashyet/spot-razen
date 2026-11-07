@extends('layouts.dashboard')

@section('title', 'Manajemen Template Pemasaran - Smart Service')
@section('header-title', 'Manajemen Template Pemasaran')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    @if(session('pesan_sukses'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-semibold text-emerald-800">
            {{ session('pesan_sukses') }}
        </div>
    @endif

    @if(session('pesan_error'))
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm font-semibold text-red-800">
            {{ session('pesan_error') }}
        </div>
    @endif

    @include('desainer_konten.template_pemasaran.partials.header', [
        'title' => 'Manajemen Template Pemasaran',
        'subtitle' => 'Kelola landing page, seksi proposal, dan naskah pesan komunikasi pemasaran.',
        'aiModalTarget' => 'modal-buat-template-ai',
        'aiActionLabel' => 'Buat Draf Otomatis AI (LP-01)',
        'modalTarget' => 'modal-tambah-template-pemasaran',
        'actionLabel' => 'Buat Template Manual',
    ])

    @include('desainer_konten.template_pemasaran.partials.filter')

    @include('desainer_konten.template_pemasaran.partials.table')

    @include('desainer_konten.template_pemasaran.partials.ai_modal')

    @include('desainer_konten.template_pemasaran.partials.modal')
</div>
@endsection
