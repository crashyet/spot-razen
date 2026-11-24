@extends('layouts.dashboard')

@section('title', 'Konfigurasi Bobot Skor Riset - Smart Service')

@section('content')
<div class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ __('modules.research_config.weights_title') }}</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ __('modules.research_config.weights_subtitle') }}</p>
        </div>
    </div>

    @if (session('status'))
        <div class="p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700 shadow-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel Bobot Global Aktif --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-[#0F172A]">Konfigurasi Bobot Global (Semua Brand)</h2>
                <p class="text-xs text-[#64748B]">Versi Aktif: <strong class="text-[#0F172A]">v{{ $globalWeights->first()?->version ?? 1 }}</strong></p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                Total: {{ number_format($globalWeights->sum('weight_percentage'), 2) }}%
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="py-2.5 px-3">Kunci Faktor</th>
                        <th class="py-2.5 px-3">Nama Faktor</th>
                        <th class="py-2.5 px-3 text-right">Bobot (%)</th>
                        <th class="py-2.5 px-3">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @forelse ($globalWeights as $gw)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-[11px] text-[#1D2F8C]">{{ $gw->factor_key }}</td>
                            <td class="py-2.5 px-3 font-semibold">{{ $gw->factor_label }}</td>
                            <td class="py-2.5 px-3 text-right font-bold text-[#0F172A]">{{ number_format($gw->weight_percentage, 2) }}%</td>
                            <td class="py-2.5 px-3 text-xs text-[#64748B]">{{ $gw->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-[#94A3B8]">Belum ada konfigurasi bobot global aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Buat Versi Bobot Baru --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-3 mb-4">
            <h2 class="text-base font-bold text-[#0F172A]">Buat Versi Konfigurasi Bobot Baru</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Perubahan bobot akan disimpan sebagai nomor versi baru tanpa mengubah histori riset lama.</p>
        </div>

        <form method="POST" action="{{ route('super_admin.konfigurasi-bobot.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">Cakupan Konfigurasi</label>
                    <select
                        name="scope_type"
                        required
                        class="w-full h-10 px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                        <option value="global">Global (Berlaku untuk Semua Brand)</option>
                        <option value="brand">Khusus Brand Tertentu</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">Brand (Jika Khusus Brand)</label>
                    <select
                        name="brand_id"
                        class="w-full h-10 px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]"
                    >
                        <option value="">-- Hanya jika cakupan Brand --</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border border-[#E2E8F0] rounded-xl p-4 bg-[#F8FAFC] space-y-3">
                <span class="block text-xs font-bold uppercase tracking-wider text-[#1D2F8C]">Daftar Faktor & Persentase Bobot</span>

                @php
                    $standardFactors = [
                        ['key' => 'need_alignment', 'label' => 'Kesesuaian Solusi & Kebutuhan', 'pct' => 30],
                        ['key' => 'budget_fit', 'label' => 'Daya Beli & Estimasi Anggaran', 'pct' => 20],
                        ['key' => 'business_scale', 'label' => 'Skala Bisnis & Kompleksitas Usaha', 'pct' => 20],
                        ['key' => 'urgency', 'label' => 'Urgensi Implementasi', 'pct' => 15],
                        ['key' => 'decision_authority', 'label' => 'Otoritas Pengambil Keputusan', 'pct' => 15],
                    ];
                @endphp

                @foreach ($standardFactors as $idx => $f)
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-center bg-white p-2.5 rounded-lg border border-[#E2E8F0]">
                        <div>
                            <input
                                type="text"
                                name="factors[{{ $idx }}][factor_key]"
                                value="{{ $f['key'] }}"
                                readonly
                                class="w-full h-9 px-2.5 py-1 text-xs font-mono bg-slate-100 border border-[#E2E8F0] rounded-lg text-slate-700"
                            >
                        </div>
                        <div class="sm:col-span-2">
                            <input
                                type="text"
                                name="factors[{{ $idx }}][factor_label]"
                                value="{{ $f['label'] }}"
                                required
                                class="w-full h-9 px-2.5 py-1 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A]"
                            >
                        </div>
                        <div class="flex items-center gap-1.5">
                            <input
                                type="number"
                                step="0.01"
                                min="0.01"
                                max="100"
                                name="factors[{{ $idx }}][weight_percentage]"
                                value="{{ $f['pct'] }}"
                                required
                                class="w-full h-9 px-2.5 py-1 text-xs text-right font-bold bg-white border border-[#E2E8F0] rounded-lg text-[#1D2F8C]"
                            >
                            <span class="text-xs font-bold text-[#64748B]">%</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-end pt-2">
                <button
                    type="submit"
                    class="w-fit inline-flex items-center justify-center px-4 py-2.5 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer whitespace-nowrap"
                >
                    Terapkan Versi Bobot Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
