@extends('layouts.dashboard')

@section('title', 'Peninjauan Riset Prospek - Smart Service')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header Halaman --}}
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Peninjauan Riset Prospek</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Tinjau analisis kebutuhan, pembuktian fakta, dan rekomendasi produk.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    {{-- Tabel Riset Menunggu Peninjauan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] uppercase tracking-wider font-semibold">
                    <tr>
                        <th scope="col" class="py-3 px-4">Dokumen Riset</th>
                        <th scope="col" class="py-3 px-4">Prospek & Perusahaan</th>
                        <th scope="col" class="py-3 px-4">Brand</th>
                        <th scope="col" class="py-3 px-4 text-center">Skor Kecocokan</th>
                        <th scope="col" class="py-3 px-4">Analis</th>
                        <th scope="col" class="py-3 px-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @forelse ($researches as $res)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-[#0F172A]">{{ $res->title }}</div>
                                <div class="text-[11px] text-[#64748B] font-mono mt-0.5">{{ $res->research_number }} (v{{ $res->version }})</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-[#0F172A]">{{ $res->lead ? $res->lead->name : '-' }}</div>
                                @if ($res->lead && $res->lead->business)
                                    <div class="text-[11px] text-[#64748B]">{{ $res->lead->business->name }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700">
                                    {{ $res->brand ? $res->brand->name : '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($res->fit_score !== null)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $res->fit_score >= 70 ? 'bg-[#EAF0FF] text-[#1D2F8C]' : 'bg-slate-100 text-slate-700' }}">
                                        {{ number_format($res->fit_score, 1) }}%
                                    </span>
                                @else
                                    <span class="text-xs text-[#94A3B8] italic">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[#64748B] text-xs">
                                {{ $res->analyst ? $res->analyst->name : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center justify-center">
                                    <a
                                        href="{{ route('manajer_pemasaran.peninjauan-riset.show', $res) }}"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
                                    >
                                        Tinjau Riset
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#94A3B8]">
                                <svg class="h-10 w-10 mx-auto text-[#CBD5E1] mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="font-medium text-xs sm:text-sm text-[#64748B]">Tidak ada dokumen riset yang menunggu peninjauan.</p>
                                <p class="text-xs text-[#94A3B8] mt-0.5">Semua pengajuan riset telah diproses.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($researches->hasPages())
            <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $researches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
