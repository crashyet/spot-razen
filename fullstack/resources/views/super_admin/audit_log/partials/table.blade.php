{{-- Tabel catatan audit log aktivitas sistem --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Waktu (WIB)</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Aktivitas</th>
                    <th class="px-4 py-3">Modul / Objek</th>
                    <th class="px-4 py-3">Deskripsi Singkat</th>
                    <th class="px-4 py-3 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        {{-- Waktu --}}
                        <td class="px-4 py-3 whitespace-nowrap text-xs text-[#64748B] font-mono">
                            {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                        </td>

                        {{-- Pengguna --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="font-semibold text-[#0F172A] block">{{ $log->user_name }}</span>
                            @if ($log->user_role)
                                <span class="text-[11px] text-[#64748B]">
                                    {{ \App\Enums\Role::tryFrom($log->user_role)?->label() ?? $log->user_role }}
                                </span>
                            @endif
                        </td>

                        {{-- Aktivitas Berbahasa Indonesia --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-[#EAF0FF] text-[#1D2F8C]">
                                {{ $log->actionLabel() }}
                            </span>
                        </td>

                        {{-- Modul / Objek --}}
                        <td class="px-4 py-3 whitespace-nowrap text-xs text-[#64748B]">
                            <span class="font-medium text-[#0F172A]">{{ $log->objectLabel() }}</span>
                        </td>

                        {{-- Deskripsi Tindakan --}}
                        <td class="px-4 py-3 text-xs text-[#64748B] max-w-md truncate">
                            {{ $log->description ?? 'Tindakan sistem tercatat otomatis.' }}
                        </td>

                        {{-- Tombol Detail Modal --}}
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center">
                                <button
                                    type="button"
                                    data-modal-open="audit-modal-{{ $log->id }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Lihat Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-[#64748B]">
                            Tidak ada riwayat aktivitas yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $logs->links() }}
        </div>
    @endif
</div>
