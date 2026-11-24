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
                href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors flex items-center gap-1.5"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>Basis Pengetahuan AI</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-[#1D2F8C] text-white">{{ $produk->knowledgeDocuments->count() }}</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.saran-segmen.index', $produk) }}"
                class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition-colors flex items-center gap-1.5"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Saran Segmen AI (SG-05)</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.index', ['action' => 'edit', 'edit_slug' => $produk->slug]) }}"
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
                <div>
                    <span class="block text-[#64748B] mb-1">Bahasa Aktif Bot AI (CB-09):</span>
                    <div class="flex flex-wrap gap-1">
                        @php
                            $langLabels = ['id' => 'ID', 'en' => 'EN', 'ar' => 'AR', 'zh' => 'ZH', 'ja' => 'JA', 'ms' => 'MS'];
                        @endphp
                        @forelse($produk->bahasa_aktif ?? ['id'] as $lang)
                            <span class="px-2 py-0.5 rounded-md bg-[#EAF0FF] text-[#1D2F8C] font-semibold text-[11px]">
                                {{ $langLabels[$lang] ?? strtoupper($lang) }}
                            </span>
                        @empty
                            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-[11px]">ID</span>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Ringkasan Varian Paket --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
                    <h3 class="font-bold text-xs sm:text-sm text-[#0F172A]">Varian & Paket</h3>
                    <a href="{{ route('manajer_pemasaran.produk.varian.index', [$produk, 'action' => 'create']) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">+ Varian</a>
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

            {{-- Basis Pengetahuan AI (RAG Qdrant) (MP-04, CB-01) --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
                    <h3 class="font-bold text-xs sm:text-sm text-[#0F172A] flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Basis Pengetahuan AI</span>
                    </h3>
                    <a href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">Kelola & Upload</a>
                </div>

                <div class="text-xs space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[#64748B]">Dokumen Terindeks:</span>
                        <span class="font-bold text-emerald-600">{{ $produk->knowledgeDocuments->where('status_indeks', 'terindeks')->count() }} berkas</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#64748B]">Total Potongan Vektor:</span>
                        <span class="font-semibold text-[#0F172A]">{{ $produk->knowledgeDocuments->sum('vektor_chunk_count') }} chunk</span>
                    </div>

                    @if($produk->knowledgeDocuments->isNotEmpty())
                        <div class="pt-2 border-t border-[#E2E8F0] space-y-1.5">
                            @foreach($produk->knowledgeDocuments->take(3) as $kdoc)
                                <div class="p-2 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[11px] flex items-center justify-between">
                                    <span class="truncate max-w-[170px] text-[#0F172A]" title="{{ $kdoc->judul }}">{{ $kdoc->judul }}</span>
                                    <span class="px-1.5 py-0.2 rounded text-[10px] {{ $kdoc->isIndexed() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $kdoc->isIndexed() ? 'AI Ready' : $kdoc->status_indeks }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-[11px] text-[#64748B] pt-1">
                            Belum ada dokumen yang diunggah. Unggah brosur PDF atau sinkronkan FAQ agar Chatbot AI siap menjawab pertanyaan prospek.
                        </p>
                    @endif

                    <div class="pt-2">
                        <a
                            href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                            class="w-full block text-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                        >
                            + Unggah Dokumen / Sinkron FAQ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
