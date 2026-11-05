@extends('layouts.dashboard')

@section('title', 'Pencarian Lead Bisnis & Google Places - Smart Service')
@section('header-title', 'Pencarian Lead Bisnis (Google Places)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Notifikasi Flash --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 flex items-center gap-3 shadow-xs">
            <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 flex items-center gap-3 shadow-xs">
            <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Kartu Ringkasan & Kuota Penyedia (LD-01, LD-03) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Antrean Calon Lead</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalPending) }}</p>
                <p class="text-xs text-slate-400 mt-0.5">Menunggu peninjauan sebelum impor</p>
            </div>
            <div class="h-11 w-11 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Telah Diimpor</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($totalImported) }}</p>
                <p class="text-xs text-slate-400 mt-0.5">Masuk ke database resmi (LD-07)</p>
            </div>
            <div class="h-11 w-11 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Penyedia & Kuota</p>
                @foreach ($providers as $prov)
                    <div class="mt-1 flex items-center gap-2">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-medium text-slate-700">{{ $prov['display_name'] }}:</span>
                        <span class="text-xs font-bold text-slate-900">{{ $prov['quota']['remaining'] ?? 'Unlimited' }} sisa</span>
                    </div>
                @endforeach
            </div>
            <div class="h-11 w-11 rounded-lg bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Formulir Pencarian Tempat/Bisnis (LD-01) --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <div class="mb-4">
            <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Pencarian Bisnis Baru (Google Places / Direktori B2B)
            </h3>
            <p class="text-xs text-slate-500 mt-1">
                Pencarian tempat publik bisnis berdasarkan izin data sah. Hasil pencarian akan masuk ke antrean tinjau sebelum dipindahkan ke database prospek utama (LD-01, UU PDP).
            </p>
        </div>

        <form action="{{ route('staf_riset_data.lead.pencarian.search') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            @csrf
            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">Kata Kunci Bisnis / Industri <span class="text-rose-500">*</span></label>
                <input type="text" name="query" value="{{ old('query', 'Kontraktor') }}" placeholder="Cth: Kontraktor, Travel Umroh, Klinik..." required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-700 mb-1">Kota / Lokasi Target</label>
                <input type="text" name="location" value="{{ old('location', 'Jakarta') }}" placeholder="Cth: Surabaya, Bandung, Jakarta..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-700 mb-1">Penyedia Data</label>
                <select name="provider" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
                    @foreach ($providers as $prov)
                        <option value="{{ $prov['identifier'] }}">{{ $prov['display_name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1">
                <label class="block text-xs font-medium text-slate-700 mb-1">Jumlah</label>
                <select name="limit" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
                    <option value="10">10</option>
                    <option value="20" selected>20</option>
                    <option value="50">50</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Cari Bisnis
                </button>
            </div>
        </form>
    </div>

    {{-- Antrean Tinjau Hasil Pencarian (LD-01, LD-08) --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <form action="{{ route('staf_riset_data.lead.pencarian.import') }}" method="POST" id="importForm">
            @csrf
            <div class="p-4 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="selectAll" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                    <span class="text-xs font-semibold text-slate-700">Pilih Semua di Halaman Ini</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition shadow-xs">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Impor Terpilih ke Database Lead (LD-01)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-100 text-[11px] font-semibold text-slate-700 uppercase tracking-wider">
                        <tr>
                            <th class="p-3 w-10 text-center">Pilih</th>
                            <th class="p-3">Nama Bisnis & Kategori</th>
                            <th class="p-3">Lokasi / Alamat</th>
                            <th class="p-3">Kontak & Telepon</th>
                            <th class="p-3">Rating & Ulasan</th>
                            <th class="p-3">Penyedia</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($candidates as $cand)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-3 text-center">
                                    <input type="checkbox" name="candidate_ids[]" value="{{ $cand->id }}" class="candidate-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                </td>
                                <td class="p-3">
                                    <p class="font-bold text-slate-900 text-sm">{{ $cand->nama_bisnis }}</p>
                                    <span class="inline-block mt-0.5 text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $cand->kategori ?: 'Bisnis Komersial' }}
                                    </span>
                                </td>
                                <td class="p-3 max-w-xs">
                                    <p class="text-slate-800 font-medium">{{ $cand->kota ?: '-' }}</p>
                                    <p class="text-slate-500 text-[11px] truncate" title="{{ $cand->alamat }}">{{ $cand->alamat ?: '-' }}</p>
                                </td>
                                <td class="p-3">
                                    <p class="font-semibold text-slate-900">{{ $cand->telepon ?: '-' }}</p>
                                    @if ($cand->situs_web)
                                        <a href="{{ $cand->situs_web }}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-indigo-600 hover:underline flex items-center gap-1 mt-0.5">
                                            <span>Situs Web</span>
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if ($cand->rating)
                                        <div class="flex items-center gap-1">
                                            <span class="text-amber-500 font-bold">★ {{ number_format($cand->rating, 1) }}</span>
                                            <span class="text-slate-400 text-[11px]">({{ $cand->total_ulasan }})</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-[11px]">-</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <span class="text-[11px] font-mono uppercase px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $cand->penyedia }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <button type="submit" form="ignoreForm-{{ $cand->id }}" class="text-slate-400 hover:text-rose-600 transition" title="Abaikan Calon Prospek">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-500">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="h-10 w-10 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <p class="font-medium text-slate-700 text-sm">Belum Ada Calon Prospek di Antrean</p>
                                        <p class="text-xs text-slate-400">Gunakan formulir pencarian di atas untuk menemukan data bisnis publik melalui Google Places API atau Direktori B2B.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($candidates->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $candidates->links() }}
                </div>
            @endif
        </form>

        {{-- Hidden Form untuk Tombol Abaikan Per Item --}}
        @foreach ($candidates as $cand)
            <form id="ignoreForm-{{ $cand->id }}" action="{{ route('staf_riset_data.lead.pencarian.ignore', $cand) }}" method="POST" class="hidden">
                @csrf
            </form>
        @endforeach
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.candidate-checkbox');

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
            });
        }
    });
</script>
@endsection
