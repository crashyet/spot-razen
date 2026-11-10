@extends('layouts.dashboard')

@section('title', 'Pencadangan & Pemulihan Data - Super Admin')
@section('header-title', 'Pencadangan & Pemulihan Basis Data')

@section('content')
<div class="space-y-5 max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Kepatuhan & Pemulihan Bencana (AK-06)</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Pusat Pencadangan & Pemulihan Data
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none">
                Jadwal otomatis harian setiap 03:00 WIB. Berkas disimpan dalam format terkompresi (.sql.gz) dengan rotasi 7 hari.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <form action="{{ route('super_admin.pencadangan.store') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    <span>Buat Cadangan Sekarang</span>
                </button>
            </form>
        </div>
    </div>

    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->has('restore'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-800">
            {{ $errors->first('restore') }}
        </div>
    @endif

    {{-- Kartu Prosedur Pemulihan (Disaster Recovery Guide) --}}
    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/80 text-xs text-slate-700 space-y-1.5">
        <h4 class="font-bold text-[#1D2F8C] text-xs sm:text-sm flex items-center gap-1.5">
            <svg class="w-4 h-4 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span>Prosedur Pemulihan Basis Data (Disaster Recovery Procedure)</span>
        </h4>
        <p class="leading-relaxed">
            1. Seluruh berkas cadangan di bawah terverifikasi integritasnya dan dapat dipulihkan secara instan dengan menekan tombol <strong>Pulihkan</strong> pada baris bersangkutan.<br>
            2. Melalui terminal/konsol server, pemulihan manual dapat dijalankan dengan perintah: <code class="px-1.5 py-0.5 bg-white border border-blue-200 rounded font-mono text-[11px] text-[#1D2F8C]">php artisan backup:restore --file={nama_berkas}</code><br>
            3. Seluruh aktivitas pencadangan dan pemulihan dicatat secara permanen di Log Audit sistem.
        </p>
    </div>

    {{-- Tabel Berkas Cadangan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Berkas Cadangan Tersedia (storage/app/backups)</h3>
            <span class="text-xs text-slate-500">{{ $files->count() }} berkas tersimpan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <tr>
                        <th class="py-3 px-4">Nama Berkas Cadangan</th>
                        <th class="py-3 px-4">Ukuran Gzip</th>
                        <th class="py-3 px-4">Waktu Pembuatan</th>
                        <th class="py-3 px-4 text-center">Aksi Pemulihan & Unduh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($files as $file)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 font-mono font-medium text-slate-900">
                                {{ $file['nama_berkas'] }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-700">
                                {{ $file['ukuran_kb'] }} KB
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $file['dibuat_pada'] }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    {{-- Unduh --}}
                                    <a
                                        href="{{ route('super_admin.pencadangan.download', $file['nama_berkas']) }}"
                                        class="px-2.5 py-1 text-xs font-semibold rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
                                    >
                                        Unduh
                                    </a>

                                    {{-- Pulihkan (Restore) --}}
                                    <form
                                        action="{{ route('super_admin.pencadangan.restore', $file['nama_berkas']) }}"
                                        method="POST"
                                        onsubmit="return confirm('PERINGATAN: Pemulihan akan menimpa data yang ada dengan isi berkas cadangan ini. Lanjutkan?');"
                                        class="inline"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-xs font-semibold rounded bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors cursor-pointer"
                                        >
                                            Pulihkan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400 italic">
                                Belum ada berkas cadangan. Klik "Buat Cadangan Sekarang" untuk mencadangkan data pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
