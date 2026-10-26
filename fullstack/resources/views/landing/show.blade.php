@extends('layouts.app')

@section('title', $product->nama . ' - Katalog Layanan Smart Service')
@section('meta_description', 'Rincian produk dan spesifikasi layanan ' . $product->nama . ' pada platform terpadu Smart Service.')

@section('content')
<x-header />

<main class="min-h-screen bg-slate-50/60 pt-24 sm:pt-28 lg:pt-32 pb-16 sm:pb-24">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        
        {{-- Navigasi Kembali ke Katalog --}}
        <div class="mb-6 flex items-center justify-between">
            <a
                href="{{ route('landing') }}#produk"
                class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:text-[#17266F] transition-colors"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Katalog Layanan</span>
            </a>

            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 border border-emerald-200">
                Layanan Aktif
            </span>
        </div>

        {{-- Kartu Detail Produk --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 sm:p-10 shadow-xs">
            
            {{-- Area Visual Produk (Netral Sesuai Standar Tanpa Gambar Dummy) --}}
            <div class="h-44 sm:h-56 w-full rounded-xl bg-slate-100 border border-slate-200/80 mb-8 flex items-center justify-center">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-widest">
                    {{ $product->productType->nama ?? 'Layanan Bisnis' }}
                </span>
            </div>

            <div class="space-y-6">
                {{-- Header Produk: Kategori & Judul --}}
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1D2F8C]">
                        {{ $product->productType->nama ?? 'Layanan Bisnis' }}
                    </span>
                    <h1 class="mt-2 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-[#07194F]">
                        {{ $product->nama }}
                    </h1>
                    @if ($product->brand)
                        <p class="mt-1 text-xs sm:text-sm text-slate-500">
                            Penyedia: <span class="font-medium text-slate-700">{{ $product->brand->nama }}</span>
                        </p>
                    @endif
                </div>

                {{-- Deskripsi Produk --}}
                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                        Deskripsi Layanan
                    </h2>
                    <p class="mt-2 text-sm sm:text-base leading-relaxed text-slate-600">
                        {{ $product->deskripsi ?: 'Layanan profesional dengan pengelolaan terstruktur dan terstandarisasi untuk mendukung percepatan operasional bisnis Anda.' }}
                    </p>
                </div>

                {{-- Target Pasar dan Wilayah Layanan --}}
                @if ($product->target_pasar || $product->wilayah_layanan)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 border-t border-slate-100 pt-6">
                        @if ($product->target_pasar)
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Target Pengguna</span>
                                <p class="mt-1 text-sm text-slate-700">{{ $product->target_pasar }}</p>
                            </div>
                        @endif
                        @if ($product->wilayah_layanan)
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Cakupan Wilayah</span>
                                <p class="mt-1 text-sm text-slate-700">{{ $product->wilayah_layanan }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Paket & Penawaran Harga --}}
                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                        Pilihan Paket & Biaya
                    </h2>

                    @if ($product->variants && $product->variants->isNotEmpty())
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($product->variants as $variant)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-sm font-bold text-[#07194F]">{{ $variant->nama }}</h3>
                                        @if ($variant->status === 'available')
                                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Tersedia</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-base font-extrabold text-[#1D2F8C]">
                                        @if ((float) $variant->harga > 0)
                                            Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                                        @else
                                            Berdasarkan Penawaran
                                        @endif
                                    </p>
                                    @if ($variant->syarat_khusus)
                                        <p class="mt-2 text-xs text-slate-500">{{ $variant->syarat_khusus }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-3 rounded-xl border border-slate-200/70 bg-slate-50/70 p-4">
                            <span class="block text-xs font-medium text-slate-500">Estimasi Biaya:</span>
                            <span class="text-base font-bold text-[#1D2F8C]">Berdasarkan Penawaran & Kebutuhan Spesifik</span>
                            <p class="mt-1 text-xs text-slate-500">
                                Skema pembiayaan disesuaikan dengan volume operasional, integrasi modul, dan durasi pendampingan.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Aksi Konsultasi dan Pemesanan Produk --}}
                <div class="border-t border-slate-100 pt-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="block text-xs text-slate-500">Tertarik dengan layanan ini?</span>
                        <span class="text-sm font-bold text-[#07194F]">Pesan langsung atau diskusikan via WhatsApp</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        @php
                            $brandWa = $product->brand->nomor_whatsapp ?? config('smartservice.company.whatsapp_bot_number', '085183700720');
                            $rawWa = preg_replace('/\D/', '', $brandWa);
                            if (str_starts_with($rawWa, '0')) {
                                $rawWa = '62' . substr($rawWa, 1);
                            }
                            $waMessage = urlencode("Halo, saya tertarik dengan layanan " . $product->nama . " (Ref: " . $product->slug . ")");
                        @endphp
                        <a
                            href="https://wa.me/{{ $rawWa }}?text={{ $waMessage }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-emerald-700 shadow-xs"
                        >
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            <span>Chat WhatsApp</span>
                        </a>

                        <button
                            type="button"
                            data-modal-open="modal-checkout-produk"
                            class="inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] shadow-xs cursor-pointer"
                        >
                            Pesan Sekarang
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </div>
</main>

{{-- Modal Formulir Checkout Pesanan Mandiri --}}
<x-modal
    id="modal-checkout-produk"
    title="Formulir Pemesanan Layanan"
    description="Lengkapi identitas Anda untuk penerbitan tautan pembayaran resmi dan faktur pesanan."
    size="lg"
>
    <form action="{{ route('landing.produk.checkout', $product->slug) }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="nama" class="block text-xs font-semibold text-slate-700">Nama Lengkap *</label>
            <input
                type="text"
                id="nama"
                name="nama"
                required
                placeholder="Contoh: Budi Santoso"
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="telepon" class="block text-xs font-semibold text-slate-700">Nomor WhatsApp *</label>
                <input
                    type="text"
                    id="telepon"
                    name="telepon"
                    required
                    placeholder="Contoh: 081234567890"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700">Alamat Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="Contoh: budi@gmail.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
            </div>
        </div>

        @if ($product->variants && $product->variants->isNotEmpty())
            <div>
                <label for="varian_produk_id" class="block text-xs font-semibold text-slate-700">Pilihan Paket Layanan</label>
                <select
                    id="varian_produk_id"
                    name="varian_produk_id"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    @foreach ($product->variants as $variant)
                        <option value="{{ $variant->id }}">
                            {{ $variant->nama }} - Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="metode_pembayaran" class="block text-xs font-semibold text-slate-700">Metode Pembayaran (Duitku Gateway)</label>
            <select
                id="metode_pembayaran"
                name="metode_pembayaran"
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            >
                <option value="" selected>Semua Metode Pembayaran (Pilih di Portal Duitku)</option>
                <option value="BC">BCA Virtual Account</option>
                <option value="M2">Mandiri Virtual Account</option>
                <option value="BR">BRI Virtual Account</option>
                <option value="I1">BNI Virtual Account</option>
                <option value="SP">QRIS / ShopeePay (Maksimal Rp 5.000.000)</option>
            </select>
        </div>

        <div>
            <label for="catatan" class="block text-xs font-semibold text-slate-700">Catatan Khusus (Opsional)</label>
            <textarea
                id="catatan"
                name="catatan"
                rows="2"
                placeholder="Rincian kebutuhan spesifik Anda..."
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            ></textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2.5">
            <button
                type="button"
                data-modal-close="modal-checkout-produk"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
                Batal
            </button>
            <button
                type="submit"
                class="rounded-xl bg-[#1D2F8C] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#17266F]"
            >
                Lanjut ke Pembayaran
            </button>
        </div>
    </form>
</x-modal>

<x-footer />
@endsection
