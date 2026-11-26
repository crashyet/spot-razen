{{-- Tabel Permintaan Penghapusan Data --}}
<div class="bg-white border border-[#E2E8F0] rounded-xl shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-bold uppercase tracking-wider text-[10px]">
                <tr>
                    <th class="px-4 py-3">{{ __('modules.deletion_requests.col_ticket') }}</th>
                    <th class="px-4 py-3">{{ __('modules.deletion_requests.col_applicant') }}</th>
                    <th class="px-4 py-3">{{ __('modules.deletion_requests.col_brand') }}</th>
                    <th class="px-4 py-3">{{ __('modules.deletion_requests.col_financial_history') }}</th>
                    <th class="px-4 py-3">{{ __('modules.deletion_requests.col_status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('modules.deletion_requests.col_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($permintaanList as $item)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3 font-mono font-bold text-[#1D2F8C] whitespace-nowrap">{{ $item->nomor_tiket }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-[#0F172A]">{{ $item->nama_pemohon }}</div>
                            <div class="text-[11px] text-[#64748B] mt-0.5">{{ $item->email_pemohon ?: $item->telepon_pemohon }}</div>
                        </td>
                        <td class="px-4 py-3 text-[#0F172A]">{{ $item->brand?->nama ?? $item->brand?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($item->apakah_ada_transaksi_finansial)
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ __('modules.deletion_requests.has_orders') }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                                    {{ __('modules.deletion_requests.no_orders') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badgeClass = match ($item->status) {
                                    'diajukan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'diverifikasi' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $statusKey = 'modules.deletion_requests.status_' . $item->status;
                                $statusLabel = __($statusKey) !== $statusKey ? __($statusKey) : ucfirst($item->status);
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1">
                            @if ($item->status === 'diajukan')
                                <form action="{{ route('super_admin.permintaan_penghapusan.verifikasi', $item) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="apakah_valid" value="1">
                                    <button type="submit" class="px-2.5 py-1 bg-[#1D2F8C] hover:bg-[#17266F] text-white rounded-lg text-[11px] font-semibold transition-colors cursor-pointer">
                                        {{ __('modules.deletion_requests.verify') }}
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.permintaan_penghapusan.tolak', $item) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="alasan" value="Identitas pemohon tidak dapat diverifikasi">
                                    <button type="submit" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-[#0F172A] rounded-lg text-[11px] font-semibold border border-[#CBD5E1] transition-colors cursor-pointer">
                                        {{ __('modules.deletion_requests.reject') }}
                                    </button>
                                </form>
                            @elseif ($item->status === 'diverifikasi')
                                <form action="{{ route('super_admin.permintaan_penghapusan.eksekusi', $item) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="tindakan" value="{{ $item->apakah_ada_transaksi_finansial ? 'anonimkan' : 'hapus' }}">
                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-semibold transition-colors cursor-pointer">
                                        {{ __('modules.deletion_requests.execute') }} ({{ $item->apakah_ada_transaksi_finansial ? __('modules.deletion_requests.anonymize') : __('modules.deletion_requests.delete') }})
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] text-[#94A3B8]">{{ __('modules.deletion_requests.processed') }}</span>
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-[#64748B]">
                            <div class="max-w-sm mx-auto space-y-2">
                                <svg class="h-10 w-10 text-[#CBD5E1] mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <p class="font-medium text-[#0F172A] text-sm">
                                    {{ __('modules.deletion_requests.empty') }}
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($permintaanList->hasPages())
        <div class="p-3 border-t border-[#E2E8F0]">
            {{ $permintaanList->links() }}
        </div>
    @endif
</div>
