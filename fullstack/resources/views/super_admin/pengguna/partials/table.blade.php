{{-- Tabel data daftar pengguna internal --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama & Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Akses Brand</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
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
                                <span class="font-medium text-[#1D2F8C]">Semua Brand (Penuh)</span>
                            @elseif ($u->brands->isEmpty())
                                <span class="text-[#94A3B8]">Belum dialokasikan</span>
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
                            <form method="POST" action="{{ route('super_admin.pengguna.toggle-status', $u) }}" class="inline" data-confirm="Ubah status keaktifan pengguna {{ $u->name }}?">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold transition cursor-pointer {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full {{ $u->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a
                                    href="{{ route('super_admin.pengguna.show', $u) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-pengguna-{{ $u->id }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#64748B]">
                            Tidak ada data pengguna yang sesuai dengan filter pencarian.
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
