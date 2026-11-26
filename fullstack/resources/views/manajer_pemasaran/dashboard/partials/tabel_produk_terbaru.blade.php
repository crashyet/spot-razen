{{-- Tabel Ringkasan: Produk Terbaru --}}
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs flex flex-col h-full">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h3 class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                {{ __('marketing_dashboard.recent_products') }}
            </h3>
            <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                {{ __('marketing_dashboard.recent_products_desc') }}
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.produk.index') }}"
            class="text-xs font-semibold text-[#1D2F8C] hover:text-[#17266F] hover:underline shrink-0"
        >
            {{ __('marketing_dashboard.view_all') }}
        </a>
    </div>

    <div class="flex-1 overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-900">
            <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-2.5">{{ __('marketing_dashboard.col_product') }}</th>
                    <th class="px-4 py-2.5">{{ __('marketing_dashboard.col_brand') }}</th>
                    <th class="px-4 py-2.5 text-right">{{ __('marketing_dashboard.col_status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentProducts as $prod)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-2.5 font-medium text-slate-900">
                            <div class="truncate max-w-[200px]" title="{{ $prod->nama ?? $prod->name }}">
                                {{ $prod->nama ?? $prod->name }}
                            </div>
                            <div class="text-[10px] text-slate-400">
                                {{ $prod->productType?->name ?? '—' }}
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-slate-600 whitespace-nowrap">
                            {{ $prod->brand?->nama ?? $prod->brand?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                            @if ($prod->status === 'active')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ __('marketing_dashboard.status_active') }}
                                </span>
                            @elseif ($prod->status === 'draft')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ __('marketing_dashboard.status_draft') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ __('marketing_dashboard.status_archived') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-xs text-slate-400">
                            {{ __('marketing_dashboard.no_products') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
