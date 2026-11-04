@extends('layouts.dashboard')

@section('title', 'Detail Kampanye Broadcast - ' . $campaign->nama)
@section('header-title', 'Detail & Audit Kampanye Broadcast (BC-03)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Breadcrumb & Navigasi --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('manajer_pemasaran.broadcast.index') }}" class="text-xs text-blue-600 hover:underline flex items-center gap-1 font-semibold mb-1">
                &larr; Kembali ke Daftar Broadcast
            </a>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                {{ $campaign->nama }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Merek: <strong>{{ $campaign->brand?->nama }}</strong> &bull; Kanal: <strong>{{ strtoupper($campaign->kanal) }}</strong> &bull; Dibuat oleh: {{ $campaign->creator?->name ?? 'Sistem' }}
            </p>
        </div>

        {{-- Kontrol Aksi --}}
        <div class="flex items-center gap-2">
            @if($campaign->status === 'draf')
                <form action="{{ route('manajer_pemasaran.broadcast.launch', $campaign) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Luncurkan Kampanye (Pacing Aman)
                    </button>
                </form>
            @elseif($campaign->status === 'berjalan')
                <form action="{{ route('manajer_pemasaran.broadcast.toggle-pause', $campaign) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-amber-800 bg-amber-100 hover:bg-amber-200 rounded-lg transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Jeda Kampanye
                    </button>
                </form>
            @elseif($campaign->status === 'dijeda' || $campaign->status === 'dihentikan_circuit_breaker')
                <form action="{{ route('manajer_pemasaran.broadcast.toggle-pause', $campaign) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Lanjutkan Kembali
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Banner Peringatan Circuit Breaker jika Terpicu (BC-08) --}}
    @if($campaign->status === 'dihentikan_circuit_breaker')
        <div class="p-5 bg-rose-50 border border-rose-200 rounded-2xl flex items-start gap-3">
            <svg class="w-6 h-6 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <h4 class="text-sm font-bold text-rose-900">Perlindungan Circuit Breaker Terpicu Otomatis!</h4>
                <p class="text-xs text-rose-700 mt-1">
                    {{ $campaign->alasan_jeda ?? 'Kampanye otomatis dihentikan karena rasio kegagalan pesan melampaui batas ambang keselamatan.' }}
                </p>
                <div class="mt-2 text-xs font-semibold text-rose-800">
                    Sistem menghentikan sisa antrean untuk melindungi nomor WhatsApp Anda dari pemblokiran (banned) oleh Meta.
                </div>
            </div>
        </div>
    @endif

    {{-- Kartu Hasil Audit Pra-Kirim (FR BC-03) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Sasaran Prospek</span>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($campaign->total_target) }}</div>
            <p class="text-xs text-slate-400 mt-1">Kontak dalam segmen "{{ $campaign->segment?->nama ?? 'Semua' }}"</p>
        </div>

        <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-200 shadow-sm">
            <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Lolos Filter (Siap Kirim)</span>
            <div class="mt-2 text-2xl font-bold text-emerald-800">{{ number_format($campaign->total_lolos_filter) }}</div>
            <p class="text-xs text-emerald-600 mt-1">Persetujuan sah, aktif & lolos blokir</p>
        </div>

        <div class="bg-rose-50/50 p-5 rounded-2xl border border-rose-200 shadow-sm">
            <span class="text-xs font-semibold text-rose-700 uppercase tracking-wider">Ditolak Filter Outbound</span>
            <div class="mt-2 text-2xl font-bold text-rose-800">{{ number_format($campaign->total_ditolak_filter) }}</div>
            <p class="text-xs text-rose-600 mt-1">Tanpa persetujuan / opt-out / blokir global</p>
        </div>
    </div>

    {{-- Detail Parameter Pemanasan & Konten Pesan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Konten Pesan --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Isi Template Pesan</h3>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 font-mono whitespace-pre-line leading-relaxed">
                {{ $campaign->pesan }}
            </div>
        </div>

        {{-- Parameter Warmup --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Parameter Warmup (BC-03 & BC-08)</h3>
            
            <div class="text-xs space-y-2 divide-y divide-slate-100">
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Batas Kuota Harian</span>
                    <span class="font-semibold text-slate-800">{{ $campaign->kuota_harian }} pesan/hari</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Rentang Jeda Acak</span>
                    <span class="font-semibold text-slate-800">{{ $campaign->jeda_min_detik }} - {{ $campaign->jeda_maks_detik }} detik</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Ambang Circuit Breaker</span>
                    <span class="font-semibold text-slate-800">{{ $campaign->ambang_gagal_persen }}% kegagalan</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Rasio Gagal Saat Ini</span>
                    <span class="font-bold {{ $campaign->tingkat_kegagalan > $campaign->ambang_gagal_persen ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $campaign->tingkat_kegagalan }}%
                    </span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Status Saat Ini</span>
                    <span class="font-bold uppercase text-[11px] text-blue-700">{{ str_replace('_', ' ', $campaign->status) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Penerima Broadcast --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Daftar Penerima Broadcast & Status Validasi</h3>
            <span class="text-xs text-slate-400">Total terdata: {{ $recipients->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Nama Prospek</th>
                        <th class="py-3 px-4">Nomor WhatsApp</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Catatan / Alasan Penolakan</th>
                        <th class="py-3 px-4 text-right">Waktu Eksekusi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recipients as $r)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $r->lead?->nama ?? 'Prospek #' . $r->prospek_id }}
                                @if($r->lead?->nama_perusahaan)
                                    <span class="text-[11px] text-slate-400 font-normal block">{{ $r->lead->nama_perusahaan }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">
                                {{ $r->nomor_tujuan }}
                            </td>
                            <td class="py-3 px-4">
                                @if($r->status === 'terkirim')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Terkirim
                                    </span>
                                @elseif($r->status === 'menunggu')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">
                                        Menunggu Antrean
                                    </span>
                                @elseif($r->status === 'ditolak_filter')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Ditolak Filter
                                    </span>
                                @elseif($r->status === 'gagal')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">
                                        Gagal Kirim
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-xs truncate">
                                {{ $r->alasan_penolakan ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-right text-slate-500 font-mono text-[11px]">
                                {{ $r->terkirim_pada ? $r->terkirim_pada->format('d/m/Y H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                Belum ada penerima dalam kampanye ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recipients->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $recipients->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
