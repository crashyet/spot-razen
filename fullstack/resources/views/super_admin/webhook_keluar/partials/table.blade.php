<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">{{ __('modules.webhooks.list_title') }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('modules.webhooks.list_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                {{ __('modules.webhooks.webhooks_count', ['count' => $webhooks->total()]) }}
            </span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50/75 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                <tr>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.webhooks.col_name') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.webhooks.col_events') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.webhooks.col_status') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.webhooks.col_stats') }}</th>
                    <th scope="col" class="px-6 py-3.5 text-center">{{ __('modules.webhooks.col_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($webhooks as $wh)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">{{ $wh->nama }}</div>
                            <div class="text-xs font-mono text-slate-500 mt-0.5 truncate max-w-xs md:max-w-md" title="{{ $wh->url_tujuan }}">
                                {{ $wh->url_tujuan }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700">
                                {{ $wh->label_event ?? $wh->pemicu_event }}
                            </span>
                            <div class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>{{ $wh->merek->nama ?? __('dashboard.all_brands') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if ($wh->apakah_aktif)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ __('dashboard.active') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    {{ __('dashboard.inactive') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500">
                            @if ($wh->terakhir_dipicu_pada)
                                <div>{{ $wh->terakhir_dipicu_pada->diffForHumans() }}</div>
                                <div class="mt-0.5">
                                    @php
                                        $httpStatus = (int) ($wh->respons_terakhir_status ?? 0);
                                        $isOk = $httpStatus >= 200 && $httpStatus < 300;
                                    @endphp
                                    @if ($isOk)
                                        <span class="inline-flex items-center text-[11px] font-semibold text-emerald-600 gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            HTTP {{ $httpStatus }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-[11px] font-semibold text-rose-600 gap-1" title="{{ $wh->respons_terakhir_pesan }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Gagal ({{ $httpStatus ?: 'Err' }})
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span class="text-slate-400 italic">Belum ada pengiriman</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('super_admin.webhook_keluar.ping', $wh) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        title="Kirim payload uji coba ke webhook ini"
                                        class="w-fit inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <span>{{ __('modules.webhooks.test_button') }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.webhook_keluar.toggle', $wh) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="w-fit inline-flex items-center h-8 px-2.5 rounded-lg text-xs font-medium transition-colors cursor-pointer {{ $wh->apakah_aktif ? 'text-amber-700 bg-amber-50 hover:bg-amber-100' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}"
                                    >
                                        {{ $wh->apakah_aktif ? __('modules.automation.deactivate') : __('modules.automation.activate') }}
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.webhook_keluar.destroy', $wh) }}" method="POST" onsubmit="return confirm('{{ __('modules.webhooks.delete_confirm') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="w-fit inline-flex items-center h-8 px-2.5 rounded-lg text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 transition-colors cursor-pointer"
                                    >
                                        {{ __('dashboard.delete') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-800">{{ __('modules.webhooks.empty_title') }}</h3>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm">
                                    {{ __('modules.webhooks.empty_desc') }}
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($webhooks->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $webhooks->links() }}
        </div>
    @endif
</div>
