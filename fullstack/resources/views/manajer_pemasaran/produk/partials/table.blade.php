{{-- Tabel data daftar master produk dan varian --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">{{ __('marketing_products.product_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_products.brand_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_products.category_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_products.variants_price_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_products.status_col') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('marketing_products.actions_col') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($products as $prod)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a
                                href="{{ route('manajer_pemasaran.produk.show', ['produk' => $prod->slug, 'from' => request('status') === 'active' ? 'active_products' : null]) }}"
                                class="font-semibold text-[#1D2F8C] hover:underline block"
                            >
                                {{ $prod->name }}
                            </a>
                            <span class="text-[11px] font-mono text-[#64748B]">{{ $prod->slug }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $prod->brand->name ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $prod->productType->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#0F172A]">
                            <div class="font-medium text-[#0F172A]">{{ $prod->variants_count }} {{ __('marketing_products.variants_count') }}</div>
                            @php
                                $minPrice = $prod->variants_min_price;
                                $maxPrice = $prod->variants_max_price;
                            @endphp
                            @if($minPrice !== null && (float) $minPrice > 0)
                                <div class="text-[11px] text-[#475569] font-mono mt-0.5 whitespace-nowrap">
                                    <span>Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                                    @if($maxPrice !== null && (float) $maxPrice > 0 && (float) $minPrice != (float) $maxPrice)
                                        <span> - {{ number_format($maxPrice, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-[11px] text-[#94A3B8] italic">{{ __('marketing_products.price_not_set') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusKey = 'status_' . $prod->status;
                                $statusLabel = \Illuminate\Support\Facades\Lang::has('marketing_products.' . $statusKey)
                                    ? __('marketing_products.' . $statusKey)
                                    : $prod->statusLabel();
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $prod->statusBadgeClass() }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('manajer_pemasaran.produk.show', ['produk' => $prod->slug, 'from' => request('status') === 'active' ? 'active_products' : null]) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    {{ __('marketing_products.detail') }}
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-master-produk-{{ $prod->slug }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    {{ __('marketing_products.edit') }}
                                </button>
                                <a
                                    href="{{ route('manajer_pemasaran.produk.varian.index', $prod->slug) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors"
                                >
                                    {{ __('marketing_products.variant') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-[#64748B]">
                            <p class="font-medium text-[#0F172A]">{{ __('marketing_products.no_products') }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-3 border-t border-[#E2E8F0]">
            {{ $products->links() }}
        </div>
    @endif
</div>
