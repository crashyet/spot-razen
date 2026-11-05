@extends('layouts.dashboard')

@section('title', 'Saran Segmen AI - ' . ($produk->name ?? $produk->nama))
@section('header-title', 'Saran Segmen AI (SG-05)')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    {{-- Header & Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('manajer_pemasaran.produk.show', $produk) }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    Rekomendasi Segmen Pasar AI
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    SG-05
                </span>
            </div>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                Produk: <span class="font-semibold text-slate-800">{{ $produk->name ?? $produk->nama }}</span> | 
                Tipe: <span class="font-medium text-[#1D2F8C]">{{ $produk->productType?->name ?? $produk->productType?->nama ?? 'Umum' }}</span> |
                Target Pasar: <span class="font-medium text-slate-700">{{ $produk->target_pasar ?: 'Belum dispesifikasi' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.produk.show', $produk) }}"
                class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors"
            >
                Kembali ke Produk
            </a>
        </div>
    </div>

    {{-- Banner Analisis AI & Kepatuhan UU PDP --}}
    <div class="rounded-xl border border-indigo-100 bg-gradient-to-r from-indigo-50/70 via-blue-50/50 to-white p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="p-2.5 bg-indigo-600 text-white rounded-lg shadow-xs flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div class="space-y-1.5 flex-1">
                <h3 class="text-sm font-bold text-slate-900">Analisis Product-Market Fit AI (FastAPI Engine)</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $analysisSummary }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-2 text-xs text-indigo-700">
                    <span class="inline-flex items-center gap-1 font-semibold">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Kepatuhan UU PDP Otomatis:
                    </span>
                    <span class="text-slate-600">Hanya prospek dengan persetujuan kontak sah (opt-in) yang akan dimasukkan ke dalam daftar kirim segmen rekomendasi.</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Rekomendasi Segmen --}}
    @if(empty($suggestions))
        <div class="bg-white rounded-xl border border-slate-200 p-8 text-center">
            <div class="mx-auto w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-800">Belum ada saran segmen spesifik</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                AI tidak menemukan kecocokan atribut segmen baru atau database lead belum memiliki cukup data atribut kota/industri.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($suggestions as $index => $item)
                @php
                    $score = $item['match_score'] ?? 80;
                    $scoreColor = $score >= 85 ? 'emerald' : ($score >= 70 ? 'indigo' : 'amber');
                    $filters = $item['filter_criteria'] ?? [];
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden">
                    <div class="p-5 space-y-3.5">
                        {{-- Header Kartu & Skor --}}
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Rekomendasi #{{ $index + 1 }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-{{ $scoreColor }}-50 text-{{ $scoreColor }}-700 border border-{{ $scoreColor }}-200 flex items-center gap-1">
                                <span>🎯 {{ $score }}%</span>
                                <span class="text-[10px] font-normal">Cocok</span>
                            </span>
                        </div>

                        {{-- Nama Segmen --}}
                        <div>
                            <h4 class="text-base font-bold text-slate-900 leading-snug">
                                {{ $item['segment_name'] ?? 'Segmen Potensial' }}
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Target: <span class="font-medium text-slate-700">{{ $item['target_audience'] ?? '-' }}</span>
                            </p>
                        </div>

                        {{-- Alasan Relevansi AI --}}
                        <div class="p-3 rounded-lg bg-slate-50 text-xs text-slate-600 leading-relaxed border border-slate-100">
                            <strong class="text-slate-800 block mb-0.5 font-semibold">Alasan Kesesuaian:</strong>
                            {{ $item['match_reason'] ?? '-' }}
                        </div>

                        {{-- Saluran Komunikasi yang Disarankan --}}
                        @if(!empty($item['recommended_channels']))
                            <div>
                                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1">Kanal Prioritas:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($item['recommended_channels'] as $channel)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200 capitalize">
                                            {{ $channel }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Parameter Filter Database --}}
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1">Filter Kriteria:</span>
                            <ul class="text-xs text-slate-600 space-y-1">
                                @if(!empty($filters['city']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        <span>Kota: <strong>{{ $filters['city'] }}</strong></span>
                                    </li>
                                @endif
                                @if(!empty($filters['industry_category']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        <span>Industri: <strong>{{ $filters['industry_category'] }}</strong></span>
                                    </li>
                                @endif
                                @if(!empty($filters['scale']))
                                    <li class="flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        <span>Skala: <strong>{{ $filters['scale'] }}</strong></span>
                                    </li>
                                @endif
                                <li class="flex items-center gap-1.5 text-emerald-700 font-medium">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Izin Kontak: <strong>Wajib Granted</strong></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Tombol Terapkan --}}
                    <div class="p-4 bg-slate-50 border-t border-slate-100">
                        <form action="{{ route('manajer_pemasaran.produk.saran-segmen.apply', $produk) }}" method="POST">
                            @csrf
                            <input type="hidden" name="segment_name" value="{{ $item['segment_name'] }}">
                            <input type="hidden" name="match_reason" value="{{ $item['match_reason'] ?? '' }}">
                            
                            {{-- Filter Criteria JSON/Array fields --}}
                            @foreach($filters as $fKey => $fVal)
                                <input type="hidden" name="filter_criteria[{{ $fKey }}]" value="{{ is_array($fVal) ? json_encode($fVal) : $fVal }}">
                            @endforeach

                            <button
                                type="submit"
                                class="w-full py-2 px-3 text-xs font-bold text-center text-white bg-[#1D2F8C] hover:bg-[#17266F] rounded-lg shadow-xs transition-colors flex items-center justify-center gap-1.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span>Terapkan Sebagai Segmen Resmi</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
