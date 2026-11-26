@extends('layouts.dashboard')

@section('title', 'Detail Perusahaan - ' . $business->name)
@section('header-title', 'Detail Perusahaan')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Breadcrumb & Aksi Kembali --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-[#64748B]">
            <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="hover:text-[#1D2F8C]">Perusahaan</a>
            <span>/</span>
            <span class="text-[#0F172A] font-semibold">{{ $business->name }}</span>
        </div>
        <a href="{{ route('staf_riset_data.perusahaan.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
            {{ __('dashboard.back') }}
        </a>
    </div>

    {{-- Ringkasan Profil Perusahaan --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
            <div>
                <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Entitas Bisnis (Brand: {{ $business->brand->name }})</span>
                <h2 class="text-xl font-bold text-[#0F172A] mt-0.5">{{ $business->name }}</h2>
            </div>
            @if ($business->scale)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#1D2F8C] border border-blue-200">
                    Skala: {{ strtoupper($business->scale) }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block font-medium">Kategori Industri</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->industry_category }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Kota / Wilayah</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->city ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Telepon</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->phone ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Email Kantor</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->email ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Website</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">
                    @if ($business->website)
                        <a href="{{ str_starts_with($business->website, 'http') ? $business->website : 'https://' . $business->website }}" target="_blank" rel="noopener noreferrer" class="text-[#1D2F8C] hover:underline">
                            {{ $business->website }}
                        </a>
                    @else
                        —
                    @endif
                </span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Ditambahkan Oleh</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->creator ? $business->creator->name : 'Sistem' }}</span>
            </div>
            <div class="sm:col-span-2">
                <span class="text-[#64748B] block font-medium">Alamat Kantor</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $business->address ?: '—' }}</span>
            </div>
        </div>
    </div>

    {{-- Daftar Kontak Prospek Terkait --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0F172A]">
                Kontak Prospek Binaan ({{ $business->leads->count() }} Orang)
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th class="px-4 py-3">Nama Kontak</th>
                        <th class="px-4 py-3">Jabatan</th>
                        <th class="px-4 py-3">WhatsApp</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Status Izin Kontak</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($business->leads as $leadItem)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 font-semibold text-[#0F172A]">
                                <a href="{{ route('staf_riset_data.lead.show', $leadItem) }}" class="text-[#1D2F8C] hover:underline">
                                    {{ $leadItem->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">
                                {{ $leadItem->job_title ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono">
                                {{ $leadItem->phone ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono">
                                {{ $leadItem->email ?: '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $leadItem->whatsapp_consent_status === 'granted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-[#64748B]' }}">
                                        WA: {{ ucfirst($leadItem->whatsapp_consent_status) }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $leadItem->email_consent_status === 'granted' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-[#64748B]' }}">
                                        Email: {{ ucfirst($leadItem->email_consent_status) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center justify-center">
                                    <a
                                        href="{{ route('staf_riset_data.lead.show', $leadItem) }}"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                    >
                                        Detail Prospek
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#64748B] text-xs">
                                Belum ada kontak individu yang ditautkan ke perusahaan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
