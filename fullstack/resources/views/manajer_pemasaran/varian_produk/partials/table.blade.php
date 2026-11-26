{{-- Tabel daftar varian dan paket harga produk --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="py-3.5 px-4 w-4/12">{{ __('dashboard.col_variant_sku') }}</th>
                    <th class="py-3.5 px-4 w-2/12 whitespace-nowrap">{{ __('dashboard.col_unit_price') }}</th>
                    <th class="py-3.5 px-4 w-2/12 whitespace-nowrap">{{ __('dashboard.col_quota_stock') }}</th>
                    <th class="py-3.5 px-4 w-2/12 whitespace-nowrap">{{ __('dashboard.col_validity_period') }}</th>
                    <th class="py-3.5 px-4 w-1/12 whitespace-nowrap">{{ __('dashboard.col_availability') }}</th>
                    <th class="py-3.5 px-4 w-1/12 text-center whitespace-nowrap">{{ __('dashboard.table_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($product->variants as $v)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-[#0F172A] block">{{ $v->name }}</span>
                            @if(!empty($v->sku))
                                <span class="text-xs font-mono text-[#64748B]">SKU: {{ $v->sku }}</span>
                            @endif
                            @if($v->special_conditions)
                                <p class="text-[11px] text-[#64748B] mt-0.5 line-clamp-1">{{ __('dashboard.special_conditions_prefix', ['conditions' => $v->special_conditions]) }}</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="whitespace-nowrap font-bold text-[#0F172A] block">Rp {{ number_format($v->price, 0, ',', '.') }}</span>
                            @if($v->tax_info)
                                <span class="block text-[10px] text-[#64748B] font-normal whitespace-nowrap">{{ $v->tax_info }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($v->quota === null)
                                <span class="text-xs text-[#64748B]">{{ __('dashboard.unlimited_quota') }}</span>
                            @elseif($v->quota > 0)
                                <span class="text-xs font-semibold text-[#0F172A]">{{ __('dashboard.quota_items', ['count' => $v->quota]) }}</span>
                            @else
                                <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">{{ __('dashboard.out_of_stock') }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs text-[#64748B] whitespace-nowrap">
                            @if($v->valid_from || $v->valid_until)
                                <span>{{ $v->valid_from ? $v->valid_from->format('d/m/Y') : 'Awal' }} — {{ $v->valid_until ? $v->valid_until->format('d/m/Y') : 'Seterusnya' }}</span>
                            @else
                                <span>{{ __('dashboard.permanent_validity') }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($v->isAvailable())
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ __('dashboard.available') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                                    {{ __('dashboard.unavailable_or_out') }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-varian-{{ $v->id }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    {{ __('dashboard.edit') }}
                                </button>
                                <form action="{{ route('manajer_pemasaran.produk.varian.destroy', [$product, $v]) }}" method="POST" class="inline" data-confirm="{{ __('dashboard.confirm_delete_variant') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1 text-xs font-medium rounded-lg text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                    >
                                        {{ __('dashboard.delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-[#64748B]">
                            {{ __('dashboard.no_variants_in_table') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
