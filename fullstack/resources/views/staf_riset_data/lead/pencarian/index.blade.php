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
                Pencarian Bisnis Baru (Google Maps & Places API)
            </h3>
            <p class="text-xs text-slate-500 mt-1">
                Pencarian tempat publik bisnis berdasarkan izin data sah. Hasil pencarian akan masuk ke antrean tinjau sebelum dipindahkan ke database prospek utama (LD-01, UU PDP).
            </p>
        </div>

        <form action="{{ route('staf_riset_data.lead.pencarian.search') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            @csrf
            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">Kata Kunci Bisnis / Industri <span class="text-rose-500">*</span></label>
                <input type="text" name="query" id="search_query" value="{{ old('query', 'Perusahaan Teknologi') }}" placeholder="Cth: Perusahaan Teknologi, Software House, Klinik..." required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                    <span class="font-medium text-slate-600">Saran:</span>
                    <button type="button" onclick="document.getElementById('search_query').value='Perusahaan Teknologi'" class="text-indigo-600 hover:underline">Perusahaan Teknologi</button> &bull;
                    <button type="button" onclick="document.getElementById('search_query').value='Software House'" class="text-indigo-600 hover:underline">Software House</button> &bull;
                    <button type="button" onclick="document.getElementById('search_query').value='Konsultan IT'" class="text-indigo-600 hover:underline">Konsultan IT</button> &bull;
                    <button type="button" onclick="document.getElementById('search_query').value='Klinik Gigi'" class="text-indigo-600 hover:underline">Klinik Gigi</button>
                </div>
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
                        <option value="{{ $prov['identifier'] }}" {{ $prov['identifier'] === 'serper' ? 'selected' : '' }}>{{ $prov['display_name'] }}</option>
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
                <button type="submit" class="w-fit inline-flex items-center justify-center gap-2 rounded-xl bg-[#1D2F8C] px-4 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#17266F] transition whitespace-nowrap cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Cari Bisnis</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Manajemen Jadwal Pencarian Otomatis Berkala dengan Kuota (LD-06) --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pencarian Terjadwal Berulang dengan Kuota (LD-06)
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Sistem otomatis menjalankan pencarian calon lead secara berkala (harian/mingguan) via cron scheduler dengan pembatasan kuota per eksekusi.
                </p>
            </div>

            <button type="button" onclick="document.getElementById('form-jadwal-wrapper').classList.toggle('hidden')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-xs font-semibold hover:bg-purple-100 transition border border-purple-200 shadow-xs">
                <span>+ Buat Jadwal Otomatis</span>
            </button>
        </div>

        {{-- Form Tambah Jadwal (Collapsible) --}}
        <div id="form-jadwal-wrapper" class="hidden mb-6 p-4 rounded-xl bg-purple-50/50 border border-purple-100">
            <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                @csrf
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Kunci Bisnis <span class="text-rose-500">*</span></label>
                    <input type="text" name="kata_kunci" placeholder="Cth: Klinik Gigi, Percetakan" required class="w-full rounded-lg border-slate-300 text-xs focus:ring-purple-500 focus:border-purple-500 shadow-xs">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kota / Lokasi <span class="text-rose-500">*</span></label>
                    <input type="text" name="lokasi" placeholder="Cth: Surabaya" required class="w-full rounded-lg border-slate-300 text-xs focus:ring-purple-500 focus:border-purple-500 shadow-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Penyedia</label>
                    <select name="penyedia" class="w-full rounded-lg border-slate-300 text-xs focus:ring-purple-500 focus:border-purple-500 shadow-xs">
                        @foreach ($providers as $prov)
                            <option value="{{ $prov['identifier'] ?? ($prov['id'] ?? '') }}" {{ ($prov['identifier'] ?? '') === 'serper' ? 'selected' : '' }}>{{ $prov['display_name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Frekuensi</label>
                    <select name="frekuensi" class="w-full rounded-lg border-slate-300 text-xs focus:ring-purple-500 focus:border-purple-500 shadow-xs">
                        <option value="daily">Harian (Daily)</option>
                        <option value="weekly">Mingguan (Weekly)</option>
                        <option value="monthly">Bulanan (Monthly)</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Maksimal</label>
                    <input type="number" name="kuota_maksimal" value="20" min="5" max="100" class="w-full rounded-lg border-slate-300 text-xs focus:ring-purple-500 focus:border-purple-500 shadow-xs">
                </div>
                <div class="md:col-span-12 flex justify-end gap-2 mt-2">
                    <button type="button" onclick="document.getElementById('form-jadwal-wrapper').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-purple-600 text-white text-xs font-semibold hover:bg-purple-700 shadow-xs">Simpan Jadwal</button>
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Jadwal Terdaftar --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-semibold text-slate-700 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-3">Kata Kunci & Lokasi</th>
                        <th class="p-3">Penyedia</th>
                        <th class="p-3">Frekuensi & Kuota</th>
                        <th class="p-3">Terakhir Jalan</th>
                        <th class="p-3">Total Didapat</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schedules as $sch)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-3">
                                <span class="font-bold text-slate-900">{{ $sch->kata_kunci }}</span>
                                <span class="flex items-center gap-1 text-[11px] text-slate-500 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ $sch->lokasi }}</span>
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-mono text-[10px] bg-slate-100 text-slate-700 uppercase">{{ $sch->penyedia }}</span>
                            </td>
                            <td class="p-3">
                                <span class="font-semibold text-purple-700 uppercase">{{ $sch->frekuensi }}</span>
                                <span class="text-slate-400 text-[11px]"> (Maks {{ $sch->kuota_maksimal }}/run)</span>
                            </td>
                            <td class="p-3 text-slate-600">
                                {{ $sch->terakhir_dijalankan_at ? $sch->terakhir_dijalankan_at->diffForHumans() : 'Belum pernah' }}
                            </td>
                            <td class="p-3 font-semibold text-slate-900">
                                {{ number_format($sch->total_ditemukan) }} calon lead
                            </td>
                            <td class="p-3">
                                @if ($sch->apakah_aktif)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Dijeda</span>
                                @endif
                            </td>
                            <td class="p-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Jalankan Sekarang --}}
                                    <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.run', $sch) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-[11px] font-medium" title="Jalankan pencarian sekarang juga">
                                            ▶ Jalankan
                                        </button>
                                    </form>

                                    {{-- Toggle Aktif/Jeda --}}
                                    <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.toggle', $sch) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px]" title="Ubah status">
                                            {{ $sch->apakah_aktif ? 'Jeda' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    {{-- Hapus --}}
                                    <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.destroy', $sch) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal pencarian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded hover:bg-rose-50 text-rose-600 text-[11px]" title="Hapus jadwal">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-xs text-slate-400">
                                Belum ada jadwal pencarian berulang. Klik tombol <b>+ Buat Jadwal Otomatis</b> di atas untuk menjadwalkan pencarian lead rutin harian/mingguan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
                                            <span class="text-amber-500 font-bold flex items-center gap-0.5">
                                                <svg class="w-3.5 h-3.5 fill-current text-amber-400" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                                {{ number_format($cand->rating, 1) }}
                                            </span>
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
