<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">{{ __('modules.automation.list_title') }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('modules.automation.list_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                {{ __('modules.automation.rules_count', ['count' => $rules->total()]) }}
            </span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50/75 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-200">
                <tr>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.automation.col_name_brand') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.automation.col_trigger') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.automation.col_condition_action') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.automation.col_status') }}</th>
                    <th scope="col" class="px-6 py-3.5">{{ __('modules.automation.col_stats') }}</th>
                    <th scope="col" class="px-6 py-3.5 text-center">{{ __('modules.automation.col_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rules as $rule)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">{{ $rule->nama }}</div>
                            <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    {{ $rule->merek->nama ?? __('dashboard.all_brands') }}
                                </span>
                            </div>
                            @if ($rule->deskripsi)
                                <div class="text-xs text-slate-400 mt-1 max-w-xs truncate">{{ $rule->deskripsi }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700">
                                {{ $rule->label_pemicu ?? $rule->pemicu }}
                            </span>
                        </td>
                        @php
                            $firstCond = is_array($rule->kondisi) && !empty($rule->kondisi) ? $rule->kondisi[0] : null;
                            $firstAct = is_array($rule->aksi) && !empty($rule->aksi) ? $rule->aksi[0] : null;
                            $actionLabels = [
                                'tugaskan_cs' => 'Tugaskan Otomatis ke Staf CS',
                                'ubah_status_lead' => 'Ubah Status Prospek',
                                'notifikasi_internal' => 'Kirim Notifikasi Internal Tim',
                                'webhook_keluar' => 'Picu Webhook Keluar',
                            ];
                            $actType = $firstAct['tipe'] ?? ($rule->aksi_tipe ?? '-');
                            $actLabel = $actionLabels[$actType] ?? $actType;
                            $actParam = $firstAct['staf_id'] ?? $firstAct['status'] ?? $firstAct['event'] ?? $firstAct['pesan'] ?? ($rule->aksi_param ?? null);
                        @endphp
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <div class="text-xs">
                                    <span class="text-slate-400 font-medium">{{ __('forms.condition_evaluation') }}:</span>
                                    @if (!empty($firstCond['field']))
                                        <span class="font-mono text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">
                                            {{ $firstCond['field'] }} {{ $firstCond['operator'] ?? '=' }} {{ $firstCond['nilai'] ?? '' }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 italic">{{ __('modules.automation.condition_always') }}</span>
                                    @endif
                                </div>
                                <div class="text-xs">
                                    <span class="text-slate-400 font-medium">{{ __('forms.execution_action') }}:</span>
                                    <span class="font-medium text-slate-700">{{ $actLabel }}</span>
                                    @if (!empty($actParam))
                                        <span class="font-mono text-slate-500 text-[11px]">({{ \Illuminate\Support\Str::limit((string) $actParam, 40) }})</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if ($rule->apakah_aktif)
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
                            <div><strong class="text-slate-700">{{ number_format($rule->jumlah_dieksekusi ?? 0) }}</strong> {{ __('modules.automation.exec_count', ['count' => '']) }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                {{ $rule->dieksekusi_terakhir_pada ? __('modules.automation.last_executed', ['time' => $rule->dieksekusi_terakhir_pada->diffForHumans()]) : __('modules.automation.never_executed') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('super_admin.aturan_otomasi.toggle', $rule) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="w-fit inline-flex items-center h-8 px-2.5 rounded-lg text-xs font-medium transition-colors cursor-pointer {{ $rule->apakah_aktif ? 'text-amber-700 bg-amber-50 hover:bg-amber-100' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}"
                                    >
                                        {{ $rule->apakah_aktif ? __('modules.automation.deactivate') : __('modules.automation.activate') }}
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.aturan_otomasi.destroy', $rule) }}" method="POST" onsubmit="return confirm('{{ __('modules.automation.delete_confirm') }}');">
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
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-800">{{ __('modules.automation.empty_title') }}</h3>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm">
                                    {{ __('modules.automation.empty_desc') }}
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($rules->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $rules->links() }}
        </div>
    @endif
</div>
