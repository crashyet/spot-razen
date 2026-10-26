@extends('layouts.app')

@section('title', 'Status Transaksi - Smart Service')
@section('meta_description', 'Konfirmasi dan status transaksi pemesanan layanan Smart Service.')

@section('content')
<x-header />

<main class="min-h-screen bg-slate-50/60 pt-28 pb-16 flex items-center justify-center">
    <div class="mx-auto max-w-lg px-4 sm:px-6 w-full">
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-xs text-center">
            
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 mb-6">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-[#07194F]">
                Transaksi Sedang Diproses
            </h1>

            <p class="mt-2 text-sm text-slate-600">
                Terima kasih atas pesanan Anda. Sistem kami sedang memverifikasi pembayaran Anda secara otomatis.
            </p>

            @if ($order)
                <div class="mt-6 rounded-xl border border-slate-100 bg-slate-50 p-4 text-left space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nomor Pesanan:</span>
                        <span class="font-bold text-[#07194F]">{{ $order->nomor_pesanan }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Layanan:</span>
                        <span class="font-medium text-slate-700">{{ $order->product->nama ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Biaya:</span>
                        <span class="font-bold text-[#1D2F8C]">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Terkini:</span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $order->status === 'dibayar' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $order->status === 'dibayar' ? 'Lunas / Terverifikasi' : 'Menunggu Konfirmasi' }}
                        </span>
                    </div>
                </div>
            @endif

            <div class="mt-8 flex flex-col gap-3">
                <a
                    href="{{ route('landing') }}"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-[#1D2F8C] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#17266F]"
                >
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</main>

<x-footer />
@endsection
