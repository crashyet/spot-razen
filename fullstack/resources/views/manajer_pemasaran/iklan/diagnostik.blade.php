@extends('layouts.dashboard')

@section('title', 'Diagnostik Pelacakan Iklan & CAPI - SPOT')
@section('header-title', 'Diagnostik Pelacakan (AD-06)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Breadcrumb & Judul --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('manajer_pemasaran.iklan.index') }}" class="hover:underline">Integrasi Iklan</a>
                <span>/</span>
                <span class="text-slate-800 font-medium">Diagnostik Pelacakan (AD-06)</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Pusat Diagnostik Pelacakan & Konversi Server-Side
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl">
                Uji kelengkapan parameter pelacak (GCLID/UTM), periksa komunikasi API Google Ads, dan pantau log pengiriman konversi server-side.
            </p>
        </div>
        <div>
            <a href="{{ route('manajer_pemasaran.iklan.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg shadow-sm transition">
                &larr; Kembali ke Ringkasan Iklan
            </a>
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- Panel Status Koneksi API (AD-06) --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="font-bold text-slate-900 text-base mb-3 flex items-center gap-2">
            <span class="w-3 h-3 rounded-full {{ $connectionTest['status'] === 'success' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
            Status Koneksi Google Ads API
        </h3>

        @if($connectionTest['status'] === 'success')
            <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-xl mb-4">
                <div class="flex items-center gap-2 text-emerald-800 font-semibold text-sm">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ $connectionTest['message'] }}
                </div>
                <p class="text-xs text-emerald-700 mt-1">
                    Semua kredensial OAuth 2.0 (Client ID, Secret, Refresh Token) dan Developer Token tervalidasi oleh server Google.
                </p>
                <div class="mt-3 text-xs text-slate-700">
                    <span class="font-medium">Akun Iklan yang Terdeteksi:</span>
                    <ul class="list-disc list-inside mt-1 font-mono text-slate-600">
                        @foreach($connectionTest['accessible_customers'] as $cust)
                            <li>{{ $cust }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl mb-4">
                <div class="flex items-center gap-2 text-rose-800 font-semibold text-sm">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Koneksi Terhambat
                </div>
                <p class="text-xs text-rose-700 mt-1 font-mono">
                    {{ $connectionTest['message'] }}
                </p>
            </div>
        @endif
    </div>

    {{-- Form Uji Coba Pengiriman Event Konversi (Test Event) --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="mb-4">
            <h3 class="font-bold text-slate-900 text-base">Uji Kirim Event Konversi Server-Side (Simulasi)</h3>
            <p class="text-xs text-slate-500">
                Kirim event konversi uji coba ke Google Ads API untuk memastikan formatting parameter, SHA-256 hash identitas, dan respon diterima dengan benar sebelum iklan skala penuh dijalankan.
            </p>
        </div>

        <form action="{{ route('manajer_pemasaran.iklan.diagnostik.test_event') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Prospek</label>
                <input type="text" name="nama" value="Budi Pengujian" required class="w-full text-xs rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email (Otomatis di-hash SHA-256)</label>
                <input type="email" name="email" value="budi.uji@example.com" required class="w-full text-xs rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon (E.164 SHA-256)</label>
                <input type="text" name="telepon" value="081234567890" required class="w-full text-xs rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Google Click ID (GCLID)</label>
                <input type="text" name="gclid" value="EAIaIQobChMIrL3example_click_id" required class="w-full text-xs font-mono rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Event</label>
                <select name="event_name" class="w-full text-xs rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="Lead">Lead (Pengisian Formulir)</option>
                    <option value="Qualified">Qualified (Lolos Kualifikasi CS)</option>
                    <option value="Purchase">Purchase (Pembayaran / Transaksi Selesai)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Transaksi (IDR)</label>
                <input type="number" name="nilai" value="500000" class="w-full text-xs rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="sm:col-span-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                    Kirim Event Uji Coba Sekarang
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Log Konversi Server-Side (AD-02) --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-900 text-base">Riwayat Log Konversi Server-Side (log_konversi_iklan)</h3>
            <p class="text-xs text-slate-500">Catatan pengiriman event konversi dari backend ke Google Ads API beserta status respons.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Prospek</th>
                        <th class="py-3 px-4">Platform</th>
                        <th class="py-3 px-4">Event</th>
                        <th class="py-3 px-4">GCLID</th>
                        <th class="py-3 px-4 text-right">Nilai</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Keterangan / Respons</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentLogs as $log)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3 px-4 font-mono">{{ $log->waktu_konversi->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                @if($log->lead)
                                    {{ $log->lead->nama }}
                                @else
                                    ID #{{ $log->prospek_id }}
                                @endif
                            </td>
                            <td class="py-3 px-4 capitalize">{{ $log->platform }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $log->nama_event }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500 truncate max-w-xs" title="{{ $log->gclid }}">
                                {{ Str::limit($log->gclid, 20) }}
                            </td>
                            <td class="py-3 px-4 text-right font-semibold">
                                Rp {{ number_format($log->nilai_konversi, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($log->status_pengiriman === 'sent')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Terkirim
                                    </span>
                                @elseif($log->status_pengiriman === 'pending')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        Antrean
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                                        Gagal
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-xs truncate" title="{{ $log->pesan_kesalahan ?: json_encode($log->respons_api) }}">
                                {{ $log->pesan_kesalahan ?: (json_encode($log->respons_api) ?: '-') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                Belum ada log event konversi server-side yang tercatat. Gunakan form di atas untuk mencoba pengujian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recentLogs->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $recentLogs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
