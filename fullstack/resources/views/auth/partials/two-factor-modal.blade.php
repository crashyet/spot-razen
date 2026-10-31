{{-- Modal Autentikasi Dua Faktor (2FA) RazenFlow (S17) --}}
<div
    id="two-factor-modal"
    class="fixed inset-0 z-50 {{ empty($activeModal) ? 'hidden' : 'flex' }} items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-200"
    role="dialog"
    aria-modal="true"
    aria-labelledby="two-factor-modal-title"
    tabindex="-1"
    data-active-modal="{{ $activeModal ?? '' }}"
    data-csrf="{{ csrf_token() }}"
    data-verify-url="{{ route('two_factor.verify') }}"
    data-setup-confirm-url="{{ route('two_factor.confirm') }}"
    data-cancel-url="{{ route('two_factor.cancel') }}"
    data-reset-pending-url="{{ route('two_factor.reset_pending') }}"
>
    {{-- Kotak Dialog Modal Terpusat --}}
    <div class="relative w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 sm:p-8 overflow-hidden transform transition-all">

        {{-- ======================================================== --}}
        {{-- VIEW 1: TANTANGAN 2FA (TOTP / RECOVERY CODE)             --}}
        {{-- ======================================================== --}}
        <div id="modal-challenge-view" class="{{ ($activeModal ?? '') === 'setup' ? 'hidden' : '' }}">
            <div class="text-center">
                {{-- Ikon Keamanan Sederhana --}}
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-50 text-[#1D2F8C] mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 id="two-factor-modal-title" class="text-xl font-bold text-[#07194F] tracking-tight">
                    Verifikasi Keamanan
                </h3>
                <p id="challenge-subtitle" class="mt-1.5 text-xs text-[#64748B] leading-relaxed">
                    Masukkan kode 6 digit dari Google Authenticator atau aplikasi sejenis untuk melanjutkan.
                </p>
            </div>

            {{-- Pesan Kesalahan Tantangan (Dikelola JS Tanpa Reload / Fallback Server Error) --}}
            <div id="challenge-error-container" class="{{ $errors->has('code') || $errors->has('recovery_code') ? '' : 'hidden' }} mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-medium" role="alert">
                <span id="challenge-error-text">{{ $errors->first('code') ?: $errors->first('recovery_code') }}</span>
            </div>

            <form id="challenge-form" class="mt-5 space-y-4" method="POST" action="{{ route('two_factor.verify') }}" novalidate>
                @csrf
                {{-- Mode 1: Input Kode TOTP 6-Digit --}}
                <div id="challenge-totp-container" class="space-y-1.5">
                    <label for="modal-totp-code" class="block text-xs font-semibold text-[#07194F]">
                        Kode Autentikasi (6 Digit)
                    </label>
                    <input
                        type="text"
                        id="modal-totp-code"
                        name="code"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="6"
                        autocomplete="one-time-code"
                        placeholder="000000"
                        class="w-full px-4 py-3 text-center text-2xl font-mono font-bold tracking-[0.4em] text-[#0F172A] bg-white border border-[#CBD5E1] rounded-xl focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
                        aria-describedby="challenge-subtitle"
                    />
                </div>

                {{-- Mode 2: Input Kode Pemulihan Sekali Pakai (Tersembunyi Default) --}}
                <div id="challenge-recovery-container" class="space-y-1.5 hidden">
                    <label for="modal-recovery-code" class="block text-xs font-semibold text-[#07194F]">
                        Kode Pemulihan Darurat
                    </label>
                    <input
                        type="text"
                        id="modal-recovery-code"
                        name="recovery_code"
                        placeholder="CONTOH: XXXXX-XXXXX"
                        class="w-full px-4 py-3 text-center text-sm font-mono font-bold uppercase tracking-wider text-[#0F172A] bg-white border border-[#CBD5E1] rounded-xl focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
                    />
                </div>

                {{-- Tombol Aksi Verifikasi --}}
                <div class="pt-1">
                    <button
                        type="submit"
                        id="challenge-submit-btn"
                        class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <span id="challenge-btn-spinner" class="hidden mr-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </span>
                        <span id="challenge-btn-text">Verifikasi & Masuk</span>
                    </button>
                </div>
            </form>

            {{-- Navigasi Tautan Tambahan --}}
            <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-col items-center gap-2 text-xs">
                <button
                    type="button"
                    id="toggle-recovery-btn"
                    class="font-medium text-[#1D2F8C] hover:text-[#17266F] hover:underline cursor-pointer focus:outline-none"
                >
                    Gunakan Kode Pemulihan
                </button>
                <button
                    type="button"
                    id="cancel-challenge-btn"
                    class="text-slate-500 hover:text-rose-600 transition-colors cursor-pointer focus:outline-none"
                >
                    Batal dan kembali ke login
                </button>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- VIEW 2: SETUP 2FA PERTAMA KALI (ONBOARDING SUPER ADMIN)  --}}
        {{-- ======================================================== --}}
        <div id="modal-setup-view" class="{{ ($activeModal ?? '') === 'setup' ? '' : 'hidden' }}">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-50 text-[#1D2F8C] mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#07194F] tracking-tight">
                    Aktivasi Keamanan 2FA
                </h3>
                <p class="mt-1 text-xs text-[#64748B] leading-relaxed">
                    Pindai kode QR menggunakan aplikasi Google Authenticator di perangkat Anda.
                </p>
            </div>

            {{-- Kontainer Pesan Kesalahan Setup --}}
            <div id="setup-error-container" class="{{ $errors->has('code') ? '' : 'hidden' }} mt-3 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-medium" role="alert">
                <span id="setup-error-text">{{ $errors->first('code') }}</span>
            </div>

            {{-- Tampilan QR Code SVG Lokal --}}
            <div class="mt-4 flex flex-col items-center">
                <div id="setup-qr-wrapper" class="p-2.5 bg-white border border-slate-200 rounded-xl shadow-xs flex items-center justify-center w-44 h-44 overflow-hidden">
                    {!! $setupQrCodeSvg ?? '' !!}
                </div>

                {{-- Kunci Manual Tersembunyi Default --}}
                <details class="w-full text-xs text-slate-600 mt-3">
                    <summary class="text-center font-semibold text-[#1D2F8C] hover:underline cursor-pointer select-none">
                        Tidak bisa memindai? Gunakan kunci manual
                    </summary>
                    <div class="mt-2 p-3 bg-slate-50 border border-slate-200 rounded-xl text-center space-y-1">
                        <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            Kunci Rahasia Manual
                        </span>
                        <div id="modal-setup-key" class="font-mono font-bold tracking-widest text-xs text-[#0F172A] select-all bg-white px-2 py-1.5 rounded-lg border border-slate-200 break-all">
                            {{ $setupSecret ?? '' }}
                        </div>
                    </div>
                </details>
            </div>

            {{-- Formulir Konfirmasi Kode 6-Digit --}}
            <form id="setup-form" class="mt-4 space-y-3" method="POST" action="{{ route('two_factor.confirm') }}" novalidate>
                @csrf
                <div class="space-y-1">
                    <label for="modal-setup-code" class="block text-xs font-semibold text-[#07194F]">
                        Masukkan Kode 6-Digit Konfirmasi
                    </label>
                    <input
                        type="text"
                        id="modal-setup-code"
                        name="code"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="6"
                        autocomplete="one-time-code"
                        placeholder="000000"
                        class="w-full px-4 py-2.5 text-center text-xl font-mono font-bold tracking-[0.3em] text-[#0F172A] bg-white border border-[#CBD5E1] rounded-xl focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
                    />
                </div>

                <button
                    type="submit"
                    id="setup-submit-btn"
                    class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <span id="setup-btn-spinner" class="hidden mr-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </span>
                    <span id="setup-btn-text">Konfirmasi & Aktifkan</span>
                </button>
            </form>

            <div class="mt-3 text-center">
                <button
                    type="button"
                    id="cancel-setup-btn"
                    class="text-xs text-slate-500 hover:text-rose-600 transition-colors cursor-pointer focus:outline-none"
                >
                    Batal dan kembali ke login
                </button>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- VIEW 3: TAMPILAN KODE PEMULIHAN (SATU KALI SAJA)         --}}
        {{-- ======================================================== --}}
        <div id="modal-recovery-view" class="hidden">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-[#07194F] tracking-tight">
                    2FA Berhasil Diaktifkan
                </h3>
                <p class="mt-1 text-xs text-[#64748B]">
                    Simpan kode pemulihan darurat Anda sekarang.
                </p>
            </div>

            <div class="mt-4 p-3.5 bg-amber-50 border border-amber-200 rounded-xl space-y-2">
                <p class="text-[11px] text-amber-800 leading-relaxed font-medium">
                    Kode di bawah hanya ditampilkan <strong>satu kali ini saja</strong>. Gunakan jika Anda kehilangan akses ke perangkat autentikator.
                </p>
                <div id="modal-recovery-list" class="grid grid-cols-2 gap-2 pt-1 font-mono text-xs font-bold text-slate-800 text-center select-all">
                    {{-- Kode diinjeksi via JavaScript --}}
                </div>
            </div>

            <div class="mt-5 space-y-2">
                <button
                    type="button"
                    id="copy-recovery-codes-btn"
                    class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-[#1D2F8C] text-[#1D2F8C] hover:bg-blue-50 text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus:outline-none"
                >
                    Salin Semua Kode
                </button>
                <button
                    type="button"
                    id="finish-setup-btn"
                    class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus:outline-none"
                >
                    Lanjutkan ke Dashboard
                </button>
            </div>
        </div>

    </div>
</div>

