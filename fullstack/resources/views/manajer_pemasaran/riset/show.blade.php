@extends('layouts.dashboard')

@section('title', 'Tinjau Riset: ' . $research->title . ' - Smart Service')

@section('content')
<div class="max-w-5xl mx-auto pb-12">
    {{-- Navigasi Kembali --}}
    <div class="flex items-center justify-between gap-4 mb-5">
        <a
            href="{{ route('manajer_pemasaran.peninjauan-riset.index') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Peninjauan</span>
        </a>

        <div class="text-xs text-[#64748B]">
            Status: <span class="font-semibold text-[#1D2F8C] uppercase">{{ $research->status }}</span>
        </div>
    </div>

    {{-- Panel Keputusan Manajer (Sticky Top / Header) --}}
    @if ($research->status === 'submitted')
        <div class="bg-white border-2 border-[#1D2F8C]/20 rounded-2xl p-5 mb-6 shadow-md">
            <h2 class="text-sm sm:text-base font-bold text-[#0F172A] mb-1">Keputusan Peninjauan Dokumen</h2>
            <p class="text-xs text-[#64748B] mb-4">Setujui untuk mengunci snapshot resmi riset, atau kembalikan ke analis dengan catatan revisi.</p>

            <form method="POST" action="{{ route('manajer_pemasaran.peninjauan-riset.review', $research) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="review_notes" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        Catatan / Ulasan Manajer
                    </label>
                    <textarea
                        id="review_notes"
                        name="review_notes"
                        rows="2"
                        placeholder="Berikan instruksi revisi atau catatan persetujuan..."
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >{{ old('review_notes') }}</textarea>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                    <button
                        type="submit"
                        name="action"
                        value="rejected"
                        class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs sm:text-sm font-semibold rounded-xl border border-rose-200 transition-colors"
                        data-confirm="Tolak dokumen riset ini secara permanen?"
                    >
                        Tolak Riset
                    </button>

                    <button
                        type="submit"
                        name="action"
                        value="request_revision"
                        class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs sm:text-sm font-semibold rounded-xl border border-amber-300 transition-colors"
                        data-confirm="Kembalikan dokumen ke analis untuk perbaikan versi baru?"
                    >
                        Minta Revisi
                    </button>

                    <button
                        type="submit"
                        name="action"
                        value="approved"
                        class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
                        data-confirm="Setujui dokumen riset ini? Dokumen akan dikunci dan snapshot immutable akan dibuat untuk penawaran produk."
                    >
                        Setujui Riset
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Konten Detail Dokumen Riset --}}
    @include('staf_riset_data.riset.partials.show')
</div>
@endsection
