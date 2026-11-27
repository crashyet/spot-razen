@extends('layouts.dashboard')

@section('title', 'Peninjauan Kepatuhan Konten - Smart Service')
@section('header-title', 'Peninjauan Kepatuhan Konten')

@section('content')
<div class="space-y-5 max-w-7xl mx-auto">
    {{-- Header Modul Kepatuhan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Peninjauan Kepatuhan Konten
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Audit kepatuhan materi pemasaran terhadap aturan klaim merek dan kebijakan periklanan.
            </p>
        </div>
    </div>

    {{-- Filter Pencarian & Status (Grid Responsif Memenuhi Card) --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-xs">
        <form method="GET" action="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.25fr)_minmax(0,1.25fr)_auto] gap-3 items-end">
            {{-- 1. Cari Template (Lebar Lebih Besar, Paling Kiri) --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="filter-q" class="block text-xs font-semibold text-[#64748B] mb-1.5">Cari Template</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input
                        id="filter-q"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari judul atau isi materi..."
                        class="w-full h-10 pl-9 pr-3 text-xs rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] placeholder-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-[#1D2F8C] transition-all"
                    >
                </div>
            </div>

            {{-- 2. Merek --}}
            <div>
                <label for="filter-merek" class="block text-xs font-semibold text-[#64748B] mb-1.5">Merek</label>
                <select
                    id="filter-merek"
                    name="merek_id"
                    class="w-full h-10 px-3 text-xs rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-[#1D2F8C] transition-all"
                >
                    <option value="">Semua Merek</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama ?? $b->nama_merek }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Status Kepatuhan --}}
            <div>
                <label for="filter-status" class="block text-xs font-semibold text-[#64748B] mb-1.5">Status Kepatuhan</label>
                <select
                    id="filter-status"
                    name="status_kepatuhan"
                    class="w-full h-10 px-3 text-xs rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-[#1D2F8C] transition-all"
                >
                    <option value="">Semua Status</option>
                    <option value="passed" {{ (request('status_kepatuhan') == 'passed' || request('status') == 'disetujui') ? 'selected' : '' }}>Lolos Aturan</option>
                    <option value="flagged" {{ (request('status_kepatuhan') == 'flagged' || request('status') == 'perlu_revisi') ? 'selected' : '' }}>Pelanggaran Klaim</option>
                    <option value="exception_granted" {{ (request('status_kepatuhan') == 'exception_granted' || request('status') == 'pengecualian_disetujui') ? 'selected' : '' }}>Dispensasi Sah</option>
                    <option value="pending" {{ (request('status_kepatuhan') == 'pending' || request('status') == 'perlu_peninjauan') ? 'selected' : '' }}>Belum Diperiksa</option>
                </select>
            </div>

            {{-- 4 & 5. Tombol Filter dan Reset di Ujung Kanan --}}
            <div class="flex items-center justify-end gap-3 shrink-0 sm:col-span-2 lg:col-span-1 h-10">
                <button
                    type="submit"
                    class="h-10 w-10 inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-2xs cursor-pointer shrink-0"
                    title="Terapkan Filter"
                    aria-label="Terapkan Filter"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <a
                    href="{{ route('desainer_konten.kepatuhan_konten.index') }}"
                    class="h-10 w-10 inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-2xs cursor-pointer shrink-0"
                    title="Reset Filter"
                    aria-label="Reset Filter"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Konten yang Ditinjau --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-[#E2E8F0] bg-slate-50/50 flex items-center justify-between">
            <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Daftar Materi Pemasaran untuk Peninjauan Kepatuhan</h2>
            <span class="text-xs text-[#64748B]">Total: {{ $templates->total() }} materi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A] min-w-[980px]">
                <thead class="bg-slate-50 border-b border-[#E2E8F0] text-[#64748B] font-semibold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 w-[30%] min-w-[240px]">Materi / Template</th>
                        <th class="px-5 py-3.5 w-[20%] min-w-[170px]">Merek & Produk</th>
                        <th class="px-5 py-3.5 w-[12%] min-w-[120px] whitespace-nowrap">Kategori</th>
                        <th class="px-5 py-3.5 w-[8%] min-w-[70px] whitespace-nowrap">Versi</th>
                        <th class="px-5 py-3.5 w-[13%] min-w-[130px] whitespace-nowrap">Status Template</th>
                        <th class="px-5 py-3.5 w-[15%] min-w-[150px] whitespace-nowrap">Status Kepatuhan</th>
                        <th class="px-5 py-3.5 min-w-[140px] text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($templates as $t)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5 align-middle">
                                <span class="font-bold text-[#0F172A] block line-clamp-2 leading-snug">{{ $t->judul }}</span>
                                <span class="text-[11px] text-[#64748B] block truncate max-w-sm mt-0.5">{{ $t->tajuk_utama ?? 'Tanpa tajuk' }}</span>
                            </td>
                            <td class="px-5 py-3.5 align-middle">
                                <span class="font-semibold text-[#0F172A] block truncate max-w-xs">{{ $t->brand->nama ?? $t->merek->nama_merek ?? '-' }}</span>
                                <span class="text-[11px] text-[#64748B] block truncate max-w-xs mt-0.5">{{ $t->product->nama ?? $t->produk->nama_produk ?? 'Aset Merek Umum' }}</span>
                            </td>
                            <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-[#0F172A] border border-slate-200">
                                    {{ ucfirst(str_replace('_', ' ', $t->kategori)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 align-middle font-mono font-bold text-[#1D2F8C] whitespace-nowrap">
                                v{{ $t->versi }}
                            </td>
                            <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                                @if($t->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                                @elseif($t->status === 'submitted')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Diajukan</span>
                                @elseif($t->status === 'revision_requested')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Perlu Revisi</span>
                                @elseif($t->status === 'published')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Dipublikasikan</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">Draf</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-middle whitespace-nowrap">
                                @if($t->status_kepatuhan === 'passed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Lolos Aturan</span>
                                @elseif($t->status_kepatuhan === 'exception_granted')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">Dispensasi Sah</span>
                                @elseif($t->status_kepatuhan === 'flagged')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Pelanggaran Klaim</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">Belum Diperiksa</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-middle text-center whitespace-nowrap">
                                <a
                                    href="{{ route('desainer_konten.kepatuhan_konten.show', $t) }}"
                                    class="h-8 px-3.5 inline-flex items-center justify-center rounded-lg text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors shadow-2xs whitespace-nowrap cursor-pointer"
                                    data-audit-action="open-with-audit"
                                    data-has-audit="{{ !empty($auditStatusMap[$t->id]) ? '1' : '0' }}"
                                    data-template-title="{{ $t->judul }}"
                                >
                                    Tinjau Kepatuhan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-[#64748B]">
                                Tidak ada materi pemasaran yang memerlukan peninjauan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templates->hasPages())
            <div class="px-5 py-4 border-t border-[#E2E8F0]">
                {{ $templates->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Loading Audit Kepatuhan --}}
    @include('desainer_konten.kepatuhan_konten.partials.audit_loading_modal')
</div>
@endsection
