{{-- Tabel data daftar pengguna internal --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">{{ __('dashboard.table_name_email') }}</th>
                    <th class="px-4 py-3">{{ __('dashboard.table_role') }}</th>
                    <th class="px-4 py-3">{{ __('dashboard.table_brand_access') }}</th>
                    <th class="px-4 py-3">{{ __('dashboard.table_status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('dashboard.table_actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($users as $u)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-[#0F172A] block">{{ $u->name }}</span>
                            <span class="text-xs text-[#64748B]">{{ $u->email }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-[#0F172A]">
                                {{ $u->roleEnum()?->label() ?? $u->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#64748B]">
                            @if ($u->isSuperAdmin())
                                <span class="font-medium text-[#1D2F8C]">{{ __('dashboard.all_brands_full') }}</span>
                            @elseif ($u->brands->isEmpty())
                                <span class="text-[#94A3B8]">{{ __('dashboard.not_allocated') }}</span>
                            @else
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @foreach ($u->brands as $b)
                                        <span class="inline-block px-1.5 py-0.5 bg-slate-100 rounded text-[10px] text-[#0F172A]">
                                            {{ $b->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('super_admin.pengguna.toggle-status', $u) }}" class="inline" data-confirm="{{ __('dashboard.activation_status') }}: {{ $u->name }}?">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold transition cursor-pointer {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full {{ $u->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $u->is_active ? __('dashboard.active') : __('dashboard.inactive') }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('super_admin.pengguna.show', $u) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    {{ __('dashboard.detail') }}
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-pengguna-{{ $u->id }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    {{ __('dashboard.edit') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#64748B]">
                            {{ __('dashboard.no_users_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $users->links() }}
        </div>
    @endif
</div>
