{{-- Tabel daftar kontak dan domain yang diblokir secara global --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">{{ __('modules.blocklist.col_type') }}</th>
                    <th class="px-4 py-3">{{ __('modules.blocklist.col_value') }}</th>
                    <th class="px-4 py-3">{{ __('modules.blocklist.col_reason') }}</th>
                    <th class="px-4 py-3">Sumber Data</th>
                    <th class="px-4 py-3">{{ __('modules.blocklist.col_blocked_by') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('dashboard.table_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($blocks as $block)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            @if ($block->type === 'whatsapp')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    WhatsApp
                                </span>
                            @elseif ($block->type === 'email')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                    Email
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                    Domain
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold font-mono text-xs text-[#0F172A]">
                            {{ $block->identifier }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $block->reason ?: '-' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $block->source }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            {{ $block->creator ? $block->creator->name : 'System' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('super_admin.daftar_blokir.destroy', $block) }}" class="inline-flex items-center justify-center" data-confirm="{{ __('modules.blocklist.unblock_confirm') }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg text-rose-600 hover:bg-rose-50 border border-[#E2E8F0] transition-colors cursor-pointer"
                                >
                                    {{ __('modules.blocklist.unblock') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#64748B]">
                            {{ __('modules.blocklist.empty_desc') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($blocks->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $blocks->links() }}
        </div>
    @endif
</div>
