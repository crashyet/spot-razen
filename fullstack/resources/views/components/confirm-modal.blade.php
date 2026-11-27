{{-- Modal konfirmasi aksi penting dengan latar belakang blur --}}
<div
    id="app-confirm-modal"
    class="app-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs text-left overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
    tabindex="-1"
>
    <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E2E8F0] shadow-xl overflow-hidden my-auto transform transition-all duration-200">
        
        {{-- Header modal konfirmasi --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E2E8F0] bg-white">
            <h3 id="confirm-modal-title" class="text-base font-bold text-[#0F172A] tracking-tight">
                {{ __('dashboard.confirm_action') }}
            </h3>
            <button
                type="button"
                id="confirm-modal-close"
                class="rounded-lg p-1 text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 transition-colors"
                aria-label="{{ __('dashboard.close_dialog') }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        {{-- Pesan penjelasan konfirmasi --}}
        <div class="p-5">
            <p id="confirm-modal-message" class="text-sm text-[#64748B] leading-relaxed">
                {{ __('dashboard.confirm_message_default') }}
            </p>
        </div>

        {{-- Tombol aksi konfirmasi --}}
        <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
            <button
                type="button"
                id="confirm-modal-cancel"
                class="px-4 py-2 rounded-xl bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                {{ __('dashboard.cancel') }}
            </button>
            <button
                type="button"
                id="confirm-modal-btn"
                class="px-4 py-2 rounded-xl bg-[#1D2F8C] text-xs sm:text-sm font-semibold text-white hover:bg-[#17266F] transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
            >
                {{ __('dashboard.confirm') }}
            </button>
        </div>
    </div>
</div>
