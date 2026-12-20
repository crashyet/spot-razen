{{-- Tahap Pelacakan Status Antrean & Checkpoint Impor (R11) --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-5" id="batch-status-container">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
        <div>
            <div class="flex items-center gap-2">
                <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">
                    Status Pemrosesan Antrean Impor
                </h3>
                @if ($batch->status === 'completed')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>
                @elseif ($batch->status === 'processing')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 animate-pulse">Sedang Memproses</span>
                @elseif ($batch->status === 'failed')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Terhenti / Gagal</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Dalam Antrean (Queued)</span>
                @endif
            </div>
            <p class="text-xs text-[#64748B] mt-1">
                ID Batch: <span class="font-mono text-slate-700">{{ $batch->uuid }}</span> &bull; Berkas: <strong class="text-[#0F172A]">{{ $batch->original_filename }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if ($batch->canResume())
                <form action="{{ route('staf_riset_data.lead.import.resume', $batch->uuid) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-[#1D2F8C] hover:bg-[#15236b] text-white shadow-xs transition-colors flex items-center gap-1.5"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Lanjutkan dari Checkpoint (#{{ $batch->checkpoint_offset }})
                    </button>
                </form>
            @endif
            @if (! $batch->isCompleted())
                <a
                    href="{{ route('staf_riset_data.lead.import.status', $batch->uuid) }}"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors inline-block"
                >
                    Segarkan Status
                </a>
            @endif
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="space-y-1.5">
        <div class="flex justify-between text-xs font-semibold text-slate-700">
            <span>Kemajuan Impor Prospek</span>
            <span>{{ $batch->progressPercent() }}% ({{ number_format($batch->processed_rows) }} / {{ number_format($batch->total_rows) }} baris)</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-slate-200">
            <div
                class="h-3 rounded-full transition-all duration-500 {{ $batch->status === 'failed' ? 'bg-rose-500' : ($batch->status === 'completed' ? 'bg-emerald-500' : 'bg-[#1D2F8C]') }}"
                style="width: {{ $batch->progressPercent() }}%"
            ></div>
        </div>
    </div>

    {{-- Metrik 4 Kolom --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50">
            <span class="text-[11px] font-semibold text-[#64748B] block">Total Baris</span>
            <span class="text-xl font-bold text-[#0F172A] mt-0.5 block">{{ number_format($batch->total_rows) }}</span>
        </div>
        <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
            <span class="text-[11px] font-semibold text-[#64748B] block">Berhasil Diimpor</span>
            <span class="text-xl font-bold text-[#0F172A] mt-0.5 block">{{ number_format($batch->imported_rows) }}</span>
        </div>
        <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
            <span class="text-[11px] font-semibold text-[#64748B] block">Gagal / Ditolak</span>
            <span class="text-xl font-bold text-[#0F172A] mt-0.5 block">{{ number_format($batch->failed_rows) }}</span>
        </div>
        <div class="p-3.5 rounded-xl border border-slate-200 bg-white">
            <span class="text-[11px] font-semibold text-[#64748B] block">Checkpoint Terakhir</span>
            <span class="text-xl font-bold text-[#0F172A] mt-0.5 block">#{{ number_format($batch->checkpoint_offset) }}</span>
        </div>
    </div>

    @if ($batch->error_message)
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
            <strong class="font-bold">Pesan Error Sistem:</strong> {{ $batch->error_message }}
        </div>
    @endif

    {{-- Tabel Ringkasan Baris Gagal jika ada --}}
    @if ($batch->failed_rows > 0 && ! empty($batch->failed_details))
        <div class="space-y-2 pt-2 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-bold text-slate-800">Rincian Baris Gagal (Sampel Terbaru)</h4>
                <a
                    href="{{ route('staf_riset_data.lead.import.download_failed_batch', $batch->uuid) }}"
                    class="px-3 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors inline-flex items-center gap-1"
                >
                    Unduh CSV Baris Gagal
                </a>
            </div>
            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-700">
                        <tr>
                            <th class="px-3 py-2 w-16">Baris</th>
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">Kontak</th>
                            <th class="px-3 py-2">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach (array_slice($batch->failed_details, 0, 15) as $fRow)
                            <tr>
                                <td class="px-3 py-2 font-mono text-[11px] text-[#64748B]">#{{ $fRow['row'] ?? '—' }}</td>
                                <td class="px-3 py-2 font-medium text-[#0F172A]">{{ $fRow['name'] ?? '—' }}</td>
                                <td class="px-3 py-2 text-[#64748B] font-mono text-[11px]">{{ $fRow['phone'] ?? $fRow['email'] ?? '—' }}</td>
                                <td class="px-3 py-2 text-rose-700 font-medium">{{ $fRow['reason'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@if (! $batch->isCompleted() && ! $batch->isFailed())
    <noscript>
        <meta http-equiv="refresh" content="3">
    </noscript>
    <script>
        (function () {
            const statusUrl = @json(route('staf_riset_data.lead.import.status', $batch->uuid));
            const timer = setInterval(async function () {
                try {
                    const resp = await fetch(statusUrl, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!resp.ok) return;
                    const data = await resp.json();
                    if (data.status === 'completed' || data.status === 'failed' || Number(data.processed_rows || 0) > {{ (int) $batch->processed_rows }}) {
                        clearInterval(timer);
                        window.location.reload();
                    }
                } catch (e) {
                    // Abaikan gangguan jaringan sementara
                }
            }, 2500);
        })();
    </script>
@endif
