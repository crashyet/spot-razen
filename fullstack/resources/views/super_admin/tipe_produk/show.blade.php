@extends('layouts.dashboard')

@section('title', 'Detail Tipe Produk - RazenFlow')
@section('header-title', 'Detail Tipe Produk')

@section('content')
<div class="space-y-4 max-w-6xl mx-auto">
    {{-- Header & Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    {{ $tipe_produk->name }}
                </h2>
                @if($tipe_produk->is_active)
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Aktif
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                        Nonaktif
                    </span>
                @endif
            </div>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                {{ $tipe_produk->description ?: 'Konfigurasi tipe produk dan atribut dinamis.' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('super_admin.tipe_produk.index') }}"
                class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
            >
                {{ __('dashboard.back') }}
            </a>
            <a
                href="{{ route('super_admin.tipe_produk.index', ['action' => 'edit', 'edit_slug' => $tipe_produk->slug]) }}"
                class="px-4 py-1.5 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
            >
                Ubah Konfigurasi
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Tabel Definisi Field Khusus Dinamis --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">Definisi Field Khusus Dinamis</h3>
                <p class="text-xs text-[#64748B]">Atribut khusus yang diminta saat menyusun produk dengan tipe ini.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#EAF0FF] text-[#1D2F8C]">
                {{ $tipe_produk->fields->count() }} Atribut Terdaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                    <tr>
                        <th class="py-2.5 px-4 w-12 text-center">No</th>
                        <th class="py-2.5 px-4">Nama Field</th>
                        <th class="py-2.5 px-4">Tipe Input</th>
                        <th class="py-2.5 px-4">Sifat</th>
                        <th class="py-2.5 px-4">Opsi Pilihan</th>
                        <th class="py-2.5 px-4">Tujuan Penggunaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($tipe_produk->fields as $field)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-4 text-xs font-medium text-center text-[#64748B]">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-2.5 px-4">
                                <span class="font-semibold text-[#0F172A] block">{{ $field->name }}</span>
                                <span class="text-[11px] text-[#94A3B8] font-mono">Kunci: {{ $field->field_key }}</span>
                            </td>
                            <td class="py-2.5 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-[#0F172A]">
                                    @switch(strtolower($field->input_type))
                                        @case('select')
                                            Pilihan
                                            @break
                                        @case('textarea')
                                            Teks Panjang
                                            @break
                                        @case('number')
                                            Angka
                                            @break
                                        @case('file')
                                            Berkas
                                            @break
                                        @case('date')
                                            Tanggal
                                            @break
                                        @default
                                            Teks Singkat
                                    @endswitch
                                </span>
                            </td>
                            <td class="py-2.5 px-4 whitespace-nowrap">
                                @if($field->is_required)
                                    <span class="text-xs font-semibold text-rose-600">Wajib</span>
                                @else
                                    <span class="text-xs text-[#64748B]">Opsional</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-4 text-xs text-[#64748B]">
                                @if(!empty($field->options))
                                    {{ implode(', ', $field->options) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-2.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse((array) ($field->usage_purposes ?? []) as $purpose)
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-50 text-[#1D2F8C] font-medium">
                                            @switch($purpose)
                                                @case('profil_produk')
                                                    Profil Produk
                                                    @break
                                                @case('spesifikasi_teknis')
                                                    Spesifikasi Teknis
                                                    @break
                                                @case('kualifikasi_chatbot')
                                                @case('kualifikasi_lead')
                                                    Kualifikasi Chatbot
                                                    @break
                                                @case('kustomisasi')
                                                    Kustomisasi Layanan
                                                    @break
                                                @default
                                                    {{ ucwords(str_replace('_', ' ', $purpose)) }}
                                            @endswitch
                                        </span>
                                    @empty
                                        <span class="text-xs text-[#94A3B8]">—</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-xs text-[#64748B]">
                                Belum ada konfigurasi field khusus pada tipe produk ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Produk Terhubung --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-4">
        <h3 class="text-sm font-bold text-[#0F172A] mb-2">Produk Terhubung</h3>
        @if($tipe_produk->products->isNotEmpty())
            <ul class="divide-y divide-[#E2E8F0]">
                @foreach($tipe_produk->products as $p)
                    <li class="py-2.5 flex items-center justify-between">
                        <div>
                            <span class="font-semibold text-xs sm:text-sm text-[#0F172A]">{{ $p->name }}</span>
                            <span class="text-xs text-[#64748B] ml-2">Brand: {{ $p->brand->name ?? '—' }}</span>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded font-medium {{ $p->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-[#64748B]' }}">
                            @switch($p->status)
                                @case('active')
                                    Aktif
                                    @break
                                @case('draft')
                                    Draf
                                    @break
                                @case('paused')
                                    Dijeda
                                    @break
                                @case('archived')
                                    Diarsipkan
                                    @break
                                @default
                                    {{ ucfirst($p->status) }}
                            @endswitch
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-xs text-[#64748B]">Belum ada produk yang terhubung dengan tipe ini.</p>
        @endif
    </div>
</div>
@endsection
