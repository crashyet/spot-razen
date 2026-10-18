@extends('layouts.dashboard')

@section('title', $template->title . ' - Template Riset')

@section('content')
<div class="max-w-4xl mx-auto pb-12">
    <div class="flex items-center justify-between gap-4 mb-5">
        <a
            href="{{ route('super_admin.template-riset.index') }}"
            class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Daftar Template</span>
        </a>

        @if ($template->prospectResearches()->count() === 0)
            <form method="POST" action="{{ route('super_admin.template-riset.destroy', $template) }}" data-confirm="Hapus template riset ini secara permanen?">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-lg border border-rose-200 transition-colors"
                >
                    Hapus Template
                </button>
            </form>
        @endif
    </div>

    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    {{-- Detail Template --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 mb-6 shadow-xs">
        <div class="flex items-start justify-between gap-4 border-b border-[#E2E8F0] pb-4 mb-4">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-[#0F172A]">{{ $template->title }}</h1>
                <p class="text-xs text-[#64748B] font-mono mt-0.5">Kode: {{ $template->code }} &bull; Versi: v{{ $template->version }}</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                {{ ucfirst($template->scope_type) }} {{ $template->brand ? ' - ' . $template->brand->name : '' }}
            </span>
        </div>

        @if ($template->description)
            <p class="text-xs sm:text-sm text-[#475569] mb-3">{{ $template->description }}</p>
        @endif

        <div class="text-[11px] text-[#64748B]">
            Target Industri: <strong class="text-[#0F172A]">{{ $template->target_industry ?? 'Semua Sektor' }}</strong>
            &bull; Pembuat: <strong class="text-[#0F172A]">{{ $template->creator ? $template->creator->name : '-' }}</strong>
        </div>
    </div>

    {{-- Daftar Pertanyaan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3 mb-4">Daftar Pertanyaan Template ({{ $template->questions->count() }})</h2>

        <div class="space-y-3">
            @forelse ($template->questions as $q)
                <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="font-bold text-[#1D2F8C] uppercase tracking-wider text-[10px]">{{ $q->section_name }}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded text-[10px] bg-slate-200 text-slate-700 font-mono">{{ $q->field_type }}</span>
                            @if ($q->scoring_factor_key)
                                <span class="px-2 py-0.5 rounded text-[10px] bg-[#EAF0FF] text-[#1D2F8C] font-mono">{{ $q->scoring_factor_key }}</span>
                            @endif
                        </div>
                    </div>
                    <p class="font-semibold text-[#0F172A]">{{ $loop->iteration }}. {{ $q->question_text }}</p>
                    @if (!empty($q->options))
                        <div class="mt-2 text-[11px] text-[#64748B]">
                            Pilihan: {{ implode(', ', $q->options) }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-[#94A3B8] italic">Belum ada pertanyaan pada template ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
