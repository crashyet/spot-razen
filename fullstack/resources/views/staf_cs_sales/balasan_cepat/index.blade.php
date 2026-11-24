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

    {{-- Filter Kategori dan Merek --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-xs">
        <form method="GET" action="{{ route('staf_cs_sales.balasan_cepat.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-5 space-y-1.5">
                <label class="block text-xs font-semibold text-slate-700">Filter Kategori</label>
                <select name="kategori" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    <option value="">Semua Kategori</option>
                    <option value="perkenalan" {{ request('kategori') === 'perkenalan' ? 'selected' : '' }}>Salam & Perkenalan</option>
                    <option value="follow_up" {{ request('kategori') === 'follow_up' ? 'selected' : '' }}>Tindak Lanjut / Follow Up</option>
                    <option value="info_produk" {{ request('kategori') === 'info_produk' ? 'selected' : '' }}>Informasi Produk & Brosur</option>
                    <option value="penawaran" {{ request('kategori') === 'penawaran' ? 'selected' : '' }}>Penjelasan Harga & Proposal</option>
                    <option value="penutup" {{ request('kategori') === 'penutup' ? 'selected' : '' }}>Ucapan Terima Kasih & Penutup</option>
                </select>
            </div>
            <div class="sm:col-span-5 space-y-1.5">
                <label class="block text-xs font-semibold text-slate-700">Filter Merek</label>
                <select name="merek_id" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white">
                    <option value="">Semua Merek</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('merek_id') == $brand->id ? 'selected' : '' }}>{{ $brand->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end gap-2">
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
                    :href="route('staf_cs_sales.balasan_cepat.index')"
                    title="Reset Filter"
                    label="Reset filter balasan cepat"
                />
            </div>
        </form>
    </div>

    {{-- Daftar Kartu Balasan Cepat --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($balasanList as $balasan)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                            {{ ucfirst(str_replace('_', ' ', $balasan->kategori)) }}
                        </span>
                        <span class="text-[11px] text-slate-400">
                            {{ $balasan->brand?->nama ?? 'Semua Merek' }}
                        </span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">{{ $balasan->judul }}</h3>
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
            <div class="col-span-full bg-white border border-dashed border-slate-200 rounded-2xl p-10 text-center">
                <p class="text-xs sm:text-sm font-semibold text-slate-700">Belum ada template balasan cepat tersimpan.</p>
                <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Tambah Balasan Cepat" untuk menambahkan template baru.</p>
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
<div id="modal-tambah-balasan-cepat" class="app-modal fixed inset-0 z-50 overflow-y-auto hidden" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-4 text-center">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity cursor-pointer" data-action="close-modal" data-target="modal-tambah-balasan-cepat"></div>
        <div class="relative bg-white rounded-2xl text-left shadow-xl sm:my-8 sm:max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Tambah Balasan Cepat Baru</h3>
                <button type="button" data-action="close-modal" data-target="modal-tambah-balasan-cepat" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('staf_cs_sales.balasan_cepat.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Balasan <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" required placeholder="Contoh: Konfirmasi Jadwal Diskusi Solusi" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select name="kategori" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="perkenalan">Salam & Perkenalan</option>
                            <option value="follow_up">Tindak Lanjut / Follow Up</option>
                            <option value="info_produk">Informasi Produk & Brosur</option>
                            <option value="penawaran">Penjelasan Harga & Proposal</option>
                            <option value="penutup">Ucapan Terima Kasih & Penutup</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Merek Terkait</label>
                        <select name="merek_id" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="">Semua Merek (Global)</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pesan Balasan <span class="text-rose-500">*</span></label>
                    <textarea name="isi_pesan" rows="5" required placeholder="Tuliskan isi template balasan di sini..." class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-white font-mono text-xs"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" data-action="close-modal" data-target="modal-tambah-balasan-cepat" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#1D2F8C] hover:bg-blue-900 text-white rounded-xl text-xs font-semibold shadow-2xs cursor-pointer">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
