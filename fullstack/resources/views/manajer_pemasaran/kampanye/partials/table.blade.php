@php
    $isRunningView = request('status') === 'active' || request('status') === 'running';
@endphp

{{-- Tabel data daftar kampanye pemasaran --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">{{ __('marketing_campaigns.campaign_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_campaigns.brand_product_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_campaigns.channel_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_campaigns.period_col') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_campaigns.status_col') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('marketing_campaigns.actions_col') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($campaigns as $camp)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a
                                href="{{ route('manajer_pemasaran.kampanye.show', ['kampanye' => $camp->slug, 'from' => $isRunningView ? 'running_campaigns' : null]) }}"
                                class="font-semibold text-[#1D2F8C] hover:underline block"
                            >
                                {{ $camp->name }}
                            </a>
                            <span class="text-[11px] font-mono text-[#64748B]">{{ $camp->slug }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-medium text-[#0F172A] block">{{ $camp->brand->name ?? '—' }}</span>
                            <span class="text-[11px] text-[#64748B]">{{ $camp->product ? $camp->product->name : __('marketing_campaigns.all_products') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $camp->kanal === 'ads' ? __('marketing_campaigns.channel_ads') : __('marketing_campaigns.channel_outbound') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            <div>{{ $camp->start_date ? $camp->start_date->format('d M Y') : '—' }}</div>
                            <div class="text-[11px]">s.d. {{ $camp->end_date ? $camp->end_date->format('d M Y') : '—' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusKey = 'status_' . $camp->status;
                                $statusLabel = \Illuminate\Support\Facades\Lang::has('marketing_campaigns.' . $statusKey)
                                    ? __('marketing_campaigns.' . $statusKey)
                                    : $camp->statusLabel();
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $camp->statusBadgeClass() }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('manajer_pemasaran.kampanye.show', ['kampanye' => $camp->slug, 'from' => $isRunningView ? 'running_campaigns' : null]) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    {{ __('marketing_campaigns.detail') }}
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-kampanye-{{ $camp->slug }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    {{ __('marketing_campaigns.edit') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    @php
                        $isFiltered = request()->hasAny(['search', 'brand_id', 'channel']) || (! $isRunningView && request()->filled('status'));
                    @endphp
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-[#64748B]">
                            <div class="max-w-sm mx-auto space-y-1.5">
                                <p class="font-bold text-[#0F172A] text-sm">
                                    @if($isFiltered)
                                        {{ __('marketing_campaigns.empty_filtered_campaigns') }}
                                    @elseif($isRunningView)
                                        {{ __('marketing_campaigns.empty_running_campaigns') }}
                                    @else
                                        {{ __('marketing_campaigns.empty_campaign_list') }}
                                    @endif
                                </p>
                                @if(! $isFiltered)
                                    <div class="pt-2">
                                        <button
                                            type="button"
                                            data-modal-open="modal-tambah-kampanye"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
                                        >
                                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            <span>{{ __('marketing_campaigns.add_campaign') }}</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($campaigns->hasPages())
        <div class="p-3 border-t border-[#E2E8F0]">
            {{ $campaigns->links() }}
        </div>
    @endif
</div>
