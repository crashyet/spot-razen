{{-- Komponen Reusable Baris Item Produk Proposal (Digunakan untuk Loop Existing & Template Baru) --}}
@php
    $priorityLabels = [
        'urgent' => 'Mendesak',
        'high' => 'Tinggi',
        'medium' => 'Menengah',
        'normal' => 'Normal',
        'low' => 'Rendah',
    ];

    $isTemplate = $isTemplate ?? false;
    $rowIndex = $index ?? ($isTemplate ? '__INDEX__' : 0);
    $selectedProductId = $item['product_id'] ?? '';
    $selectedVariantId = $item['product_variant_id'] ?? '';
    $selectedNeedId = $item['need_id'] ?? '';
    $solutionDesc = $item['solution_description'] ?? '';
    $quantity = isset($item['quantity']) && $item['quantity'] !== '' ? max(1, (int) $item['quantity']) : 1;
    $unitPrice = isset($item['unit_price']) && $item['unit_price'] !== '' ? max(0, (float) $item['unit_price']) : 0;
    $discPct = isset($item['discount_percentage']) && $item['discount_percentage'] !== '' ? min(100, max(0, (float) $item['discount_percentage'])) : 0;
    $subtotal = isset($item['subtotal']) ? (float) $item['subtotal'] : max(0, $quantity * $unitPrice * (1 - ($discPct / 100)));

    $selectedProduct = $selectedProductId ? $availableProducts->firstWhere('id', $selectedProductId) : null;
    $prodVariants = $selectedProduct?->variants ?? [];
@endphp

<div class="proposal-item-row p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3" data-row-index="{{ $rowIndex }}">
    <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-[#1D2F8C] item-sequence-label">
            {{ $isTemplate ? 'Item Baru' : 'Item #' . ($loopIteration ?? 1) }}
        </span>
        <button type="button" data-action="remove-proposal-item" class="text-xs text-rose-600 hover:underline">
            Hapus Baris
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Produk Resmi <span class="text-rose-500">*</span>
            </label>
            <select
                name="items[{{ $rowIndex }}][product_id]"
                required
                class="product-select w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
                <option value="">-- Pilih Produk --</option>
                @foreach ($availableProducts as $prod)
                    <option
                        value="{{ $prod->id }}"
                        data-base-price="{{ (float)$prod->price }}"
                        data-variants='@json($prod->variants)'
                        {{ (string)$selectedProductId === (string)$prod->id ? 'selected' : '' }}
                    >
                        {{ $prod->name }} ({{ $prod->sku }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Varian Produk (Opsional)
            </label>
            <select
                name="items[{{ $rowIndex }}][product_variant_id]"
                class="variant-select w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
                <option value="">-- Produk Standar / Tanpa Varian --</option>
                @foreach ($prodVariants as $vr)
                    <option
                        value="{{ $vr->id }}"
                        data-price="{{ (float)$vr->price }}"
                        {{ (string)$selectedVariantId === (string)$vr->id ? 'selected' : '' }}
                    >
                        {{ $vr->name }}
                        @if ($vr->price && (float)$vr->price > 0)
                            (Rp {{ number_format($vr->price, 0, ',', '.') }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Kebutuhan Riset Terkait
            </label>
            <select
                name="items[{{ $rowIndex }}][need_id]"
                class="need-select w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
                <option value="">-- Tidak Terkait Spesifik --</option>
                @if ($targetResearch && $targetResearch->needs)
                    @foreach ($targetResearch->needs as $nd)
                        @php
                            $prioKey = strtolower($nd->priority_level ?? 'normal');
                            $prioText = $priorityLabels[$prioKey] ?? ucfirst($nd->priority_level ?? 'Normal');
                        @endphp
                        <option value="{{ $nd->id }}" {{ (string)$selectedNeedId === (string)$nd->id ? 'selected' : '' }}>
                            {{ Str::limit($nd->need_statement, 45) }} (Prioritas: {{ $prioText }})
                        </option>
                    @endforeach
                @endif
            </select>
        </div>

        <div class="sm:col-span-3">
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Deskripsi Penawaran Solusi <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                name="items[{{ $rowIndex }}][solution_description]"
                value="{{ $solutionDesc }}"
                required
                placeholder="Contoh: Paket implementasi untuk 10 user beserta modul analitik operasional"
                class="solution-desc-input w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Kuantitas <span class="text-rose-500">*</span>
            </label>
            <input
                type="number"
                name="items[{{ $rowIndex }}][quantity]"
                value="{{ $quantity }}"
                min="1"
                step="1"
                required
                class="qty-input w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-right focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Harga Satuan (Rp) <span class="text-rose-500">*</span>
            </label>
            <input
                type="number"
                name="items[{{ $rowIndex }}][unit_price]"
                value="{{ $unitPrice }}"
                min="0"
                step="any"
                required
                class="price-input w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-right focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">
                Diskon Item (%)
            </label>
            <input
                type="number"
                name="items[{{ $rowIndex }}][discount_percentage]"
                value="{{ $discPct }}"
                min="0"
                max="100"
                step="any"
                class="disc-input w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-right focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
            >
        </div>
    </div>

    <div class="text-right pt-2 border-t border-slate-200">
        <span class="text-xs text-[#64748B]">Subtotal Item:</span>
        <span class="text-xs font-bold text-[#0F172A] subtotal-label ml-2">
            Rp {{ number_format($subtotal, 0, ',', '.') }}
        </span>
    </div>
</div>
