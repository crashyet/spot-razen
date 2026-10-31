@extends('layouts.dashboard')

@section('title', 'Impor Batch Prospek - Smart Service')
@section('header-title', 'Impor Prospek')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">

    {{-- Header Halaman & Tombol Navigasi Kembali --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Impor Data Prospek Batch
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Unggah berkas CSV atau XLSX, petakan kolom data, dan tentukan dasar hukum perolehan data.
            </p>
        </div>
        <a
            href="{{ route('staf_riset_data.lead.index') }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors self-start sm:self-auto"
        >
            Kembali ke Daftar
        </a>
    </div>

    {{-- Notifikasi Error Validasi Global --}}
    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1">
            <span class="font-bold block">Terdapat kendala pada proses impor:</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tahap 1: Unggah Berkas --}}
    @if ($step === 'upload')
        @include('staf_riset_data.lead.partials.import-upload')
    @endif

    {{-- Tahap 2: Pemetaan Kolom & Pratinjau --}}
    @if ($step === 'mapping')
        @include('staf_riset_data.lead.partials.import-mapping')
    @endif

    {{-- Tahap 3: Pelacakan Antrean & Status Impor (R11) --}}
    @if ($step === 'status' && isset($batch))
        @include('staf_riset_data.lead.partials.import-status')
    @endif

    {{-- Tahap 4: Hasil & Laporan Impor --}}
    @if ($step === 'result' && isset($result))
        @include('staf_riset_data.lead.partials.import-result')
    @endif

</div>
@endsection
