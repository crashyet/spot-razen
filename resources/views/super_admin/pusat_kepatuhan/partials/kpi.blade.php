{{-- Ringkasan Indikator Kepatuhan Data --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-5">
    {{-- Total Prospek Tercatat --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Total Prospek Terdaftar</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-[#0F172A]">{{ number_format($totalProspek) }}</span>
            <span class="text-xs text-[#94A3B8]">Basis Data Aktif</span>
        </div>
    </div>

    {{-- Prospek Teranonymisasi --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Prospek Teranonymisasi</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-[#1D2F8C]">{{ number_format($totalAnonim) }}</span>
            <span class="text-xs text-emerald-600 font-medium">Patuh Retensi</span>
        </div>
    </div>

    {{-- Bukti Persetujuan Izin Kontak --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Catatan Persetujuan (Consent)</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-[#0F172A]">{{ number_format($totalConsent) }}</span>
            <a href="{{ route('super_admin.audit-log.index') }}" class="text-xs text-[#1D2F8C] hover:underline">Buku Besar</a>
        </div>
    </div>

    {{-- Pemblokiran Global --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
        <span class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider block">Pemblokiran Global</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-2xl font-bold text-rose-700">{{ number_format($totalBlokir) }}</span>
            <a href="{{ route('super_admin.daftar_blokir.index') }}" class="text-xs text-[#1D2F8C] hover:underline">Daftar Blokir</a>
        </div>
    </div>
</div>
