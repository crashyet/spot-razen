{{-- Header judul halaman dan tombol tindakan modul lead --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            Database Prospek Internal
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            Pencatatan profil prospek, riwayat sumber data, dan kepatuhan kontak.
        </p>
    </div>
    <div class="shrink-0 flex items-center gap-2">
        <a
            href="{{ route('staf_riset_data.lead.pencarian.index') }}"
            class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-xs sm:text-sm font-semibold hover:bg-indigo-100 transition-colors shadow-xs"
        >
            Pencarian Google Places
        </a>
        <a
            href="{{ route('staf_riset_data.lead.import.create') }}"
            class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold hover:bg-[#d5e2ff] transition-colors shadow-xs"
        >
            Impor Berkas
        </a>
        <a
            href="{{ route('staf_riset_data.duplikat.index') }}"
            class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-[#EAF0FF] text-[#1D2F8C] text-xs sm:text-sm font-semibold hover:bg-[#d5e2ff] transition-colors shadow-xs"
        >
            Deteksi Duplikat
        </a>
        <button
            type="button"
            data-modal-open="modal-tambah-lead"
            class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer"
        >
            Tambah Prospek
        </button>
    </div>
</div>
