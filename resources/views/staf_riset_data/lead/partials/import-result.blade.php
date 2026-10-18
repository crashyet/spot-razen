{{-- Tahap 3: Ringkasan hasil eksekusi impor dan unduh daftar baris gagal --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-5">
    <div>
        <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">
            Ringkasan Hasil Eksekusi Impor
        </h3>
        <p class="text-xs text-[#64748B] mt-0.5">
            Brand: <strong class="text-[#0F172A]">{{ $brand->name ?? '—' }}</strong> &bull; Seluruh baris telah divalidasi dan ditapis dari duplikasi serta blokir global.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
            <span class="text-xs font-semibold text-[#64748B] block">Total Baris Diproses</span>
            <span class="text-2xl font-bold text-[#0F172A] mt-1 block">{{ number_format($result['total'] ?? 0) }}</span>
        </div>
        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/60">
            <span class="text-xs font-semibold text-emerald-800 block">Berhasil Disimpan</span>
            <span class="text-2xl font-bold text-emerald-700 mt-1 block">{{ number_format($result['imported'] ?? 0) }}</span>
        </div>
        <div class="p-4 rounded-xl border {{ ($result['failed'] ?? 0) > 0 ? 'border-rose-200 bg-rose-50/60' : 'border-slate-200 bg-slate-50' }}">
            <span class="text-xs font-semibold {{ ($result['failed'] ?? 0) > 0 ? 'text-rose-800' : 'text-[#64748B]' }} block">Gagal / Ditolak</span>
            <span class="text-2xl font-bold {{ ($result['failed'] ?? 0) > 0 ? 'text-rose-700' : 'text-[#0F172A]' }} mt-1 block">{{ number_format($result['failed'] ?? 0) }}</span>
        </div>
    </div>

    @if (($result['failed'] ?? 0) > 0)
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-bold text-rose-900">Rincian Baris Gagal (Sampel 20 Baris)</h4>
                <a
                    href="{{ route('staf_riset_data.lead.import.download_failed') }}"
                    class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors inline-flex items-center gap-1.5"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh Daftar Baris Gagal (CSV)
                </a>
            </div>

            <div class="border border-rose-200 rounded-xl overflow-hidden text-xs">
                <table class="w-full text-left">
                    <thead class="bg-rose-50/70 border-b border-rose-200 text-[11px] font-bold text-rose-800">
                        <tr>
                            <th class="px-3 py-2 w-16">Baris</th>
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">Kontak</th>
                            <th class="px-3 py-2">Alasan Penolakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-100 bg-white">
                        @foreach (array_slice($result['failed_rows'] ?? [], 0, 20) as $fRow)
                            <tr>
                                <td class="px-3 py-2 font-mono text-[11px] text-[#64748B]">#{{ $fRow['row'] }}</td>
                                <td class="px-3 py-2 font-medium text-[#0F172A]">{{ $fRow['name'] ?: '—' }}</td>
                                <td class="px-3 py-2 text-[#64748B] font-mono text-[11px]">{{ $fRow['phone'] ?: $fRow['email'] ?: '—' }}</td>
                                <td class="px-3 py-2 text-rose-700 font-medium">{{ $fRow['reason'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0]">
        <a
            href="{{ route('staf_riset_data.lead.import.create') }}"
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Impor Berkas Lainnya
        </a>
        <a
            href="{{ route('staf_riset_data.lead.index') }}"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors shadow-xs"
        >
            Lihat Daftar Prospek
        </a>
    </div>
</div>
