{{-- Tampilan terpadu informasi detail prospek, izin kontak, dan asal data --}}
<div class="space-y-4">
    {{-- Kartu profil prospek kontak dan status kelayakan komunikasi --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Brand: {{ $lead->brand->name }}</span>
                    @if ($lead->is_merged)
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                            Telah Digabung (Merged)
                        </span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-[#0F172A] mt-0.5">{{ $lead->name }}</h2>
                @if ($lead->job_title)
                    <p class="text-xs text-[#64748B] mt-0.5">{{ $lead->job_title }}</p>
                @endif
            </div>

            {{-- Kelayakan Komunikasi --}}
            <div class="flex items-center gap-2">
                <div class="px-3 py-1.5 rounded-lg border {{ $lead->isEligibleForWhatsapp() ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-slate-50 text-[#64748B]' }} text-xs">
                    <span class="font-bold block text-[10px] uppercase">WhatsApp</span>
                    <span class="font-semibold">{{ $lead->isEligibleForWhatsapp() ? 'Siap Kontak Sah' : 'Belum Siap' }}</span>
                </div>
                <div class="px-3 py-1.5 rounded-lg border {{ $lead->isEligibleForEmail() ? 'border-sky-200 bg-sky-50 text-sky-800' : 'border-slate-200 bg-slate-50 text-[#64748B]' }} text-xs">
                    <span class="font-bold block text-[10px] uppercase">Email</span>
                    <span class="font-semibold">{{ $lead->isEligibleForEmail() ? 'Siap Kontak Sah' : 'Belum Siap' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block font-medium">Perusahaan / Entitas</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">
                    @if ($lead->business)
                        <a href="{{ route('staf_riset_data.perusahaan.show', $lead->business) }}" class="text-[#1D2F8C] hover:underline">
                            {{ $lead->business->name }}
                        </a>
                    @else
                        Individu (Tanpa Perusahaan)
                    @endif
                </span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Nomor WhatsApp</span>
                <span class="font-semibold font-mono text-[#0F172A] mt-0.5 block">{{ $lead->phone ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Alamat Email</span>
                <span class="font-semibold font-mono text-[#0F172A] mt-0.5 block">{{ $lead->email ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Kota Domisili</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->city ?: '—' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Produk Minat</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->product ? $lead->product->name : 'Belum Ditentukan' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Kampanye Asal</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->campaign ? $lead->campaign->name : 'Input Manual' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Waktu Pendaftaran</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->created_at->translatedFormat('d F Y, H:i') }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Pencatat Awal</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->creator ? $lead->creator->name : 'Sistem' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Penanggung Jawab CS</span>
                @if ($lead->assignedTo)
                    <span class="font-semibold text-[#1D2F8C] mt-0.5 block">{{ $lead->assignedTo->name }}</span>
                    <span class="text-[10px] text-[#64748B] block">{{ $lead->waktu_ditugaskan?->translatedFormat('d M Y, H:i') }}</span>
                @else
                    <span class="font-medium text-amber-700 mt-0.5 block">Belum Ditugaskan</span>
                    @if (auth()->user()?->hasAnyRole(['staf_cs_sales', 'super_admin', 'manajer_pemasaran']))
                        <form method="POST" action="{{ route('staf_cs_sales.prospek.distribusikan', $lead) }}" class="mt-1">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer">
                                Tugaskan Otomatis
                            </button>
                        </form>
                    @endif
                @endif
            </div>
            <div>
                <span class="text-[#64748B] block font-medium">Status SLA Respons</span>
                @php
                    $slaBadge = match ($lead->status_sla) {
                        'tepat_waktu', 'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'mendekati_batas' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'terlambat', 'selesai_terlambat' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                    $slaTitle = match ($lead->status_sla) {
                        'tepat_waktu' => 'SLA Aman',
                        'selesai' => 'Selesai Tepat Waktu',
                        'selesai_terlambat' => 'Respons Terlambat',
                        'mendekati_batas' => 'Mendekati Batas',
                        'terlambat' => 'Melewati Batas',
                        default => 'Menunggu Respons',
                    };
                @endphp
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border mt-0.5 {{ $slaBadge }}">
                    {{ $slaTitle }}
                </span>
                @if ($lead->waktu_respons_pertama)
                    <span class="text-[10px] text-[#64748B] block mt-0.5">{{ $lead->waktu_respons_pertama->translatedFormat('d M Y, H:i') }}</span>
                @endif
            </div>
            <div class="sm:col-span-2">
                <span class="text-[#64748B] block font-medium">Alamat Lengkap</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->address ?: '—' }}</span>
            </div>
            <div class="sm:col-span-2">
                <span class="text-[#64748B] block font-medium">Catatan Prospek</span>
                <span class="font-semibold text-[#0F172A] mt-0.5 block">{{ $lead->notes ?: '—' }}</span>
            </div>
        </div>
    </div>

    {{-- Grid Riwayat: Asal Sumber & Izin Kontak --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Buku besar riwayat persetujuan izin kontak prospek --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0F172A]">Riwayat Izin Kontak (Consent Ledger)</h3>
                    <p class="text-[11px] text-[#64748B]">Audit catatan persetujuan opt-in dan pencabutan izin per kanal.</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                    {{ $lead->consents->count() }} Catatan
                </span>
            </div>

            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="w-full text-left text-xs text-[#0F172A]">
                    <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[10px] font-bold uppercase tracking-wider text-[#64748B] sticky top-0">
                        <tr>
                            <th class="px-3.5 py-2">Kanal</th>
                            <th class="px-3.5 py-2">Status</th>
                            <th class="px-3.5 py-2">Sumber / Bukti</th>
                            <th class="px-3.5 py-2">Waktu Efektif</th>
                            <th class="px-3.5 py-2">Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($lead->consents as $consent)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-3.5 py-2.5 font-bold uppercase text-[10px] text-[#64748B]">
                                    {{ $consent->channel }}
                                </td>
                                <td class="px-3.5 py-2.5">
                                    @if ($consent->status === 'granted')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Diizinkan
                                        </span>
                                    @elseif ($consent->status === 'revoked')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Dicabut
                                        </span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                            Belum Terverifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-2.5">
                                    <span class="font-medium text-[#0F172A] block">{{ $consent->source }}</span>
                                    @if ($consent->evidence)
                                        <span class="text-[10px] text-[#64748B] block mt-0.5">{{ $consent->evidence }}</span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-2.5 text-[11px] text-[#64748B] whitespace-nowrap">
                                    {{ $consent->effective_at ? $consent->effective_at->translatedFormat('d M Y, H:i') : '—' }}
                                </td>
                                <td class="px-3.5 py-2.5 text-[11px] text-[#64748B]">
                                    {{ $consent->recorder ? $consent->recorder->name : 'Sistem' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-[#64748B]">
                                    Belum ada riwayat perubahan persetujuan kontak.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Linimasa riwayat asal sumber data dan dasar hukum prospek lead --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0F172A]">Riwayat Asal Data & Dasar Hukum</h3>
                    <p class="text-[11px] text-[#64748B]">Pelacakan legalitas asal perolehan data prospek.</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                    {{ $lead->sources->count() }} Sumber
                </span>
            </div>

            <div class="p-4 space-y-3 max-h-80 overflow-y-auto">
                @forelse ($lead->sources as $source)
                    <div class="p-3 rounded-lg border border-[#E2E8F0] bg-slate-50/50 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#0F172A]">{{ $source->sourceTypeLabel() }}</span>
                            <span class="text-[10px] text-[#64748B]">{{ $source->acquired_at ? $source->acquired_at->translatedFormat('d M Y') : '—' }}</span>
                        </div>
                        <div class="text-[11px] text-[#64748B]">
                            <span class="font-semibold text-[#0F172A]">Dasar Hukum:</span> {{ $source->legalBasisLabel() }}
                        </div>
                        @if ($source->reference_name)
                            <div class="text-[11px] text-[#64748B]">
                                <span class="font-semibold text-[#0F172A]">Referensi:</span> {{ $source->reference_name }}
                            </div>
                        @endif
                        @if ($source->notes)
                            <p class="text-[11px] text-[#64748B] italic">"{{ $source->notes }}"</p>
                        @endif
                        <div class="text-[10px] text-[#94A3B8] pt-1 border-t border-slate-200">
                            Dicatat oleh {{ $source->recorder ? $source->recorder->name : 'Sistem' }}
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-[#64748B]">
                        Belum ada data riwayat asal usul yang dicatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Linimasa aktivitas riil prospek berdasarkan buku besar audit log --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">Linimasa Aktivitas Nyata (Audit Log)</h3>
                <p class="text-[11px] text-[#64748B]">Rekam jejak pembuatan, pembaruan, penggabungan, dan audit persetujuan prospek.</p>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                {{ isset($auditLogs) ? $auditLogs->count() : 0 }} Aktivitas
            </span>
        </div>

        <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
            @forelse ($auditLogs ?? [] as $log)
                <div class="flex items-start gap-3 text-xs p-2.5 rounded-lg border border-slate-100 bg-[#F8FAFC]">
                    <div class="w-2 h-2 rounded-full bg-[#1D2F8C] mt-1.5 shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <span class="font-bold text-[#0F172A]">{{ $log->actionLabel() }}</span>
                            <span class="text-[10px] text-[#64748B]">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</span>
                        </div>
                        <p class="text-[11px] text-[#64748B] mt-0.5">{{ $log->description }}</p>
                        <span class="text-[10px] text-[#94A3B8] block mt-0.5">Oleh: {{ $log->user_name }} ({{ $log->user_role ?? 'Sistem' }})</span>
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-xs text-[#64748B]">
                    Belum ada riwayat aktivitas tercatat untuk prospek ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
