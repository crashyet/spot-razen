{{-- Header judul halaman dan tombol tindakan modul lead --}}
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            {{ __('modules.research.lead_header') }}
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            {{ __('modules.research.lead_header_sub') }}
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
        <a
            href="{{ route('staf_riset_data.lead.pencarian.index') }}"
            class="w-fit inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-xs sm:text-sm font-semibold hover:bg-indigo-100 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('modules.research.search_google_places') }}
        </a>
        <button
            type="button"
            data-modal-open="modal-impor-berkas"
            class="w-fit inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-[#EAF0FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold hover:bg-[#d5e2ff] transition-colors shadow-2xs whitespace-nowrap cursor-pointer"
        >
            {{ __('modules.research.import_file') }}
        </button>
        <a
            href="{{ route('staf_riset_data.duplikat.index') }}"
            class="w-fit inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-[#EAF0FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold hover:bg-[#d5e2ff] transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('modules.research.duplicate_detection') }}
        </a>
        <button
            type="button"
            data-modal-open="modal-tambah-lead"
            class="w-fit inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer whitespace-nowrap"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('modules.research.add_prospect') }}</span>
        </button>
    </div>
</div>
