@extends('layouts.app')

@section('title', 'Tiket Jadwal Temu - Smart Service')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4 sm:px-6">
    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 bg-[#1D2F8C] text-white text-center">
            <span class="inline-block px-3 py-1 bg-white/20 text-xs font-semibold rounded-full mb-2">
                {{ strtoupper(str_replace('_', ' ', $interaction->metadata['tipe_layanan'] ?? 'Jadwal Temu')) }}
            </span>
            <h1 class="text-xl font-bold">Konfirmasi Jadwal Layanan</h1>
            <p class="text-xs text-blue-100 mt-1">Nomor Tiket: <span class="font-mono font-bold">{{ $tiket }}</span></p>
        </div>

        <div class="p-6 space-y-5 text-sm text-slate-700">
            <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs text-slate-400 block">Waktu Pertemuan</span>
                    <span class="font-bold text-slate-900">{{ $interaction->waktu_interaksi?->format('l, d F Y') }}</span>
                    <span class="text-xs text-slate-500 block">Pukul {{ $interaction->waktu_interaksi?->format('H:i') }} WIB</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Status Jadwal</span>
                    @if ($interaction->status === 'terjadwal')
                        <span class="inline-block mt-0.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-lg">Terkonfirmasi</span>
                    @else
                        <span class="inline-block mt-0.5 px-2.5 py-1 bg-rose-50 text-rose-700 text-xs font-semibold rounded-lg">Dibatalkan</span>
                    @endif
                </div>
            </div>

            <div class="space-y-3 pb-4 border-b border-slate-100 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Nama Pelanggan</span>
                    <span class="font-semibold text-slate-800">{{ $interaction->lead->nama ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Nomor WhatsApp</span>
                    <span class="font-semibold text-slate-800">{{ $interaction->lead->telepon ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Layanan Produk</span>
                    <span class="font-semibold text-slate-800">{{ $interaction->metadata['produk_nama'] ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Petugas Pendamping</span>
                    <span class="font-semibold text-slate-800">{{ $interaction->user->name ?? 'Tim Spesialis' }}</span>
                </div>
            </div>

            @if ($interaction->status === 'terjadwal')
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('landing') }}" class="text-xs text-slate-500 hover:text-slate-800 transition-colors">
                        Kembali ke Beranda
                    </a>
                    <form action="{{ route('landing.jadwal.cancel', $tiket) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold rounded-xl transition-colors">
                            Batalkan Jadwal Temu
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-2 text-center">
                    <a href="{{ route('landing') }}" class="inline-flex px-4 py-2 bg-[#1D2F8C] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 transition-colors">
                        Kembali ke Halaman Utama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
