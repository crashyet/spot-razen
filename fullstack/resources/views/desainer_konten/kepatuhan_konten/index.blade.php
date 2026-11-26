@extends('layouts.dashboard')

@section('title', 'Peninjauan Kepatuhan Konten - Smart Service')
@section('header-title', 'Peninjauan Kepatuhan Konten')

@section('content')
<div class="space-y-6">
    {{-- Header Modul Kepatuhan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">{{ __('modules.content.compliance_title') }}</h1>
            <p class="text-sm text-[#64748B] mt-1">{{ __('modules.content.compliance_subtitle') }}</p>
        </div>
    </div>

    {{-- Filter Pencarian & Status --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-xs">
        <form method="GET" action="{{ route('desainer_konten.kepatuhan_konten.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Cari Template</label>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Judul template..."
                    class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Merek</label>
                <select name="merek_id" class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]">
                    <option value="">Semua Merek</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama_merek }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Status Kepatuhan</label>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]">
                    <option value="">Semua Status</option>
                    <option value="perlu_peninjauan" {{ request('status') == 'perlu_peninjauan' ? 'selected' : '' }}>Perlu Peninjauan</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="perlu_revisi" {{ request('status') == 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="pengecualian_disetujui" {{ request('status') == 'pengecualian_disetujui' ? 'selected' : '' }}>Pengecualian Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="h-9 sm:h-10 w-9 sm:w-10 flex items-center justify-center rounded-xl bg-[#1D2F8C] text-white hover:bg-[#152369] transition-colors shadow-xs shrink-0 cursor-pointer"
                    aria-label="Filter"
                    title="Filter"
                >
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
                <x-button-reset
                    :href="route('desainer_konten.kepatuhan_konten.index')"
                    title="Reset Filter"
                    label="Reset filter kepatuhan konten"
                />
            </div>
        </form>
    </div>

    {{-- Tabel Konten yang Ditinjau --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#0F172A]">Daftar Materi Pemasaran untuk Peninjauan Kepatuhan</h2>
            <span class="text-xs text-[#64748B]">Total: {{ $templates->total() }} materi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A]">
                <thead class="bg-slate-50 border-b border-[#E2E8F0] text-[#64748B] font-semibold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-6 py-3">Materi / Template</th>
                        <th class="px-6 py-3">Merek & Produk</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Versi</th>
                        <th class="px-6 py-3">Status Template</th>
                        <th class="px-6 py-3">Status Kepatuhan</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($templates as $t)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-[#0F172A] block">{{ $t->judul }}</span>
                                <span class="text-[11px] text-[#64748B] block truncate max-w-xs">{{ $t->tajuk_utama ?? 'Tanpa tajuk' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#0F172A] block">{{ $t->merek->nama_merek ?? '-' }}</span>
                                <span class="text-[11px] text-[#64748B] block">{{ $t->produk->nama_produk ?? 'Semua Produk' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-[#0F172A]">
                                    {{ ucfirst(str_replace('_', ' ', $t->kategori)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono font-semibold text-[#1D2F8C]">
                                v{{ $t->versi_aktif }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusMap = [
                                        'draf' => ['bg-slate-100', 'text-slate-700', 'Draf'],
                                        'diajukan' => ['bg-amber-50', 'text-amber-700', 'Diajukan'],
                                        'disetujui' => ['bg-emerald-50', 'text-emerald-700', 'Disetujui'],
                                        'perlu_revisi' => ['bg-rose-50', 'text-rose-700', 'Perlu Revisi'],
                                        'diarsipkan' => ['bg-slate-100', 'text-slate-500', 'Diarsipkan'],
                                    ];
                                    $st = $statusMap[$t->status] ?? ['bg-slate-100', 'text-slate-700', ucfirst($t->status)];
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $st[0] }} {{ $st[1] }}">
                                    {{ $st[2] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $peninjauanTerakhir = $t->peninjauanKepatuhan->first();
                                    $statusKepatuhan = $peninjauanTerakhir->status ?? 'belum_ditinjau';
                                    $kepMap = [
                                        'belum_ditinjau' => ['bg-slate-100', 'text-slate-600', 'Belum Ditinjau'],
                                        'perlu_peninjauan' => ['bg-blue-50', 'text-blue-700', 'Perlu Peninjauan'],
                                        'disetujui' => ['bg-emerald-50', 'text-emerald-700', 'Lolos Kepatuhan'],
                                        'perlu_revisi' => ['bg-amber-50', 'text-amber-700', 'Pelanggaran / Revisi'],
                                        'pengecualian_disetujui' => ['bg-purple-50', 'text-purple-700', 'Pengecualian Disetujui'],
                                        'ditolak' => ['bg-rose-50', 'text-rose-700', 'Ditolak Keras'],
                                    ];
                                    $kp = $kepMap[$statusKepatuhan] ?? ['bg-slate-100', 'text-slate-700', ucfirst(str_replace('_', ' ', $statusKepatuhan))];
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $kp[0] }} {{ $kp[1] }}">
                                    {{ $kp[2] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center">
                                    <a href="{{ route('desainer_konten.kepatuhan_konten.show', $t) }}" class="px-3 py-1.5 text-xs font-semibold rounded bg-[#1D2F8C] text-white hover:bg-[#15236b] transition">
                                        Tinjau Kepatuhan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#64748B]">
                                Tidak ada materi pemasaran yang memerlukan peninjauan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templates->hasPages())
            <div class="px-6 py-4 border-t border-[#E2E8F0]">
                {{ $templates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
