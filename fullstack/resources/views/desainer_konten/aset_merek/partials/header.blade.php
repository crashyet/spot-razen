{{-- Header Manajemen Aset Merek --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $title ?? 'Manajemen Aset Merek' }}
        </h1>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $subtitle ?? 'Kelola identitas visual, logo, palet warna, tipografi, dan aturan klaim konten promosi.' }}
        </p>
    </div>
    @if(isset($actionRoute) || isset($modalTarget))
        <div>
            <button
                type="button"
                data-modal-open="{{ $modalTarget ?? 'modal-tambah-aset-merek' }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                {{ $actionLabel ?? 'Tambah Aset' }}
            </button>
        </div>
    @endif
</div>
