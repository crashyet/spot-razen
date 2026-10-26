@extends('layouts.dashboard')

@section('title', $produk->name . ' - Master Produk')
@section('header-title', 'Detail Produk')

@section('content')
<div class="space-y-4 max-w-6xl mx-auto">
    {{-- Header & Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    {{ $produk->name }}
                </h2>
                @if($produk->status === 'active')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Aktif
                    </span>
                @elseif($produk->status === 'draft')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                        Draf
                    </span>
                @elseif($produk->status === 'paused')
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Jeda
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                        Arsip
                    </span>
                @endif
            </div>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Brand: <span class="font-semibold text-[#0F172A]">{{ $produk->brand->name ?? '—' }}</span> | Tipe: <span class="font-semibold text-[#1D2F8C]">{{ $produk->productType->name ?? '—' }}</span>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.produk.index') }}"
                class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
            >
                Kembali
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.varian.index', $produk) }}"
                class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
            >
                Kelola Varian ({{ $produk->variants->count() }})
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.edit', $produk) }}"
                class="px-4 py-1.5 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
            >
                Edit Produk
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->has('status'))
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900">
            {{ $errors->first('status') }}
        </div>
    @endif

    {{-- Transisi status siklus hidup produk --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Kontrol Status Siklus Hidup</h3>
                <p class="text-xs text-[#0F172A] mt-0.5">Status saat ini: <strong class="capitalize">{{ $produk->status }}</strong></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($produk->status !== 'active')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="active">
                        <button
                            type="submit"
                            @if(!empty($missingFields)) disabled title="Lengkapi atribut wajib sebelum mengaktifkan" @endif
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                        >
                            Aktifkan Produk
                        </button>
                    </form>
                @endif

                @if($produk->status === 'active')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="Jeda penawaran produk ini sementara?">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="paused">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition-colors cursor-pointer"
                        >
                            Jeda Penawaran
                        </button>
                    </form>
                @endif

                @if($produk->status !== 'draft' && $produk->status !== 'archived')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="draft">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-[#CBD5E1] text-[#64748B] hover:text-[#0F172A] transition-colors"
                        >
                            Kembalikan ke Draf
                        </button>
                    </form>
                @endif

                @if($produk->status !== 'archived')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="Arsipkan produk ini? Produk arsip tidak dapat dipesan.">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="archived">
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                        >
                            Arsipkan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if(!empty($missingFields))
            <div class="mt-3 p-3 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">
                <span class="font-semibold block mb-0.5">Atribut wajib yang belum lengkap untuk aktivasi:</span>
                <span class="text-amber-900">{{ implode(', ', $missingFields) }}</span>
            </div>
        @endif
    </div>

    {{-- Kartu Detail Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Deskripsi Produk</h3>
                <div class="text-xs sm:text-sm text-[#0F172A] leading-relaxed whitespace-pre-line">
                    {{ $produk->description ?: 'Belum ada deskripsi yang ditambahkan.' }}
                </div>
            </div>

            {{-- Atribut Khusus Dinamis --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-3">
                    Atribut Khusus Dinamis ({{ $produk->productType->name ?? 'Tipe Produk' }})
                </h3>

                @if($produk->productType && $produk->productType->fields->isNotEmpty())
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        @foreach($produk->productType->fields as $field)
                            @php
                                $val = $produk->custom_field_values[$field->field_key] ?? null;
                            @endphp
                            <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                <dt class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">{{ $field->name }}</dt>
                                <dd class="mt-1 font-medium text-[#0F172A]">
                                    @if($val !== null && $val !== '')
                                        {{ is_array($val) ? implode(', ', $val) : $val }}
                                    @else
                                        <span class="text-[#94A3B8] italic">(Kosong)</span>
                                    @endif
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="text-xs text-[#64748B]">Tidak ada konfigurasi field khusus dinamis pada tipe produk ini.</p>
                @endif
            </div>

            {{-- Target Pasar & Wilayah Layanan --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">Target Pasar Ideal (ICP)</h4>
                    <p class="text-xs sm:text-sm text-[#0F172A]">{{ $produk->target_market ?: '-' }}</p>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">Wilayah Layanan</h4>
                    <p class="text-xs sm:text-sm text-[#0F172A]">{{ $produk->service_area ?: '-' }}</p>
                </div>
                <div class="sm:col-span-2 pt-2 border-t border-[#E2E8F0]">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">Syarat dan Ketentuan</h4>
                    <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line">{{ $produk->terms_conditions ?: '-' }}</p>
                </div>
            </div>

            {{-- FAQ --}}
            @if(!empty($produk->faq))
                <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
                    <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Tanya Jawab Produk (FAQ)</h3>
                    <div class="space-y-2.5">
                        @foreach($produk->faq as $faq)
                            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                <h5 class="text-xs font-bold text-[#1D2F8C]">{{ $faq['question'] }}</h5>
                                <p class="text-xs text-[#0F172A] mt-1">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Meta Data & Daftar Varian --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3 text-xs">
                <h3 class="font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Informasi Kepemilikan</h3>
                <div>
                    <span class="block text-[#64748B]">Brand Pemilik:</span>
                    <span class="font-semibold text-[#0F172A]">{{ $produk->brand->name ?? '—' }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Penanggung Jawab:</span>
                    <span class="font-semibold text-[#0F172A]">{{ $produk->owner->name ?? 'Belum Ditugaskan' }}</span>
                </div>
                <div>
                    <span class="block text-[#64748B]">Slug URL:</span>
                    <code class="font-mono text-[11px] text-[#1D2F8C] break-all">{{ $produk->slug }}</code>
                </div>
                <div>
                    <span class="block text-[#64748B]">Dibuat:</span>
                    <span class="text-[#0F172A]">{{ $produk->created_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>

            {{-- Ringkasan Varian Paket --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
                    <h3 class="font-bold text-xs sm:text-sm text-[#0F172A]">Varian & Paket</h3>
                    <a href="{{ route('manajer_pemasaran.produk.varian.create', $produk) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">+ Varian</a>
                </div>

                <div class="space-y-2">
                    @forelse($produk->variants as $variant)
                        <div class="p-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs flex items-center justify-between">
                            <div>
                                <span class="font-bold text-[#0F172A] block">{{ $variant->name }}</span>
                                <span class="text-[11px] font-mono text-[#64748B]">SKU: {{ $variant->sku }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-[#1D2F8C] block">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                                <span class="text-[10px] {{ $variant->isAvailable() ? 'text-emerald-600' : 'text-red-500 font-semibold' }}">
                                    {{ $variant->isAvailable() ? 'Tersedia' : 'Habis / Nonaktif' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#64748B] text-center py-2">Belum ada paket/varian harga.</p>
                    @endforelse
                </div>
            </div>

            {{-- Catatan Integrasi Batasan Cakupan --}}
            <div class="p-3.5 rounded-xl bg-slate-100 border border-slate-200 text-xs text-[#64748B] leading-relaxed">
                <strong class="text-[#0F172A] block mb-0.5">Catatan Integrasi:</strong>
                Pengindeksan pengetahuan untuk chatbot dan penonaktifan otomatis landing page publik berada di luar cakupan internal tahap ini dan membutuhkan integrasi lanjutan dari modul terkait.
            </div>
        </div>
    </div>
</div>
@endsection
