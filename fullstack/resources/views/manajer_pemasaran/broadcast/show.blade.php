@extends('layouts.dashboard')

@section('title', 'Detail Kampanye Broadcast - ' . $campaign->nama)
@section('header-title', 'Detail & Audit Kampanye Broadcast (BC-03)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Breadcrumb & Navigasi --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('manajer_pemasaran.broadcast.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap mb-3">
                {{ __('dashboard.back') }}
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
                    <span class="text-slate-500">Jadwal Pengiriman</span>
                    <span class="font-semibold text-slate-800">
                        {{ $campaign->jadwal_kirim ? $campaign->jadwal_kirim->format('d M Y, H:i') . ' WIB' : 'Segera saat diluncurkan' }}
                    </span>
                </div>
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

    {{-- Panel Hasil Analisis & Komparasi Uji A/B (BC-10) --}}
    @if($abMetrics)
        <div class="bg-gradient-to-r from-purple-50 via-indigo-50 to-blue-50 rounded-2xl border border-purple-200 p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-purple-950 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        <span>Hasil Uji A/B Subjek & Isi Pesan (BC-10)</span>
                        @if($abMetrics['pemenang'])
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white shadow-xs">
                                Pemenang Unggul: Varian {{ $abMetrics['pemenang'] }}
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-purple-200 text-purple-900">
                                Pengujian Masih Berjalan
                            </span>
                        @endif
                    </h3>
                    <p class="text-xs text-purple-800 mt-0.5">
                        Membandingkan tingkat respon balasan (reply rate) langsung dari calon pelanggan antara kedua varian.
                    </p>
                </div>
                @if($abMetrics['pemenang'])
                    <span class="text-xs font-semibold text-emerald-800 bg-emerald-100 px-3 py-1 rounded-lg">
                        Selisih Konversi: +{{ $abMetrics['selisih_konversi'] }}%
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                {{-- Kartu Varian A --}}
                <div class="bg-white p-5 rounded-xl border {{ $abMetrics['pemenang'] === 'A' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                            {{ $abMetrics['varian_a']['nama'] }} (Kontrol)
                        </span>
                        @if($abMetrics['pemenang'] === 'A')
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>TERBAIK</span>
                            </span>
                        @endif
                    </div>
                    @if($abMetrics['varian_a']['subjek'])
                        <div class="text-[11px] font-semibold text-slate-700 bg-slate-50 p-2 rounded-lg">
                            Subjek: {{ $abMetrics['varian_a']['subjek'] }}
                        </div>
                    @endif
                    <div class="text-[11px] text-slate-500 font-mono bg-slate-50/80 p-2.5 rounded-lg line-clamp-3">
                        "{{ $abMetrics['varian_a']['pesan_snippet'] }}..."
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase">Target</span>
                            <p class="text-sm font-bold text-slate-800">{{ $abMetrics['varian_a']['total_target'] }}</p>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase">Terkirim</span>
                            <p class="text-sm font-bold text-slate-800">{{ $abMetrics['varian_a']['terkirim'] }}</p>
                        </div>
                        <div>
                            <span class="text-[10px] text-emerald-600 font-semibold uppercase">Balasan</span>
                            <p class="text-sm font-bold text-emerald-700">{{ $abMetrics['varian_a']['dibalas'] }} ({{ $abMetrics['varian_a']['tingkat_balasan'] }}%)</p>
                        </div>
                    </div>
                </div>

                {{-- Kartu Varian B --}}
                <div class="bg-white p-5 rounded-xl border {{ $abMetrics['pemenang'] === 'B' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-purple-600"></span>
                            {{ $abMetrics['varian_b']['nama'] }} (Eksperimen)
                        </span>
                        @if($abMetrics['pemenang'] === 'B')
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>TERBAIK</span>
                            </span>
                        @endif
                    </div>
                    @if($abMetrics['varian_b']['subjek'])
                        <div class="text-[11px] font-semibold text-slate-700 bg-slate-50 p-2 rounded-lg">
                            Subjek: {{ $abMetrics['varian_b']['subjek'] }}
                        </div>
                    @endif
                    <div class="text-[11px] text-slate-500 font-mono bg-slate-50/80 p-2.5 rounded-lg line-clamp-3">
                        "{{ $abMetrics['varian_b']['pesan_snippet'] }}..."
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase">Target</span>
                            <p class="text-sm font-bold text-slate-800">{{ $abMetrics['varian_b']['total_target'] }}</p>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase">Terkirim</span>
                            <p class="text-sm font-bold text-slate-800">{{ $abMetrics['varian_b']['terkirim'] }}</p>
                        </div>
                        <div>
                            <span class="text-[10px] text-emerald-600 font-semibold uppercase">Balasan</span>
                            <p class="text-sm font-bold text-emerald-700">{{ $abMetrics['varian_b']['dibalas'] }} ({{ $abMetrics['varian_b']['tingkat_balasan'] }}%)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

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
                        @if($campaign->apakah_ab_test)
                            <th class="py-3 px-4 text-center">Varian Uji</th>
                        @endif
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
                            @if($campaign->apakah_ab_test)
                                <td class="py-3 px-4 text-center">
                                    @if($r->varian_ab === 'A')
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] bg-blue-100 text-blue-800">VARIAN A</span>
                                    @elseif($r->varian_ab === 'B')
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] bg-purple-100 text-purple-800">VARIAN B</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            @endif
                            <td class="py-3 px-4">
                                @if($r->status === 'terkirim')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Terkirim
                                    </span>
                                    @if($r->apakah_dibalas)
                                        <span class="ml-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                            <span>Dibalas</span>
                                        </span>
                                    @endif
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
