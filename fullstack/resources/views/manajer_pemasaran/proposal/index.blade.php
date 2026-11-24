@extends('layouts.dashboard')

@section('title', 'Peninjauan Proposal Solusi - Manajer Pemasaran')

@section('content')
<div class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Peninjauan Proposal Solusi</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Evaluasi draf penawaran harga, diskon, dan penugasan staf sales.</p>
        </div>
    </div>

    {{-- Notifikasi Status --}}
    @if (session('status'))
        <div class="p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter Peninjauan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 shadow-xs">
        <form method="GET" action="{{ route('manajer_pemasaran.peninjauan_proposal.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Cari Nomor / Judul / Prospek</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Contoh: PROP-2026 atau PT Maju"
                    class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Brand</label>
                <select name="brand_id" id="brand_id" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                    <option value="">Semua Brand</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Status Tinjauan</label>
                <select name="status" id="status" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                    <option value="">Semua Status Aktif</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf / Sedang Direvisi</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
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
                    :href="route('manajer_pemasaran.peninjauan_proposal.index')"
                    title="Reset Filter"
                    label="Reset filter peninjauan proposal"
                    class="rounded-xl"
                />
            </div>
        </form>
    </div>

    {{-- Tabel Proposal Menunggu Review --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-semibold">
                    <tr>
                        <th class="px-4 py-3.5">Dokumen Proposal</th>
                        <th class="px-4 py-3.5">Prospek & Brand</th>
                        <th class="px-4 py-3.5 text-right">Nilai Akhir</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5">Sales Ditugaskan</th>
                        <th class="px-4 py-3.5 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @forelse ($proposals as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-[#1D2F8C] block">{{ $p->proposal_number }}</span>
                                <span class="text-xs text-[#0F172A] block font-medium">{{ $p->title }}</span>
                                <span class="text-[11px] text-[#64748B]">v{{ $p->version }} &bull; Diajukan: {{ $p->submitted_at?->format('d M Y') ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-[#0F172A] block">{{ $p->lead->name }}</span>
                                <span class="text-[11px] text-[#64748B]">{{ $p->brand->name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold">
                                Rp {{ number_format($p->final_offered_value, 0, ',', '.') }}
                                @if ($p->discount_amount > 0)
                                    <span class="block text-[11px] text-rose-600 font-normal">Diskon Rp {{ number_format($p->discount_amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @php
                                    $badge = match ($p->status) {
                                        'submitted' => 'bg-[#EAF0FF] text-[#1D2F8C] font-bold border border-[#1D2F8C]/30',
                                        'approved' => 'bg-[#EAF0FF] text-[#1D2F8C]',
                                        'draft' => 'bg-slate-100 text-slate-700',
                                        'rejected' => 'bg-rose-50 text-rose-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                    $lbl = match ($p->status) {
                                        'submitted' => 'Menunggu Review',
                                        'approved' => 'Disetujui',
                                        'draft' => 'Draf / Revisi',
                                        'rejected' => 'Ditolak',
                                        default => ucfirst($p->status),
                                    };
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">
                                    {{ $lbl }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="text-xs text-[#0F172A] block">{{ $p->assignedSales?->name ?? 'Belum Ada PIC' }}</span>
                                <span class="text-[10px] text-[#64748B]">Dibuat: {{ $p->author?->name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <a
                                    href="{{ route('manajer_pemasaran.peninjauan_proposal.show', $p) }}"
                                    class="px-3 py-1.5 rounded-lg bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs font-semibold transition-colors shadow-xs"
                                >
                                    {{ $p->status === 'submitted' ? 'Tinjau Proposal' : 'Lihat Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#64748B]">
                                Tidak ada dokumen proposal penawaran yang memerlukan tinjauan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($proposals->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $proposals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
