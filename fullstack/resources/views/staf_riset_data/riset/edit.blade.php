@extends('layouts.dashboard')

@section('title', 'Lengkapi Analisis Riset - Smart Service')

@section('content')
<div class="max-w-5xl mx-auto pb-12">
    {{-- Navigasi Kembali & Info Singkat --}}
    <div class="flex items-center justify-between gap-4 mb-5">
        <a
            href="{{ route('staf_riset_data.riset.show', $research) }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Detail Riset</span>
        </a>

        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <span>Dokumen: <strong class="text-[#0F172A] font-mono">{{ $research->research_number }}</strong></span>
            <span>&bull;</span>
            <span>Versi: <strong class="text-[#0F172A]">v{{ $research->version }}</strong></span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700">
            <p class="font-semibold mb-1">Terdapat kesalahan validasi input:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staf_riset_data.riset.update', $research) }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. Informasi Pokok Riset --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="border-b border-[#E2E8F0] pb-3 mb-4">
                <h1 class="text-base sm:text-lg font-bold text-[#0F172A]">Informasi Utama Riset</h1>
                <p class="text-xs text-[#64748B] mt-0.5">Prospek: <strong class="text-[#0F172A]">{{ $research->lead->name }}</strong> (Brand: {{ $research->brand->name }})</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        Judul Dokumen Riset <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $research->title) }}"
                        required
                        class="w-full px-3.5 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                </div>

                <div>
                    <label for="research_date" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        Tanggal Riset <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="research_date"
                        name="research_date"
                        value="{{ old('research_date', $research->research_date->toDateString()) }}"
                        required
                        class="w-full px-3.5 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                </div>
            </div>

            <div class="mt-4">
                <label for="executive_summary" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Ringkasan Eksekutif Analisis
                </label>
                <textarea
                    id="executive_summary"
                    name="executive_summary"
                    rows="3"
                    placeholder="Ringkasan temuan kunci dan potensi penawaran solusi produk..."
                    class="w-full px-3.5 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                >{{ old('executive_summary', $research->executive_summary) }}</textarea>
            </div>
        </div>

        {{-- 2. Kuesioner Analisis Berdasarkan Template --}}
        @include('staf_riset_data.riset.partials.form-analisis')

        {{-- 3. Identifikasi Kebutuhan, Sumber Fakta, dan Rekomendasi Produk --}}
        @include('staf_riset_data.riset.partials.form-temuan')

        {{-- Tombol Aksi Simpan --}}
        <div class="sticky bottom-4 z-20 bg-white/90 backdrop-blur-md border border-[#E2E8F0] p-4 rounded-2xl shadow-lg flex items-center justify-between">
            <span class="text-xs text-[#64748B]">Perubahan akan menghitung ulang skor kecocokan secara otomatis.</span>
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('staf_riset_data.riset.show', $research) }}"
                    class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#D6E4FF] transition-colors"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
                >
                    Simpan Perubahan & Hitung Skor
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
