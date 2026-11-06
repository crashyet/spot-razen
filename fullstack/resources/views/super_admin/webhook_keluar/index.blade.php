@extends('layouts.app')

@section('title', 'Integrasi Webhook Keluar')

@section('content')
<div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Integrasi Webhook Keluar (AK-10)</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kirim notifikasi HTTP POST bertanda tangan HMAC SHA-256 secara otomatis ke sistem eksternal (ERP, akuntansi, CRM pihak ketiga) saat event sistem terjadi.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form Tambah Webhook Keluar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Daftarkan Webhook Baru</h2>
        <form action="{{ route('super_admin.webhook_keluar.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Integrasi / Endpoint</label>
                    <input type="text" name="nama" required placeholder="misal: ERP Jurnal / Zahir Online"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Tujuan (Endpoint HTTP POST)</label>
                    <input type="url" name="url_tujuan" required placeholder="https://api.erp-klien.com/v1/webhook"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pemicu Event</label>
                    <select name="pemicu_event" required class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @foreach($eventOptions as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kunci Rahasia HMAC (Secret Key Opsional)</label>
                    <input type="text" name="kunci_rahasia" placeholder="whsec_xxxxxxxxxxxx (Digunakan untuk X-Razen-Signature)"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter Brand / Merek</label>
                    <select name="merek_id" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">Semua Brand (Global)</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="apakah_aktif" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700 font-medium">Aktifkan webhook langsung</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                    Simpan Webhook
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Webhook Terdaftar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-base font-semibold text-gray-900">Daftar Webhook Keluar Terdaftar</h2>
            <span class="text-xs text-gray-500">Total: {{ $webhooks->total() }} endpoint</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Endpoint</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event & Brand</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengiriman Terakhir</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse($webhooks as $wh)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $wh->nama }}</div>
                                <div class="text-xs text-gray-500 font-mono truncate max-w-xs" title="{{ $wh->url_tujuan }}">{{ $wh->url_tujuan }}</div>
                                @if($wh->kunci_rahasia)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 font-mono mt-1">
                                        HMAC SHA-256 Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $wh->pemicu_event }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">
                                    Brand: {{ $wh->merek ? $wh->merek->nama : 'Semua Brand' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($wh->apakah_aktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                @if($wh->terakhir_dipicu_pada)
                                    <div>{{ $wh->terakhir_dipicu_pada->format('d M Y H:i:s') }}</div>
                                    <div class="mt-1">
                                        @if($wh->respons_terakhir_status >= 200 && $wh->respons_terakhir_status < 300)
                                            <span class="text-emerald-600 font-semibold">HTTP {{ $wh->respons_terakhir_status }} OK</span>
                                        @else
                                            <span class="text-rose-600 font-semibold">HTTP {{ $wh->respons_terakhir_status }} Error</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">Belum pernah dipicu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <form action="{{ route('super_admin.webhook_keluar.ping', $wh) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-2.5 py-1.5 rounded transition">
                                        Tes Ping
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.webhook_keluar.toggle', $wh) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                                        {{ $wh->apakah_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.webhook_keluar.destroy', $wh) }}" method="POST" class="inline" onsubmit="return confirm('Hapus webhook ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                Belum ada webhook keluar yang didaftarkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($webhooks->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $webhooks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
