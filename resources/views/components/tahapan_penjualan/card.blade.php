<div
    class="kanban-card group bg-slate-50/80 hover:bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-3.5 shadow-2xs hover:shadow-md transition-all cursor-grab active:cursor-grabbing select-none"
    draggable="true"
    data-item-id="{{ $item->id }}"
    data-item-name="{{ $item->lead->nama_lengkap ?? $item->lead->nama }}"
    data-current-stage-id="{{ $currentStage->id }}"
    tabindex="0"
    role="article"
    aria-label="Kartu prospek {{ $item->lead->nama_lengkap ?? $item->lead->nama }}"
>
    {{-- Header Kartu: Nama & Tipe --}}
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#1D2F8C] transition-colors truncate">
                {{ $item->lead->nama_lengkap ?? $item->lead->nama }}
            </h3>
            @if ($item->lead->organisasi)
                <p class="text-xs text-slate-500 font-medium truncate mt-0.5">
                    {{ $item->lead->organisasi }}
                </p>
            @endif
            @if ($item->lead->assignedTo)
                <p class="text-[11px] text-[#1D2F8C] font-medium truncate mt-0.5">
                    CS: {{ $item->lead->assignedTo->name }}
                </p>
            @endif
        </div>

        {{-- Skor Kualifikasi dan Status SLA jika ada --}}
        <div class="flex items-center gap-1 shrink-0">
            @if ($item->lead->status_sla)
                @php
                    $slaCardColor = match($item->lead->status_sla) {
                        'tepat_waktu', 'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'mendekati_batas' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'terlambat', 'selesai_terlambat' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                @endphp
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold border {{ $slaCardColor }}">
                    SLA
                </span>
            @endif
            @if ($item->lead->skor !== null && $item->lead->skor > 0)
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                    Skor {{ $item->lead->skor }}
                </span>
            @endif
        </div>
    </div>

    {{-- Detail Kontak Singkat --}}
    <div class="mt-2.5 space-y-1 text-xs text-slate-600">
        @if ($item->lead->telepon)
            <div class="flex items-center gap-1.5 truncate">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="truncate">{{ $item->lead->telepon }}</span>
            </div>
        @endif

        @if ($item->lead->email)
            <div class="flex items-center gap-1.5 truncate">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span class="truncate">{{ $item->lead->email }}</span>
            </div>
        @endif
    </div>

    {{-- Nilai Estimasi jika terisi --}}
    @if ($item->nilai_estimasi)
        <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-400">Estimasi:</span>
            <span class="font-bold text-emerald-700">Rp {{ number_format($item->nilai_estimasi, 0, ',', '.') }}</span>
        </div>
    @endif

    {{-- Keterangan Alasan Kalah jika berada di tahap kalah --}}
    @if ($item->kategori_alasan_kalah)
        <div class="mt-2.5 p-2 bg-rose-50 border border-rose-100 rounded-lg text-xs text-rose-700">
            <span class="font-semibold block">Alasan Kalah:</span>
            <span class="text-rose-900">{{ $item->kategori_alasan_kalah_label }}</span>
            @if ($item->catatan_alasan_kalah)
                <p class="text-[11px] text-rose-600 mt-0.5 italic">"{{ $item->catatan_alasan_kalah }}"</p>
            @endif
        </div>
    @endif

    {{-- Footer Kartu: Pemindahan Alternatif Keyboard/Mobile --}}
    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
        <span class="text-[11px] text-slate-400">
            {{ $item->masuk_tahapan_pada ? $item->masuk_tahapan_pada->diffForHumans() : 'Baru' }}
        </span>

        {{-- Kontrol Alternatif Pemindahan Tahap Aksesibel --}}
        <div class="relative">
            <details class="relative">
                <summary class="list-none inline-flex items-center gap-1 px-2 py-1 bg-white hover:bg-slate-100 text-slate-600 rounded-lg text-[11px] font-medium border border-slate-200 cursor-pointer transition-colors focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]">
                    <span>Pindahkan</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </summary>
                <div class="absolute right-0 bottom-full mb-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg p-1.5 z-20 space-y-0.5">
                    <div class="px-2 py-1 text-[10px] font-semibold uppercase text-slate-400 border-b border-slate-100 mb-1">
                        Pilih Tahap Tujuan
                    </div>
                    @foreach ($allStages as $targetStage)
                        @if ($targetStage->id !== $currentStage->id)
                            <button
                                type="button"
                                class="btn-move-stage-accessible w-full text-left px-2 py-1.5 rounded-lg text-xs text-slate-700 hover:bg-[#EAF0FF] hover:text-[#1D2F8C] font-medium transition-colors flex items-center gap-2 cursor-pointer"
                                data-item-id="{{ $item->id }}"
                                data-item-name="{{ $item->lead->nama_lengkap ?? $item->lead->nama }}"
                                data-target-stage-id="{{ $targetStage->id }}"
                                data-target-stage-name="{{ $targetStage->nama }}"
                                data-requires-loss="{{ $targetStage->requiresLossReason() ? '1' : '0' }}"
                            >
                                <span class="w-2 h-2 rounded-full bg-[#1D2F8C] shrink-0"></span>
                                <span class="truncate">{{ $targetStage->nama }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </details>
        </div>
    </div>
</div>
