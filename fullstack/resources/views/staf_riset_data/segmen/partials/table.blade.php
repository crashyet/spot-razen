{{-- Tabel data daftar segmen prospek --}}
@php
    $showRoute = request()->routeIs('manajer_pemasaran.*') ? 'manajer_pemasaran.segmen.show' : 'staf_riset_data.segmen.show';
    $resetRoute = request()->routeIs('manajer_pemasaran.*') ? route('manajer_pemasaran.segmen.index') : route('staf_riset_data.segmen.index');
    $hasSearch = request()->filled('search');
@endphp

<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">{{ __('marketing_pipeline.col_segment_name') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_pipeline.col_type') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_pipeline.col_brand') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_pipeline.col_estimated_members') }}</th>
                    <th class="px-4 py-3">{{ __('marketing_pipeline.col_created_by') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('marketing_pipeline.col_action') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($segments as $seg)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route($showRoute, $seg) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $seg->name }}
                            </a>
                            @if ($seg->description)
                                <p class="text-[11px] text-[#64748B] mt-0.5 line-clamp-1">{{ $seg->description }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($seg->type === 'dynamic')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ __('marketing_pipeline.type_dynamic') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#0F172A]">
                                    {{ __('marketing_pipeline.type_static') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $seg->brand->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-[#0F172A]">
                            @if ($seg->type === 'dynamic')
                                <span class="text-blue-700">{{ __('marketing_pipeline.filtered_prospects', ['count' => number_format($seg->buildQuery()->count())]) }}</span>
                            @else
                                <span>{{ __('marketing_pipeline.registered_prospects', ['count' => number_format($seg->leads()->count())]) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $seg->creator ? $seg->creator->name : __('marketing_pipeline.system_creator') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route($showRoute, $seg) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    {{ __('marketing_pipeline.detail') }}
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-segmen-{{ $seg->id }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    {{ __('marketing_pipeline.edit') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                    @if($hasSearch)
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="text-sm font-semibold text-[#0F172A] mb-1">
                                    {{ $hasSearch ? __('marketing_pipeline.empty_segments_search') : __('marketing_pipeline.empty_segments') }}
                                </h3>
                                <p class="text-xs text-[#64748B] mb-4 text-center">
                                    {{ $hasSearch ? __('marketing_pipeline.empty_segments_search_desc') : __('marketing_pipeline.empty_segments_desc') }}
                                </p>
                                @if($hasSearch)
                                    <a href="{{ $resetRoute }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#d5e2ff] transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        {{ __('marketing_pipeline.reset_filter') }}
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($segments->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $segments->links() }}
        </div>
    @endif
</div>
