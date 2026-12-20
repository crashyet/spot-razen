{{-- Tabel data daftar prospek lead --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Nama Kontak</th>
                    <th class="px-4 py-3">Perusahaan / Kota</th>
                    <th class="px-4 py-3">Kontak Langsung</th>
                    <th class="px-4 py-3">Minat / Kampanye</th>
                    <th class="px-4 py-3">Kelayakan Kanal Kontak</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($leads as $lead)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('staf_riset_data.lead.show', $lead) }}" class="font-semibold text-[#1D2F8C] hover:underline block">
                                {{ $lead->name }}
                            </a>
                            @if ($lead->job_title)
                                <span class="text-[11px] text-[#64748B]">{{ $lead->job_title }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if ($lead->business)
                                <a href="{{ route('staf_riset_data.perusahaan.show', $lead->business) }}" class="font-medium text-[#0F172A] hover:underline block">
                                    {{ $lead->business->name }}
                                </a>
                            @else
                                <span class="text-[#94A3B8] block">Individu</span>
                            @endif
                            <span class="text-[11px] text-[#64748B]">{{ $lead->city ?: 'Kota belum tercatat' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs font-mono">
                            <div>{{ $lead->phone ?: '—' }}</div>
                            <div class="text-[#64748B]">{{ $lead->email ?: '—' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if ($lead->product)
                                <span class="font-medium text-[#0F172A] block">{{ $lead->product->name }}</span>
                            @endif
                            @if ($lead->campaign)
                                <span class="text-[11px] text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded inline-block mt-0.5">
                                    {{ $lead->campaign->name }}
                                </span>
                            @else
                                <span class="text-[#94A3B8] text-[11px]">Manual</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-col gap-1">
                                {{-- Status WhatsApp (AK-03: Selaras dengan halaman detail) --}}
                                @php
                                    $waStatus = strtolower((string) $lead->whatsapp_consent_status);
                                    $emailStatus = strtolower((string) $lead->email_consent_status);
                                @endphp
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold text-[#64748B] w-6">WA</span>
                                    @if ($lead->isEligibleForWhatsapp())
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Siap Kontak
                                        </span>
                                    @elseif (in_array($waStatus, ['revoked', 'dicabut'], true))
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Dicabut
                                        </span>
                                    @elseif (in_array($waStatus, ['granted', 'diberikan'], true))
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200" title="Izin sudah diberikan, namun nomor WA belum valid atau sedang diblokir.">
                                            Diizinkan ({{ empty($lead->normalized_phone) ? 'No. Kosong' : ($lead->is_whatsapp_valid === false ? 'No. Non-WA' : 'Diblokir') }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                            Perlu Izin
                                        </span>
                                    @endif
                                </div>

                                {{-- Status Email (AK-03: Selaras dengan halaman detail) --}}
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold text-[#64748B] w-6">Email</span>
                                    @if ($lead->isEligibleForEmail())
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                            Siap Kontak
                                        </span>
                                    @elseif (in_array($emailStatus, ['revoked', 'dicabut'], true))
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Dicabut
                                        </span>
                                    @elseif (in_array($emailStatus, ['granted', 'diberikan'], true))
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200" title="Izin sudah diberikan, namun alamat email belum diisi atau sedang diblokir.">
                                            Diizinkan ({{ empty($lead->email) ? 'Email Kosong' : 'Diblokir' }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                            Perlu Izin
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('staf_riset_data.lead.show', $lead) }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-lead-{{ $lead->id }}"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#64748B]">
                            Belum ada data prospek yang tercatat untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($leads->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $leads->links() }}
        </div>
    @endif
</div>
