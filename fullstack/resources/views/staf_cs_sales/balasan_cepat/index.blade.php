@extends('layouts.dashboard')

@section('title', __('modules.sales.quick_reply_header'))

@section('content')
<div class="space-y-6">
    {{-- Notifikasi Status Operasi --}}
    @if (session('status'))
        <div class="p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-semibold flex items-center justify-between shadow-2xs">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm shadow-2xs">
            <span class="font-bold block mb-1">Terdapat kendala validasi formulir:</span>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header Pustaka Balasan Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                {{ __('modules.sales.quick_reply_header') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                {{ __('modules.sales.quick_reply_header_sub') }}
            </p>
        </div>
        <div class="shrink-0">
            <button
                type="button"
                data-modal-open="modal-tambah-balasan-cepat"
                data-action="open-modal"
                data-target="modal-tambah-balasan-cepat"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-blue-900 text-white rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap shrink-0 shadow-2xs transition-all cursor-pointer"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ __('modules.sales.add_quick_reply') }}</span>
            </button>
        </div>
    </div>

    {{-- Filter Pencarian, Kategori, dan Merek Proporsional ke Kanan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('staf_cs_sales.balasan_cepat.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.8fr)_minmax(0,1fr)_minmax(0,1fr)_auto] gap-3 sm:gap-4 items-end">
            {{-- Input Pencarian --}}
            <div class="space-y-1.5 sm:col-span-2 lg:col-span-1">
                <label for="filter_search" class="block text-xs font-semibold text-[#0F172A]">Pencarian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        id="filter_search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau isi balasan..."
                        class="w-full h-10 text-xs sm:text-sm pl-9 pr-3 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] placeholder-slate-400 focus:outline-none focus:border-[#1D2F8C]"
                    >
                </div>
            </div>

            {{-- Dropdown Filter Kategori --}}
            <div class="space-y-1.5">
                <label for="filter_kategori" class="block text-xs font-semibold text-[#0F172A]">Filter Kategori</label>
                <select id="filter_kategori" name="kategori" class="w-full h-10 text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                    <option value="">Semua Kategori</option>
                    <option value="perkenalan" {{ request('kategori') === 'perkenalan' ? 'selected' : '' }}>Salam & Perkenalan</option>
                    <option value="follow_up" {{ request('kategori') === 'follow_up' ? 'selected' : '' }}>Tindak Lanjut / Follow Up</option>
                    <option value="info_produk" {{ request('kategori') === 'info_produk' ? 'selected' : '' }}>Informasi Produk & Brosur</option>
                    <option value="penawaran" {{ request('kategori') === 'penawaran' ? 'selected' : '' }}>Penjelasan Harga & Proposal</option>
                    <option value="penutup" {{ request('kategori') === 'penutup' ? 'selected' : '' }}>Ucapan Terima Kasih & Penutup</option>
                </select>
            </div>

            {{-- Dropdown Filter Merek --}}
            <div class="space-y-1.5">
                <label for="filter_merek" class="block text-xs font-semibold text-[#0F172A]">Filter Merek</label>
                <select id="filter_merek" name="merek_id" class="w-full h-10 text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                    <option value="">Semua Merek</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('merek_id') == $brand->id ? 'selected' : '' }}>{{ $brand->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Filter dan Reset di Ujung Kanan --}}
            <div class="flex items-end gap-2 shrink-0 justify-end sm:col-span-2 lg:col-span-1">
                <button
                    type="submit"
                    class="h-10 w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] hover:bg-[#152369] text-white transition-colors shadow-2xs shrink-0 cursor-pointer"
                    aria-label="Terapkan Filter dan Pencarian"
                    title="Terapkan Filter dan Pencarian"
                >
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <x-button-reset
                    :href="route('staf_cs_sales.balasan_cepat.index')"
                    title="Reset Filter & Pencarian"
                    label="Reset filter dan pencarian balasan cepat"
                />
            </div>
        </form>
    </div>

    {{-- Daftar Kartu Balasan Cepat --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($balasanList as $balasan)
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-2xs flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                            {{ ucfirst(str_replace('_', ' ', $balasan->kategori)) }}
                        </span>
                        <span class="text-[11px] text-slate-400">
                            {{ $balasan->brand?->nama ?? 'Semua Merek' }}
                        </span>
                    </div>
                    <h2 class="text-sm font-bold text-[#0F172A]">{{ $balasan->judul }}</h2>
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl text-xs text-slate-600 line-clamp-4 whitespace-pre-line font-mono text-[11px]">
                        {{ $balasan->isi_pesan }}
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <span class="text-[11px] text-slate-400">Dibuat: {{ $balasan->creator?->name }}</span>
                    @if (auth()->user()->isSuperAdmin() || $balasan->dibuat_oleh_id === auth()->id())
                        <form method="POST" action="{{ route('staf_cs_sales.balasan_cepat.destroy', $balasan->id) }}" data-confirm="Hapus template balasan cepat ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold cursor-pointer">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-[#CBD5E1] rounded-2xl p-10 text-center">
                @if(request()->filled('search') || request()->filled('kategori') || request()->filled('merek_id'))
                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-slate-700">Tidak ada template balasan yang cocok dengan filter pencarian.</p>
                    <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau klik tombol Reset untuk menampilkan seluruh template.</p>
                    <div class="mt-4">
                        <a href="{{ route('staf_cs_sales.balasan_cepat.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-[#1D2F8C] transition-colors">
                            <span>Reset Pencarian</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs sm:text-sm font-semibold text-slate-700">Belum ada template balasan cepat tersimpan.</p>
                    <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Tambah Balasan Cepat" untuk menambahkan template baru.</p>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($balasanList->hasPages())
        <div class="pt-2">
            {{ $balasanList->links() }}
        </div>
    @endif
</div>

{{-- Modal Tambah Balasan Cepat --}}
<x-modal
    id="modal-tambah-balasan-cepat"
    title="Tambah Balasan Cepat Baru"
    description="Buat template balasan pesan standar untuk mempercepat respons staf CS kepada prospek."
    size="2xl"
    :autoOpen="$errors->any()"
>
    <form method="POST" action="{{ route('staf_cs_sales.balasan_cepat.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="modal_judul" class="block text-xs font-semibold text-[#0F172A] mb-1">Judul Balasan <span class="text-rose-500">*</span></label>
            <input type="text" name="judul" id="modal_judul" value="{{ old('judul') }}" required placeholder="Contoh: Konfirmasi Jadwal Diskusi Solusi" class="w-full text-xs sm:text-sm px-3.5 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="modal_kategori" class="block text-xs font-semibold text-[#0F172A] mb-1">Kategori <span class="text-rose-500">*</span></label>
                <select name="kategori" id="modal_kategori" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                    <option value="perkenalan" {{ old('kategori') === 'perkenalan' ? 'selected' : '' }}>Salam & Perkenalan</option>
                    <option value="follow_up" {{ old('kategori') === 'follow_up' ? 'selected' : '' }}>Tindak Lanjut / Follow Up</option>
                    <option value="info_produk" {{ old('kategori') === 'info_produk' ? 'selected' : '' }}>Informasi Produk & Brosur</option>
                    <option value="penawaran" {{ old('kategori') === 'penawaran' ? 'selected' : '' }}>Penjelasan Harga & Proposal</option>
                    <option value="penutup" {{ old('kategori') === 'penutup' ? 'selected' : '' }}>Ucapan Terima Kasih & Penutup</option>
                </select>
            </div>
            @php
                $canManageGlobalQuickReply = auth()->user()->can('manageGlobal', \App\Models\BalasanCepat::class);
            @endphp
            <div>
                <label for="modal_merek_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Merek Terkait @if(!$canManageGlobalQuickReply)<span class="text-rose-500">*</span>@endif
                </label>
                <select name="merek_id" id="modal_merek_id" @if(!$canManageGlobalQuickReply) required @endif class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                    @if ($canManageGlobalQuickReply)
                        <option value="">Semua Merek (Global)</option>
                    @endif
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ (string) old('merek_id', !$canManageGlobalQuickReply ? ($brands->first()?->id) : '') === (string) $brand->id ? 'selected' : '' }}>{{ $brand->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="modal_isi_pesan" class="block text-xs font-semibold text-[#0F172A] mb-1">Isi Pesan Balasan <span class="text-rose-500">*</span></label>
            <textarea name="isi_pesan" id="modal_isi_pesan" rows="5" required placeholder="Tuliskan isi template balasan di sini..." class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] font-mono text-xs focus:outline-none focus:border-[#1D2F8C]">{{ old('isi_pesan') }}</textarea>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-action="close-modal"
                data-target="modal-tambah-balasan-cepat"
                data-modal-close="modal-tambah-balasan-cepat"
                class="px-4 py-2 text-xs font-semibold text-[#64748B] hover:bg-slate-100 rounded-xl transition-colors cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="px-4.5 py-2 bg-[#1D2F8C] hover:bg-[#152369] text-white rounded-xl text-xs font-semibold shadow-xs transition-colors cursor-pointer"
            >
                Simpan Template
            </button>
        </div>
    </form>
</x-modal>
@endsection
