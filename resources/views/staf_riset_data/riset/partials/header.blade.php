{{-- Header Halaman Riset Prospek --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Riset Prospek</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Analisis kebutuhan, pembuktian fakta, dan rekomendasi solusi produk untuk prospek.</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a
            href="{{ route('staf_riset_data.riset.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Mulai Riset Baru</span>
        </a>
    </div>
</div>
