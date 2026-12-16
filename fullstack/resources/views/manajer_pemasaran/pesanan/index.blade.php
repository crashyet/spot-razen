@extends('layouts.dashboard')

@section('title', 'Manajemen Pesanan & Pembayaran - RazenFlow')
@section('header-title', 'Manajemen Pesanan & Pembayaran')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Transaksi Finansial & Order</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                {{ __('modules.marketing.orders_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none">
                {{ __('modules.marketing.orders_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            {{-- Tombol Ekspor Akuntansi CSV --}}
            <a
                href="{{ route('manajer_pemasaran.pesanan.export', request()->query()) }}"
                class="w-fit inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors whitespace-nowrap shadow-2xs"
                title="Ekspor rekapitulasi transaksi ke CSV untuk rekonsiliasi sistem akuntansi"
            >
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Ekspor CSV</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.dashboard') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Ringkasan 4 Kartu KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Omzet Lunas</span>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Realisasi pembayaran sukses</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Menunggu Bayar</span>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                {{ number_format($menungguBayarCount) }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Invoice aktif belum lunas</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Pesanan Lunas</span>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                {{ number_format($lunasCount) }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Transaksi terverifikasi</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Pengajuan Refund</span>
            <div class="mt-1.5 text-lg sm:text-xl font-bold text-slate-900">
                {{ number_format($refundPendingCount) }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu persetujuan manajer</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.pesanan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Cari Pesanan / Pemesan</label>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="No. ORD-XXX, Nama, Telepon..."
                    class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]"
                >
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Brand</label>
                <select name="merek_id" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                    <option value="">Semua Brand</option>
                    @foreach($accessibleBrands as $b)
                        <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Produk</label>
                <select name="produk_id" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('produk_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C] focus:border-[#1D2F8C]">
                    <option value="">Semua Status</option>
                    <option value="menunggu_pembayaran" {{ request('status') === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="dibayar" {{ request('status') === 'dibayar' ? 'selected' : '' }}>Dibayar (Lunas)</option>
                    <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="menunggu_pengembalian_dana" {{ request('status') === 'menunggu_pengembalian_dana' ? 'selected' : '' }}>Menunggu Refund</option>
                    <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan (Refunded)</option>
                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                    aria-label="Filter"
                    title="Filter"
                >
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <x-button-reset
                    :href="route('manajer_pemasaran.pesanan.index')"
                    title="Reset Filter"
                    label="Reset filter pesanan"
                />
            </div>
        </form>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="py-3 px-4">Nomor Pesanan</th>
                        <th class="py-3 px-4">Pemesan</th>
                        <th class="py-3 px-4">Produk / Layanan</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4 text-right">Total Tagihan</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pesananList as $order)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-[#1D2F8C] whitespace-nowrap">
                                <a href="{{ route('manajer_pemasaran.pesanan.show', $order) }}" class="hover:underline">
                                    {{ $order->nomor_pesanan }}
                                </a>
                                <span class="text-[11px] text-slate-400 font-normal block">{{ $order->created_at?->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                {{ $order->lead?->nama ?? ($order->metadata['pemesan_snapshot']['nama'] ?? '-') }}
                                <span class="text-[11px] text-slate-500 block">{{ $order->lead?->telepon ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700 min-w-[220px]">
                                <div class="font-semibold text-slate-900">{{ $order->product?->nama ?? 'Produk Dihapus' }}</div>
                                <span class="text-[11px] text-slate-500">{{ $order->variant?->nama ? "Varian: {$order->variant->nama}" : '' }} (x{{ $order->jumlah }})</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[10px]">
                                    {{ $order->latestPayment?->metode_pembayaran ?? 'ONLINE' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">
                                Rp {{ number_format((float)$order->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $badgeClasses = match($order->status) {
                                        'dibayar' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'menunggu_pembayaran' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'menunggu_pengembalian_dana' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
                                        'dikembalikan' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'dibatalkan' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        default => 'bg-blue-50 text-blue-700 border-blue-200',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClasses }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a
                                    href="{{ route('manajer_pemasaran.pesanan.show', $order) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-md bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 italic">
                                Belum ada pesanan yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pesananList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pesananList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
