@extends('layouts.dashboard')

@section('title', 'Pratinjau Anggota Segmen - ' . $segmen->name)
@section('header-title', 'Pratinjau Segmen')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Breadcrumb & Aksi Kembali --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <a href="{{ route('staf_riset_data.segmen.index') }}" class="hover:text-[#1D2F8C]">Segmentasi</a>
            <span>/</span>
            <span class="text-[#0F172A] font-semibold">{{ $segmen->name }}</span>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                data-modal-open="modal-ekspor-segmen"
                class="px-3 py-1.5 rounded-lg bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#17266F] transition-colors cursor-pointer inline-flex items-center gap-1.5"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Ekspor Segmen (CSV)
            </button>
            <a href="{{ route('staf_riset_data.segmen.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Kartu Info Segmen & Metrik Kelayakan Kanal --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
            <div>
                <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">
                    Brand: {{ $segmen->brand->name }} &bull; Tipe: {{ ucfirst($segmen->type) }}
                </span>
                <h2 class="text-xl font-bold text-[#0F172A] mt-0.5">{{ $segmen->name }}</h2>
                @if ($segmen->description)
                    <p class="text-xs text-[#64748B] mt-0.5">{{ $segmen->description }}</p>
                @endif
            </div>
            <div class="text-xs text-[#64748B] sm:text-right">
                <span>Dibuat oleh: <strong class="text-[#0F172A]">{{ $segmen->creator ? $segmen->creator->name : 'Sistem' }}</strong></span>
                <div class="text-[11px] text-[#94A3B8]">{{ $segmen->created_at->translatedFormat('d F Y, H:i') }}</div>
            </div>
        </div>

        {{-- Metrik Nyata Capaian Prospek --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="p-3.5 rounded-xl border border-slate-200 bg-white shadow-2xs">
                <span class="text-xs font-semibold text-[#64748B] block">Total Prospek Memenuhi Kriteria</span>
                <div class="mt-1 flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-[#0F172A]">{{ number_format($totalMatched) }}</span>
                    <span class="text-xs text-[#64748B]">Kontak</span>
                </div>
            </div>

            <div class="p-3.5 rounded-xl border border-slate-200 bg-white shadow-2xs">
                <span class="text-xs font-semibold text-[#64748B] block">Sah Dihubungi via WhatsApp</span>
                <div class="mt-1 flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-[#0F172A]">{{ number_format($whatsappEligible) }}</span>
                    <span class="text-xs text-[#64748B] font-medium">Opt-in & Valid</span>
                </div>
            </div>

            <div class="p-3.5 rounded-xl border border-slate-200 bg-white shadow-2xs">
                <span class="text-xs font-semibold text-[#64748B] block">Sah Dihubungi via Email</span>
                <div class="mt-1 flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-[#0F172A]">{{ number_format($emailEligible) }}</span>
                    <span class="text-xs text-[#64748B] font-medium">Opt-in & Valid</span>
                </div>
            </div>
        </div>

        {{-- Ringkasan Filter yang Diterapkan --}}
        @if ($segmen->type === 'dynamic' && is_array($segmen->filters) && count($segmen->filters) > 0)
            <div class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0] text-xs">
                <span class="font-bold text-[#0F172A] block mb-1">Parameter Filter Dinamis:</span>
                <div class="flex flex-wrap gap-2 text-[11px]">
                    @foreach ($segmen->filters as $k => $val)
                        @if (! empty($val))
                            <span class="px-2 py-0.5 rounded bg-white border border-[#CBD5E1] text-[#0F172A]">
                                <strong class="text-[#64748B]">{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ $val }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Tabel Anggota Prospek yang Masuk Segmen --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0F172A]">
                Daftar Prospek Anggota Segmen ({{ $leads->total() }} Kontak)
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th class="px-4 py-3">Nama Kontak</th>
                        <th class="px-4 py-3">Perusahaan</th>
                        <th class="px-4 py-3">Kota</th>
                        <th class="px-4 py-3">WhatsApp</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Kelayakan Komunikasi</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 font-semibold text-[#0F172A]">
                                <a href="{{ route('staf_riset_data.lead.show', $lead) }}" class="text-[#1D2F8C] hover:underline">
                                    {{ $lead->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">
                                {{ $lead->business ? $lead->business->name : 'Individu' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">
                                {{ $lead->city ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono">
                                {{ $lead->phone ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono">
                                {{ $lead->email ?: '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 text-[10px]">
                                    <span class="px-1.5 py-0.5 rounded font-semibold {{ $lead->isEligibleForWhatsapp() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-[#64748B]' }}">
                                        WA: {{ $lead->isEligibleForWhatsapp() ? 'Siap' : 'Belum' }}
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded font-semibold {{ $lead->isEligibleForEmail() ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-[#64748B]' }}">
                                        Email: {{ $lead->isEligibleForEmail() ? 'Siap' : 'Belum' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center justify-center">
                                    <a
                                        href="{{ route('staf_riset_data.lead.show', $lead) }}"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-[#64748B] text-xs">
                                Tidak ada prospek yang memenuhi kriteria segmen ini saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leads->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">
                {{ $leads->links() }}
            </div>
        @endif
    {{-- Modal Dialog Konfirmasi Ekspor Segmen --}}
    <x-modal
        id="modal-ekspor-segmen"
        title="Ekspor Data Anggota Segmen"
        description="Unduh data prospek hasil filter segmen ini ke dalam format CSV aman untuk kebutuhan operasional kampanye."
        size="md"
    >
        <form action="{{ route('staf_riset_data.segmen.export', $segmen) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="export_reason" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Alasan Ekspor Data <span class="text-rose-500">* (Wajib untuk Catatan Audit)</span>
                </label>
                <textarea
                    id="export_reason"
                    name="reason"
                    rows="3"
                    required
                    placeholder="Contoh: Kebutuhan distribusi daftar kontak kampanye outbound marketing Q4..."
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                ></textarea>
                <p class="mt-1 text-[11px] text-[#64748B]">
                    Alasan ekspor akan dicatat secara permanen dalam Audit Log sistem beserta identitas Anda.
                </p>
            </div>

            <div class="pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="mask_sensitive"
                        value="1"
                        class="h-4 w-4 rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
                    />
                    <span class="text-xs font-semibold text-[#0F172A]">
                        Samarkan Data Kontak Sensitif (Masking nomor ponsel & email)
                    </span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
                <button
                    type="button"
                    data-modal-close="modal-ekspor-segmen"
                    class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                >
                    Unduh Berkas CSV
                </button>
            </div>
        </form>
    </x-modal>

</div>
@endsection
