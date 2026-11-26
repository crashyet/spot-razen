@extends('layouts.dashboard')

@section('title', 'Detail Pesanan ' . $pesanan->nomor_pesanan . ' - Smart Service')
@section('header-title', 'Detail Pesanan & Finansial')

@section('content')
<div class="space-y-5 max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2">
                <span class="font-mono text-sm font-bold text-[#1D2F8C]">#{{ $pesanan->nomor_pesanan }}</span>
                @php
                    $badgeClasses = match($pesanan->status) {
                        'dibayar' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'menunggu_pembayaran' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'menunggu_pengembalian_dana' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
                        'dikembalikan' => 'bg-purple-50 text-purple-700 border-purple-200',
                        'dibatalkan' => 'bg-slate-100 text-slate-600 border-slate-200',
                        default => 'bg-blue-50 text-blue-700 border-blue-200',
                    };
                @endphp
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClasses }}">
                    {{ strtoupper(str_replace('_', ' ', $pesanan->status)) }}
                </span>
            </div>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                Dibuat pada {{ $pesanan->created_at?->format('d F Y, H:i') }} WIB | Sumber: <strong class="capitalize">{{ $pesanan->sumber }}</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.pesanan.index') }}"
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

    @if($errors->has('refund'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-800">
            {{ $errors->first('refund') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- Kolom Kiri: Rincian Pesanan & Pembayaran --}}
        <div class="md:col-span-2 space-y-4">

            {{-- Kartu Rincian Layanan/Produk --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Rincian Pembelian</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-slate-500">Produk / Layanan:</span>
                        <span class="font-semibold text-slate-900">{{ $pesanan->product?->nama ?? '—' }}</span>
                    </div>
                    @if($pesanan->variant)
                        <div class="flex justify-between py-1 border-t border-slate-50">
                            <span class="text-slate-500">Varian Paket:</span>
                            <span class="font-semibold text-slate-900">{{ $pesanan->variant->nama }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between py-1 border-t border-slate-50">
                        <span class="text-slate-500">Jumlah Unit:</span>
                        <span class="font-semibold text-slate-900">{{ $pesanan->jumlah }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-t border-slate-50 text-sm">
                        <span class="font-bold text-slate-900">Total Tagihan:</span>
                        <span class="font-bold text-[#1D2F8C]">Rp {{ number_format((float)$pesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Kartu Riwayat Pembayaran Payment Gateway (OP-02) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Riwayat Pembayaran & Gateway</h3>
                @forelse($pesanan->payments as $payment)
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-slate-900">{{ $payment->nomor_transaksi }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $payment->status === 'sukses' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ strtoupper($payment->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Metode: <strong>{{ $payment->metode_pembayaran }}</strong> ({{ strtoupper($payment->penyedia) }})</span>
                            <span>Ref: <code class="font-mono">{{ $payment->referensi_pembayaran ?? '-' }}</code></span>
                        </div>
                        <div class="text-[11px] text-slate-400">
                            Waktu: {{ $payment->waktu_dibayar ? $payment->waktu_dibayar->format('d M Y, H:i') : $payment->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">Belum ada riwayat transaksi pembayaran.</p>
                @endforelse
            </div>

            {{-- Kartu Pengiriman Produk Digital (OP-03) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Akses & Lisensi Produk Digital (OP-03)</h3>
                        <p class="text-[11px] text-slate-500">Tautan unduh dan kunci lisensi otomatis pasca-pelunasan</p>
                    </div>
                    @if($pesanan->status === 'dibayar')
                        <form action="{{ route('manajer_pemasaran.pesanan.digital.resend', $pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 text-xs font-semibold rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors cursor-pointer flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                <span>Kirim Ulang Akses Digital</span>
                            </button>
                        </form>
                    @endif
                </div>

                @php
                    $digitalInfo = $pesanan->metadata['produk_digital'] ?? null;
                @endphp

                @if($digitalInfo)
                    <div class="space-y-2 text-xs">
                        <div class="p-3 rounded-lg bg-blue-50 border border-blue-100 space-y-1">
                            <span class="text-slate-500 block">Kunci Lisensi Resmi:</span>
                            <code class="text-sm font-mono font-bold text-[#1D2F8C]">{{ $digitalInfo['kunci_lisensi'] }}</code>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-slate-500">Tautan Unduh / Akses:</span>
                            <a href="{{ $digitalInfo['tautan_unduh'] }}" target="_blank" class="font-mono text-[#1D2F8C] hover:underline break-all">
                                {{ $digitalInfo['tautan_unduh'] }}
                            </a>
                        </div>
                        <div class="text-[11px] text-slate-400">
                            Dikirim pada: {{ \Carbon\Carbon::parse($digitalInfo['dikirim_pada'])->translatedFormat('d F Y, H:i') }} WIB
                        </div>
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">
                        {{ $pesanan->status === 'dibayar' ? 'Akses produk digital belum digenerate.' : 'Akses produk digital akan otomatis digenerate dan dikirim setelah pesanan lunas.' }}
                    </p>
                @endif
            </div>

            {{-- Kartu Otomasi Pasca-Pembelian: Survei & Referral (OP-08) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Otomasi Pasca-Pembelian (OP-08)</h3>
                        <p class="text-[11px] text-slate-500">Survei kepuasan (CSAT/NPS), ulasan, dan kode referral</p>
                    </div>
                    @if($pesanan->status === 'dibayar')
                        <form action="{{ route('manajer_pemasaran.pesanan.survey.resend', $pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 text-xs font-semibold rounded bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors cursor-pointer flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>Kirim Ulang Survei & Referral</span>
                            </button>
                        </form>
                    @endif
                </div>

                @php
                    $postPurchase = $pesanan->metadata['pasca_pembelian'] ?? null;
                @endphp

                @if($postPurchase)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                            <span class="text-emerald-800 font-semibold block mb-0.5">Kode Referral Pelanggan:</span>
                            <code class="text-sm font-mono font-bold text-emerald-900">{{ $postPurchase['kode_referral'] }}</code>
                        </div>
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                            <span class="text-slate-600 font-semibold block mb-0.5">Tautan Survei Kepuasan:</span>
                            <a href="{{ $postPurchase['tautan_survei'] }}" target="_blank" class="font-mono text-[#1D2F8C] hover:underline break-all">
                                {{ $postPurchase['tautan_survei'] }}
                            </a>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Alur pasca-pembelian akan aktif otomatis begitu pembayaran lunas.</p>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Pemesan & Pengembalian Dana (Refund OP-06) --}}
        <div class="space-y-4">

            {{-- Informasi Pemesan --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3 text-xs">
                <h3 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Informasi Pemesan</h3>
                <div>
                    <span class="block text-slate-500">Nama Kontak:</span>
                    <span class="font-semibold text-slate-900">{{ $pesanan->lead?->nama ?? ($pesanan->metadata['pemesan_snapshot']['nama'] ?? '-') }}</span>
                </div>
                <div>
                    <span class="block text-slate-500">WhatsApp / Telepon:</span>
                    <span class="font-semibold text-slate-900">{{ $pesanan->lead?->telepon ?? ($pesanan->metadata['pemesan_snapshot']['telepon'] ?? '-') }}</span>
                </div>
                <div>
                    <span class="block text-slate-500">Email:</span>
                    <span class="text-slate-900">{{ $pesanan->lead?->email ?? ($pesanan->metadata['pemesan_snapshot']['email'] ?? '-') }}</span>
                </div>
                <div>
                    <span class="block text-slate-500">Brand:</span>
                    <span class="font-semibold text-[#1D2F8C]">{{ $pesanan->brand?->nama ?? '-' }}</span>
                </div>
            </div>

            {{-- Kartu Pengembalian Dana / Refund (OP-06) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3 text-xs">
                <h3 class="font-bold text-slate-900 border-b border-slate-100 pb-2 flex items-center justify-between">
                    <span>Pengembalian Dana (Refund OP-06)</span>
                </h3>

                @php
                    $refundInfo = $pesanan->metadata['refund'] ?? null;
                @endphp

                @if($refundInfo)
                    <div class="p-3 rounded-lg {{ $refundInfo['status'] === 'disetujui' ? 'bg-purple-50 border-purple-200 text-purple-900' : 'bg-rose-50 border-rose-200 text-rose-900' }} border space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold uppercase text-[11px]">Status: {{ $refundInfo['status'] }}</span>
                            <span class="font-bold">Rp {{ number_format($refundInfo['nominal'], 0, ',', '.') }}</span>
                        </div>
                        <p class="mt-1">Alasan: {{ $refundInfo['alasan'] }}</p>
                        <div class="text-[10px] opacity-75 mt-1">
                            Diajukan oleh: {{ $refundInfo['diajukan_oleh_nama'] }} ({{ \Carbon\Carbon::parse($refundInfo['diajukan_pada'])->format('d M Y H:i') }})
                        </div>
                        @if(!empty($refundInfo['catatan_persetujuan']))
                            <div class="text-[10px] border-t border-current/20 pt-1 mt-1">
                                Catatan: {{ $refundInfo['catatan_persetujuan'] }}
                            </div>
                        @endif
                    </div>

                    @if($pesanan->status === 'menunggu_pengembalian_dana')
                        <form action="{{ route('manajer_pemasaran.pesanan.refund.approve', $pesanan) }}" method="POST" class="pt-2">
                            @csrf
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Catatan Persetujuan Manajer</label>
                            <textarea name="catatan" rows="2" placeholder="Catatan persetujuan refund..." class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C]"></textarea>
                            <button type="submit" class="w-full mt-2 py-2 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition-colors cursor-pointer inline-flex items-center justify-center gap-2 text-xs shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Setujui Pengembalian Dana</span>
                            </button>
                        </form>
                    @endif
                @elseif(in_array($pesanan->status, ['dibayar', 'diproses', 'selesai']))
                    <form action="{{ route('manajer_pemasaran.pesanan.refund.request', $pesanan) }}" method="POST" class="space-y-2">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Nominal Refund (Rp)</label>
                            <input
                                type="number"
                                name="nominal"
                                value="{{ $pesanan->total_harga }}"
                                max="{{ $pesanan->total_harga }}"
                                required
                                class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C]"
                            >
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Alasan Pengembalian</label>
                            <textarea
                                name="alasan"
                                rows="2"
                                required
                                placeholder="Alasan pembatalan/pengembalian..."
                                class="w-full text-xs rounded-lg border-slate-200 focus:ring-[#1D2F8C]"
                            ></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 bg-rose-600 text-white font-semibold rounded-xl hover:bg-rose-700 transition-colors cursor-pointer inline-flex items-center justify-center text-xs shadow-xs">
                            Ajukan Refund
                        </button>
                    </form>
                @else
                    <p class="text-slate-400 italic">Refund hanya tersedia untuk pesanan yang telah lunas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
