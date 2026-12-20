{{-- Formulir Konsolidasi Penyusunan & Pembaruan Proposal Solusi --}}
@php
    $proposal = $proposal ?? null;
    $isEdit = !empty($proposal && $proposal->exists);
    $selectedLead = $selectedLead ?? null;
    $selectedResearch = $selectedResearch ?? null;
    $approvedResearches = $approvedResearches ?? collect();
    $availableProducts = $availableProducts ?? collect();
    $availableSales = $availableSales ?? collect();
    $proposalTemplates = $proposalTemplates ?? collect();

    $targetLead = $isEdit ? $proposal->lead : $selectedLead;
    $targetResearch = $isEdit ? $proposal->research : $selectedResearch;

    // Normalisasi daftar item aman dari old input atau data existing model
    $renderedItems = [];
    $rawOldItems = old('items');

    if (is_array($rawOldItems) && count($rawOldItems) > 0) {
        foreach ($rawOldItems as $rawIdx => $rawItem) {
            if (!is_array($rawItem)) continue;
            $renderedItems[] = [
                'index' => $rawIdx,
                'product_id' => $rawItem['product_id'] ?? '',
                'product_variant_id' => $rawItem['product_variant_id'] ?? '',
                'need_id' => $rawItem['need_id'] ?? '',
                'solution_description' => $rawItem['solution_description'] ?? '',
                'quantity' => isset($rawItem['quantity']) && $rawItem['quantity'] !== '' ? max(1, (int) $rawItem['quantity']) : 1,
                'unit_price' => isset($rawItem['unit_price']) && $rawItem['unit_price'] !== '' ? max(0, (float) $rawItem['unit_price']) : 0,
                'discount_percentage' => isset($rawItem['discount_percentage']) && $rawItem['discount_percentage'] !== '' ? min(100, max(0, (float) $rawItem['discount_percentage'])) : 0,
            ];
        }
    } elseif ($isEdit && $proposal && $proposal->items && $proposal->items->isNotEmpty()) {
        foreach ($proposal->items as $pIdx => $it) {
            $renderedItems[] = [
                'index' => $pIdx,
                'product_id' => $it->product_id,
                'product_variant_id' => $it->product_variant_id,
                'need_id' => $it->need_id,
                'solution_description' => $it->solution_description,
                'quantity' => (int) $it->quantity,
                'unit_price' => (float) $it->unit_price,
                'discount_percentage' => (float) $it->discount_percentage,
            ];
        }
    }

    if (empty($renderedItems)) {
        $renderedItems[] = [
            'index' => 0,
            'product_id' => '',
            'product_variant_id' => '',
            'need_id' => '',
            'solution_description' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'discount_percentage' => 0,
        ];
    }

    // Kalkulasi nilai awal server-side sebelum JavaScript browser berjalan
    $initialGrandTotal = 0;
    foreach ($renderedItems as &$ritem) {
        $rQty = $ritem['quantity'];
        $rPrice = $ritem['unit_price'];
        $rDisc = $ritem['discount_percentage'];
        $rSubtotal = max(0, $rQty * $rPrice * (1 - ($rDisc / 100)));
        $ritem['subtotal'] = $rSubtotal;
        $initialGrandTotal += $rSubtotal;
    }
    unset($ritem);

    $initialGlobalDiscount = max(0, (float) old('discount_amount', $proposal?->discount_amount ?? 0));
    $initialTaxPercentage = min(100, max(0, (float) old('tax_percentage', $proposal?->tax_percentage ?? 0)));
    $initialAfterDiscount = max(0, $initialGrandTotal - $initialGlobalDiscount);
    $initialTaxAmount = round(($initialAfterDiscount * $initialTaxPercentage) / 100, 2);
    $initialFinalOffer = round($initialAfterDiscount + $initialTaxAmount, 2);
    $formKey = $isEdit ? ('edit-' . $proposal->id) : 'create';
@endphp

<form method="POST" action="{{ $actionUrl }}" id="proposal-form-{{ $formKey }}" class="proposal-form-root space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- Kategori Partial: 1. Rujukan Riset Kebutuhan & Identitas Dokumen --}}
    @include('staf_cs_sales.proposal.partials.form-rujukan', [
        'isEdit' => $isEdit,
        'proposal' => $proposal,
        'targetLead' => $targetLead,
        'targetResearch' => $targetResearch,
        'approvedResearches' => $approvedResearches,
    ])

    @if ($targetResearch && $targetLead)
        {{-- Kategori Partial: 2. Informasi Utama Penawaran --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">2. Informasi Utama Penawaran</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Judul Proposal Solusi <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $proposal?->title ?? ('Penawaran Solusi Produk untuk ' . $targetLead->name)) }}"
                        required
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                    >
                </div>

                <div>
                    <label for="proposal_date" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Tanggal Dokumen <span class="text-rose-500">*</span></label>
                    <input
                        type="date"
                        name="proposal_date"
                        id="proposal_date"
                        value="{{ old('proposal_date', $proposal?->proposal_date?->toDateString() ?? now()->toDateString()) }}"
                        required
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                    >
                </div>

                <div>
                    <label for="valid_until" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Batas Berlaku Penawaran <span class="text-rose-500">*</span></label>
                    <input
                        type="date"
                        name="valid_until"
                        id="valid_until"
                        value="{{ old('valid_until', $proposal?->valid_until?->toDateString() ?? now()->addDays(14)->toDateString()) }}"
                        required
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="assigned_user_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Sales PIC Ditugaskan</label>
                    <select
                        name="assigned_user_id"
                        id="assigned_user_id"
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
                    >
                        @foreach ($availableSales as $s)
                            <option value="{{ $s->id }}" {{ (old('assigned_user_id', $proposal?->assigned_user_id ?? auth()->id()) == $s->id) ? 'selected' : '' }}>
                                {{ $s->name }} ({{ $s->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="executive_summary" class="block text-xs font-semibold text-[#0F172A]">Ringkasan Eksekutif Solusi</label>
                        @if($proposalTemplates->isNotEmpty())
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] text-slate-400">Template (PR-01):</span>
                                <select onchange="applySectionTemplate(this, 'executive_summary')" class="text-[11px] py-0.5 px-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                                    <option value="">Pilih Template Desainer...</option>
                                    @foreach($proposalTemplates as $pt)
                                        <option value="{{ $pt->isi_konten }}">{{ $pt->judul }} ({{ $pt->kategori }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <textarea
                        name="executive_summary"
                        id="executive_summary"
                        rows="3"
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="Uraikan poin utama kebutuhan prospek dan solusi produk yang ditawarkan..."
                    >{{ old('executive_summary', $proposal?->executive_summary) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="terms_and_conditions" class="block text-xs font-semibold text-[#0F172A]">Syarat & Ketentuan Pembayaran</label>
                        @if($proposalTemplates->isNotEmpty())
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] text-slate-400">Template (PR-01):</span>
                                <select onchange="applySectionTemplate(this, 'terms_and_conditions')" class="text-[11px] py-0.5 px-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                                    <option value="">Pilih Template Desainer...</option>
                                    @foreach($proposalTemplates as $pt)
                                        <option value="{{ $pt->isi_konten }}">{{ $pt->judul }} ({{ $pt->kategori }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <textarea
                        name="terms_and_conditions"
                        id="terms_and_conditions"
                        rows="2"
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="Ketentuan termin, garansi, atau SLA implementasi..."
                    >{{ old('terms_and_conditions', $proposal?->terms_and_conditions) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Kategori Partial: 3. Rincian Item Produk Penawaran --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
                <h2 class="text-sm font-bold text-[#0F172A]">3. Rincian Item Produk Penawaran</h2>
                <button
                    type="button"
                    data-action="add-proposal-item"
                    class="px-3 py-1.5 rounded-xl bg-[#EAF0FF] hover:bg-[#d8e4fe] text-[#1D2F8C] text-xs font-semibold transition-colors flex items-center gap-1.5"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Baris Item
                </button>
            </div>

            <div class="proposal-items-container space-y-4">
                @foreach ($renderedItems as $idx => $item)
                    @include('staf_cs_sales.proposal.partials.form-item-row', [
                        'index' => $item['index'] ?? $idx,
                        'item' => $item,
                        'isTemplate' => false,
                        'availableProducts' => $availableProducts,
                        'targetResearch' => $targetResearch,
                        'loopIteration' => $loop->iteration,
                    ])
                @endforeach
            </div>

            {{-- Rekapitulasi Nilai Akhir Penawaran (PR-03: Subtotal, Diskon, Pajak, Total) --}}
            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2.5 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#64748B]">Total Nilai Item Sebelum Diskon Global:</span>
                    <span class="grand-items-total font-semibold text-[#0F172A]">
                        Rp {{ number_format($initialGrandTotal, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <label for="discount_amount_{{ $formKey }}" class="text-[#64748B]">Potongan Diskon Global Proposal (Rp):</label>
                    <input
                        type="number"
                        name="discount_amount"
                        id="discount_amount_{{ $formKey }}"
                        value="{{ old('discount_amount', (float)($proposal?->discount_amount ?? 0)) }}"
                        min="0"
                        step="any"
                        class="global-discount-input w-48 text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-right font-semibold"
                    >
                </div>
                <div class="flex items-center justify-between gap-4">
                    <label for="tax_percentage_{{ $formKey }}" class="text-[#64748B]">Pajak / PPN (%):</label>
                    <div class="flex items-center gap-2">
                        <input
                            type="number"
                            name="tax_percentage"
                            id="tax_percentage_{{ $formKey }}"
                            value="{{ $initialTaxPercentage }}"
                            min="0"
                            max="100"
                            step="0.1"
                            placeholder="0 atau 11"
                            class="tax-percentage-input w-24 text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-right font-semibold"
                        >
                        <span class="tax-amount-display w-36 text-right font-semibold text-[#0F172A]">
                            + Rp {{ number_format($initialTaxAmount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-[#E2E8F0]">
                    <span class="font-bold text-[#0F172A] text-sm">Nilai Akhir Penawaran (Total):</span>
                    <span class="final-offer-value font-bold text-[#1D2F8C] text-base">
                        Rp {{ number_format($initialFinalOffer, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi Simpan / Batalkan --}}
        <div class="flex items-center justify-end gap-3">
            <a
                href="{{ $isEdit ? route('staf_cs_sales.proposal.show', $proposal) : route('staf_cs_sales.proposal.index') }}"
                class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs sm:text-sm font-semibold transition-colors"
            >
                Batal
            </a>
            <button
                type="submit"
                class="px-5 py-2.5 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs"
            >
                {{ $isEdit ? 'Perbarui Draf Proposal' : 'Simpan Sebagai Draf' }}
            </button>
        </div>
    {{-- Template Baris Item Baru Bersih untuk JavaScript (Memakai Komponen Reusable yang Sama) --}}
    <template class="proposal-item-template">
        @include('staf_cs_sales.proposal.partials.form-item-row', [
            'index' => '__INDEX__',
            'item' => [
                'product_id' => '',
                'product_variant_id' => '',
                'need_id' => '',
                'solution_description' => '',
                'quantity' => 1,
                'unit_price' => 0,
                'discount_percentage' => 0,
                'subtotal' => 0,
            ],
            'isTemplate' => true,
            'availableProducts' => $availableProducts,
            'targetResearch' => $targetResearch,
        ])
    </template>
@endif
</form>

@if ($targetResearch && $targetLead)
    <script>
        function applySectionTemplate(selectEl, targetId) {
            if (!selectEl || !selectEl.value) return;
            const formEl = selectEl.closest('form');
            const targetEl = formEl ? formEl.querySelector('[name="' + targetId + '"]') : document.getElementById(targetId);
            if (targetEl) {
                targetEl.value = selectEl.value;
            }
        }
    </script>
@endif
