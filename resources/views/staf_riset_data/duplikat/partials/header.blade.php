{{-- Header judul halaman peninjauan kandidat prospek duplikat --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            Peninjauan Kandidat Prospek Duplikat
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            Pemeriksaan kesamaan nomor telepon, email, atau nama perusahaan dengan dukungan pembatalan penggabungan.
        </p>
    </div>
    <div>
        <a
            href="{{ route('staf_riset_data.lead.index') }}"
            class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] text-xs sm:text-sm font-semibold hover:bg-slate-50 transition-colors shadow-xs"
        >
            Kembali ke Database Lead
        </a>
    </div>
</div>
