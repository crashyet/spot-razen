@extends('layouts.dashboard')

@section('title', 'Penilaian Kualitas Percakapan - RazenFlow')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('modules.marketing.cs_eval_title') }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ __('modules.marketing.cs_eval_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button"
                data-modal-open="modal-tambah-penilaian"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-blue-900 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors shrink-0 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Penilaian
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Kartu Metrik Pembinaan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Penilaian</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $rekap['total_penilaian'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Sampel percakapan dievaluasi</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rata-rata Skor Total</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $rekap['rata_skor_keseluruhan'] }}<span class="text-sm font-normal text-slate-400">/100</span></p>
            <p class="text-xs text-slate-500 mt-1">Standar mutu pelayanan</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rata-rata Bot AI</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $rekap['rekap_bot']['rata_skor'] }}<span class="text-sm font-normal text-slate-400">/100</span></p>
            <p class="text-xs text-slate-500 mt-1">{{ $rekap['rekap_bot']['total_dievaluasi'] }} sampel interaksi bot</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Perlu Pembinaan</p>
            <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $rekap['rekap_staf']->sum('perlu_pembinaan') }}</p>
            <p class="text-xs text-slate-500 mt-1">Catatan evaluasi khusus staf</p>
        </div>
    </div>

    {{-- Tabel Riwayat Evaluasi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-base font-semibold text-slate-900">Riwayat Penilaian Sampel Percakapan</h2>
            <form method="GET" action="{{ route('manajer_pemasaran.evaluasi_cs.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="action" value="filter">
                <div class="w-44">
                    <x-custom-select name="merek_id" id="filter_merek" :options="$brands->pluck('nama', 'id')->toArray()" :value="request('merek_id')" placeholder="Semua Merek" />
                </div>
                <div class="w-40">
                    <x-custom-select name="tipe_subjek" id="filter_subjek" :options="['cs' => 'Staf CS', 'bot' => 'Bot Otomatis']" :value="request('tipe_subjek')" placeholder="Semua Subjek" />
                </div>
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
                    :href="route('manajer_pemasaran.evaluasi_cs.index')"
                    title="Reset Filter"
                    label="Reset filter evaluasi cs"
                />
            </form>
        </div>

        @if ($penilaianList->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-blue-50 text-[#1D2F8C] flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Belum Ada Penilaian</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Mulai lakukan evaluasi pada percakapan staf atau asisten bot untuk menjaga standar kualitas pelayanan.</p>
                <button type="button" data-modal-open="modal-tambah-penilaian" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-[#1D2F8C] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 transition-colors">
                    Nilai Percakapan Sekarang
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Waktu & Merek</th>
                            <th class="px-5 py-3.5 font-semibold">Subjek Dinilai</th>
                            <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                            <th class="px-5 py-3.5 font-semibold text-center">Skor Akhir</th>
                            <th class="px-5 py-3.5 font-semibold text-center">Rincian Nilai</th>
                            <th class="px-5 py-3.5 font-semibold">Status Pembinaan</th>
                            <th class="px-5 py-3.5 font-semibold">Penilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($penilaianList as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-900">{{ $item->created_at->format('d M Y, H:i') }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $item->brand->nama ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->tipe_subjek === 'bot')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-lg">
                                            Asisten Bot
                                        </span>
                                    @else
                                        <div class="font-medium text-slate-900">{{ $item->staff->name ?? 'Staf CS' }}</div>
                                        <span class="text-xs text-slate-400">Staf Pelayanan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $item->lead->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->lead->telepon ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-block px-3 py-1 text-sm font-bold rounded-xl {{ $item->skor_akhir >= 85 ? 'bg-emerald-50 text-emerald-700' : ($item->skor_akhir >= 70 ? 'bg-blue-50 text-[#1D2F8C]' : 'bg-amber-50 text-amber-700') }}">
                                        {{ $item->skor_akhir }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 text-center">
                                    <span>Kec: {{ $item->skor_kecepatan }}</span> •
                                    <span>Tepat: {{ $item->skor_ketepatan }}</span> •
                                    <span>Nada: {{ $item->skor_nada }}</span> •
                                    <span>Klaim: {{ $item->skor_kepatuhan_klaim }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->status_pembinaan === 'sangat_baik')
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-semibold text-xs rounded-lg">Sangat Baik</span>
                                    @elseif ($item->status_pembinaan === 'baik')
                                        <span class="px-2.5 py-1 bg-blue-50 text-[#1D2F8C] font-semibold text-xs rounded-lg">Standar Baik</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 font-semibold text-xs rounded-lg">Perlu Pembinaan</span>
                                    @endif
                                    @if ($item->catatan_pembinaan)
                                        <p class="text-xs text-slate-500 italic mt-1 max-w-xs truncate" title="{{ $item->catatan_pembinaan }}">{{ $item->catatan_pembinaan }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    {{ $item->reviewer->name ?? 'Manajer' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $penilaianList->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah Penilaian Kualitas --}}
<x-modal id="modal-tambah-penilaian" title="Tambah Penilaian Kualitas Percakapan" :autoOpen="$errors->any()">
    <form action="{{ route('manajer_pemasaran.evaluasi_cs.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Merek Terkait</label>
            <x-custom-select name="merek_id" id="modal_merek_id" :options="$brands->pluck('nama', 'id')->toArray()" :value="old('merek_id', $brands->first()?->id)" placeholder="Pilih Merek" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sampel Interaksi Percakapan</label>
            <select name="interaksi_id" class="w-full text-xs border border-slate-200 rounded-xl p-2.5 bg-white focus:ring-2 focus:ring-[#1D2F8C] outline-hidden">
                <option value="">Pilih Sampel Percakapan...</option>
                @foreach ($sampelInteraksi as $interaksi)
                    <option value="{{ $interaksi->id }}" data-lead="{{ $interaksi->prospek_id }}" data-staff="{{ $interaksi->user_id }}">
                        [{{ $interaksi->waktu_interaksi?->format('d/m H:i') }}] {{ $interaksi->lead->nama ?? 'Prospek' }} — {{ Str::limit($interaksi->ringkasan, 45) }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="prospek_id" id="modal_prospek_id" value="{{ old('prospek_id', $sampelInteraksi->first()?->prospek_id ?? 1) }}">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Pelayanan</label>
                <x-custom-select name="tipe_subjek" id="modal_tipe_subjek" :options="['cs' => 'Staf Pelayanan (CS)', 'bot' => 'Asisten Otomatis (Bot)']" :value="old('tipe_subjek', 'cs')" placeholder="Pilih Tipe" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Staf Terkait</label>
                <select name="staf_id" class="w-full text-xs border border-slate-200 rounded-xl p-2.5 bg-white focus:ring-2 focus:ring-[#1D2F8C] outline-hidden">
                    <option value="">Tanpa Staf (Khusus Bot)</option>
                    @foreach ($stafList as $staf)
                        <option value="{{ $staf->id }}">{{ $staf->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2">
            <div>
                <label class="block text-xs text-slate-600 mb-1">Kecepatan</label>
                <input type="number" name="skor_kecepatan" min="1" max="100" value="{{ old('skor_kecepatan', 85) }}" class="w-full p-2 border border-slate-200 rounded-xl text-center text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Ketepatan</label>
                <input type="number" name="skor_ketepatan" min="1" max="100" value="{{ old('skor_ketepatan', 85) }}" class="w-full p-2 border border-slate-200 rounded-xl text-center text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Kesantunan</label>
                <input type="number" name="skor_nada" min="1" max="100" value="{{ old('skor_nada', 85) }}" class="w-full p-2 border border-slate-200 rounded-xl text-center text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Kepatuhan</label>
                <input type="number" name="skor_kepatuhan_klaim" min="1" max="100" value="{{ old('skor_kepatuhan_klaim', 90) }}" class="w-full p-2 border border-slate-200 rounded-xl text-center text-sm font-semibold">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pembinaan & Masukan</label>
            <textarea name="catatan_pembinaan" rows="3" class="w-full p-3 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#1D2F8C] outline-hidden" placeholder="Tuliskan catatan perbaikan atau apresiasi terhadap penanganan percakapan..."></textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <button type="button" data-modal-close="modal-tambah-penilaian" class="px-4 py-2 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-50 transition-colors">
                Batal
            </button>
            <button type="submit" class="px-5 py-2 bg-[#1D2F8C] text-white text-xs font-semibold rounded-xl hover:bg-blue-900 shadow-xs transition-colors">
                Simpan Penilaian
            </button>
        </div>
    </form>
</x-modal>
@endsection
