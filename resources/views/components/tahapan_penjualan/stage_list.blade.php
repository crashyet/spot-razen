@php
    $moveUrl = auth()->user()->role === 'manajer_pemasaran'
        ? route('manajer_pemasaran.tahapan_penjualan.move', ['item' => ':itemId'])
        : route('staf_cs_sales.tahapan_penjualan.move', ['item' => ':itemId']);
@endphp

<div
    class="kanban-board-wrapper space-y-4"
    data-product-id="{{ $product->id }}"
    data-move-url="{{ $moveUrl }}"
>
    {{-- Navigasi Tab Tahapan Penjualan di Atas (Dropzone untuk Drag & Drop) --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-2 sm:p-2.5 shadow-2xs">
        <div
            class="stage-tabs-nav flex items-center gap-1.5 overflow-x-auto scroll-smooth"
            role="tablist"
            aria-label="Navigasi Tahapan Penjualan"
        >
            @foreach ($pipelineData['stages'] as $index => $stage)
                <button
                    type="button"
                    role="tab"
                    id="tab-btn-{{ $stage->id }}"
                    aria-controls="tab-panel-{{ $stage->id }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    data-stage-id="{{ $stage->id }}"
                    data-stage-name="{{ $stage->nama }}"
                    data-requires-loss="{{ $stage->requiresLossReason() ? '1' : '0' }}"
                    class="stage-tab-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 cursor-pointer select-none {{ $index === 0 ? 'bg-[#1D2F8C] text-white shadow-2xs is-active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    {{-- Titik Indikator Biru #1D2F8C (atau putih saat aktif) --}}
                    <span class="tab-indicator-dot w-2 h-2 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-[#1D2F8C]' }} shrink-0"></span>
                    <span class="truncate">{{ $stage->nama }}</span>
                    <span class="stage-counter inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-[11px] font-bold {{ $index === 0 ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                        {{ $stage->items->count() }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Konten Kartu Prospek Hanya Sesuai Tab yang Aktif --}}
    <div class="stage-tab-panels">
        @foreach ($pipelineData['stages'] as $index => $stage)
            <div
                id="tab-panel-{{ $stage->id }}"
                role="tabpanel"
                aria-labelledby="tab-btn-{{ $stage->id }}"
                class="stage-tab-panel kanban-column {{ $index === 0 ? 'block' : 'hidden' }}"
                data-stage-id="{{ $stage->id }}"
                data-stage-name="{{ $stage->nama }}"
                data-requires-loss="{{ $stage->requiresLossReason() ? '1' : '0' }}"
            >
                {{-- Header Ringkasan Tab Aktif --}}
                <div class="flex items-center justify-between gap-3 mb-3 px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#1D2F8C] shrink-0"></span>
                        <h2 class="text-xs sm:text-sm font-bold text-slate-800 uppercase tracking-wider">
                            Tahap: {{ $stage->nama }}
                        </h2>
                        @if ($stage->tipe_tahap === 'menang')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                Menang (Deal)
                            </span>
                        @elseif ($stage->tipe_tahap === 'kalah')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-800">
                                Kalah (Wajib Alasan)
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-slate-400">
                        Total Prospek: <strong class="text-slate-800 stage-panel-count">{{ $stage->items->count() }}</strong>
                    </span>
                </div>

                {{-- Area Kartu Droppable Grid Responsif (Desktop 3, Tablet 2, Mobile 1) --}}
                <div
                    class="kanban-dropzone p-1 rounded-2xl grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 min-h-[100px] transition-colors"
                    data-stage-id="{{ $stage->id }}"
                >
                    @forelse ($stage->items as $item)
                        @include('components.tahapan_penjualan.card', [
                            'item' => $item,
                            'currentStage' => $stage,
                            'allStages' => $pipelineData['stages'],
                        ])
                    @empty
                        <div class="kanban-empty-placeholder md:col-span-2 xl:col-span-3 py-10 px-4 bg-white border border-dashed border-slate-200 rounded-2xl text-center">
                            <div class="w-10 h-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                            </div>
                            <p class="text-xs font-semibold text-slate-700">Belum ada prospek pada tahap {{ $stage->nama }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pindahkan prospek ke tahap ini melalui tombol "Pindahkan" atau seret kartu langsung ke tab di atas.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
