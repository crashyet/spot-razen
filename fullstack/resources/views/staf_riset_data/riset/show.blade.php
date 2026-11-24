@extends('layouts.dashboard')

@section('title', $research->title . ' - Smart Service')

@section('content')
<div class="max-w-5xl mx-auto pb-12">
    {{-- Notifikasi Status Sukses atau Error --}}
    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700 shadow-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Navigasi Atas & Tombol Tindakan Dokumen --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <a
                href="{{ route('staf_riset_data.riset.index') }}"
                class="inline-flex items-center gap-2 text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors mb-2"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Daftar Riset</span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ $research->title }}</h1>
            <p class="text-xs text-[#64748B] mt-0.5 font-mono">No: {{ $research->research_number }} &bull; Versi Dokumen: v{{ $research->version }}</p>
        </div>

        <div class="flex items-center gap-2.5">
            @if ($research->isEditable())
                <a
                    href="{{ route('staf_riset_data.riset.index', ['action' => 'edit', 'edit_id' => $research->id]) }}"
                    class="px-4 py-2 bg-[#EAF0FF] hover:bg-[#D6E4FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold rounded-xl transition-colors"
                >
                    {{ __('dashboard.edit') }}
                </a>

                <form method="POST" action="{{ route('staf_riset_data.riset.submit', $research) }}" data-confirm="Apakah Anda yakin data analisis dan rujukan bukti fakta sudah lengkap untuk diajukan ke manajer?">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
                    >
                        Ajukan untuk Ditinjau
                    </button>
                </form>
            @elseif ($research->status === 'submitted')
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-xs font-medium text-amber-800">
                    <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>Sedang Ditinjau Manajer</span>
                </span>
            @elseif ($research->status === 'approved')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#EAF0FF] text-[#1D2F8C] text-xs font-semibold">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Dokumen Disetujui (Terkunci)</span>
                </span>
            @endif
        </div>
    </div>

    {{-- Konten Detail Lengkap Dokumen Riset --}}
    @include('staf_riset_data.riset.partials.show')
</div>
@endsection
