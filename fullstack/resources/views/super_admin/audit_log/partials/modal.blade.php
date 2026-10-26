{{-- Modal dialog rincian audit log dan perbandingan perubahan (diff) --}}
@foreach ($logs as $log)
    <x-modal
        id="audit-modal-{{ $log->id }}"
        title="Detail Perubahan {{ $log->objectLabel() }}"
        description="Waktu pencatatan: {{ $log->created_at->translatedFormat('l, d F Y — H:i:s') }} WIB"
        size="2xl"
    >
        <div class="space-y-4">
            {{-- Informasi Pengguna & Konteks Eksekusi --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs bg-[#F8FAFC] p-3 rounded-xl border border-[#E2E8F0]">
                <div>
                    <span class="text-[#64748B] block">Pelaksana</span>
                    <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $log->user_name }}</span>
                    @if ($log->user_role)
                        <span class="text-[11px] text-[#64748B]">({{ \App\Enums\Role::tryFrom($log->user_role)?->label() ?? $log->user_role }})</span>
                    @endif
                </div>
                <div>
                    <span class="text-[#64748B] block">Entitas / Modul</span>
                    <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $log->objectLabel() }}</span>
                    <span class="text-[11px] text-[#64748B]">ID: {{ $log->auditable_id ?? '—' }}</span>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <span class="text-[#64748B] block">Alamat IP</span>
                    <span class="font-mono text-[#0F172A] mt-0.5 block">{{ $log->ip_address ?? '127.0.0.1' }}</span>
                </div>
            </div>

            {{-- Deskripsi Tindakan --}}
            @if ($log->description)
                <div class="text-xs">
                    <span class="font-semibold text-[#0F172A] block mb-1">Catatan Tindakan</span>
                    <p class="text-[#64748B] bg-slate-50 p-2.5 rounded-lg border border-[#E2E8F0] leading-relaxed">
                        {{ $log->description }}
                    </p>
                </div>
            @endif

            {{-- Tabel Perbandingan Nilai Sebelum & Sesudah --}}
            @php $diff = $log->formattedDiff(); @endphp
            <div>
                <span class="text-xs font-semibold text-[#0F172A] block mb-1.5">Perubahan Data Tercatat</span>
                @if (count($diff) > 0)
                    <div class="border border-[#E2E8F0] rounded-xl overflow-hidden text-xs">
                        <table class="w-full text-left">
                            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold text-[#64748B]">
                                <tr>
                                    <th class="px-3 py-2 w-1/3">Bidang Data</th>
                                    <th class="px-3 py-2 w-1/3 text-rose-700 bg-rose-50/40">Sebelum</th>
                                    <th class="px-3 py-2 w-1/3 text-emerald-700 bg-emerald-50/40">Sesudah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0]">
                                @foreach ($diff as $item)
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-[#0F172A]">
                                            {{ $item['label'] }}
                                        </td>
                                        <td class="px-3 py-2 text-rose-800 bg-rose-50/20 break-all font-mono text-[11px]">
                                            {{ $item['old'] }}
                                        </td>
                                        <td class="px-3 py-2 text-emerald-800 bg-emerald-50/20 break-all font-mono text-[11px]">
                                            {{ $item['new'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-xs text-[#64748B] italic bg-slate-50 p-2.5 rounded-lg border border-[#E2E8F0]">
                        Tidak ada rekaman modifikasi nilai atribut pada aktivitas ini.
                    </p>
                @endif
            </div>

            {{-- Footer Tombol Tutup --}}
            <div class="flex justify-end pt-2 border-t border-[#E2E8F0]">
                <button
                    type="button"
                    data-modal-close="audit-modal-{{ $log->id }}"
                    class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] text-xs font-semibold transition-colors cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </x-modal>
@endforeach
