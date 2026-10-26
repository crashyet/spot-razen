@extends('layouts.dashboard')

@section('title', 'Mulai Riset Prospek Baru - Smart Service')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Navigasi Kembali --}}
    <div class="mb-5">
        <a
            href="{{ route('staf_riset_data.riset.index') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Riset</span>
        </a>
    </div>

    {{-- Kartu Form Pembuatan Riset Baru --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-4 mb-5">
            <h1 class="text-lg sm:text-xl font-bold text-[#0F172A]">Inisiasi Riset Prospek Baru</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Pilih prospek lead dan template kuesioner yang sesuai untuk memulai analisis mendalam.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700">
                <p class="font-semibold mb-1">Terdapat kesalahan pada formulir:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('staf_riset_data.riset.store') }}" class="space-y-4">
            @csrf

            {{-- Pemilihan Lead Prospek --}}
            <div>
                <label for="lead_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Pilih Prospek Lead <span class="text-rose-500">*</span>
                </label>
                @if ($lead)
                    <div class="p-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl flex items-center justify-between">
                        <div>
                            <div class="font-bold text-xs sm:text-sm text-[#0F172A]">{{ $lead->name }}</div>
                            <div class="text-xs text-[#64748B]">Brand: {{ $lead->brand->name }} | {{ $lead->business ? $lead->business->name : 'Individu' }}</div>
                        </div>
                        <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                    </div>
                @else
                    <select
                        id="lead_id"
                        name="lead_id"
                        required
                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                        <option value="">-- Pilih Prospek Lead --</option>
                        @foreach ($leads as $l)
                            <option value="{{ $l->id }}" {{ old('lead_id') == $l->id ? 'selected' : '' }}>
                                {{ $l->name }} ({{ $l->brand->name }}) - {{ $l->city ?? 'Tanpa Kota' }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            {{-- Pemilihan Template Riset --}}
            <div>
                <label for="template_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Template Kuesioner Riset <span class="text-rose-500">*</span>
                </label>
                <select
                    id="template_id"
                    name="template_id"
                    required
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                >
                    <option value="">-- Pilih Template Riset --</option>
                    @foreach ($templates as $tpl)
                        <option value="{{ $tpl->id }}" {{ old('template_id') == $tpl->id ? 'selected' : '' }}>
                            {{ $tpl->title }} ({{ $tpl->code }}) - Cakupan {{ ucfirst($tpl->scope_type) }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-[#64748B] mt-1">Template kuesioner akan menyediakan daftar pertanyaan analisis baku yang relevan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Judul Riset --}}
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        Judul Dokumen Riset <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $lead ? 'Analisis Kebutuhan ' . $lead->name : '') }}"
                        required
                        placeholder="Contoh: Analisis Kebutuhan Solusi ERP PT Alpha"
                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                </div>

                {{-- Tanggal Riset --}}
                <div>
                    <label for="research_date" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        Tanggal Riset <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="research_date"
                        name="research_date"
                        value="{{ old('research_date', date('Y-m-d')) }}"
                        required
                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                </div>
            </div>

            {{-- Ringkasan Awal --}}
            <div>
                <label for="executive_summary" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Ringkasan Eksekutif Awal (Opsional)
                </label>
                <textarea
                    id="executive_summary"
                    name="executive_summary"
                    rows="3"
                    placeholder="Gambaran umum profil dan latar belakang inisiasi riset prospek ini..."
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                >{{ old('executive_summary') }}</textarea>
            </div>

            {{-- Catatan Tambahan --}}
            <div>
                <label for="notes" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Catatan Internal (Opsional)
                </label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="2"
                    placeholder="Catatan tambahan untuk tim analisis..."
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                >{{ old('notes') }}</textarea>
            </div>

            {{-- Tombol Tindakan --}}
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0]">
                <a
                    href="{{ route('staf_riset_data.riset.index') }}"
                    class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#D6E4FF] transition-colors"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-5 py-2.5 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
                >
                    Buat Draf Riset
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
