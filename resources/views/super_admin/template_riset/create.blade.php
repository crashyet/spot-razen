@extends('layouts.dashboard')

@section('title', 'Tambah Template Riset - Smart Service')

@section('content')
<div class="max-w-4xl mx-auto pb-12">
    <div class="mb-5">
        <a
            href="{{ route('super_admin.template-riset.index') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Template</span>
        </a>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-4 mb-5">
            <h1 class="text-lg sm:text-xl font-bold text-[#0F172A]">Buat Template Riset Baru</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Definisikan kerangka pertanyaan riset prospek global atau khusus brand.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('super_admin.template-riset.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="scope_type" class="block text-xs font-semibold text-[#0F172A] mb-1">Cakupan Template <span class="text-rose-500">*</span></label>
                    <select
                        id="scope_type"
                        name="scope_type"
                        required
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                        <option value="global" {{ old('scope_type') === 'global' ? 'selected' : '' }}>Global (Semua Brand)</option>
                        <option value="brand" {{ old('scope_type') === 'brand' ? 'selected' : '' }}>Khusus Brand Tertentu</option>
                    </select>
                </div>

                <div>
                    <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Brand Pemilik</label>
                    <select
                        id="brand_id"
                        name="brand_id"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                        <option value="">-- Hanya jika cakupan Brand --</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}" {{ old('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="code" class="block text-xs font-semibold text-[#0F172A] mb-1">Kode Template <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        required
                        placeholder="Contoh: TPL-RETAIL-01"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] uppercase font-mono"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1">Judul Template <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        placeholder="Contoh: Template Riset Sektor Ritel & Distribusi"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                </div>

                <div>
                    <label for="target_industry" class="block text-xs font-semibold text-[#0F172A] mb-1">Target Industri / Sektor</label>
                    <input
                        type="text"
                        id="target_industry"
                        name="target_industry"
                        value="{{ old('target_industry') }}"
                        placeholder="Contoh: Manufaktur, Distribusi, Perhotelan"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-[#0F172A] mb-1">Deskripsi Template</label>
                <textarea
                    id="description"
                    name="description"
                    rows="2"
                    placeholder="Tujuan dan panduan penggunaan template..."
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                >{{ old('description') }}</textarea>
            </div>

            {{-- Seksi Pertanyaan Awal --}}
            <div class="border-t border-[#E2E8F0] pt-4">
                <h2 class="text-sm font-bold text-[#0F172A] mb-3">Daftar Pertanyaan Kuesioner</h2>

                <div class="space-y-4">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Seksi Pertanyaan</label>
                                    <input
                                        type="text"
                                        name="questions[{{ $i }}][section_name]"
                                        value="{{ old("questions.{$i}.section_name", $i === 0 ? 'Profil Usaha' : ($i === 1 ? 'Kendala Operasional' : 'Kesiapan Anggaran')) }}"
                                        class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                    >
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tipe Input</label>
                                    <select
                                        name="questions[{{ $i }}][field_type]"
                                        class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                    >
                                        <option value="text">Teks Singkat</option>
                                        <option value="textarea" {{ $i === 1 ? 'selected' : '' }}>Teks Panjang (Textarea)</option>
                                        <option value="select">Pilihan Tunggal (Select)</option>
                                        <option value="number">Angka (Number)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Faktor Bobot Penilaian</label>
                                    <select
                                        name="questions[{{ $i }}][scoring_factor_key]"
                                        class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                    >
                                        <option value="">-- Tanpa Faktor Khusus --</option>
                                        <option value="business_scale" {{ $i === 0 ? 'selected' : '' }}>Skala Bisnis (business_scale)</option>
                                        <option value="need_alignment" {{ $i === 1 ? 'selected' : '' }}>Kesesuaian Solusi (need_alignment)</option>
                                        <option value="budget_fit" {{ $i === 2 ? 'selected' : '' }}>Daya Beli / Anggaran (budget_fit)</option>
                                        <option value="urgency">Urgensi (urgency)</option>
                                        <option value="decision_authority">Otoritas Keputusan (decision_authority)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Teks Pertanyaan {{ $i + 1 }}</label>
                                <textarea
                                    name="questions[{{ $i }}][question_text]"
                                    rows="2"
                                    placeholder="Tuliskan teks pertanyaan kuesioner..."
                                    class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                >{{ old("questions.{$i}.question_text") }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0]">
                <a
                    href="{{ route('super_admin.template-riset.index') }}"
                    class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#D6E4FF] transition-colors"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
                >
                    Simpan Template
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
