{{-- Komponen Rujukan Riset dan Identitas Dokumen Proposal --}}
@php
    $isEdit = $isEdit ?? false;
@endphp

<div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-4">
    <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">1. Rujukan Riset Kebutuhan</h2>

    @if (!$isEdit)
        <div>
            <label for="research-selector" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                Pilih Riset Kebutuhan yang Telah Disetujui <span class="text-rose-500">*</span>
            </label>
            <select
                id="research-selector"
                data-base-url="{{ route('staf_cs_sales.proposal.create') }}"
                class="w-full text-xs sm:text-sm px-3 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">-- Pilih Riset Approved --</option>
                @foreach ($approvedResearches as $res)
                    <option value="{{ $res->research_number }}" {{ ($targetResearch?->id == $res->id) ? 'selected' : '' }}>
                        {{ $res->research_number }} &mdash; {{ $res->lead->name }} ({{ $res->brand->name }}) &bull; Skor Kesesuaian: {{ $res->fit_score }}
                    </option>
                @endforeach
            </select>
            @if ($approvedResearches->isEmpty())
                <p class="text-xs text-amber-600 mt-1">Belum ada riset berstatus disetujui pada Brand Anda.</p>
            @endif
        </div>
    @endif

    @if ($targetResearch && $targetLead)
        @if (!$isEdit)
            <input type="hidden" name="research_id" value="{{ $targetResearch->id }}">
            <input type="hidden" name="lead_id" value="{{ $targetLead->id }}">
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs">
            @if ($isEdit)
                <div>
                    <span class="text-[#64748B] block">Nomor Proposal:</span>
                    <span class="font-bold text-[#1D2F8C]">{{ $proposal->proposal_number }} (v{{ $proposal->version }})</span>
                </div>
            @endif
            <div>
                <span class="text-[#64748B] block">Prospek / Bisnis:</span>
                <span class="font-bold text-[#0F172A]">{{ $targetLead->name }}</span>
                <span class="text-[11px] text-[#64748B] block">{{ $targetLead->business?->name ?? 'Independen' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Brand Resmi:</span>
                <span class="font-bold text-[#1D2F8C]">{{ $targetLead->brand->name }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Riset Rujukan:</span>
                <span class="font-medium text-[#0F172A]">{{ $targetResearch->research_number }}</span>
                <span class="text-[11px] text-[#1D2F8C] font-semibold block">Skor: {{ $targetResearch->fit_score }} (Status: Disetujui)</span>
            </div>
        </div>
    @endif
</div>
