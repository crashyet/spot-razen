{{-- Modal Pop-up Loading Audit Kepatuhan Konten --}}
<div
    id="modal-loading-audit"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-loading-title"
>
    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-xl p-6 w-full max-w-md mx-auto text-center space-y-4">
        {{-- Spinner Utama #1D2F8C --}}
        <div class="flex items-center justify-center pt-2">
            <div class="relative w-12 h-12">
                <div class="w-12 h-12 rounded-full border-4 border-slate-100"></div>
                <div class="w-12 h-12 rounded-full border-4 border-[#1D2F8C] border-t-transparent animate-spin absolute inset-0"></div>
            </div>
        </div>

        {{-- Judul dan Deskripsi --}}
        <div class="space-y-1.5">
            <h3 id="modal-loading-title" class="text-base font-bold text-[#0F172A]">
                Memeriksa Kepatuhan Konten
            </h3>
            <p class="text-xs text-[#64748B] leading-relaxed max-w-sm mx-auto">
                Sistem sedang memeriksa klaim pemasaran, aturan merek, dan kelengkapan penafian.
            </p>
        </div>

        {{-- Indikator Status Tahapan Riil --}}
        <div class="p-3 bg-slate-50 rounded-xl border border-[#E2E8F0] text-xs text-[#64748B] flex items-center justify-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-[#1D2F8C] animate-pulse"></span>
            <span id="modal-loading-step">Menjalankan pemindaian aturan kebijakan...</span>
        </div>

        {{-- Opsi Pembatalan --}}
        <div class="pt-1">
            <button
                type="button"
                id="btn-tutup-loading-audit"
                class="text-xs text-[#64748B] hover:text-[#0F172A] transition-colors underline cursor-pointer"
            >
                Tutup Jendela
            </button>
        </div>
    </div>
</div>
