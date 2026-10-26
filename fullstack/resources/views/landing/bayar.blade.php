@extends('layouts.app')

@section('title', 'Pembayaran Pesanan ' . $order->nomor_pesanan . ' - Smart Service')
@section('meta_description', 'Portal instruksi dan penyelesaian pembayaran pesanan layanan Smart Service.')

@section('content')
<x-header />

<main class="min-h-screen bg-slate-50/60 pt-28 pb-16 flex items-center justify-center">
    <div class="mx-auto max-w-xl px-4 sm:px-6 w-full">
        
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-xs">
            
            {{-- Header Status Pembayaran --}}
            <div class="text-center pb-6 border-b border-slate-100">
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 border border-amber-200">
                    Menunggu Pembayaran
                </span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#07194F]">
                    Instruksi Pembayaran
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Nomor Pesanan: <span class="font-bold text-slate-700">{{ $order->nomor_pesanan }}</span>
                </p>
            </div>

            {{-- Ringkasan Pesanan --}}
            <div class="mt-6 rounded-xl border border-slate-100 bg-slate-50/70 p-4 space-y-2.5 text-xs sm:text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Layanan:</span>
                    <span class="font-bold text-[#07194F] text-right">{{ $order->product->nama ?? '-' }}</span>
                </div>
                @if ($order->variant)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Paket Pilihan:</span>
                        <span class="font-medium text-slate-700">{{ $order->variant->nama }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-slate-500">Pemesan:</span>
                    <span class="font-medium text-slate-700">{{ $order->lead->nama ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Nomor WhatsApp:</span>
                    <span class="font-medium text-slate-700">{{ $order->lead->telepon ?? '-' }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-slate-200/80">
                    <span class="font-semibold text-slate-700">Total Tagihan:</span>
                    <span class="text-base font-extrabold text-[#1D2F8C]">
                        Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Metode Pembayaran QRIS & Virtual Account --}}
            <div class="mt-6 space-y-4">
                <div class="rounded-xl border border-slate-200 p-4 bg-white flex flex-col items-center text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1D2F8C]">Pembayaran Cepat QRIS</span>
                    <p class="text-xs text-slate-500 mt-1">Pindai kode QRIS menggunakan GoPay, OVO, Dana, BCA, atau aplikasi m-Banking Anda.</p>
                    
                    {{-- Ilustrasi Kode QRIS --}}
                    <div class="my-4 h-40 w-40 rounded-xl bg-slate-100 border border-slate-200 p-2 flex items-center justify-center">
                        <div class="h-full w-full rounded-lg border-2 border-dashed border-slate-300 flex flex-col items-center justify-center p-2 text-center">
                            <svg class="h-10 w-10 text-slate-400 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-tight">QRIS Dinamis</span>
                        </div>
                    </div>

                    <span class="text-xs text-slate-400">Kode bayar terverifikasi otomatis dalam 1 menit.</span>
                </div>

                {{-- Opsi Virtual Account --}}
                <div class="rounded-xl border border-slate-200 p-4 bg-slate-50/50">
                    <span class="block text-xs font-bold text-slate-700 mb-2">Pilihan Nomor Virtual Account:</span>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200/80">
                            <span class="font-bold text-[#07194F]">BCA Virtual Account</span>
                            <span class="font-mono font-semibold text-[#1D2F8C]">8912{{ str_pad((string)$order->id, 8, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200/80">
                            <span class="font-bold text-[#07194F]">Mandiri Virtual Account</span>
                            <span class="font-mono font-semibold text-[#1D2F8C]">8870{{ str_pad((string)$order->id, 8, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aksi Pembayaran --}}
            <div class="mt-8 space-y-3">
                <form action="{{ route('pesanan.simulasi_lunas', $order->nomor_pesanan) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-emerald-700 shadow-xs flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simulasi Konfirmasi Pembayaran Berhasil</span>
                    </button>
                </form>

                <a
                    href="{{ route('landing') }}"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors"
                >
                    Kembali ke Beranda
                </a>
            </div>

        </div>

    </div>
</main>

<x-footer />
@endsection
