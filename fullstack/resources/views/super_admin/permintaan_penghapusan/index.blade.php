@extends('layouts.dashboard')

@section('title', 'Permintaan Penghapusan Data (PDP) - Smart Service')
@section('header-title', 'Hak untuk Dilupakan (PDP)')

@section('content')
<div class="space-y-6">

    @if (session('status'))
        <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">
            <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="font-medium">{{ session('status') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
            <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Header Tindakan --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">{{ __('modules.deletion_requests.title') }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ __('modules.deletion_requests.subtitle') }}</p>
        </div>
        <button
            type="button"
            data-modal-open="modal-tambah-permintaan"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-[#15236b] text-white rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition-all cursor-pointer shrink-0"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('dashboard.add') ?? 'Tambah' }}</span>
        </button>
    </div>

    {{-- Filter Pencarian --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
        <form action="{{ route('super_admin.permintaan_penghapusan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pencarian</label>
                <input
                    type="text"
                    name="pencarian"
                    value="{{ request('pencarian') }}"
                    placeholder="Nomor tiket, nama, surel..."
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-[#1D2F8C] focus:outline-none"
                >
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-[#1D2F8C] focus:outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="diverifikasi" {{ request('status') === 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Merek Bisnis</label>
                <select name="merek_id" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-[#1D2F8C] focus:outline-none bg-white">
                    <option value="">Semua Merek</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end gap-2">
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
                    :href="route('super_admin.permintaan_penghapusan.index')"
                    title="Reset Filter"
                    label="Reset filter permintaan"
                />
            </div>
        </form>
    </div>

    {{-- Tabel Permintaan --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Merek</th>
                        <th class="px-4 py-3">Histori Finansial</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($permintaanList as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-bold text-[#1D2F8C]">{{ $item->nomor_tiket }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $item->nama_pemohon }}</div>
                                <div class="text-[11px] text-slate-500">{{ $item->email_pemohon ?: $item->telepon_pemohon }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $item->brand->nama }}</td>
                            <td class="px-4 py-3">
                                @if ($item->apakah_ada_transaksi_finansial)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ada Pesanan (Wajib Anonimkan)
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Tidak Ada Transaksi
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badgeClass = match ($item->status) {
                                        'diajukan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'diverifikasi' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                @if ($item->status === 'diajukan')
                                    <form action="{{ route('super_admin.permintaan_penghapusan.verifikasi', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="apakah_valid" value="1">
                                        <button type="submit" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-[11px] font-semibold">Verifikasi</button>
                                    </form>
                                    <form action="{{ route('super_admin.permintaan_penghapusan.tolak', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="alasan" value="Identitas pemohon tidak dapat diverifikasi">
                                        <button type="submit" class="px-2.5 py-1 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded text-[11px] font-semibold">Tolak</button>
                                    </form>
                                @elseif ($item->status === 'diverifikasi')
                                    <form action="{{ route('super_admin.permintaan_penghapusan.eksekusi', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="tindakan" value="{{ $item->apakah_ada_transaksi_finansial ? 'anonimkan' : 'hapus' }}">
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[11px] font-semibold">
                                            Eksekusi ({{ $item->apakah_ada_transaksi_finansial ? 'Anonimkan' : 'Hapus' }})
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400">Selesai diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada permohonan penghapusan data tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($permintaanList->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $permintaanList->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Permintaan Baru --}}
    <x-modal id="modal-tambah-permintaan" title="Catat Permintaan Penghapusan Data (PDP)">
        <form action="{{ route('super_admin.permintaan_penghapusan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Merek Bisnis Terkait</label>
                <select name="merek_id" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-[#1D2F8C]" required>
                    <option value="">Pilih Merek...</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pemohon</label>
                <input type="text" name="nama" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg" placeholder="Nama lengkap" required>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Surel</label>
                    <input type="email" name="email" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg" placeholder="email@contoh.com">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon / WA</label>
                    <input type="text" name="telepon" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg" placeholder="08123456789">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Permintaan</label>
                <textarea name="alasan" rows="3" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg" placeholder="Penjelasan permohonan penghapusan identitas..."></textarea>
            </div>
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" data-modal-close="modal-tambah-permintaan" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#1D2F8C] text-white rounded-lg text-xs font-semibold">Simpan Permintaan</button>
            </div>
        </form>
    </x-modal>

</div>
@endsection

