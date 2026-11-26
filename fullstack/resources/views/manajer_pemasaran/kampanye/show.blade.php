@extends('layouts.dashboard')

@section('title', $kampanye->name . ' - Kampanye Pemasaran')
@section('header-title', 'Detail Kampanye')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    {{-- Header & Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    {{ $kampanye->name }}
                </h2>
                @if($kampanye->status === 'running')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Berjalan
                    </span>
                @elseif($kampanye->status === 'draft')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                        Draf
                    </span>
                @elseif($kampanye->status === 'paused')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Jeda
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        Selesai
                    </span>
                @endif
            </div>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Brand: <span class="font-semibold text-[#0F172A]">{{ $kampanye->brand->name ?? '—' }}</span> | Produk: <span class="font-semibold text-[#1D2F8C]">{{ $kampanye->product->name ?? '—' }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.kampanye.index') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
            <a
                href="{{ route('manajer_pemasaran.kampanye.index', ['action' => 'edit', 'edit_slug' => $kampanye->slug]) }}"
                class="px-4 py-1.5 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
            >
                Edit Kampanye
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->has('status'))
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900">
            {{ $errors->first('status') }}
        </div>
    @endif

    {{-- Kontrol Transisi Status Kampanye --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Kontrol Status Pelaksanaan</h3>
                <p class="text-xs text-[#0F172A] mt-0.5">Status saat ini: <strong>{{ $kampanye->statusLabel() }}</strong></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($kampanye->status !== 'running')
                    <form action="{{ route('manajer_pemasaran.kampanye.toggle-status', $kampanye) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="running">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition-colors"
                        >
                            Jalankan Kampanye
                        </button>
                    </form>
                @endif

                @if($kampanye->status === 'running')
                    <form action="{{ route('manajer_pemasaran.kampanye.toggle-status', $kampanye) }}" method="POST" data-confirm="Jeda kampanye ini sementara?">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="paused">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition-colors cursor-pointer"
                        >
                            Jeda Kampanye
                        </button>
                    </form>

                    <form action="{{ route('manajer_pemasaran.kampanye.toggle-status', $kampanye) }}" method="POST" data-confirm="Tandai kampanye ini sebagai selesai?">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="completed">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors cursor-pointer"
                        >
                            Tandai Selesai
                        </button>
                    </form>
                @endif

                @if($kampanye->status !== 'draft')
                    <form action="{{ route('manajer_pemasaran.kampanye.toggle-status', $kampanye) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="draft">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                        >
                            Kembalikan ke Draf
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if(!empty($missingRequirements))
            <div class="mt-3 p-3 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">
                <span class="font-semibold block mb-0.5">Syarat kelayakan kampanye belum lengkap:</span>
                <span class="text-amber-900">{{ implode(', ', $missingRequirements) }}</span>
            </div>
        @endif
    </div>

    {{-- Kartu Detail Kampanye --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Tujuan & Sasaran Strategis</h3>
                <p class="text-xs sm:text-sm text-[#0F172A] leading-relaxed whitespace-pre-line">
                    {{ $kampanye->objective ?: 'Belum ada penjelasan tujuan kampanye.' }}
                </p>
            </div>

            @if($kampanye->notes)
                <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-2">
                    <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Catatan Internal Tim</h3>
                    <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line">{{ $kampanye->notes }}</p>
                </div>
            @endif

            {{-- Informasi Ketergantungan Eksternal --}}
            <div class="p-4 rounded-xl bg-slate-100 border border-slate-200 text-xs text-[#64748B] leading-relaxed">
                <strong class="text-[#0F172A] block mb-1">Batasan Integrasi Layanan Eksternal:</strong>
                Data prospek aktual, integrasi API periklanan digital, dan pelacakan konversi real-time diproses melalui modul automasi terkait dan tidak disimulasikan sebagai angka tiruan.
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3 text-xs">
                <h3 class="font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Parameter Kampanye</h3>
                <div>
                    <span class="block text-[#64748B]">Jalur Pemasaran:</span>
                    <span class="font-semibold text-[#1D2F8C]">{{ $kampanye->channelLabel() }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Alokasi Anggaran:</span>
                    <span class="font-bold text-[#0F172A] text-sm">Rp {{ number_format($kampanye->budget, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Target Capaian:</span>
                    <span class="font-semibold text-[#0F172A]">{{ number_format($kampanye->target_metric, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Periode Pelaksanaan:</span>
                    <span class="text-[#0F172A]">{{ $kampanye->start_date ? $kampanye->start_date->format('d M Y') : '—' }} s/d {{ $kampanye->end_date ? $kampanye->end_date->format('d M Y') : '—' }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Penanggung Jawab:</span>
                    <span class="font-semibold text-[#0F172A]">{{ $kampanye->pic->name ?? 'Belum Ditugaskan' }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Slug Pengenal:</span>
                    <code class="font-mono text-[11px] text-[#1D2F8C] break-all">{{ $kampanye->slug }}</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
