{{-- Tampilan terpadu informasi detail prospek, izin kontak, dan asal data --}}
<div class="space-y-4">
    {{-- Kartu profil prospek kontak dan status kelayakan komunikasi --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        {{-- Header Card Profil & Status Komunikasi --}}
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">Brand: {{ $lead->brand?->name ?? '—' }}</span>
                        @if ($lead->is_merged)
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                {{ __('leads.merged_notice') }}
                            </span>
                        @endif
                    </div>
                    <h2 class="text-xl font-bold text-[#0F172A] mt-1">{{ $lead->name }}</h2>
                    @if ($lead->job_title)
                        <p class="text-xs text-[#64748B] mt-0.5">{{ $lead->job_title }}</p>
                    @endif
                </div>

                {{-- Kelayakan Komunikasi --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $lead->isEligibleForWhatsapp() ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $lead->isEligibleForWhatsapp() ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        WhatsApp: {{ $lead->isEligibleForWhatsapp() ? __('leads.whatsapp_ready') : __('leads.whatsapp_not_ready') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $lead->isEligibleForEmail() ? 'border-sky-200 bg-sky-50 text-sky-700' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $lead->isEligibleForEmail() ? 'bg-sky-500' : 'bg-slate-400' }}"></span>
                        Email: {{ $lead->isEligibleForEmail() ? __('leads.email_ready') : __('leads.email_not_ready') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Grid Informasi Terstruktur Tanpa Border Pemisah --}}
        <div class="p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-4 sm:gap-y-5">
                {{-- Baris 1: Perusahaan, WhatsApp, Email, Kota --}}
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.company_or_entity') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block break-words">
                        @if ($lead->business)
                            <a href="{{ route('staf_riset_data.perusahaan.show', $lead->business) }}" class="text-[#1D2F8C] hover:underline">{{ $lead->business->name }}</a>
                        @else
                            {{ __('leads.individual_no_company') }}
                        @endif
                    </span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.whatsapp_number') }}</span>
                    <span class="text-sm font-semibold font-mono text-[#0F172A] mt-1 block">{{ $lead->phone ?: '—' }}</span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.email_address') }}</span>
                    <span class="text-sm font-semibold font-mono text-[#0F172A] mt-1 block break-all">{{ $lead->email ?: '—' }}</span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.domicile_city') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block break-words">{{ $lead->city ?: '—' }}</span>
                </div>

                {{-- Baris 2: Produk, Kampanye, Pendaftaran, Pencatat --}}
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.product_interest') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block break-words">{{ $lead->product ? $lead->product->name : __('leads.unspecified') }}</span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.origin_campaign') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block break-words">{{ $lead->campaign ? $lead->campaign->name : __('leads.manual_input') }}</span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.registration_time') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block">{{ $lead->created_at ? $lead->created_at->translatedFormat('d F Y, H:i') : '—' }}</span>
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.initial_recorder') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block break-words">{{ $lead->creator ? $lead->creator->name : __('leads.system') }}</span>
                </div>

                {{-- Baris 3: Penanggung Jawab CS, Status SLA, Alamat Lengkap --}}
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.cs_assignee') }}</span>
                    @if ($lead->assignedTo)
                        <span class="text-sm font-semibold text-[#1D2F8C] mt-1 block break-words">{{ $lead->assignedTo->name }}</span>
                        <span class="text-[11px] text-[#64748B] block mt-0.5">{{ $lead->waktu_ditugaskan?->translatedFormat('d M Y, H:i') }}</span>
                    @else
                        <span class="text-sm font-medium text-amber-700 mt-1 block">{{ __('leads.unassigned') }}</span>
                        @if (auth()->user()?->hasAnyRole(['staf_cs_sales', 'super_admin', 'manajer_pemasaran']))
                            <form method="POST" action="{{ route('staf_cs_sales.prospek.distribusikan', $lead) }}" class="mt-1">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer">
                                    {{ __('leads.auto_assign') }}
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
                <div>
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.sla_status') }}</span>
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
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium border {{ $slaBadge }}">
                            {{ $slaTitle }}
                        </span>
                        @if ($lead->waktu_respons_pertama)
                            <span class="text-[11px] text-[#64748B] block mt-0.5">{{ $lead->waktu_respons_pertama->translatedFormat('d M Y, H:i') }}</span>
                        @endif
                    </div>
                </div>
                <div class="sm:col-span-2 lg:col-span-2">
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.full_address') }}</span>
                    <span class="text-sm font-semibold text-[#0F172A] mt-1 block leading-relaxed break-words">{{ $lead->address ?: '—' }}</span>
                </div>

                {{-- Baris 4: Catatan Prospek --}}
                <div class="col-span-full pt-1">
                    <span class="text-xs font-medium text-[#64748B] block">{{ __('leads.notes') }}</span>
                    <p class="text-sm font-semibold text-[#0F172A] mt-1 leading-relaxed break-words">{{ $lead->notes ?: '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Riwayat: Asal Sumber & Izin Kontak --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
        {{-- Buku besar riwayat persetujuan izin kontak prospek --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0F172A]">{{ __('leads.consent_ledger_title') }}</h3>
                    <p class="text-[11px] text-[#64748B]">{{ __('leads.consent_ledger_sub') }}</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                    {{ __('leads.records_count', ['count' => $lead->consents->count()]) }}
                </span>
            </div>

            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="w-full text-left text-xs text-[#0F172A]">
                    <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[10px] font-bold uppercase tracking-wider text-[#64748B] sticky top-0">
                        <tr>
                            <th class="px-3.5 py-2">{{ __('leads.channel') }}</th>
                            <th class="px-3.5 py-2">{{ __('leads.status') }}</th>
                            <th class="px-3.5 py-2">{{ __('leads.source_evidence') }}</th>
                            <th class="px-3.5 py-2">{{ __('leads.effective_time') }}</th>
                            <th class="px-3.5 py-2">{{ __('leads.recorder') }}</th>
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
                                            {{ __('leads.granted') }}
                                        </span>
                                    @elseif ($consent->status === 'revoked')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            {{ __('leads.revoked') }}
                                        </span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#64748B]">
                                            {{ __('leads.unverified') }}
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
                                    {{ $consent->effective_at ? \Carbon\Carbon::parse($consent->effective_at)->translatedFormat('d M Y, H:i') : '—' }}
                                </td>
                                <td class="px-3.5 py-2.5 text-[11px] text-[#64748B]">
                                    {{ $consent->recorder ? $consent->recorder->name : __('leads.system') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-[#64748B]">
                                    {{ __('leads.no_consent_history') }}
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
                    <h3 class="text-sm font-bold text-[#0F172A]">{{ __('leads.data_origin_title') }}</h3>
                    <p class="text-[11px] text-[#64748B]">{{ __('leads.data_origin_sub') }}</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                    {{ __('leads.sources_count', ['count' => $lead->sources->count()]) }}
                </span>
            </div>

            <div class="p-4 space-y-3 max-h-80 overflow-y-auto">
                @forelse ($lead->sources as $source)
                    <div class="p-3 rounded-lg border border-[#E2E8F0] bg-slate-50/50 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#0F172A]">{{ method_exists($source, 'sourceTypeLabel') ? $source->sourceTypeLabel() : ($source->source_type ?? 'Sumber') }}</span>
                            <span class="text-[10px] text-[#64748B]">{{ $source->acquired_at ? \Carbon\Carbon::parse($source->acquired_at)->translatedFormat('d M Y') : '—' }}</span>
                        </div>
                        <div class="text-[11px] text-[#64748B]">
                            <span class="font-semibold text-[#0F172A]">{{ __('leads.legal_basis') }}:</span> {{ method_exists($source, 'legalBasisLabel') ? $source->legalBasisLabel() : ($source->legal_basis ?? '—') }}
                        </div>
                        @if ($source->reference_name)
                            <div class="text-[11px] text-[#64748B]">
                                <span class="font-semibold text-[#0F172A]">{{ __('leads.reference') }}:</span> {{ $source->reference_name }}
                            </div>
                        @endif
                        @if ($source->notes)
                            <p class="text-[11px] text-[#64748B] italic">"{{ $source->notes }}"</p>
                        @endif
                        <div class="text-[10px] text-[#94A3B8] pt-1 border-t border-slate-200">
                            {{ __('leads.recorded_by') }} {{ $source->recorder ? $source->recorder->name : __('leads.system') }}
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-[#64748B]">
                        {{ __('leads.no_origin_history') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Linimasa aktivitas riil prospek berdasarkan buku besar audit log --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3">
            <div>
                <h3 class="text-sm font-bold text-[#0F172A]">{{ __('leads.audit_log_title') }}</h3>
                <p class="text-[11px] text-[#64748B]">{{ __('leads.audit_log_sub') }}</p>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0F172A]">
                {{ __('leads.activities_count', ['count' => isset($auditLogs) ? $auditLogs->count() : 0]) }}
            </span>
        </div>

        <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
            @forelse ($auditLogs ?? [] as $log)
                <div class="flex items-start gap-3 text-xs p-2.5 rounded-lg border border-slate-100 bg-[#F8FAFC]">
                    <div class="w-2 h-2 rounded-full bg-[#1D2F8C] mt-1.5 shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <span class="font-bold text-[#0F172A]">{{ method_exists($log, 'actionLabel') ? $log->actionLabel() : $log->action }}</span>
                            <span class="text-[10px] text-[#64748B]">{{ $log->created_at ? $log->created_at->translatedFormat('d M Y, H:i:s') : '—' }}</span>
                        </div>
                        <p class="text-[11px] text-[#64748B] mt-0.5">{{ $log->description }}</p>
                        <span class="text-[10px] text-[#94A3B8] block mt-0.5">{{ __('leads.by_user') }}: {{ $log->user_name }} ({{ $log->user_role ?? __('leads.system') }})</span>
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-xs text-[#64748B]">
                    {{ __('leads.no_activities') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
