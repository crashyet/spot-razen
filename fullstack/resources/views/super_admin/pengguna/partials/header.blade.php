{{-- Header judul halaman dan tombol tambah pengguna internal --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] tracking-tight">
            Daftar Pengguna Internal
        </h2>
        <p class="text-xs text-[#64748B] mt-0.5">
            Kelola hak akses role, alokasi multi-brand, dan status keaktifan akun staf internal.
        </p>
    </div>
    <div class="shrink-0">
        <button
            type="button"
            data-modal-open="modal-tambah-pengguna"
            class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer"
        >
            Tambah Pengguna
        </button>
    </div>
</div>
