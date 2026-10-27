@extends('layouts.dashboard')

@section('title', 'Template Riset Prospek - Smart Service')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Template Riset Prospek</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Kelola kerangka pertanyaan analisis baku untuk riset kebutuhan prospek.</p>
        </div>
        <div>
            <a
                href="{{ route('super_admin.template-riset.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Template</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-[#EAF0FF] border border-[#BFDBFE] text-xs sm:text-sm font-medium text-[#1D2F8C] shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 mb-6 shadow-xs">
        <form method="GET" action="{{ route('super_admin.template-riset.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1 min-w-0">
                <label for="filter-search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Pencarian Template</label>
                <div class="relative">
                    <input
                        type="text"
                        id="filter-search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau judul template..."
                        class="w-full h-10 pl-9 pr-3 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="w-full sm:w-60 shrink-0">
                <label for="filter-scope" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Cakupan Template</label>
                <select
                    id="filter-scope"
                    name="scope_type"
                    class="w-full h-10 px-3 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors cursor-pointer"
                >
                    <option value="">Semua Cakupan</option>
                    <option value="global" {{ request('scope_type') === 'global' ? 'selected' : '' }}>Global (Semua Brand)</option>
                    <option value="brand" {{ request('scope_type') === 'brand' ? 'selected' : '' }}>Khusus Brand Tertentu</option>
                </select>
            </div>
            <div class="shrink-0 flex items-center gap-2">
                <button
                    type="submit"
                    class="h-10 px-4 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-lg transition-colors shadow-xs flex items-center justify-center cursor-pointer"
                >
                    Terapkan
                </button>
                @if (request()->hasAny(['search', 'scope_type', 'brand_id']))
                    <a
                        href="{{ route('super_admin.template-riset.index') }}"
                        class="h-10 px-3 bg-[#EAF0FF] hover:bg-[#D6E4FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold rounded-lg transition-colors flex items-center justify-center cursor-pointer"
                        title="Reset Filter"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Template --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-[11px] uppercase tracking-wider font-semibold">
                    <tr>
                        <th scope="col" class="py-3 px-4">Kode & Judul</th>
                        <th scope="col" class="py-3 px-4">Cakupan</th>
                        <th scope="col" class="py-3 px-4 text-center">Jumlah Pertanyaan</th>
                        <th scope="col" class="py-3 px-4 text-center">Digunakan di Riset</th>
                        <th scope="col" class="py-3 px-4 text-center">Status</th>
                        <th scope="col" class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @forelse ($templates as $tpl)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#0F172A]">{{ $tpl->title }}</div>
                                <div class="text-[11px] text-[#64748B] font-mono mt-0.5">{{ $tpl->code }} (v{{ $tpl->version }})</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($tpl->scope_type === 'global')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                        Global
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        Brand: {{ $tpl->brand ? $tpl->brand->name : '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold">
                                {{ $tpl->questions_count }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold text-[#1D2F8C]">
                                {{ $tpl->prospect_researches_count }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $tpl->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a
                                    href="{{ route('super_admin.template-riset.show', $tpl) }}"
                                    class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#D6E4FF] transition-colors"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#94A3B8]">
                                Belum ada template riset yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($templates->hasPages())
            <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $templates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
